<?php

namespace App\Modules\Internship\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternCertificate;
use App\Modules\Internship\Models\InternAttendance;
use App\Modules\Internship\Models\InternEvaluation;
use App\Modules\Internship\Models\InternTask;

class CertificateVerificationController extends Controller
{
    /**
     * Show certificate verification page (public)
     */
    public function verify($certificateNumber)
    {
        $certificate = InternCertificate::with([
            'placement.position',
            'placement.department',
            'placement.supervisor',
            'intern',
            'issuer'
        ])->where('certificate_number', $certificateNumber)->first();

        if (!$certificate) {
            return view('modules.internship.certificates.verify-not-found', [
                'certificateNumber' => $certificateNumber
            ]);
        }

        // Get attendance statistics
        $attendances = InternAttendance::where('placement_id', $certificate->placement_id)->get();
        $totalWorkDays = $attendances->count();
        $totalWorkHours = $attendances->sum('work_hours');
        $presentDays = $attendances->whereIn('status', ['present', 'late'])->count();
        $attendanceRate = $totalWorkDays > 0 ? round(($presentDays / $totalWorkDays) * 100, 1) : 0;

        // Get evaluation statistics
        $evaluations = InternEvaluation::where('placement_id', $certificate->placement_id)
            ->orderBy('created_at', 'desc')
            ->get();
        $latestEvaluation = $evaluations->first();
        $averageScore = $evaluations->avg('total_score');

        // Get task statistics
        $tasks = InternTask::where('placement_id', $certificate->placement_id)->get();
        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('status', 'completed')->count();
        $taskCompletionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;
        $averageTaskScore = $tasks->where('score', '>', 0)->avg('score');

        return view('modules.internship.certificates.verify', compact(
            'certificate',
            'totalWorkDays',
            'totalWorkHours',
            'presentDays',
            'attendanceRate',
            'evaluations',
            'latestEvaluation',
            'averageScore',
            'totalTasks',
            'completedTasks',
            'taskCompletionRate',
            'averageTaskScore'
        ));
    }
}
