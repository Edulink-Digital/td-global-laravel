@php
    $state = $state ?? form_state('forgot');
    $ids = ['username' => 'forgot-username'];
@endphp
<form id="forgot-form" method="post" action="/staff/forgot" data-enhance novalidate class="grid gap-5">
    @csrf
    <x-form-status :state="$state" :ids="$ids" />
    <x-text-field :id="$ids['username']" name="username" label="Username or email" autocomplete="username" :value="$state->value('username')" :error="$state->error('username')" />
    <div>
        <x-submit-button>Send the link</x-submit-button>
    </div>
</form>
