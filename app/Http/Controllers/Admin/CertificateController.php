<?php

namespace App\Http\Controllers\Admin;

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
    public function index(Request $request)
    {
        $query = Certificate::with(['user', 'course']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('certificate_number', 'like', "%{$search}%")
                  ->orWhere('participant_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by validity
        if ($request->filled('is_valid')) {
            $query->where('is_valid', $request->boolean('is_valid'));
        }

        $certificates = $query->latest()->paginate(15)->withQueryString();

        return view('admin.certificates.index', compact('certificates'));
    }

    /**
     * Display the specified certificate.
     */
    public function show(Certificate $certificate)
    {
        $certificate->load(['user', 'course', 'transaction']);

        return view('admin.certificates.show', compact('certificate'));
    }

    /**
     * Revoke/invalidate a certificate.
     */
    public function revoke(Certificate $certificate)
    {
        $certificate->update(['is_valid' => false]);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Sertifikat berhasil dicabut.');
    }

    /**
     * Restore a certificate.
     */
    public function restore(Certificate $certificate)
    {
        $certificate->update(['is_valid' => true]);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Sertifikat berhasil diaktifkan kembali.');
    }

    /**
     * Regenerate certificate PDF.
     */
    public function regenerate(Certificate $certificate)
    {
        $this->certificateService->regenerate($certificate);

        return redirect()->route('admin.certificates.show', $certificate)
            ->with('success', 'Sertifikat berhasil di-generate ulang.');
    }
}
