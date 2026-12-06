<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails {
        sendResetLinkEmail as sendResetLinkEmailFromTrait;
    }

    /**
     * Send the reset link to the email typed in the form.
     * If the mail server can't be reached or the .env mail settings are wrong,
     * show a message under the email box instead of crashing with an error page.
     * The real error is still written to storage/logs/laravel.log.
     */
    public function sendResetLinkEmail(Request $request)
    {
        try {
            return $this->sendResetLinkEmailFromTrait($request);
        } catch (\Swift_TransportException $e) {
            report($e);

            $message = "We couldn't send the email right now. Please try again in a few minutes.";

            // On your own computer (APP_DEBUG=true) also show why it failed, so you can fix .env.
            // On the live site APP_DEBUG is false, so visitors never see this part.
            if (config('app.debug')) {
                $message .= ' Reason: ' . $e->getMessage();
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }
    }

    /**
     * Check the email box before sending.
     * The form has "novalidate", so these messages show in red under the box
     * instead of the browser's small pop-up.
     */
    protected function validateEmail(Request $request)
    {
        $request->validate(
            ['email' => 'required|email'],
            [
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address, like name@example.com.',
            ]
        );
    }
}