<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CertificatePolicy
{
    public function download(User $user, Certificate $certificate): Response
    {
        if ((int) $certificate->attempt->user_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        if ($certificate->isRevoked()) {
            return Response::deny('Sertifikat ini telah dicabut.');
        }

        return Response::allow();
    }
}
