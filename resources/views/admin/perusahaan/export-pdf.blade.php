<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perusahaan</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        .title {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        table th {
            background: #f2f2f2;
        }
    </style>
</head>
<body>

    <div class="title">Data Perusahaan</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perusahaan</th>
                <th>Tahun Berdiri</th>
                <th>Alamat</th>
                <th>Bidang Usaha</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($perusahaans as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->nama_perusahaan }}</td>
                    <td>{{ $item->tahun_berdiri }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->bidang_usaha }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
