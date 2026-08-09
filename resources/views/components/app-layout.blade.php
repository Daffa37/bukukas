<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif; }</style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="hidden lg:flex lg:flex-col w-64 bg-white border-r border-slate-200">
            <div class="h-16 flex items-center px-6 border-b border-slate-200">
                <span class="text-xl font-bold text-indigo-600">📒 Buku Kas</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-1">
                @php
                    $navItems = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => '📊'],
                        ['route' => 'transactions.index', 'label' => 'Transaksi', 'icon' => '💸'],
                        ['route' => 'wallets.index', 'label' => 'Dompet', 'icon' => '👛'],
                        ['route' => 'categories.index', 'label' => 'Kategori', 'icon' => '🏷️'],
                        ['route' => 'budgets.index', 'label' => 'Anggaran', 'icon' => '🎯'],
                        ['route' => 'profile.edit', 'label' => 'Profil & Data', 'icon' => '⚙️'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs($item['route']) || request()->routeIs(str($item['route'])->before('.').'.*')
                                 ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>{{ $item['icon'] }}</span> {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="p-4 border-t border-slate-200">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-8">
                <h1 class="text-lg font-semibold text-slate-800">{{ $title ?? 'Dashboard' }}</h1>

                <div class="flex items-center gap-4">
                    <!-- Currency Switcher -->
                    <form method="POST" action="{{ route('currency.update') }}" id="currency-form">
                        @csrf
                        <select name="currency" onchange="document.getElementById('currency-form').submit()"
                                class="text-sm border border-slate-300 rounded-lg px-2 py-1.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            @foreach($currencyList as $code => $meta)
                                <option value="{{ $code }}" {{ $currentCurrency === $code ? 'selected' : '' }}>
                                    {{ $code }} ({{ $meta['symbol'] }})
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center text-sm font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <span class="hidden sm:block text-sm font-medium">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            <!-- Mobile bottom nav -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 flex justify-around py-2 z-20">
                <a href="{{ route('dashboard') }}" class="text-xs {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-500' }}">📊<br>Dashboard</a>
                <a href="{{ route('transactions.index') }}" class="text-xs {{ request()->routeIs('transactions.*') ? 'text-indigo-600' : 'text-slate-500' }}">💸<br>Transaksi</a>
                <a href="{{ route('wallets.index') }}" class="text-xs {{ request()->routeIs('wallets.*') ? 'text-indigo-600' : 'text-slate-500' }}">👛<br>Dompet</a>
                <a href="{{ route('budgets.index') }}" class="text-xs {{ request()->routeIs('budgets.*') ? 'text-indigo-600' : 'text-slate-500' }}">🎯<br>Anggaran</a>
                <a href="{{ route('profile.edit') }}" class="text-xs {{ request()->routeIs('profile.*') ? 'text-indigo-600' : 'text-slate-500' }}">⚙️<br>Profil</a>
            </nav>

            <main class="flex-1 p-4 lg:p-8 pb-20 lg:pb-8">
                @if(session('status'))
                    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
                        {{ session('status') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
