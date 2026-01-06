<!DOCTYPE html>
<html lang="en">

@include('layout.head')

<body id="page-top">

    <!-- Sidebar / Header -->
    @include('layout.sidebar')

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content" class="container-fluid mt-4">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    @include('layout.footer')

</body>
</html>
