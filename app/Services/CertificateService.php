<?php

namespace App\Services;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    /**
     * Generate certificate PDF.
     */
    public function generate(Certificate $certificate): void
    {
        $pdf = PDF::loadView('certificates.template', [
            'certificate' => $certificate,
        ]);

        $pdf->setPaper('a4', 'landscape');

        $fileName = 'certificates/' . $certificate->certificate_number . '.pdf';
        
        Storage::disk('public')->put($fileName, $pdf->output());

        $certificate->update([
            'file_path' => $fileName,
            'verification_url' => route('verify', ['number' => $certificate->certificate_number]),
        ]);
    }

    /**
     * Regenerate certificate PDF.
     */
    public function regenerate(Certificate $certificate): void
    {
        // Delete old file if exists
        if ($certificate->file_path && Storage::disk('public')->exists($certificate->file_path)) {
            Storage::disk('public')->delete($certificate->file_path);
        }

        $this->generate($certificate);
    }
}
