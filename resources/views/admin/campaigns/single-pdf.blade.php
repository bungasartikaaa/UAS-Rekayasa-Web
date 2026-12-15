
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Campaign MODE.</title>

    <style>
        body {
            font-family: sans-serif;
            color: #292723;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            letter-spacing: 5px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            letter-spacing: 3px;
            color: #777;
        }

        .product-image {
            text-align: center;
            margin: 25px 0;
        }

        img {
            width: 200px;
            height: 230px;
            object-fit: cover;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td {
            padding: 12px;
            border: 1px solid #ccc;
        }

        td:first-child {
            width: 35%;
            font-weight: bold;
            background: #eeeae2;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>MODE.</h1>
        <p>FASHION CAMPAIGN REPORT</p>
        <hr>
        <h3>DETAIL CAMPAIGN PRODUK</h3>
    </div>

    @php
    $imageData = $campaign->gambar_pdf_data;
@endphp

<div class="product-image">
    @if ($imageData)
        <img
            src="{{ $imageData }}"
            alt="Gambar Produk"
            style="width: 200px; height: 230px;"
        >
    @else
        <p>Gambar tidak tersedia.</p>
    @endif
</div>

    <table>
        <tr>
            <td>ID Campaign</td>
            <td>{{ $campaign->id_campaign }}</td>
        </tr>

        <tr>
            <td>Nama Produk</td>
            <td>{{ $campaign->nama_produk }}</td>
        </tr>

        <tr>
            <td>Platform</td>
            <td>{{ $campaign->platform }}</td>
        </tr>

        <tr>
            <td>Durasi</td>
            <td>{{ $campaign->durasi }}</td>
        </tr>

        <tr>
            <td>Status</td>
            <td>{{ $campaign->status ?: 'Draft' }}</td>
        </tr>

        <tr>
            <td>Periode</td>
            <td>
                @if($campaign->tanggal_mulai)
                    {{ $campaign->tanggal_mulai->format('d/m/Y') }}
                @endif
                @if($campaign->tanggal_selesai)
                    - {{ $campaign->tanggal_selesai->format('d/m/Y') }}
                @endif
            </td>
        </tr>

        <tr>
            <td>Talent</td>
            <td>
                @forelse($campaign->talents as $talent)
                    {{ $talent->nama_talent }}{{ $talent->pivot->peran ? ' (' . $talent->pivot->peran . ')' : '' }}@if(!$loop->last), @endif
                @empty
                    -
                @endforelse
            </td>
        </tr>

        <tr>
            <td>Konsep</td>
            <td>{!! nl2br(e($campaign->konsep ?: '-')) !!}</td>
        </tr>

        <tr>
            <td>Biaya</td>
            <td>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        MODE. FASHION CAMPAIGN
    </div>

</body>
</html>
