<!DOCTYPE html>
<html lang="ru" data-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite([
        'resources/sass/app.sass',
        'resources/css/main.css',
        'resources/js/app.js'
    ])

    <x-inertia::head>
        <title>{{ config('app.name') }}</title>
    </x-inertia::head>

    @routes
</head>

<body class="text-(--text-color) bg-(--background-color)">

    <x-inertia::app />

</body>

</html>
