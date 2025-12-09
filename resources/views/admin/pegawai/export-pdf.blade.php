<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            font-weight: bold;
            background: #f0f0f0;
        }
        h3 {
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <h3>DATA PEGAWAI</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Jabatan</th>
                <th>Departemen</th>
                <th>Perusahaan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pegawais as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p['nama'] }}</td>
                <td>{{ $p['email'] }}</td>
                <td>{{ $p['no_hp'] }}</td>
                <td>{{ $p['jabatan'] }}</td>
                <td>{{ $p['departemen']['nama'] ?? '-' }}</td>
                <td>{{ $p['perusahaan']['nama_perusahaan'] ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
