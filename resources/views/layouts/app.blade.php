<!DOCTYPE html>

<html class="light" lang="en">

@include('components.header-file')

<body class="text-on-background">
    <!-- SIDE NAVIGATION (rail_to_drawer) -->
    @include('components.sidebar')
    <!-- MAIN WRAPPER -->
    <div class="md:ml-[260px] min-h-screen flex flex-col transition-all duration-300">
        <!-- TOP NAVIGATION BAR -->
        @include('components.top-navigation')
        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 p-gutter max-w-container-max mx-auto w-full space-y-lg">
            <!-- HEADER SECTION -->
            @yield('content')
        </main>
        <!-- FOOTER / SUPPORT -->
        @include('components.footer')
    </div>

    @include('components.script-file')
</body>

</html>