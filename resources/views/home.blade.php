@extends('template.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success w-100">{{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
        </div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning">{{ Session::get('logout') }}</div>
    @endif
    <section class="hero-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="block mt-4">
                        <h1>Athletica - For Women<br> Who Lift Each Other Up.</h1>
                        <ul>
                            @if (Auth::check())
                                <li class="list-inline-item">
                                    <a href="#" class="btn btn-main">Join Now</a>
                                </li>
                            @else
                                <li class="list-inline-item">
                                    <a href="{{ route('login.auth') }}" class="btn btn-main">Join Now</a>
                                </li>
                            @endif
                            <li class="list-inline-item">
                                <a href="{{ route('home.schedules.active') }}" class="btn btn-transparent">View Classes</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="service-2 section">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-6">
                    <div class="title text-center">
                        <h2>What Do We Offer</h2>
                        <p>Athletica hadir khusus untuk perempuan dengan berbagai program olahraga, ruang aman, dan
                            komunitas suportif untuk mendukung perjalanan sehatmu.</p>
                        <div class="border"></div>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-md-4 text-center d-none d-md-block">
                    <img loading="lazy" src="{{ asset('images/about/member.jpg') }}" class="img-fluid inline-block"
                        alt="">
                </div>
                <div class="col-md-8">
                    <div class="row text-center">
                        <div class="col-md-6 col-sm-6">
                            <div class="service-item">
                                <i class="tf-ion-ios-alarm-outline"></i>
                                <h4>Personal Training</h4>
                                <p>Dapatkan pendampingan langsung dari trainer wanita berpengalaman untuk mencapai goals
                                    fitness-mu.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="service-item">
                                <i class="tf-ion-ios-briefcase-outline"></i>
                                <h4>Exclusive Classes</h4>
                                <p>Pilihan kelas mulai dari yoga, pilates, hingga dance cardio yang dirancang khusus untuk
                                    kebutuhan perempuan.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="service-item">
                                <i class="tf-ion-ios-email-outline"></i>
                                <h4>Safe & Friendly Space</h4>
                                <p>Ruang olahraga yang aman, nyaman, dan mendukung agar kamu bisa lebih percaya diri saat
                                    berlatih.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="service-item">
                                <i class="tf-ion-ios-locked-outline"></i>
                                <h4>Community Support</h4>
                                <p>Bergabung dengan komunitas perempuan yang saling mendukung, berbagi semangat, dan
                                    motivasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="footer" class="bg-one text-light py-5">
        <div class="top-footer">
            <div class="container">
                <div class="row justify-content-around">

                    <!-- About -->
                    <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
                        <h3 class="mb-3 text-uppercase">About Athletica</h3>
                        <p>
                            Athletica adalah pusat kebugaran modern yang berkomitmen membantu Anda mencapai gaya hidup sehat
                            dan aktif.
                            Kami menyediakan berbagai kelas olahraga, pelatih profesional, serta fasilitas lengkap untuk
                            mendukung setiap langkah Anda.
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
                        <h3 class="mb-3 text-uppercase">Quick Links</h3>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Beranda</a></li>
                            <li><a href="{{ route('home.schedules.active') }}"
                                    class="text-light text-decoration-none">Jadwal Kelas</a>
                            </li>
                            <li><a href="#" class="text-light text-decoration-none">Membership</a></li>
                            <li><a href="{{ route('contact') }}" class="text-light text-decoration-none">Kontak Kami</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Support -->
                    <div class="col-lg-2 col-md-6 mb-5 mb-md-0">
                        <h3 class="mb-3 text-uppercase">Support</h3>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-light text-decoration-none">Syarat & Ketentuan</a></li>
                            <li><a href="#" class="text-light text-decoration-none">Kebijakan Privasi</a></li>
                            <li><a href="#" class="text-light text-decoration-none">Pusat Bantuan</a></li>
                        </ul>
                    </div>

                    <!-- Social Media -->
                    <div class="col-lg-3 col-md-6">
                        <h3 class="mb-3 text-uppercase">Connect with Us</h3>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-light text-decoration-none">Facebook</a></li>
                            <li><a href="#" class="text-light text-decoration-none">Instagram</a></li>
                            <li><a href="#" class="text-light text-decoration-none">TikTok</a></li>
                            <li><a href="#" class="text-light text-decoration-none">YouTube</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom text-center py-3 mt-4 border-top border-secondary">
            <h6 class="m-0">&copy; 2025 Athletica Gym. All rights reserved.</h6>
        </div>
    </footer>
@endsection
