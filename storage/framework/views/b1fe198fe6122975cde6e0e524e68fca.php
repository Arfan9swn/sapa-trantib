<?php
    $authUser = null;
    if (session('auth_user_id')) {
        $authUser = \App\Models\User::find(session('auth_user_id'));
    }

    // Cek apakah user yang login memiliki role admin atau super_admin
    $userRole = $authUser->role ?? session('auth_user_role') ?? '';
    $isAdmin = in_array(strtolower($userRole), ['admin', 'super_admin']);

    // Tampilkan display name HANYA jika dia admin/super_admin
    $displayName = '';
    if ($isAdmin) {
        $displayName = $authUser?->username ?? session('auth_user_name') ?? '';
    }

    $initials = '';
    if ($displayName !== '') {
        $parts = preg_split('/\s+/', trim($displayName));
        if (count($parts) === 1) {
            $initials = strtoupper(substr($parts[0], 0, 2));
        } else {
            $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1));
        }
    }
?>

<nav class="bg-[#1a3326] border-b border-[#2d4a3a] px-6 py-4 flex items-center justify-between z-20 sticky top-0">
    <div class="flex items-center gap-3">
        <span class="text-2xl font-serif italic text-white tracking-tight">Sapa-Warga</span>
    </div>

    <div class="flex items-center gap-4">
        <button onclick="toggleMobileSidebar()" class="md:hidden w-10 h-10 rounded-lg bg-[#2d4a3a] flex items-center justify-center text-white border border-[#4a6a56]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        
        <?php if($isAdmin): ?>
            <div class="text-right hidden md:block">
                <p class="text-sm text-[#8fd89b] font-medium">Selamat datang kembali, <?php echo e($displayName); ?> !</p>
                <p class="text-xs text-[#a6d189] opacity-80"></p>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#2d4a3a] flex items-center justify-center text-white text-sm font-medium border border-[#4a6a56]">
                <?php echo e($initials); ?>

            </div>
        <?php endif; ?>
    </div>
</nav><?php /**PATH C:\Users\rplsm\Downloads\sapa-trantib\resources\views\layout\navbar.blade.php ENDPATH**/ ?>