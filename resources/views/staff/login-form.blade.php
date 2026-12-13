@php
    $state = $state ?? form_state('login');
    $ids = ['username' => 'login-username', 'password' => 'login-password'];
@endphp
<form id="login-form" method="post" action="/staff/login" data-enhance novalidate class="grid gap-5">
    @csrf
    <x-form-status :state="$state" :ids="$ids" />
    <x-text-field :id="$ids['username']" name="username" label="Username" autocomplete="username" :value="$state->value('username')" :error="$state->error('username')" />
    <x-text-field :id="$ids['password']" name="password" type="password" label="Password" autocomplete="current-password" :error="$state->error('password')" />
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-submit-button>Sign in</x-submit-button>
        <a href="/staff/forgot" class="inline-flex min-h-11 items-center text-sm font-semibold underline underline-offset-4">Forgot password?</a>
    </div>
</form>
