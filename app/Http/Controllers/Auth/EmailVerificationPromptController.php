<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        $user = Auth::user();
        switch ($user->role) {
            case 'admin':
                $url = route('admin.dashboard', absolute: false);
                break;
            case 'vendor':
                $url = route('vendor.dashboard', absolute: false);
                break;
            case 'customer':
            default:
                $url = route('dashboard', absolute: false);
                break;
        }

        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended($url)
                    : view('auth.verify-email');
    }
}
