<?php

namespace App\Http\Requests;

use App\Http\Requests\Api\V1\VerifyResetCodeRequest;

class WebVerifyResetCodeRequest extends VerifyResetCodeRequest
{
    protected function prepareForValidation(): void
    {
        $digits = $this->input('digits');
        $validDigits = is_array($digits) && array_is_list($digits) && count($digits) === 6
            && collect($digits)->every(fn (mixed $digit): bool => is_string($digit) && preg_match('/^[0-9]$/D', $digit) === 1);

        $this->merge([
            'email' => $this->session()->get('password_recovery.email'),
            'code' => $validDigits ? implode('', $digits) : null,
        ]);
        parent::prepareForValidation();
    }
}
