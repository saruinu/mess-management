<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Penghuni Mess</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 30px;
        }

        /* Header */
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .header img {
            width: 70px;
            height: auto;
            position: absolute;
            left: 40px;
            top: 25px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            font-size: 12px;
            margin: 2px 0 0;
        }

        /* Info tanggal */
        .info {
            text-align: right;
            font-size: 11px;
            margin-bottom: 5px;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #888;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 10px;
            border-top: 1px solid #ccc;
            padding-top: 3px;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        <h2>PT KPP ASTO</h2>
        <p><b>Laporan Data Penghuni Mess</b></p>
    </div>

    {{-- TANGGAL CETAK --}}
    <div class="info">
        Dicetak pada: {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y, H:i') }}
    </div>

    {{-- TABEL DATA --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penghuni</th>
                <th>NRP</th>
                <th>No Telp</th>
                <th>Status</th>
                <th>Kamar</th>
                <th>Mess</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->nrp ?? '-' }}</td>
                    <td>{{ $p->no_telp ?? '-' }}</td>
                    <td>
                        @if($p->status === 'onsite')
                            <span style="color:green; font-weight:bold;">Onsite</span>
                        @elseif($p->status === 'offsite')
                            <span style="color:red; font-weight:bold;">Cuti</span>
                        @else
                            <span style="color:gray;">-</span>
                        @endif
                    </td>
                    <td>{{ $p->kamar->no_kamar ?? '-' }}</td>
                    <td>{{ $p->mess->nama_mess ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Halaman <span class="page-number"></span>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script('
                if ($PAGE_COUNT > 1) {
                    $font = $fontMetrics->get_font("Helvetica", "normal");
                    $size = 10;
                    $pageText = "Halaman " . $PAGE_NUM . " dari " . $PAGE_COUNT;
                    $pdf->text(500, 820, $pageText, $font, $size);
                }
            ');
        }
    </script>
</body>
</html>
