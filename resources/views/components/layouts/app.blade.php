@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="flex min-h-screen flex-col bg-page text-ink">
    <x-navbar />

    <main class="mx-auto w-full max-w-[1100px] flex-1 px-4 pt-6 pb-10">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>