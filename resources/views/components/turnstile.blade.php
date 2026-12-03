@props(['tone' => 'light'])
{{-- Cloudflare Turnstile widget. Drawn only when both keys are set, exactly when the server checks the token. --}}
@if (\App\Support\Turnstile::enabled())
    <div data-turnstile data-sitekey="{{ config('td.turnstile.site_key') }}" data-theme="{{ $tone === 'dark' ? 'dark' : 'light' }}" class="min-h-[65px]"></div>
@endif
