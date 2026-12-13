@extends('layouts.staff-auth', ['title' => 'Choose a new password'])

@section('content')
    @include('staff.reset-form', ['state' => $state])
    <p class="mt-5 border-t border-line pt-4 text-sm text-muted"><a href="/staff/forgot" class="font-semibold underline underline-offset-4">Ask for a new link</a></p>
@endsection
