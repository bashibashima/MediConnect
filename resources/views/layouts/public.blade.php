<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediConnect</title>
    <!-- below code is to add font awesome icons to the project -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">




    @include('components.topbar')
    @include('components.navbar')
    @include('sections.hero')
    <main>
        @yield('content')
    </main>
    @include('components.footer')

    <!-- Main Content -->
    



</body>
</html>