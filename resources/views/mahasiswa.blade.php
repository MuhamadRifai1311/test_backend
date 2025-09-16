<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mahasiswa</title>
    @vite('resources/css/app.css')

</head>

<body class="p-20">
    <div class="pb-10">
        <h1 class="text-2xl font-bold">Data Mahasiswa</h1>
    </div>
    <div class="flex gap-2 justify-between mb-10">

        <form action="{{ url('/mahasiswa/nama') }}" method="GET" class="flex gap-2">
            <input type="text" name="nama" placeholder="Cari Nama" value="{{ request('nama') }}" class="input">
            <button type="submit" class="btn btn-primary">Cari Nama</button>
        </form>


        <form action="{{ url('/mahasiswa/nim') }}" method="GET" class="flex gap-2">
            <input type="text" name="nim" placeholder="Cari NIM" value="{{ request('nim') }}" class="input">
            <button type="submit" class="btn btn-primary">Cari NIM</button>
        </form>

        <form action="{{ url('/mahasiswa/ymd') }}" method="GET" class="flex gap-2">
            <input type="date" name="ymd" placeholder="Cari ymd" value="{{ request('ymd') }}" class="input">
            <button type="submit" class="btn btn-primary">Cari YMD</button>
        </form>
    </div>


    <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
        <table class="table">
            <!-- head -->
            <thead>
                <tr>
                    <th></th>
                    <th>Name</th>
                    <th>NIM</th>
                    <th>YMD</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['NAMA'] }}</td>
                        <td>{{ $item['NIM'] }}</td>
                        <td>{{ \Carbon\Carbon::createFromFormat('Ymd', $item['YMD'])->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </table>
    </div>

</body>

</html>
