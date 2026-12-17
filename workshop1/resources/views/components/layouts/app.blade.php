@props(['title' => 'Home'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }} | Training Institute</title>
</head>

<body class="min-h-screen w-full flex flex-col bg-gray-50">
    <x-navbar />

    <main class="w-full flex-1 mx-auto max-w-7xl px-4 py-6">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>