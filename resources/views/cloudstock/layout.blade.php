<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CloudStock') · CloudStock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen lg:flex">
    <aside class="w-full shrink-0 bg-slate-950 text-slate-300 lg:fixed lg:inset-y-0 lg:flex lg:w-64 lg:flex-col">
        <div class="flex items-center gap-3 border-b border-white/10 px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-950/40"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/><path d="m3.5 7.7 8.5 4.5 8.5-4.5M12 12.2V21"/></svg></div>
            <div><div class="text-lg font-bold tracking-tight text-white">CloudStock</div><div class="text-[11px] uppercase tracking-[.18em] text-slate-500">Inventory platform</div></div>
        </div>
        <nav class="space-y-1 px-3 py-5 text-sm">
            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[.2em] text-slate-500">Workspace</p>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>▦</span> Dashboard</a>
            <a href="{{ route('inventory.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('inventory.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>▤</span> Inventaris</a>
            <a href="{{ route('transfers.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('transfers.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>⇄</span> Transfer stok</a>
            @if(auth()->user()->hasRole('Owner|Admin'))
                <p class="px-3 pb-2 pt-6 text-[10px] font-semibold uppercase tracking-[.2em] text-slate-500">Master data</p>
                <a href="{{ route('products.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>□</span> Produk</a>
                <a href="{{ route('categories.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>▧</span> Kategori</a>
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>▥</span> Laporan</a>
            @endif
            @if(auth()->user()->hasRole('Owner'))
                <p class="px-3 pb-2 pt-6 text-[10px] font-semibold uppercase tracking-[.2em] text-slate-500">Pengaturan</p>
                <a href="{{ route('branches.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('branches.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>⌂</span> Cabang</a>
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span>♙</span> Pengguna</a>
            @endif
        </nav>
        <div class="mt-auto hidden border-t border-white/10 p-4 lg:block"><div class="rounded-xl bg-white/5 p-3"><p class="text-xs font-semibold text-white">CloudStock</p><p class="mt-1 text-[11px] leading-5 text-slate-500">Kelola persediaan seluruh cabang dalam satu tempat.</p></div></div>
    </aside>
    <div class="min-w-0 flex-1 lg:ml-64">
        <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur"><div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-8"><div><p class="text-xs text-slate-400">CloudStock / @yield('breadcrumb', 'Workspace')</p><p class="text-sm font-semibold text-slate-700">@yield('page-heading', 'Inventory management')</p></div><div class="flex items-center gap-3"><div class="hidden text-right sm:block"><p class="text-sm font-semibold text-slate-700">{{ auth()->user()->name }}</p><p class="text-xs text-slate-400">{{ auth()->user()->getRoleNames()->join(', ') }}</p></div><div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">Keluar</button></form></div></div>
            <div class="flex gap-1 overflow-x-auto border-t border-slate-100 px-4 py-2 text-xs lg:hidden sm:px-8"><a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('dashboard') }}">Dashboard</a><a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('inventory.index') }}">Inventaris</a><a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('transfers.index') }}">Transfer</a>@if(auth()->user()->hasRole('Owner|Admin'))<a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('products.index') }}">Produk</a><a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('categories.index') }}">Kategori</a><a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('reports.index') }}">Laporan</a>@endif @if(auth()->user()->hasRole('Owner'))<a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('branches.index') }}">Cabang</a><a class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('users.index') }}">Pengguna</a>@endif</div>
        </header>
        <main class="mx-auto max-w-[1500px] px-4 py-7 sm:px-8 sm:py-9">
            @if(session('success'))<div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><span class="font-bold">✓</span><span>{{ session('success') }}</span></div>@endif
            @if($errors->any())<div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><p class="mb-1 font-semibold">Periksa kembali data yang dimasukkan</p>@foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach</div>@endif
            @yield('content')
            <footer class="mt-10 border-t border-slate-200 pt-5 text-xs text-slate-400">© {{ date('Y') }} CloudStock · Sistem Manajemen Inventaris Multi-Cabang</footer>
        </main>
    </div>
</div>
</body></html>
