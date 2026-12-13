@extends('layouts.staff-auth', ['title' => 'Forgot password', 'lead' => 'For website admins. Enter your username or email and we will send a link to your email address.'])

@section('content')
    @include('staff.forgot-form', ['state' => $state])
    <p class="mt-5 border-t border-line pt-4 text-sm text-muted">Not an admin? Ask your admin for a new temporary password. <a href="/staff/login" class="font-semibold underline underline-offset-4">Back to sign in</a></p>
@endsection
