<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body style="font-family: Arial; margin: 0; padding: 0;">

    <div style="width: 220px; float: left; background: white; height: 100vh; padding: 15px;">
        @section('sidebar')
            <h3 style="color: #D4AF37">Sidebar</h3>
            <p>Default sidebar content</p>
        @show
    </div>

    <div style="margin-left: 240px; padding: 20px;">
        @yield('content')
    </div>

    @stack('scripts')

</body>
</html>
