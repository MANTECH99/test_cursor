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
    <main class="mobile-container">
        <div class="mobile-auth-card">
            {{ $slot }}
        </div>
    </main>
</body>
</html>

