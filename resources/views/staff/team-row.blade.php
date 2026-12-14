{{-- Per-person controls on the Team page: email for "Forgot password" (super admins), new temporary password, make inactive / active again. --}}
@php
    $fid = "staffrow{$member->id}";
    $isSelf = $member->id === auth()->id();
    $min = \App\Support\StaffAccounts::MIN_PASSWORD_LENGTH;
    $state = $state ?? \App\Support\FormState::idle();
    $idle = \App\Support\FormState::idle();
    // One state comes back from whichever form was used: show it beside that form only.
    $part = match (true) {
        $state->status === 'idle' => null,
        isset($state->errors['email']) || str_starts_with($state->message, 'Email saved') || str_starts_with($state->message, 'Only super admins') => 'email',
        isset($state->errors['password']) || str_contains($state->message, 'temporary password') => 'reset',
        default => 'toggle',
    };
    $emailState = $part === 'email' ? $state : $idle;
    $resetState = $part === 'reset' ? $state : $idle;
    $toggleState = $part === 'toggle' ? $state : $idle;
    $realEmail = \App\Support\StaffAccounts::hasRealEmail((string) $member->email) ? $member->email : '';
@endphp
<div id="{{ $fid }}-form" data-enhance-root class="mt-3 grid gap-4">
    <x-form-status :state="$toggleState" :ids="[]" />

    @if ($member->role === 'admin')
        <form method="post" action="/staff/team/{{ $member->id }}/email" data-enhance novalidate class="grid gap-3">
            @csrf
            <x-form-status :state="$emailState" :ids="['email' => $fid.'-email']" />
            <x-text-field :id="$fid.'-email'" name="email" type="email" label="Email for password reset" hint="Where the “Forgot password” link goes. They can also sign in with it." autocomplete="off" :value="$emailState->value('email', $realEmail)" :error="$emailState->error('email')" />
            <div>
                <x-submit-button>Save email</x-submit-button>
            </div>
        </form>
    @else
        <x-form-status :state="$emailState" :ids="[]" />
    @endif

    <form method="post" action="/staff/team/{{ $member->id }}/password" data-enhance novalidate class="grid gap-3 @if ($member->role === 'admin') border-t border-line pt-4 @endif">
        @csrf
        <x-form-status :state="$resetState" :ids="['password' => $fid.'-password']" />
        <x-text-field :id="$fid.'-password'" name="password" label="Temporary password" :hint="'At least '.$min.' characters. They are signed out and must choose their own next time.'" autocomplete="off" :error="$resetState->error('password')" />
        <div>
            <x-submit-button>Set password</x-submit-button>
        </div>
    </form>

    @unless ($isSelf)
        <form method="post" action="/staff/team/{{ $member->id }}/active" data-enhance @if ($member->active) data-confirm="Make {{ $member->name }} inactive? They are signed out straight away and cannot sign in until you make them active again. Their shipments and history are kept." @endif class="border-t border-line pt-4">
            @csrf
            <input type="hidden" name="active" value="{{ $member->active ? 'false' : 'true' }}">
            @if ($member->active)
                <p class="mb-3 text-sm text-muted">For someone who has left: they can no longer sign in, but everything they did stays on record.</p>
            @endif
            <x-button type="submit" variant="outline">{{ $member->active ? 'Make '.$member->name.' inactive' : 'Make '.$member->name.' active again' }}</x-button>
        </form>
    @endunless
</div>
