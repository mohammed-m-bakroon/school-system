<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Response;

class CertificateController extends Controller
{
    /**
     * The printable certificate. It is public by its code, so a student can
     * share the link and anyone can check that the certificate is real.
     */
    public function show(string $code): Response
    {
        $certificate = Certificate::query()
            ->where('code', strtoupper($code))
            ->with('course.teachers')
            ->firstOrFail();

        return response()
            ->view('certificate', ['certificate' => $certificate])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
