<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Mailer;
use App\Support\FormState;
use App\Support\StaffAccounts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * A super admin who forgot their password gets a one-hour, single-use link at their own email. Other staff have no
 * link: a super admin gives them a temporary password under Staff → Team.
 */
class PasswordResetController extends Controller
{
    private const SENT = 'If that account can be reset by email, we have sent a link to its address. It works for one hour.';

    private const BAD_LINK = 'This link is no longer valid. Ask for a new one.';

    public function request()
    {
        return view('staff.forgot', ['state' => form_state('forgot')]);
    }

    /** The same answer whoever is asked about, so it can't be used to find accounts. */
    public function send(Request $request)
    {
        $login = mb_strtolower(trim((string) $request->input('username', '')));
        if ($login === '') {
            return $this->formResponse($request, 'forgot', 'staff.forgot-form', new FormState('error', 'Please check the highlighted fields.', ['username' => 'Enter your username or email.']));
        }
        $key = 'staff-forgot:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return $this->formResponse($request, 'forgot', 'staff.forgot-form', FormState::failed('Too many tries. Please wait a few minutes and try again.', ['username' => $login]));
        }
        RateLimiter::hit($key, 600);

        // Sent after the page is returned, so a real account takes no longer to answer than a made-up one.
        dispatch(function () use ($login) {
            $user = User::where(str_contains($login, '@') ? 'email' : 'username', $login)->where('active', true)->where('role', 'admin')->first();
            if (! $user || ! StaffAccounts::hasRealEmail($user->email)) {
                return;
            }
            Password::sendResetLink(['email' => $user->email], function (User $user, string $token) {
                // Built from the configured address, never from the request's Host header.
                $link = site('url')."/staff/reset/{$token}?email=".urlencode($user->email);
                app(Mailer::class)->deliver($user->email, 'Reset your '.site('shortName').' password', "Hello {$user->name},\n\nOpen this link to choose a new password for the website admin and staff area:\n\n{$link}\n\nThe link works once, for one hour. If you did not ask for it, ignore this email; your password has not changed.\n");

                return Password::RESET_LINK_SENT;
            });
        })->afterResponse();

        return $this->formResponse($request, 'forgot', 'staff.forgot-form', FormState::success(self::SENT));
    }

    public function edit(Request $request, string $token)
    {
        $email = $request->query('email');

        return view('staff.reset', ['state' => form_state('reset'), 'token' => $token, 'email' => is_string($email) ? $email : '']);
    }

    public function update(Request $request)
    {
        $input = fn (string $k) => is_string($v = $request->input($k)) ? $v : '';
        [$token, $email, $password] = [$input('token'), mb_strtolower($input('email')), $input('password')];
        $answer = fn (FormState $state) => $this->formResponse($request, 'reset', 'staff.reset-form', $state, ['token' => $token, 'email' => $email]);

        $user = User::where('email', $email)->where('active', true)->where('role', 'admin')->first();
        if (! $user || ! Password::tokenExists($user, $token)) {
            return $answer(FormState::failed(self::BAD_LINK));
        }
        $errors = [];
        StaffAccounts::checkNewPassword($password, $errors, 'password', $user->username);
        if (! $errors && $password !== $input('confirm')) {
            $errors['confirm'] = "The two passwords don't match.";
        }
        if ($errors) {
            return $answer(new FormState('error', 'There is 1 problem.', $errors));
        }
        $user->forceFill(['password' => $password, 'must_change_password' => false, 'remember_token' => Str::random(60)])->save();
        Password::deleteToken($user);
        DB::table('sessions')->where('user_id', $user->id)->delete(); // anyone already signed in as this account is signed out

        session()->flash('forms.login', FormState::success('Your password is changed. Sign in with the new one.')->toArray());

        return $this->formRedirect($request, '/staff/login');
    }
}
