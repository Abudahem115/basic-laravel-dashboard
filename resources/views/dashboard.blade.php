<!DOCTYPE html>
<html lang="en">

<head>
    @include('css')
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        @include('sidebar')
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
                @include('navbar')
            <!-- Navbar End -->


            <!-- Sale & Revenue Start -->
                @include('sale&revenue')
            <!-- Sale & Revenue End -->


            <!-- Sales Chart Start -->
                @include('saleschart')
            <!-- Sales Chart End -->


            <!-- Recent Sales Start -->
                @include('recentsales')
            <!-- Recent Sales End -->


            <!-- Widgets Start -->
                @include('widgets')
            <!-- Widgets End -->


            <!-- Footer Start -->
                @include('footer')
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
        @include('javascript')
    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>