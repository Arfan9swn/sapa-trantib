<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sapa-Warga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ request()->is('/') ? 'bg-[#2d4a3a]' : 'bg-[#152a20]' }} text-gray-100 antialiased">

    <!-- Cek apakah ini BUKAN halaman landing page (root '/') -->
    @if (!request()->is('/'))
        <div class="flex h-screen overflow-hidden relative">
            <!-- BACKDROP MOBILE -->
            <div id="sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-20 hidden transition-opacity duration-300"></div>

            <!-- SIDEBAR -->
            <aside id="sidebar" class="w-64 bg-[#1a3326] border-r border-[#2d4a3a] flex flex-col flex-shrink-0 z-30 fixed inset-y-0 left-0 -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out md:static h-full shadow-2xl">
                <!-- Tombol Close Mobile -->
                <button onclick="toggleMobileSidebar()" class="md:hidden absolute top-4 right-4 w-8 h-8 rounded-lg bg-[#3d5c4c] flex items-center justify-center text-white text-xs z-40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <div class="p-6"></div>

                <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                    @php
                        $sidebarAuthUser = null;
                        if (session('auth_user_id')) {
                            $sidebarAuthUser = \App\Models\User::find(session('auth_user_id'));
                        }
                        $userRole = $sidebarAuthUser->role ?? session('auth_user_role') ?? '';
                        $isAdmin = in_array(strtolower($userRole), ['admin', 'super_admin']);
                        $isSuperAdmin = strtolower($userRole) === 'super_admin';
                    @endphp

                    @if ($isAdmin)
                             <a href="{{ route('admin-users.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('admin-users.index') ? 'active' : '' }}">
                             <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                 <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"></circle><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"></path></svg>
                             </div>
                             List user
                         <a href="{{ route('reports.admin') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('reports.admin') ? 'active' : '' }}">
                             <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                 <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                             </div>
                             List laporan
                         </a>
                         <a href="{{ route('warga.reports.new-residence.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('warga.reports.new-residence.index') ? 'active' : '' }}">
                            <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                                Data Penduduk Baru
                        </a>
                         <a href="{{ route('rts.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('rts.index') ? 'active' : '' }}">
                        <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        Kelola RT
                        </a>
                         <a href="{{ route('admin-user-tags.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('admin-user-tags.index') ? 'active' : '' }}">
                             <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                 <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                             </div>
                             User Tags
                         </a>
                         <a href="{{ route('admin-categories.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('admin-categories.index') ? 'active' : '' }}">
                             <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                 <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                             </div>
                             Buat kategori
                         </a>
                         <a href="{{ route('statistics') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('statistics') ? 'active' : '' }}">
                             <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                 <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                             </div>
                             Statistik
                         </a>
                         @if ($isSuperAdmin)
                             <a href="{{ route('admin.logs.dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                                 <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                     <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path></svg>
                                 </div>
                                 Log Sistem
                             </a>
                             <a href="{{ route('kelurahans.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('kelurahans.*') ? 'active' : '' }}">
                                 <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                     <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                 </div>
                                 Kelola Kelurahan
                             </a>
                         @endif
<a href="{{ route('peta.insiden') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('peta.insiden') ? 'active' : '' }}"><div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9 10l3 3m0 0l3-3m-3 3v-6"></path></svg></div>Peta Insiden</a>
                     @else
                         <a href="{{ route('reports.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                             <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                 <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                             </div>
                             Semua laporan
                         </a>
                         <a href="{{ route('warga.reports.create') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('warga.reports.create') ? 'active' : '' }}">
                        <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                            Laporan Insiden
                        </a>
                        <!-- Laporan Penduduk Baru -->
                        <a href="{{ route('warga.reports.create.new-residence') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('warga.reports.create.new-residence') ? 'active' : '' }}">
                            <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                            Laporan Penduduk Baru
                        </a>
                        <a href="{{ route('warga.reports.new-residence.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('warga.reports.new-residence.index') ? 'active' : '' }}">
                            <div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            Data Penduduk Baru
                        </a>
<a href="{{ route('peta.insiden') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-lg {{ request()->routeIs('peta.insiden') ? 'active' : '' }}"><div class="w-6 h-6 bg-[#3d5c4c] rounded-lg flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9 10l3 3m0 0l3-3m-3 3v-6"></path></svg></div>Peta Insiden</a>
                    @endif
                </nav>

                <div class="p-6">
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg bg-[#a63d3d] hover:bg-[#8f3333] text-white border border-[#c96b6b]">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H3"></path></svg>
                            Keluar dari akun
                        </button>
                    </form>
                </div>
            </aside>
    @endif

            <!-- AREA KONTEN -->
            <div class="flex-1 flex flex-col overflow-hidden w-full">
                @if (!request()->is('/'))
                    <!-- NAVBAR -->
                    <nav class="bg-[#1a3326] border-b border-[#2d4a3a] px-6 py-4 flex items-center justify-between z-10 flex-shrink-0">
                        <span class="text-2xl font-serif italic text-white tracking-tight">Sapa-Warga</span>
                        <div class="flex items-center gap-4">
                            <button onclick="toggleMobileSidebar()" class="md:hidden w-10 h-10 rounded-lg bg-[#2d4a3a] flex items-center justify-center text-white border border-[#4a6a56]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            </button>
                            @php
                                $navAuthUser = null;
                                if (session('auth_user_id')) {
                                    $navAuthUser = \App\Models\User::find(session('auth_user_id'));
                                }
                                $navUserRole = $navAuthUser->role ?? session('auth_user_role') ?? '';
                                $navIsAdmin = in_array(strtolower($navUserRole), ['admin', 'super_admin']);
                                $navDisplayName = '';
                                $navDisplayPhone = '';
                                if ($navIsAdmin) {
                                    $navDisplayName = $navAuthUser?->username ?? session('auth_user_name') ?? '';
                                } else {
                                    $navDisplayName = session('auth_user_name') ?? 'Warga';
                                    $navDisplayPhone = session('auth_user_phone') ?? '';
                                }
                            @endphp
                            @if ($navIsAdmin && $navDisplayName !== '')
                                <div class="text-right hidden md:block">
                                    <p class="text-sm text-[#8fd89b] font-medium">Selamat datang kembali, {{ $navDisplayName }} !</p>
                                </div>
                            @endif
                            @if (!$navIsAdmin && $navDisplayName !== '')
                                <div class="text-right hidden md:block">
                                    <p class="text-sm text-[#8fd89b] font-medium">Selamat datang kembali, {{ $navDisplayName }}</p>
                                    @if ($navDisplayPhone !== '')
                                        <p class="text-xs text-white/60 mt-1">Nomor telepon: {{ $navDisplayPhone }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </nav>
                @endif

                @if (request()->is('/'))
                    @yield('content')
                @else
                    <main class="flex-1 overflow-y-auto p-6 bg-[#152a20]">
                        @yield('content')
                    </main>
                @endif
            </div>

    @if (!request()->is('/'))
        </div>
    @endif

    @php
        $isAuthPage = in_array(request()->path(), [
            'admin/login', 'admin/register', 'admin/register-success',
            'warga/login', 'warga/register',
            'otp', 'otp/request', 'otp/verify', 'otp/resend',
            'forgot-password', 'account-type'
        ]);
    @endphp

    @if (!$isAuthPage)
        @include('components.footer')
    @endif

    @stack('scripts')

    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if(sidebar && backdrop) {
                sidebar.classList.toggle('-translate-x-full');
                sidebar.classList.toggle('translate-x-0');
                backdrop.classList.toggle('hidden');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>