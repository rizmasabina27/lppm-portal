@props([
    'title' => 'Portal LPPM',
    'description' => 'Portal resmi Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM).',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-sans antialiased overflow-x-hidden">
    <div class="min-h-screen flex flex-col w-full overflow-x-hidden">
        <x-public.navbar />

        <main class="flex-1 w-full">
            {{ $slot }}
        </main>

        <x-public.footer />
    </div>
</body>
</html>
