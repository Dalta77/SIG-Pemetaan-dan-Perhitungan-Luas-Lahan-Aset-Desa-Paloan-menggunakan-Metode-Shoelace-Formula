{{-- resources/views/reports/pdf.blade.php --}}
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 4px
        }

        .sub {
            color: #666;
            margin-bottom: 10px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px 8px
        }

        thead th {
            background: #f2f2f2
        }

        .right {
            text-align: right
        }
    </style>
</head>

<body>
    <h1>{{ $title }}</h1>
    <div class="sub">Dicetak: {{ $now }}</div>

    <table>
        <thead>
            <tr>
                <th style="width:4%">#</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Alamat</th>
                <th class="right">Luas (m²)</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assets as $i=>$a)
                <tr>
                    <td class="right">{{ $i + 1 }}</td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ ucfirst($a->kategori) }}</td>
                    <td>{{ $a->status }}</td>
                    <td>{{ $a->alamat ?? '-' }}</td>
                    <td class="right">{{ $a->luas ? number_format($a->luas, 2) : '-' }}</td>
                    <td>{{ optional($a->created_at)->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:#777;padding:12px">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
