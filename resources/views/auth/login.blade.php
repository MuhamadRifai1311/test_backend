<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>

<body class="flex justify-center items-center min-h-screen bg-base-200">
    <div class="card w-full max-w-sm shadow-2xl bg-base-100">
        <div class="card-body">
            <h1 class="text-2xl font-bold text-center">Login</h1>

            <form action="{{ route('login.post') }}" method="POST" class="form-control">
                @csrf
                <label class="label">
                    <span class="label-text">Email</span>
                </label>
                <input type="email" name="email" placeholder="Masukkan email" class="input input-bordered w-full" />

                <label class="label mt-2">
                    <span class="label-text">Password</span>
                </label>
                <input type="password" name="password" placeholder="Masukkan password"
                    class="input input-bordered w-full" />

                <button type="submit" class="w-full btn btn-primary mt-4">Login</button>
            </form>
        </div>
    </div>
</body>

</html>
