<?php

namespace App\Modules\Internship\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternCertificate;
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
        $placement = InternshipPlacement::with(['position', 'department'])
            ->where('intern_id', auth()->id())
            ->latest()
            ->first();

        $certificates = InternCertificate::with(['placement.position', 'placement.department', 'issuer'])
            ->where('intern_id', auth()->id())
            ->where('is_sent', true)
            ->orderBy('issue_date', 'desc')
            ->get();

        return view('modules.internship.intern.certificates.index', compact('certificates', 'placement'));
    }

    public function show(InternCertificate $certificate)
    {
        if ($certificate->intern_id !== auth()->id()) {
            abort(403, 'You are not authorized to view this certificate.');
        }

        $certificate->load([
            'placement.position',
            'placement.department',
            'placement.supervisor',
            'intern',
            'issuer'
        ]);

        return view('modules.internship.intern.certificates.show', compact('certificate'));
    }

    /**
     * Download certificate - generate PDF on-the-fly
     */
    public function download(InternCertificate $certificate)
    {
        if ($certificate->intern_id !== auth()->id()) {
            abort(403, 'You are not authorized to download this certificate.');
        }

        $certificate->load([
            'placement.position',
            'placement.department',
            'placement.supervisor',
            'intern',
            'issuer'
        ]);

        // Sanitize filename
        $safeFileName = str_replace(['/', '\\', ' '], '-', $certificate->certificate_number);
        $filename = 'Certificate-' . $safeFileName . '.pdf';

        // Generate PDF content on-the-fly
        $pdfContent = $this->pdfService->getContent($certificate);

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
