<?php

namespace App\Http\Requests;

use App\Http\Requests\Api\V1\ResetPasswordRequest;

class WebResetPasswordRequest extends ResetPasswordRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->session()->get('password_recovery.email'),
            'reset_token' => $this->session()->get('password_recovery.token'),
        ]);
        parent::prepareForValidation();
    }
}
