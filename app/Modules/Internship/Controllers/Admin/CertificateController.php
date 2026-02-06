<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternCertificate;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Services\CertificatePdfService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    protected $pdfService;

    public function __construct(CertificatePdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        $certificates = InternCertificate::with(['placement.position', 'intern'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('modules.internship.admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        // Get completed placements that don't have certificates yet
        $placements = InternshipPlacement::with(['intern', 'position'])
            ->where('status', 'completed')
            ->whereDoesntHave('certificate')
            ->orderBy('end_date', 'desc')
            ->get();

        return view('modules.internship.admin.certificates.create', compact('placements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placement_id' => 'required|exists:intern_placements,id',
            'certificate_type' => 'required|in:completion,recommendation',
            'issue_date' => 'required|date',
            'achievement_notes' => 'nullable|string|max:1000',
        ]);

        // Get placement data
        $placement = InternshipPlacement::with(['intern', 'position', 'department', 'supervisor'])->findOrFail($validated['placement_id']);

        // Create certificate record (no PDF saved, generate on download)
        $certificate = InternCertificate::create([
            'placement_id' => $validated['placement_id'],
            'intern_id' => $placement->intern_id,
            'certificate_type' => $validated['certificate_type'],
            'issue_date' => $validated['issue_date'],
            'issued_by' => auth()->id(),
            'achievement_notes' => $validated['achievement_notes'],
            'is_sent' => false,
        ]);

        // Update placement to mark certificate as issued
        $placement->update([
            'completion_certificate_issued' => true,
            'completion_certificate_number' => $certificate->certificate_number,
        ]);

        return redirect()->route('internship.admin.certificates.index')
            ->with('success', 'Certificate created successfully');
    }

    public function show(InternCertificate $certificate)
    {
        $certificate->load(['placement.position', 'placement.department', 'placement.supervisor', 'intern', 'issuer']);
        return view('modules.internship.admin.certificates.show', compact('certificate'));
    }

    public function send(InternCertificate $certificate)
    {
        // Mark certificate as sent
        $certificate->markAsSent();
        
        return redirect()->back()->with('success', 'Certificate marked as sent successfully');
    }

    /**
     * Download certificate - generate PDF on-the-fly
     */
    public function download(InternCertificate $certificate)
    {
        $certificate->load(['placement.position', 'placement.department', 'placement.supervisor', 'intern', 'issuer']);
        
        // Sanitize filename
        $safeFileName = str_replace(['/', '\\', ' '], '-', $certificate->certificate_number);
        $filename = 'Certificate-' . $safeFileName . '.pdf';
        
        // Generate PDF content on-the-fly
        $pdfContent = $this->pdfService->getContent($certificate);
        
        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Preview certificate in browser - generate PDF on-the-fly
     */
    public function preview(InternCertificate $certificate)
    {
        $certificate->load(['placement.position', 'placement.department', 'placement.supervisor', 'intern', 'issuer']);
        
        // Sanitize filename
        $safeFileName = str_replace(['/', '\\', ' '], '-', $certificate->certificate_number);
        $filename = 'Certificate-' . $safeFileName . '.pdf';
        
        // Generate PDF content on-the-fly
        $pdfContent = $this->pdfService->getContent($certificate);
        
        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
    }
}