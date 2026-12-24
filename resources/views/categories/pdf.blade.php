<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .info td {
            border: none;
            padding: 3px 6px;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <h3>Detail Kategori Items</h3>

    <table class="info" style="width: auto;">
        <tr>
            <td><strong>Kode Kategori</strong></td>
            <td>: {{ $data->kode }}</td>
        </tr>
        <tr>
            <td><strong>Nama Kategori</strong></td>
            <td>: {{ $data->nama }}</td>
        </tr>
    </table>

    <h4 style="margin-top: 20px;">Daftar Item</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Item</th>
                <th>Jenis</th>
                <th>Supplier</th>
                <th>Harga Beli</th>
                <th>Laba (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data->masterItems as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ $item->laba }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada item pada kategori ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ $printedAt }} WIB
    </footer>
</body>

</html>
