<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Flora</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('/images/logo_flora.png') }}">
</head>
<body class="min-h-screen bg-stone-100 text-slate-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.08fr_0.92fr]">
        <section class="relative hidden overflow-hidden bg-emerald-950 lg:block">
            <img src="{{ asset('/images/shop.png') }}" alt="Toko Flora" class="absolute inset-0 h-full w-full object-cover opacity-45">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-950 via-emerald-950/85 to-slate-950/55"></div>
            <div class="relative flex h-full flex-col justify-between p-12 text-white">
                <div class="flex items-center gap-3">
                    <span class="grid h-12 w-12 place-items-center rounded-lg bg-white">
                        <img src="{{ asset('/images/logo_flora.PNG') }}" alt="Logo Toko Flora" class="h-9 w-9 object-contain">
                    </span>
                    <div>
                        <p class="font-playfair text-2xl font-bold leading-none">Toko Flora</p>
                        <p class="text-sm text-emerald-100">Inventory & POS</p>
                    </div>
                </div>

                <div class="max-w-xl">
                    <p class="mb-4 text-sm font-semibold uppercase tracking-[0.24em] text-amber-200"></p>
                    <h1 class="font-playfair text-6xl font-bold leading-tight">Kelola stok, jualan, dan riwayat dalam satu tempat.</h1>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-5 py-10">
            <div class="w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <div class="flex items-center gap-3">
                        <span class="grid h-12 w-12 place-items-center rounded-lg bg-white shadow-sm">
                            <img src="{{ asset('/images/logo_flora.PNG') }}" alt="Logo Toko Flora" class="h-9 w-9 object-contain">
                        </span>
                        <div>
                            <p class="font-playfair text-2xl font-bold leading-none text-emerald-950">Toko Flora</p>
                            <p class="text-sm text-slate-500">Inventory & POS</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="mb-7">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-700">Masuk</p>
                        <h2 class="mt-2 text-3xl font-extrabold text-slate-950">Selamat datang</h2>
                        <p class="mt-2 text-sm text-slate-500">Gunakan akun toko untuk lanjut ke dashboard.</p>
                    </div>

                    <form autocomplete="off" method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <label class="block">
                            <span class="form-label">Username</span>
                            <input name="username" type="text" autocomplete="off" class="form-input" placeholder="Masukkan username" required autofocus>
                        </label>
                        <label class="block">
                            <span class="form-label">Password</span>
                            <input name="password" type="password" class="form-input" placeholder="Masukkan password" required>
                        </label>

                        @if ($errors->any())
                            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ $errors->first() }}</div>
                        @endif

                        <button type="submit" class="btn-primary w-full">Masuk Dashboard</button>
                    </form>

                    <div class="mt-6 flex items-center justify-between text-sm">
                        <a href="https://maps.app.goo.gl/vMwvPzauRwqmhACXA?g_st=ic" target="_blank" class="font-semibold text-emerald-800 hover:text-emerald-950">Lokasi toko</a>
                        <a href="https://wa.me/6283877701318" target="_blank" class="font-semibold text-emerald-800 hover:text-emerald-950">Kontak</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
