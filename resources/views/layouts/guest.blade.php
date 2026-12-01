<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Refl') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-slate-800 antialiased" style="font-family: 'Inter', sans-serif;">
        <div class="relative min-h-screen overflow-hidden bg-white">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808010_1px,transparent_1px),linear-gradient(to_bottom,#80808010_1px,transparent_1px)] bg-[size:24px_24px]"></div>
            <div class="absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-slate-100/80 to-transparent"></div>
            <div class="absolute left-[-5rem] top-20 h-52 w-52 rounded-full bg-blue-100 blur-3xl"></div>
            <div class="absolute bottom-16 right-[-4rem] h-64 w-64 rounded-full bg-emerald-100 blur-3xl"></div>

            <div class="relative mx-auto flex min-h-screen w-full max-w-7xl items-center px-4 py-24 sm:px-6 lg:px-8">
                <div class="grid w-full gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                    <div class="hidden lg:block">
                        <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 shadow-sm">
                            <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.28em] text-slate-600">Programa de Afiliados Premium</span>
                        </div>

                        <h1 class="mt-8 max-w-2xl text-5xl font-extrabold leading-[1.05] tracking-tight text-slate-900 xl:text-6xl">
                            Accede a tu panel con el mismo look del landing.
                        </h1>

                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-500">
                            Gestiona referidos, conversiones y payouts desde una experiencia consistente con la identidad visual principal de Refl.
                        </p>

                        <div class="mt-10 grid max-w-xl gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border-2 border-slate-100 bg-white p-5 shadow-sm">
                                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Tracking</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900">24/7</p>
                                <p class="mt-1 text-sm text-slate-500">Métricas siempre visibles</p>
                            </div>
                            <div class="rounded-2xl border-2 border-slate-100 bg-white p-5 shadow-sm">
                                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Pagos</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900">Net-15</p>
                                <p class="mt-1 text-sm text-slate-500">Cobros claros y puntuales</p>
                            </div>
                            <div class="rounded-2xl border-2 border-slate-100 bg-gradient-to-br from-slate-900 to-slate-700 p-5 shadow-lg">
                                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-300">Estado</p>
                                <p class="mt-2 text-2xl font-bold text-white">Pro</p>
                                <p class="mt-1 text-sm text-slate-300">Experiencia optimizada</p>
                            </div>
                        </div>
                    </div>

                    <div class="mx-auto w-full max-w-md lg:ml-auto lg:mr-0">
                        <div class="mb-6 flex justify-center lg:justify-start">
                            <a href="/" class="flex items-center gap-3 rounded-full border border-slate-200 bg-white/90 px-5 py-3 shadow-xl shadow-slate-200/30 backdrop-blur-md transition-all hover:border-slate-300">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                                    <x-application-logo class="h-5 w-5 fill-current" />
                                </span>
                                <span>
                                    <span class="block text-sm font-bold tracking-tight text-slate-900">{{ config('app.name', 'Refl') }}</span>
                                    <span class="block text-xs font-medium text-slate-500">Affiliate Program</span>
                                </span>
                            </a>
                        </div>

                        <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-200/50 sm:p-8">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>

</html>
