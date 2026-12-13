<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Support\FormState;
use App\Support\StaffAccounts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/** A signed-in staff member chooses their own password. Used on first sign-in and any time after. */
class PasswordController extends Controller
{
    public function show()
    {
        return view('staff.password', ['state' => form_state('password'), 'user' => auth()->user()]);
    }

    /** A super admin's address for "Forgot password". The current password is asked for, so an unattended screen can't take the account. */
    public function email(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isAdmin(), 403);
        $email = mb_strtolower(trim((string) $request->input('email', '')));
        $errors = [];
        StaffAccounts::checkEmail($email, $errors, $user->id);
        if (! Hash::check((string) $request->input('current', ''), $user->password)) {
            $errors['current'] = 'That is not your current password.';
        }
        $state = $errors
            ? new FormState('error', 'Please check the highlighted fields.', $errors, ['email' => $email])
            : new FormState('success', 'Saved. "Forgot password" will send the link to this address.', [], ['email' => $email]);
        if (! $errors) {
            $user->forceFill(['email' => $email])->save();
        }

        return $this->formResponse($request, 'recovery', 'staff.recovery-form', $state);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $password = (string) $request->input('password', '');
        $confirm = (string) $request->input('confirm', '');
        $errors = [];
        StaffAccounts::checkNewPassword($password, $errors, 'password', $user->username);
        if (! isset($errors['password']) && $password !== $confirm) {
            $errors['confirm'] = "The two passwords don't match.";
        }
        if (! isset($errors['password']) && Hash::check($password, $user->password)) {
            $errors['password'] = "Choose a password you haven't used before.";
        }
        if ($errors) {
            $msg = count($errors) === 1 ? 'There is 1 problem.' : 'There are some problems.';

            return $this->formResponse($request, 'password', 'staff.password-form', new FormState('error', isset($errors['password']) && str_contains($errors['password'], "haven't used") ? "Choose a password you haven't used before." : $msg, $errors));
        }
        $user->forceFill(['password' => $password, 'must_change_password' => false])->save();
        DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();   // other devices stop working: a changed password should end a stolen session

        return $this->formRedirect($request, '/staff');
    }
}
