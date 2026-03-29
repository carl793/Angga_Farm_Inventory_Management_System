<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farm Inventory Management System</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="container">
        @yield('content')
    </div>

</body>
</html>