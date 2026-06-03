<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Inventaris TEFA') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100">
            <header class="bg-white shadow dark:bg-gray-800">
                <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                        <span class="text-lg font-semibold">Inventaris TEFA</span>
                    </a>

                    @if (Route::has('login'))
                        <livewire:welcome.navigation />
                    @endif
                </div>
            </header>

            <main class="py-12">
                <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                    <section class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                        <div class="p-6 sm:p-8">
                            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                                <div class="max-w-2xl">
                                    <p class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                        Sistem Inventaris
                                    </p>
                                    <h1 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100 sm:text-3xl">
                                        Kelola inventaris TEFA dengan rapi dan cepat
                                    </h1>
                                    <p class="mt-4 text-gray-600 dark:text-gray-300">
                                        Catat data barang, peminjam, dan transaksi peminjaman dalam satu sistem yang
                                        terintegrasi. Pantau stok, kondisi, dan status peminjaman secara real time.
                                    </p>

                                    <div class="mt-6 flex flex-wrap gap-3">
                                        @auth
                                            <a
                                                href="{{ route('dashboard') }}"
                                                class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-700 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-white"
                                            >
                                                Masuk Dashboard
                                            </a>
                                            <a
                                                href="{{ route('profile') }}"
                                                class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700"
                                            >
                                                Profil
                                            </a>
                                        @else
                                            <a
                                                href="{{ route('login') }}"
                                                class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-700 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-white"
                                            >
                                                Masuk
                                            </a>
                                            @if (Route::has('register'))
                                                <a
                                                    href="{{ route('register') }}"
                                                    class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700"
                                                >
                                                    Daftar
                                                </a>
                                            @endif
                                        @endauth
                                    </div>
                                </div>

                                <div class="w-full lg:w-1/3">
                                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-5 dark:border-gray-700 dark:bg-gray-900">
                                        <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Ringkasan</p>
                                        <dl class="mt-4 space-y-3 text-sm">
                                            <div class="flex items-center justify-between">
                                                <dt class="text-gray-500 dark:text-gray-400">Pencatatan Barang</dt>
                                                <dd class="font-semibold text-gray-900 dark:text-gray-100">Terpusat</dd>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <dt class="text-gray-500 dark:text-gray-400">Status Peminjaman</dt>
                                                <dd class="font-semibold text-gray-900 dark:text-gray-100">Terlacak</dd>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <dt class="text-gray-500 dark:text-gray-400">Laporan</dt>
                                                <dd class="font-semibold text-gray-900 dark:text-gray-100">Siap Ekspor</dd>
                                            </div>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="grid gap-6 md:grid-cols-3">
                        <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Manajemen Barang</h2>
                            <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                                Tambah, ubah, dan pantau stok serta kondisi barang dengan mudah melalui dashboard.
                            </p>
                        </div>
                        <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Peminjaman</h2>
                            <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                                Catat transaksi peminjaman dan pengembalian, lengkap dengan status dan jumlah pinjam.
                            </p>
                        </div>
                        <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Laporan</h2>
                            <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                                Unduh laporan barang dan peminjaman untuk kebutuhan administrasi atau evaluasi.
                            </p>
                        </div>
                    </section>

                    <section class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                        <div class="p-6 sm:p-8">
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Alur Peminjaman Cepat</h2>
                            <ol class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-gray-900 text-xs font-semibold text-white dark:bg-gray-100 dark:text-gray-900">
                                        1
                                    </span>
                                    Pilih peminjam dari daftar siswa yang tersedia.
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-gray-900 text-xs font-semibold text-white dark:bg-gray-100 dark:text-gray-900">
                                        2
                                    </span>
                                    Tentukan barang, jumlah pinjam, dan tanggal peminjaman.
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-gray-900 text-xs font-semibold text-white dark:bg-gray-100 dark:text-gray-900">
                                        3
                                    </span>
                                    Pantau status hingga barang dikembalikan dan stok kembali diperbarui otomatis.
                                </li>
                            </ol>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </body>
</html>
