<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk — Panel Admin ARSADA Wilayah Bali</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-arsada.png') }}">
    @fonts
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex flex-col items-center justify-center px-4 py-12 bg-hijau-800">
    <main class="w-full max-w-md">
        <div class="bg-white rounded-2xl p-8 shadow-sm">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-arsada.png') }}" alt="Logo ARSADA" class="h-14 w-auto">
                <div>
                    <p class="font-extrabold text-hijau-800">ARSADA <span class="text-merah-600">Wilayah Bali</span></p>
                    <p class="text-sm text-tinta/60">Panel Admin</p>
                </div>
            </div>
            <h1 class="mt-8 text-2xl font-extrabold">Masuk</h1>
            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="email" class="field-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field-input" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p id="email-error" class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="field-label">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="field-input">
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <label class="inline-flex items-center gap-3 min-h-11 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="h-5 w-5 accent-hijau-700"> <span class="text-sm">Ingat saya</span>
                </label>
                <button type="submit" class="btn-primary w-full h-12">Masuk</button>
            </form>
        </div>
        <p class="mt-6 text-center text-sm"><a href="{{ route('home') }}" class="text-white/80 hover:text-white">← Kembali ke situs</a></p>
    </main>
</body>
</html>
