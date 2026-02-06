<?php

namespace App\Services;

use App\Models\CRM\ProjectPic;
use App\Models\CRM\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class SpkGeneratorService
{
    /**
     * Generate SPK PDF for a project PIC
     */
    public function generateSpk(ProjectPic $pic): string
    {
        $project = $pic->project()->with(['client', 'service'])->first();
        $client = $project->client;
        
        // Generate SPK number if not exists
        if (!$pic->spk_number) {
            // Use transaction to ensure sequence is unique
            DB::transaction(function () use ($pic) {
                $pic->spk_number = $pic->generateSpkNumber();
                $pic->spk_date = now();
                $pic->save(); // Save to lock the sequence number
            });
        }

        // Prepare data for PDF
        $data = [
            'pic' => $pic,
            'project' => $project,
            'client' => $client,
            'pic_name' => $pic->name,
            'pic_position' => $pic->position,
            'spk_number' => $pic->spk_number,
            'spk_date' => $pic->spk_date ?? now(),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('pdf.spk', $data);
        $pdf->setPaper('a4', 'portrait');

        // Save PDF to public disk (accessible via URL)
        $filename = 'spk_' . $pic->spk_sequence . '_' . time() . '.pdf';
        $path = 'projects/spk/' . $project->id . '/' . $filename;
        
        // Use public disk for direct access
        Storage::disk('public')->put($path, $pdf->output());

        // Update PIC record
        $pic->spk_file_path = $path;
        $pic->spk_generated = true;
        $pic->save();

        return $path;
    }

    /**
     * Generate SPK for all PICs in a project
     */
    public function generateSpkForProject(Project $project): array
    {
        $pics = $project->pics()->with(['position'])->get();
        $generatedFiles = [];

        foreach ($pics as $pic) {
            // Skip if already generated
            if ($pic->spk_generated && $pic->spk_file_path) {
                $generatedFiles[] = [
                    'success' => true,
                    'pic_id' => $pic->id,
                    'pic_name' => $pic->name,
                    'path' => $pic->spk_file_path,
                    'skipped' => true,
                    'message' => 'SPK sudah ada',
                ];
                continue;
            }

            try {
                $path = $this->generateSpk($pic);
                $generatedFiles[] = [
                    'success' => true,
                    'pic_id' => $pic->id,
                    'pic_name' => $pic->name,
                    'path' => $path,
                    'skipped' => false,
                ];
            } catch (\Exception $e) {
                $generatedFiles[] = [
                    'success' => false,
                    'pic_id' => $pic->id,
                    'pic_name' => $pic->name,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $generatedFiles;
    }

    /**
     * Regenerate SPK (delete old and create new)
     */
    public function regenerateSpk(ProjectPic $pic): string
    {
        // Delete old file if exists
        if ($pic->spk_file_path && Storage::disk('public')->exists($pic->spk_file_path)) {
            Storage::disk('public')->delete($pic->spk_file_path);
        }

        // Keep the same sequence number, just update the date
        $oldSequence = $pic->spk_sequence;

        // Reset SPK data but keep sequence
        $pic->spk_file_path = null;
        $pic->spk_generated = false;
        
        // Regenerate with same sequence number
        $pic->spk_number = $pic->generateSpkNumber($oldSequence);
        $pic->spk_date = now();
        $pic->save();

        // Generate new PDF
        return $this->generateSpk($pic);
    }
}