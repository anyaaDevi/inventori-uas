<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Barang</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px 8px;
        }
        th {
            background: #f3f4f6;
            text-align: center;
        }
        td {
            vertical-align: middle;
        }
        img {
            max-width: 60px;
            max-height: 60px;
        }
    </style>
</head>
<body>

<h2>Daftar Barang Inventori</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Supplier</th>
            <th>Stok</th>
            <th>Gambar</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $item->kode_barang }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->category->name ?? '-' }}</td>
            <td>{{ $item->supplier->name ?? '-' }}</td>
            <td align="center">{{ $item->stock }}</td>
            <td align="center">
                @if ($item->image)
                    <img src="{{ public_path('storage/'.$item->image) }}">
                @else
                    -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
