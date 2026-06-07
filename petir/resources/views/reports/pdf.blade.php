<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan</title>

    <style>
        body{
            font-family: sans-serif;
            padding: 30px;
            color:#333;
        }

        h1{
            color:#65a30d;
        }

        .card{
            border:1px solid #ddd;
            border-radius:10px;
            padding:20px;
            margin-top:20px;
        }

        .label{
            font-weight:bold;
            margin-top:10px;
        }

        img{
            width:100%;
            max-width:400px;
            border-radius:10px;
            margin-top:15px;
        }
    </style>
</head>
<body>

    <h1>Laporan Pengaduan</h1>

    <div class="card">

        <div class="label">ID Laporan</div>
        <div>#{{ $report->id }}</div>

        <div class="label">Nama Pelapor</div>
        <div>{{ $report->user->name ?? '-' }}</div>

        <div class="label">Kategori</div>
        <div>{{ $report->category->name ?? '-' }}</div>

        <div class="label">Status</div>
        <div>{{ strtoupper($report->status) }}</div>

        <div class="label">Alamat</div>
        <div>{{ $report->address }}</div>

        <div class="label">Deskripsi</div>
        <div>{{ $report->description }}</div>

        @if($report->image)
            <div class="label">Foto</div>

            <img src="{{ public_path('storage/'.$report->image) }}">
        @endif

    </div>

</body>
</html>