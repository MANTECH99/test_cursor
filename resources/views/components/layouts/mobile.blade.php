@props(['title' => null])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="mobile-body">
    <div class="mobile-app">
        @if ($title)
            <header class="mobile-header">
                <div class="mobile-header-title">{{ $title }}</div>
            </header>
        @endif

        <main class="mobile-content">
            @if (session('status'))
                <div class="mobile-alert">{{ session('status') }}</div>
            @endif
            {{ $slot }}
        </main>

        <x-bottom-nav />
    </div>
</body>
</html>

