<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Library Dashboard')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div id="sidebar"
        class="fixed inset-y-0 left-0 w-64 bg-white border-r shadow-sm
               transform -translate-x-full lg:translate-x-0
               transition-transform duration-300 ease-in-out z-30">

        @include('Frontend.layouts.sidebar')

    </div>


    <!-- Main Area -->
    <div class="flex-1 flex flex-col lg:ml-64">

        <!-- Header -->
        @include('Frontend.layouts.header')


        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-5 md:p-6 lg:p-8 overflow-y-auto">

            @yield('content')

        </main>


        <!-- Footer -->
        @include('Frontend.layouts.footer')

    </div>


</div>


<!-- Overlay (Mobile) -->
<div id="overlay"
     class="fixed inset-0 bg-black bg-opacity-40 hidden lg:hidden z-20"
     onclick="toggleSidebar()">
</div>


<script>
function toggleSidebar() {

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');

}
</script>

</body>
</html>