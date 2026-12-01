<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Selamat Datang Di Halaman Medicine</h1>

    {{ $medicines }}
    
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama Obat</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Tanggal Kedaluwarsa</th>
        </tr>
        @foreach ($medicines as $item)
            
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->description }}</td>
            <td>{{ number_format($item->price, 0, ',', '.') }}</td>
            <td>{{ date('d M Y', strtotime($item->expired)) }}</td>
        </tr>

        @endforeach
    </table>

    <a href="/obat/create"> Tambah Obat</a>
</body>
</html>