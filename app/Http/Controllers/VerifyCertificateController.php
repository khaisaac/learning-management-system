<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class VerifyCertificateController extends Controller
{
    /**
     * Verify certificate by number.
     */
    public function verify(Request $request)
    {
        $certificateNumber = $request->get('number');
        $certificate = null;

        if ($certificateNumber) {
            $certificate = Certificate::with(['user', 'course'])
                ->where('certificate_number', $certificateNumber)
                ->first();
        }

        return view('verify', compact('certificateNumber', 'certificate'));
    }
}
