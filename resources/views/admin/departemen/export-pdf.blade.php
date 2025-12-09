<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Departemen</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #444;
        }
        th {
            background: #f2f2f2;
            padding: 6px;
            text-align: center;
        }
        td {
            padding: 6px;
        }
    </style>
</head>
<body>

    <h3>DATA DEPARTEMEN</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Departemen</th>
                <th>Deskripsi</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($departemens as $i => $item)
                <tr>
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['deskripsi'] }}</td>
                    <td>{{ $item['lokasi'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
