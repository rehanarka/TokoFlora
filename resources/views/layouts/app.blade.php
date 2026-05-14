<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Flora')</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('/images/logo_flora.png') }}">
    @stack('head')
    @livewireStyles
</head>
<body class="min-h-screen bg-stone-100 text-slate-900 antialiased">
    @php
        $carts = \App\Models\Cart::with('product')->get();
        $cartTotal = $carts->sum('total_harga');
    @endphp

    <div class="min-h-screen lg:flex">
        @include('partials.sidebar')

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/90 backdrop-blur">
                <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                    <button type="button" data-sidebar-toggle class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-stone-200 bg-white text-slate-700 shadow-sm lg:hidden" aria-label="Buka menu">
                        <span class="text-xl leading-none">=</span>
                    </button>
                    <div class="hidden lg:flex ">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-700">Toko Flora</p>
                        <h1 class="text-lg font-bold text-slate-950">@yield('page_title', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" data-cart-toggle class="relative inline-flex items-center gap-2 rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm font-semibold text-slate-800 shadow-sm hover:border-emerald-300 hover:text-emerald-800">
                            <span>Keranjang</span>
                            <span class="rounded-full bg-emerald-700 px-2 py-0.5 text-xs text-white">{{ $carts->count() }}</span>
                        </button>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.cart-modal', ['carts' => $carts, 'cartTotal' => $cartTotal])

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.querySelector('[data-sidebar]');
            const overlay = document.querySelector('[data-sidebar-overlay]');
            const cartModal = document.querySelector('[data-cart-modal]');

            const setSidebar = (open) => {
                sidebar?.classList.toggle('-translate-x-full', !open);
                overlay?.classList.toggle('hidden', !open);
            };

            document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
                button.addEventListener('click', () => setSidebar(true));
            });
            document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
                button.addEventListener('click', () => setSidebar(false));
            });

            document.querySelectorAll('[data-cart-toggle]').forEach((button) => {
                button.addEventListener('click', () => cartModal?.classList.toggle('hidden'));
            });

            document.querySelectorAll('[data-autocomplete]').forEach((input) => {
                const target = document.querySelector(input.dataset.autocomplete);
                if (!target) return;

                input.addEventListener('input', async () => {
                    const query = input.value.trim();
                    target.innerHTML = '';
                    target.classList.add('hidden');
                    if (query.length < 1) return;

                    try {
                        const response = await fetch(`/products/search?q=${encodeURIComponent(query)}`);
                        const data = await response.json();
                        if (!Array.isArray(data) || data.length === 0) return;

                        data.forEach((product) => {
                            const option = document.createElement('button');
                            option.type = 'button';
                            option.textContent = product;
                            option.className = 'block w-full px-3 py-2 text-left text-sm hover:bg-emerald-50';
                            option.addEventListener('click', () => {
                                input.value = product;
                                target.innerHTML = '';
                                target.classList.add('hidden');
                            });
                            target.appendChild(option);
                        });
                        target.classList.remove('hidden');
                    } catch (error) {
                        target.classList.add('hidden');
                    }
                });
            });
        });

        function disableSubmit(form) {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.dataset.originalText = button.textContent;
                button.textContent = 'Memproses...';
            }
            return true;
        }
    </script>
    @stack('scripts')
    @livewireScripts
</body>
</html>
