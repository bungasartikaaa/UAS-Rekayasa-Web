
@extends('layouts.public')

@section('title', 'Campaign Iklan')

@section('content')

<section class="campaign-section">

    <p class="section-label">CAMPAIGN IKLAN NUVE AGENCY</p>

    <h1>THE NEW CLASSIC</h1>

    <p>
        Jelajahi berbagai campaign iklan fashion
        dengan konsep kreatif dan talent pilihan.
    </p>

    {{-- SEARCH --}}
    <form action="{{ route('campaign') }}" method="GET"
          class="campaign-search">

        <input
            type="text"
            name="search"
            placeholder="Cari nama produk atau platform..."
            value="{{ request('search') }}"
        >

        <button type="submit">Cari</button>

        @if(request('search'))
            <a href="{{ route('campaign') }}">Reset</a>
        @endif

    </form>

    {{-- DAFTAR CAMPAIGN --}}
    <div class="collection-grid">

        @forelse($campaigns as $campaign)

            <a href="{{ route('campaign.detail', $campaign->id_campaign) }}"
               class="collection-card campaign-card-link">

                <div class="collection-image">

                    <img
                        src="{{ $campaign->gambar_url }}"
                        alt="{{ $campaign->nama_produk }}"
                    >
                </div>

                <div class="collection-info">

                    <p>{{ $campaign->platform }}</p>

                    <h3>{{ $campaign->nama_produk }}</h3>

                    <p>{{ $campaign->durasi }}</p>
                </div>
            </a>

        @empty

            <p>Campaign iklan tidak ditemukan.</p>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="campaign-pagination">
        {{ $campaigns->links() }}
    </div>

</section>

@endsection