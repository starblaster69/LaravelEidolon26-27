<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
{{--    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>--}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')

    <title>Home</title>
</head>
<body>
<div id="titleBar">
    <h1>Eidolon Compendium</h1>
</div>
<nav>
    <x-nav-link class="navButton" href="/">Home</x-nav-link>

    <x-header.playbook-nav></x-header.playbook-nav>

    <x-header.move-nav></x-header.move-nav>
</nav>

{{$slot}}
</body>
</html>
