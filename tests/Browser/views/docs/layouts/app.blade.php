{{-- The Installation layout from docs/sections/02-installation.md, with jQuery and Select2 served locally. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="/static/select2.css">
    <script src="/static/jquery.js"></script>
    <script src="/static/select2.js"></script>
    @livewireStyles
</head>
<body>
    @yield('content')

    @livewireScripts
    @livewireSelect2Scripts
</body>
</html>
