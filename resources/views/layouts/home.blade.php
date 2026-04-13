<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rental Mobil & Wisata')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo-semeru.jpeg') }}">

    <style>
        body {
            padding-top: 70px;
        }
        .hero {
            background: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70') center/cover no-repeat;
            height: 90vh;
            color: white;
            display: flex;
            align-items: center;
        }
        .overlay {
            background: rgba(0,0,0,0.6);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
        }
        .section-title {
            font-weight: 700;
        }
    </style>
</head>
<body>

    <x-navbar />

    @yield('content')

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-4 mt-5">
        <p class="mb-0">© 2026 RentalKu - All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>