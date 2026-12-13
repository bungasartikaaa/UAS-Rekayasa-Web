@extends('layouts.public')

@section('title', $campaign->nama_produk)

@section('content')

<section class="campaign-detail-section">
    <a href="{{ route('campaign') }}" class="campaign-detail-back">
        &larr; Kembali ke Campaign
    </a>

    <div class="campaign-detail-grid">
        <div class="campaign-detail-image">
            <img src="{{ $campaign->gambar_url }}" alt="{{ $campaign->nama_produk }}">
        </div>

        <div class="campaign-detail-content">
            <p class="section-label">{{ $campaign->platform }}</p>
            <h1>{{ $campaign->nama_produk }}</h1>

            <dl class="campaign-detail-list">
                @if($campaign->brand)
                <div>
                    <dt>Brand</dt>
                    <dd>{{ $campaign->brand }}</dd>
                </div>
                @endif

                @if($campaign->nama_campaign)
                <div>
                    <dt>Nama Campaign</dt>
                    <dd>{{ $campaign->nama_campaign }}</dd>
                </div>
                @endif

                <div>
                    <dt>Durasi</dt>
                    <dd>{{ $campaign->durasi }}</dd>
                </div>

                <div>
                    <dt>Biaya</dt>
                    <dd>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</dd>
                </div>

                <div>
                    <dt>Status</dt>
                    <dd>{{ $campaign->status ?: 'Draft' }}</dd>
                </div>

                @if($campaign->tanggal_mulai || $campaign->tanggal_selesai)
                <div>
                    <dt>Periode</dt>
                    <dd>
                        @if($campaign->tanggal_mulai)
                            {{ $campaign->tanggal_mulai->format('d/m/Y') }}
                        @endif
                        @if($campaign->tanggal_selesai)
                            - {{ $campaign->tanggal_selesai->format('d/m/Y') }}
                        @endif
                    </dd>
                </div>
                @endif

                @if($campaign->target_audiens)
                <div>
                    <dt>Target Audiens</dt>
                    <dd>{{ $campaign->target_audiens }}</dd>
                </div>
                @endif

                @if($campaign->talents->isNotEmpty())
                <div>
                    <dt>Talent</dt>
                    <dd>
                        @foreach($campaign->talents as $talent)
                            {{ $talent->nama_talent }}{{ $talent->pivot->peran ? ' (' . $talent->pivot->peran . ')' : '' }}@if(!$loop->last), @endif
                        @endforeach
                    </dd>
                </div>
                @endif
            </dl>

            @if($campaign->brief)
            <div class="campaign-detail-concept">
                <h2>Brief Campaign</h2>
                <p>{{ $campaign->brief }}</p>
            </div>
            @endif

            <div class="campaign-detail-concept">
                <h2>Konsep Campaign</h2>
                <p>{{ $campaign->konsep ?: 'Konsep campaign belum ditambahkan.' }}</p>
            </div>
        </div>
    </div>
</section>

@endsection
