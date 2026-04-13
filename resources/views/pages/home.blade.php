@extends('layouts.home')

@section('title', 'Semeru Trans | Sewa Mobil dan Wisata')

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="overlay">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Sewa Mobil & Paket Wisata Terbaik</h1>
            <p class="lead">Solusi perjalanan nyaman, aman & terpercaya</p>
            <a href="#" class="btn btn-warning btn-lg mt-3">Pesan Sekarang</a>
        </div>
    </div>
</section>

<!-- SEWA MOBIL -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Sewa Mobil Populer</h2>

        <div class="row">
            @for ($i = 0; $i < 3; $i++)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <img src="https://source.unsplash.com/400x250/?car" class="card-img-top">
                    <div class="card-body">
                        <h5 class="fw-bold">Toyota Avanza</h5>
                        <p>Mulai Rp 300.000 / hari</p>
                        <a href="#" class="btn btn-primary">Detail</a>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- PAKET WISATA -->
<section class="bg-light py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Paket Wisata Favorit</h2>

        <div class="row">
            @for ($i = 0; $i < 3; $i++)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <img src="https://source.unsplash.com/400x250/?mountain" class="card-img-top">
                    <div class="card-body">
                        <h5 class="fw-bold">Bromo Tour</h5>
                        <p>2 Hari 1 Malam</p>
                        <p class="text-primary fw-bold">Mulai Rp 1.500.000</p>
                        <a href="#" class="btn btn-outline-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- DESTINASI -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Destinasi Populer</h2>

        <div class="row">
            @for ($i = 0; $i < 4; $i++)
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <img src="https://source.unsplash.com/300x200/?travel" class="card-img-top">
                    <div class="card-body">
                        <h6 class="fw-bold">Gunung Bromo</h6>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="bg-light py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Kenapa Pilih Kami?</h2>

        <div class="row">
            <div class="col-md-3">
                <h5>🚗 Armada Lengkap</h5>
            </div>
            <div class="col-md-3">
                <h5>👨‍✈️ Driver Profesional</h5>
            </div>
            <div class="col-md-3">
                <h5>💰 Harga Terjangkau</h5>
            </div>
            <div class="col-md-3">
                <h5>📞 Support 24 Jam</h5>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONI -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Apa Kata Mereka?</h2>

        <div class="row">
            @for ($i = 0; $i < 3; $i++)
            <div class="col-md-4 mb-4">
                <div class="card p-3 shadow-sm border-0">
                    <p>"Pelayanan sangat memuaskan, mobil bersih!"</p>
                    <h6 class="fw-bold">- Budi</h6>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-dark text-white text-center py-5">
    <div class="container">
        <h2>Siap Liburan?</h2>
        <p>Hubungi kami sekarang dan dapatkan penawaran terbaik</p>
        <a href="#" class="btn btn-warning btn-lg">Hubungi Kami</a>
    </div>
</section>

@endsection