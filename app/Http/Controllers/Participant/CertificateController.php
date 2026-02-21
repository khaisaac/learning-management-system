<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    protected CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * Display a listing of certificates.
     */
    public function index()
    {
        $certificates = auth()->user()
            ->certificates()
            ->with('course')
            ->latest()
            ->paginate(10);

        return view('participant.certificates.index', compact('certificates'));
    }

    /**
     * Display the specified certificate.
     */
    public function show(Certificate $certificate)
    {
        // Ensure certificate belongs to user
        if ($certificate->user_id !== auth()->id()) {
            abort(403);
        }

        $certificate->load(['course', 'transaction']);

        return view('participant.certificates.show', compact('certificate'));
    }

    /**
     * Download certificate PDF.
     */
    public function download(Certificate $certificate)
    {
        // Ensure certificate belongs to user
        if ($certificate->user_id !== auth()->id()) {
            abort(403);
        }

        // Generate PDF if not exists
        if (!$certificate->file_path || !\Storage::disk('public')->exists($certificate->file_path)) {
            $this->certificateService->generate($certificate);
            $certificate->refresh();
        }

        return response()->download(
            storage_path('app/public/' . $certificate->file_path),
            'Sertifikat-' . $certificate->certificate_number . '.pdf'
        );
    }
}
