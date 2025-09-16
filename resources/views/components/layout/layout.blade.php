<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen justify-between">

<x-layout._header/>
<main class="flex-1 bg-gray-100">
    {{$slot}}
</main>

<footer class="bg-blue-300 h-16 w-full">

</footer>
</body>
</html>
