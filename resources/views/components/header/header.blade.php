<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
{{--    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>--}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')

    <title>Home</title>
</head>
<body>
<div id="titleBar">
    <h1>Eidolon Compendium</h1>
</div>
<nav class="headerNavigation">
    <x-nav-link class="navButton" href="/">Home</x-nav-link>

    <x-header.playbook-nav></x-header.playbook-nav>

    <x-header.move-nav></x-header.move-nav>

    @guest
        <x-nav-link class="navButton" href="/register">Register</x-nav-link>
    @endguest
    @auth
        <x-nav-link class="navButton" href="/characters/own">View Characters</x-nav-link>

        <x-nav-link class="navButton" href="/characters/new">Create a new character</x-nav-link>

        <form method="post" action="/logout">
            <button class="navButton logoutButton">Log Out.</button>
        </form>
    @endauth

    @can('admin')
{{--        some kind of admin-only content. authorization checks are defined in appServiceProvider--}}
    @endcan

</nav>

{{$slot}}
</body>
</html>
