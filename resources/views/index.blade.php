<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="p-20">
    <div class="flex justify-end mb-5">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-error">Logout</button>
        </form>
    </div>
    <div class="flex pb-5 justify-between">
        <h1 class="text-2xl font-bold">Data User</h1>
        <button class="btn btn-info" onclick="create_modal.showModal()">Create User</button>
    </div>
    <div class="pb-5">
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-info">Data Mahasiswa</a>
    </div>
    <x-alert/>

    <x-modal id="create_modal" title="Tambah User">
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div class="flex flex-col mb-3">
                <label class="label">Nama</label>
                <input type="text" name="name" class="input input-bordered" required>
            </div>
            <div class="flex flex-col mb-3">
                <label class="label">Email</label>
                <input type="email" name="email" class="input input-bordered" required>
            </div>
            <div class="flex flex-col mb-3">
                <label class="label">Password</label>
                <input type="text" name="password" class="input input-bordered" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
        </form>
    </x-modal>


    <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100 ">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td class="flex gap-3">
                            <button class="btn btn-warning"
                                onclick="update_modal_{{ $item->id }}.showModal()">Update</button>
                            <form action="{{ route('user.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-error">Delete</button>
                            </form>

                        </td>
                        <x-modal id="update_modal_{{ $item->id }}" title="Edit User">
                            <form action="{{ route('user.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="flex flex-col mb-3">
                                    <label class="label">Nama</label>
                                    <input type="text" name="name" class="input input-bordered"
                                        value="{{ $item->name }}" required>
                                </div>
                                <div class="flex flex-col mb-3">
                                    <label class="label">Email</label>
                                    <input type="email" name="email" class="input input-bordered"
                                        value="{{ $item->email }}" required>
                                </div>
                                <div class="flex flex-col mb-3">
                                    <label class="label">Password Baru: </label>
                                    <input type="text" name="password" class="input input-bordered" value=""
                                        required>
                                </div>
                                <button type="submit" class="btn btn-success">Update</button>
                            </form>
                        </x-modal>
                    @empty
                        <td colspan="4">Data tidak ada</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</body>

</html>
