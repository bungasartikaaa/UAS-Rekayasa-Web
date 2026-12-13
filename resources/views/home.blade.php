
@extends('layouts.public')

@section('title', 'Beranda')

@section('content')

{{-- HERO --}}
<section class="fashion-hero">

    <div class="hero-content">

        <p class="hero-label">CAMPAIGN IKLAN FASHION 2026</p>

        <h1>
            GAYA BARU<br>
            GENERASI<br>
            MASA KINI.
        </h1>

        <p class="hero-description">
            Ekspresikan kepribadian melalui gaya fashion
            modern yang unik dan penuh karakter.
        </p>

        <a href="{{ route('campaign') }}" class="hero-button">
            LIHAT CAMPAIGN IKLAN
        </a>

    </div>

    <div class="hero-visual">

        <div class="hero-image-placeholder">
            <span>N A</span>
            <p>VISUAL CAMPAIGN</p>
            <small>Koleksi Campaign Fashion</small>
        </div>

        <p class="hero-caption">
            MODERN. BERANI. BERKARAKTER.
        </p>

    </div>

    <div class="hero-number">01 / 03</div>

</section>


{{-- CAMPAIGN TERBARU --}}
<section class="collection-section" id="campaign-terbaru">

    <div class="section-heading">

        <div>
            <p class="section-label">CAMPAIGN TERBARU</p>
            <h2>Fashion adalah sebuah karakter.</h2>
        </div>

        <a href="{{ route('campaign') }}" class="view-all-link">
            LIHAT SEMUA CAMPAIGN →
        </a>

    </div>

    <p class="collection-description">
        Jelajahi berbagai campaign iklan fashion
        dengan konsep kreatif dan gaya yang berbeda.
    </p>

    <div class="collection-grid">

        @forelse($campaigns->take(4) as $campaign)

            <div class="collection-card">

                <div class="collection-image">

                    <img
                        src="{{ $campaign->gambar_url }}"
                        alt="{{ $campaign->nama_produk }}"
                    >

                </div>

                <div class="collection-info">

                    <p>{{ $campaign->platform }}</p>

                    <h3>{{ $campaign->nama_produk }}</h3>

                </div>

            </div>

        @empty

            <p>Belum ada campaign iklan tersedia.</p>

        @endforelse

    </div>

</section>


{{-- TALENT CAMPAIGN --}}
<section class="campaign-section" id="campaign">

    <div class="section-heading">

        <div>
            <p class="section-label">TALENT CAMPAIGN</p>
            <h2>THE NEW CLASSIC</h2>
        </div>

        <span>CAMPAIGN 2026</span>

    </div>

    <div class="featured-talents">

        {{-- YEONJUN --}}
        <div class="talent-card">

            <div class="talent-image">
                <img
                    src="{{ asset('assets/images/yjtailoredblazer.jpg') }}"
                    alt="Yeonjun TXT"
                >
            </div>

            <div class="talent-info">

                <p class="section-label">TALENT CAMPAIGN</p>

                <h3>YEONJUN</h3>

                <span>TOMORROW X TOGETHER</span>

                <p>
                    Menghadirkan kesan elegan modern
                    dengan kepercayaan diri dan karakter yang khas.
                </p>

            </div>

        </div>


        {{-- JANG WONYOUNG --}}
        <div class="talent-card">

            <div class="talent-image">
                <img
                    src="{{ asset('assets/images/jwsatindress.jpg') }}"
                    alt="Jang Wonyoung IVE"
                >
            </div>

            <div class="talent-info">

                <p class="section-label">TALENT CAMPAIGN</p>

                <h3>JANG WONYOUNG</h3>

                <span>IVE</span>

                <p>
                    Menggabungkan pesona muda, keanggunan,
                    dan sentuhan fashion yang berkelas.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- TENTANG PROJECT --}}
<section class="about-section" id="about">

    <p class="section-label">TENTANG PROJECT</p>

    <h2>
        FASHION DAN<br>
        KREATIVITAS.
    </h2>

    <p>
        MIA MIA merupakan project sistem manajemen
        campaign iklan fashion yang berfokus pada
        pengelolaan promosi produk melalui konsep
        periklanan kreatif dan platform digital.
    </p>

    <a href="{{ route('profile') }}" class="hero-button">
        TENTANG NUVE AGENCY
    </a>

</section>

@endsection
