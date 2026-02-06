<?php

namespace App\Modules\Internship\Services;

use setasign\Fpdi\Fpdi;
use App\Modules\Internship\Models\InternCertificate;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class CertificatePdfService
{
    protected $pdf;
    protected $templatePath;
    
    // Configuration for text positioning based on template layout
    protected $config = [
        'cert_number_top' => [
            'y' => 95,          // Below "This Certificate is Proudly Presented To"
            'font_size' => 15,
        ],
        'name' => [
            'y' => 108,          // Above the line (closer to line)
            'font_size' => 26,
            'font_style' => 'B',
        ],
        'description' => [
            'y' => 128,          // Below the line
            'font_size' => 11,
            'line_height' => 6,
        ],
        'issue_date' => [
            'x' => 200,          // Top right white area
            'y' => 22,
            'font_size' => 9,
        ],
        'qr_code' => [
            'x' => 135,         // Right side position
            'y' => 150,         // Below the description
            'size' => 25,       // QR code size in mm
        ],
    ];

    public function __construct()
    {
        $this->templatePath = public_path('pdf/Sertifikat.pdf');
    }

    /**
     * Generate certificate PDF using template
     */
    public function generate(InternCertificate $certificate): string
    {
        // Create new FPDI instance
        $this->pdf = new Fpdi('L', 'mm', 'A4'); // Landscape, millimeters, A4
        
        // Remove default header/footer
        $this->pdf->SetAutoPageBreak(false);
        $this->pdf->SetMargins(0, 0, 0);
        
        // Add the template page
        $this->pdf->AddPage('L'); // Landscape
        
        // Import the template
        $this->pdf->setSourceFile($this->templatePath);
        $templateId = $this->pdf->importPage(1);
        
        // Use the template as background (fit to A4 landscape)
        $this->pdf->useTemplate($templateId, 0, 0, 297, 210);
        
        // Add certificate content
        $this->addCertificateContent($certificate);
        
        // Add QR code
        $this->addQrCode($certificate);
        
        return $this->pdf->Output('S'); // Return as string
    }

    /**
     * Add certificate content on top of template
     */
    protected function addCertificateContent(InternCertificate $certificate): void
    {
        $pageWidth = 297; // A4 Landscape width in mm
        
        // ===== ISSUE DATE (Top Right) =====
        $this->pdf->SetFont('Times', '', $this->config['issue_date']['font_size']);
        $this->pdf->SetTextColor(80, 80, 80);
        
        $issueDate = "Date: " . $certificate->issue_date->format('F d, Y');
        $this->pdf->SetXY($this->config['issue_date']['x'], $this->config['issue_date']['y']);
        $this->pdf->Cell(50, 5, $issueDate, 0, 0, 'L');
        
        // ===== CERTIFICATE NUMBER (Below "This Certificate is Proudly Presented To") =====
        $this->pdf->SetFont('Times', '', $this->config['cert_number_top']['font_size']);
        $this->pdf->SetTextColor(100, 100, 100);
        
        $certNumber = "No: " . $certificate->certificate_number;
        $certNumWidth = $this->pdf->GetStringWidth($certNumber);
        $certNumX = ($pageWidth - $certNumWidth) / 2;
        $this->pdf->SetXY($certNumX, $this->config['cert_number_top']['y']);
        $this->pdf->Cell($certNumWidth, 5, $certNumber, 0, 0, 'C');
        
        // ===== INTERN NAME (Above the line) =====
        $this->pdf->SetFont('Times', $this->config['name']['font_style'], $this->config['name']['font_size']);
        $this->pdf->SetTextColor(30, 60, 90); // Dark blue to match template
        
        $internName = strtoupper($certificate->intern->name ?? 'PARTICIPANT NAME');
        $nameWidth = $this->pdf->GetStringWidth($internName);
        $nameX = ($pageWidth - $nameWidth) / 2;
        
        $this->pdf->SetXY($nameX, $this->config['name']['y']);
        $this->pdf->Cell($nameWidth, 10, $internName, 0, 0, 'C');
        
        // ===== DESCRIPTION TEXT (Below the line) =====
        $this->pdf->SetFont('Times', 'I', $this->config['description']['font_size']);
        $this->pdf->SetTextColor(70, 70, 70);
        
        // Get data
        $position = $certificate->placement->position->title ?? 'Intern';
        $department = $certificate->placement->department->name ?? null;
        $startDate = $certificate->placement->start_date->format('F d, Y');
        $endDate = $certificate->placement->end_date->format('F d, Y');
        
        // Build description lines
        $lines = [];
        
        // Line 1: Position and department
        $line1 = "Has successfully completed the Internship Program as {$position}";
        if ($department) {
            $line1 .= " in {$department} Department";
        }
        $lines[] = $line1;
        
        // Line 2: Period
        $lines[] = "from {$startDate} to {$endDate}";
        
        // Line 3: Company name
        $lines[] = "at " . config('app.name', 'Digiyok');
        
        // Print description lines centered
        $currentY = $this->config['description']['y'];
        foreach ($lines as $line) {
            $lineWidth = $this->pdf->GetStringWidth($line);
            $lineX = ($pageWidth - $lineWidth) / 2;
            $this->pdf->SetXY($lineX, $currentY);
            $this->pdf->Cell($lineWidth, $this->config['description']['line_height'], $line, 0, 0, 'C');
            $currentY += $this->config['description']['line_height'];
        }
    }

    /**
     * Add QR code to the certificate
     */
    protected function addQrCode(InternCertificate $certificate): void
    {
        try {
            // Generate verification URL
            $verificationUrl = route('certificate.verify', $certificate->certificate_number);
            
            // Create QR code using chillerlan/php-qrcode
            $options = new QROptions([
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel' => QRCode::ECC_M,
                'scale' => 10,
                'imageBase64' => false,
            ]);
            
            $qrcode = new QRCode($options);
            $qrData = $qrcode->render($verificationUrl);
            
            // Save QR code temporarily
            $tempFile = tempnam(sys_get_temp_dir(), 'qr_') . '.png';
            file_put_contents($tempFile, $qrData);
            
            // Add QR code to PDF
            $this->pdf->Image(
                $tempFile,
                $this->config['qr_code']['x'],
                $this->config['qr_code']['y'],
                $this->config['qr_code']['size'],
                $this->config['qr_code']['size']
            );
            
            // Add "Scan to Verify" text below QR
            $this->pdf->SetFont('Helvetica', '', 7);
            $this->pdf->SetTextColor(100, 100, 100);
            $this->pdf->SetXY($this->config['qr_code']['x'] - 2, $this->config['qr_code']['y'] + $this->config['qr_code']['size'] + 1);
            $this->pdf->Cell($this->config['qr_code']['size'] + 4, 4, 'Scan to Verify', 0, 0, 'C');
            
            // Clean up temp file
            @unlink($tempFile);
        } catch (\Exception $e) {
            // Log error but don't break the PDF generation
            \Log::error('QR Code generation failed: ' . $e->getMessage());
        }
    }

    /**
     * Get PDF content as string for download/preview
     */
    public function getContent(InternCertificate $certificate): string
    {
        return $this->generate($certificate);
    }
    
    /**
     * Set custom configuration for text positioning
     */
    public function setConfig(array $config): self
    {
        $this->config = array_merge($this->config, $config);
        return $this;
    }
}
