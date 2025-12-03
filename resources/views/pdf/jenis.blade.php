<!DOCTYPE html>
<html>
<head>
    <title>Laporan Jenis Pesawat</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 5px; }
        .date { text-align: center; font-size: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Laporan Data Jenis Pesawat</h2>
    <div class="date">Dicetak pada: {{ date('d-m-Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th>Nama Jenis</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jenis as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                {{-- Gunakan strip_tags jika deskripsi mengandung HTML summernote/ckeditor --}}
                <td>{{ strip_tags($item->description) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
