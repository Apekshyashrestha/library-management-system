@include('layouts.header')

<main class="flex-1">
    @yield('content')
</main>

@stack('scripts')

@include('layouts.footer')

