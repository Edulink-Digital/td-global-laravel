@props(['tone' => 'light'])
{{-- Cloudflare Turnstile widget. Draws nothing when no site key is set (the check is then off on the server too). --}}
@if (config('td.turnstile.site_key'))
    <div data-turnstile data-sitekey="{{ config('td.turnstile.site_key') }}" data-theme="{{ $tone === 'dark' ? 'dark' : 'light' }}" class="min-h-[65px]"></div>
@endif
