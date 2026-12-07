@php($profil = \App\Models\ProfilPasar::current())
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $profil->nama }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: #f1f5f9;
            }

            .login-brand {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }

            .login-panel {
                background:
                    radial-gradient(circle at 15% 20%, rgba(20, 184, 166, 0.16), transparent 28rem),
                    linear-gradient(145deg, #0a2540 0%, #14538f 58%, #2e86de 100%);
            }

            .login-panel::before,
            .login-panel::after {
                content: '';
                position: absolute;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.10);
            }

            .login-panel::before {
                width: 20rem;
                height: 20rem;
                right: -9rem;
                bottom: -8rem;
            }

            .login-panel::after {
                width: 11rem;
                height: 11rem;
                left: -5rem;
                top: 5rem;
            }

            .login-card {
                box-shadow: 0 28px 70px rgba(15, 23, 42, 0.16);
            }

            .login-input:focus {
                border-color: #14b8a6 !important;
                box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12) !important;
            }
        </style>
    </head>
    <body class="min-h-screen text-slate-900 antialiased">
        <div id="loading-overlay" style="display:none;position:fixed;inset:0;background:rgba(248,250,252,0.85);backdrop-filter:blur(5px);z-index:99999;align-items:center;justify-content:center;flex-direction:column;">
            <div style="width:3.5rem;height:3.5rem;border:5px solid #e2e8f0;border-top-color:#14b8a6;border-radius:50%;animation:spinGuest 0.8s linear infinite;"></div>
            <div style="margin-top:1rem;font-weight:700;color:#0a2540;letter-spacing:0.08em;">MEMPROSES DATA...</div>
        </div>
        <style>@keyframes spinGuest{to{transform:rotate(360deg);}}</style>
        <main class="min-h-screen p-0 sm:p-6 lg:p-10 flex items-center justify-center">
            <div class="login-card w-full max-w-[1060px] min-h-screen sm:min-h-0 sm:rounded-[28px] overflow-hidden bg-white grid lg:grid-cols-[0.92fr_1.08fr]">
                <section class="login-panel relative hidden lg:flex flex-col justify-between p-12 text-white overflow-hidden">
                    <a href="{{ route('public.home') }}" class="relative z-10 flex items-center gap-3 no-underline">
                        @if($profil->logo)
                            <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama }}" class="h-12 w-12 shrink-0 rounded-xl bg-white object-contain p-1 shadow-lg">
                        @else
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 to-cyan-500 text-xl shadow-lg">
                                <i class="bi bi-fish"></i>
                            </span>
                        @endif
                        <span class="login-brand text-xl font-bold text-white">{{ $profil->nama }}</span>
                    </a>

                    <div class="relative z-10 my-auto py-12">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-2xl backdrop-blur">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h1 class="login-brand text-4xl font-extrabold leading-tight">
                            Kelola pasar ikan<br>
                            <span class="text-teal-300">lebih mudah.</span>
                        </h1>
                        <p class="mt-5 max-w-sm text-base leading-7 text-white/75">
                            Masuk untuk mengelola produk, pesanan, transaksi, dan laporan {{ $profil->nama }}.
                        </p>
                    </div>

                    <p class="relative z-10 text-sm text-white/55">
                        &copy; {{ date('Y') }} {{ $profil->nama }}
                    </p>
                </section>

                <section class="flex min-h-screen sm:min-h-[650px] flex-col justify-center px-6 py-10 sm:px-12 lg:min-h-[650px] lg:px-16">
                    <div class="mb-10 flex items-center justify-between lg:hidden">
                        <a href="{{ route('public.home') }}" class="login-brand flex items-center gap-2 no-underline">
                            @if($profil->logo)
                                <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama }}" class="h-10 w-10 shrink-0 rounded-lg bg-white object-contain p-1">
                            @else
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-teal-500 to-cyan-500 text-white">
                                    <i class="bi bi-fish"></i>
                                </span>
                            @endif
                            <span class="font-bold text-slate-900">{{ $profil->nama }}</span>
                        </a>
                    </div>

                    {{ $slot }}
                </section>
            </div>
        </main>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (!form || form.tagName !== 'FORM') return;
                if (form.dataset.submitted === 'true') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitted = 'true';
                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
                    btn.disabled = true;
                });
                const overlay = document.getElementById('loading-overlay');
                if (overlay) overlay.style.display = 'flex';
            });

            window.addEventListener('pageshow', function() {
                const overlay = document.getElementById('loading-overlay');
                if (overlay) overlay.style.display = 'none';
                document.querySelectorAll('form[data-submitted="true"]').forEach(form => {
                    delete form.dataset.submitted;
                    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
                        btn.disabled = false;
                    });
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Swal === 'undefined') return;
                if (@json(session('status') ?: session('success'))) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: @json(session('status') ?: session('success')),
                        width: 460,
                        padding: '2rem',
                        confirmButtonColor: '#14B8A6'
                    });
                } else if (@json(session('error'))) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: @json(session('error')),
                        width: 460,
                        padding: '2rem',
                        confirmButtonColor: '#EF4444'
                    });
                }
            });
        </script>
    </body>
</html>
