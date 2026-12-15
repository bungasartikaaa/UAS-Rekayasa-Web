
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Campaign MODE.</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #292723;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 4px;
            margin: 0;
        }

        .subtitle {
            font-size: 10px;
            letter-spacing: 2px;
            color: #777;
            margin-top: 5px;
        }

        .line {
            border: 0;
            border-top: 2px solid #292723;
            margin: 15px 0 20px;
        }

        .report-title {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .report-description {
            color: #777;
            font-size: 9px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #d5d5d5;
            padding: 7px 5px;
            text-align: left;
            vertical-align: middle;
            word-wrap: break-word;
        }

        th {
            background-color: #292723;
            color: #ffffff;
            font-size: 8px;
            text-align: center;
        }

        td {
            font-size: 8px;
        }

        .text-center {
            text-align: center;
        }

        .image-cell {
            text-align: center;
        }

        .campaign-image {
            width: 65px;
            height: 65px;
        }

        .no-image {
            color: #999;
            font-size: 7px;
        }

        .price {
            text-align: right;
        }

        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 9px;
            font-weight: bold;
        }

        .page-footer {
            margin-top: 25px;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            color: #888;
            font-size: 8px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 class="brand">MODE.</h1>
        <div class="subtitle">FASHION CAMPAIGN REPORT</div>
    </div>

    <hr class="line">

    <div class="report-title">Laporan Data Campaign</div>

    <div class="report-description">
        Daftar campaign beserta informasi produk, platform, talent, konsep, dan anggaran.
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 7%;">ID Campaign</th>
                <th style="width: 10%;">Gambar</th>
                <th style="width: 12%;">Nama Produk</th>
                <th style="width: 9%;">Platform</th>
                <th style="width: 7%;">Durasi</th>
                <th style="width: 13%;">Talent</th>
                <th style="width: 22%;">Konsep</th>
                <th style="width: 10%;">Biaya</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($campaigns as $campaign)

                @php
                    $imageData = $campaign->gambar_pdf_data;
                    $talentNames = $campaign->talents
                        ->pluck('nama_talent')
                        ->implode(', ');
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $campaign->id_campaign }}
                    </td>

                    <td class="image-cell">
                        @if ($imageData)
                            <img src="{{ $imageData }}" class="campaign-image" alt="Gambar Campaign">
                        @else
                            <span class="no-image">Gambar tidak tersedia</span>
                        @endif
                    </td>

                    <td>{{ $campaign->nama_produk }}</td>

                    <td>{{ $campaign->platform }}</td>

                    <td class="text-center">{{ $campaign->durasi }}</td>

                    <td>
                        {{ $talentNames ?: ($campaign->talent ?? '-') }}
                    </td>

                    <td>{{ $campaign->konsep ?? '-' }}</td>

                    <td class="price">
                        Rp {{ number_format($campaign->biaya, 0, ',', '.') }}
                    </td>

                    <td class="text-center">{{ $campaign->status }}</td>
                </tr>

            @empty
                <tr>
                    <td colspan="9" class="text-center">
                        Belum ada data campaign.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Campaign: {{ $campaigns->count() }} Data
    </div>

    <div class="page-footer">
        MODE. | Fashion Campaign Management
    </div>

</body>
</html>
