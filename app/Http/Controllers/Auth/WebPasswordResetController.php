<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Api\V1\PasswordResetController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ForgotPasswordRequest;
use App\Http\Requests\WebResetPasswordRequest;
use App\Http\Requests\WebVerifyResetCodeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WebPasswordResetController extends Controller
{
    public function __construct(private PasswordResetController $passwordReset) {}

    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function send(ForgotPasswordRequest $request): RedirectResponse
    {
        $response = $this->passwordReset->forgotPassword($request);
        $request->session()->put('password_recovery', ['email' => $request->validated('email')]);

        return redirect()->route('password.code')->with('status', $response->getData(true)['message']);
    }

    public function codeForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('password_recovery.email');

        return $email ? view('auth.verify-code', ['email' => $email]) : redirect()->route('password.request');
    }

    public function verify(WebVerifyResetCodeRequest $request): RedirectResponse
    {
        $response = $this->passwordReset->verifyCode($request);
        $request->session()->put('password_recovery.token', $response->getData(true)['data']['reset_token']);

        return redirect()->route('password.reset.form');
    }

    public function resetForm(Request $request): View|RedirectResponse
    {
        return $request->session()->has('password_recovery.token')
            ? view('auth.reset-password')
            : redirect()->route('password.code');
    }

    public function reset(WebResetPasswordRequest $request): RedirectResponse
    {
        try {
            $response = $this->passwordReset->resetPassword($request);
        } catch (ValidationException $exception) {
            if (! isset($exception->errors()['reset_token'])) {
                throw $exception;
            }

            $request->session()->forget('password_recovery');

            return redirect()->route('password.request')->withErrors(['email' => $exception->errors()['reset_token'][0]]);
        }

        $request->session()->forget('password_recovery');

        return redirect()->route('login')->with('status', $response->getData(true)['message']);
    }
}
