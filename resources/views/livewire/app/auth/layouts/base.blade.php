<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/layout/favicon.png') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('assets/plugin/daisyui/daisyui@5.css') }}" />
    <script src="{{ asset('assets/plugin/tailwind/tailwind@4.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/style/auth/auth.css') }}" />
</head>

<body>
    {{ $slot }}
    <button type="button" class="fixed bottom-4 lg:bottom-6 right-4 z-10 lg:right-6 flex items-center justify-center size-10 md:size-12 lg:size-14 rounded-full bg-[#FFF] shadow-[0 3px 5px 0 rgba(30, 41, 59, 0.03)] hover:opacity-90">
        <img src="{{ asset('assets/icons/auth/help_outline.svg') }}" loading="lazy" alt="help icon" class="max-w-5 max-h-5 md:max-w-6 md:max-h-6" />
    </button>
    @vite('resources/js/app.js')
    <script src="{{ asset('assets/plugin/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src=".{{ asset('assets/plugin/lucide/lucide.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/auth/auth.js') }}"></script>
</body>

</html>
