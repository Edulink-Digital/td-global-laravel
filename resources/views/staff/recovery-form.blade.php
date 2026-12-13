@php
    $state = $state ?? form_state('recovery');
    $ids = ['email' => 'recovery-email', 'current' => 'recovery-current'];
    $saved = \App\Support\StaffAccounts::hasRealEmail(auth()->user()->email) ? auth()->user()->email : '';
@endphp
<form id="recovery-form" method="post" action="/staff/recovery-email" data-enhance novalidate class="grid gap-5">
    @csrf
    <x-form-status :state="$state" :ids="$ids" />
    <x-text-field :id="$ids['email']" name="email" type="email" label="Email for password reset" hint="Where the link goes if you forget your password." autocomplete="email" :value="$state->value('email', $saved)" :error="$state->error('email')" />
    <x-text-field :id="$ids['current']" name="current" type="password" label="Current password" autocomplete="current-password" :error="$state->error('current')" />
    <div>
        <x-submit-button>Save email</x-submit-button>
    </div>
</form>
