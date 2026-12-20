@php
    // Error pages can render before the localized route group runs, so the
    // locale is resolved from the URL prefix and nothing here touches the database.
    $supportedErrorLocales = array_keys((array) config('app.supported_locales', []));
    $defaultErrorLocale = app(\Mcamara\LaravelLocalization\LaravelLocalization::class)->getDefaultLocale();
    $requestedErrorLocale = (string) request()->segment(1);
    $errorLocale = in_array($requestedErrorLocale, $supportedErrorLocales, true)
        ? $requestedErrorLocale
        : $defaultErrorLocale;

    app()->setLocale($errorLocale);

    $errorHomeUrl = $errorLocale === $defaultErrorLocale ? url('/') : url('/'.$errorLocale);
    $errorLinks = [
        'work' => __('site.nav.work'),
        'writing' => __('site.nav.writing'),
        'contact' => __('site.nav.contact'),
    ];
@endphp
<!doctype html>
<html lang="{{ $errorLocale }}" dir="{{ is_rtl($errorLocale) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#eceae6">
    <meta name="robots" content="noindex, noarchive">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <title>{{ __('site.errors.'.$code.'.title') }} · {{ __('site.brand.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-body antialiased">
    <main id="main" class="error-page">
        <div class="site-container error-page__inner">
            <a class="brand-mark error-page__brand" href="{{ $errorHomeUrl }}" aria-label="{{ __('site.brand.home_aria') }}">
                <span class="brand-mark__logo" aria-hidden="true">
                    <img
                        class="brand-mark__logo-image brand-mark__logo-image--on-light"
                        src="{{ asset('images/brand/ibrahim-wordmark-horizontal-on-light.svg') }}"
                        width="474"
                        height="152"
                        alt=""
                        decoding="async"
                    >
                </span>
            </a>

            <p class="signal-label">{{ $code }}</p>
            <h1 class="display-section mt-5 max-w-[18ch]">{{ __('site.errors.'.$code.'.title') }}</h1>
            <p class="copy-lead mt-6 max-w-[52ch]">{{ __('site.errors.'.$code.'.message') }}</p>

            <div class="error-page__actions">
                <a href="{{ $errorHomeUrl }}" class="button-primary">{{ __('site.errors.home') }}</a>
            </div>

            @if ($showLinks ?? false)
                <nav class="error-page__links" aria-label="{{ __('site.nav.main') }}">
                    @foreach ($errorLinks as $path => $label)
                        <a href="{{ rtrim($errorHomeUrl, '/').'/'.$path }}">{{ $label }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </main>
</body>
</html>
