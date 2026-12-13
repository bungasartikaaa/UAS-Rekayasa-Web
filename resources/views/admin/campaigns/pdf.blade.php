
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Campaign MODE.</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #292723;
        }

        h2 {
            text-align: center;
            letter-spacing: 3px;
        }

        p {
            text-align: center;
            color: #777;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #292723;
            color: white;
        }

        img {
            width: 55px;
            height: 65px;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>MODE.</h2>
    <p>FASHION CAMPAIGN REPORT</p>

    <hr>

    <h3>Laporan Data Campaign</h3>

    <table>
        <thead>
            <tr>
                <th>ID Campaign</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Platform</th>
                <th>Durasi</th>
                <th>Talent</th>
                <th>Konsep</th>
                <th>Biaya</th>
            </tr>
        </thead>

        <tbody>
            @foreach($campaigns as $campaign)
                <tr>
                    <td>{{ $campaign->id_campaign }}</td>

                    <td>
                        @php
                            $path = storage_path('app/public/' . $campaign->gambar);
                        @endphp

                        @if(file_exists($path))
                            <img src="{{ $path }}">
                        @endif
                    </td>

                    <td>{{ $campaign->nama_produk }}</td>
                    <td>{{ $campaign->platform }}</td>
                    <td>{{ $campaign->durasi }}</td>
                    <td>{{ $campaign->talent ?: '-' }}</td>
                    <td>{{ $campaign->konsep ?: '-' }}</td>
                    <td>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total Campaign: {{ $campaigns->count() }} Data
    </div>

</body>
</html>
