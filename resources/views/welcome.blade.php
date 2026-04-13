<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h2>Data Dosen</h2>
        <table>
            <tr>
                    <th scope="col">NIDN</th>
                    <th scope="col">Nama Dosen</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Nomor Telpon</th>
                    <th scope="col">Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dosens as $item)
            <tr>
                    <th> {{ $loop->iteration }}</th>
                    <td>{{ $item->nidn }}</td>
                    <td>{{ $item->nama_dosen }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->no_telp }}</td>
                    <td>{{ $item->email }}</td>
                </tr>
            @endforeach
        </tbody>
            </table>
        </div>


</body>
</html>