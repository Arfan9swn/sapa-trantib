<?php $__env->startSection('title', 'Daftar Admin - SapaTrantib'); ?>

<?php $__env->startSection('content'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<div class="fixed inset-0 w-screen h-screen z-50 overflow-hidden flex bg-[#172111]">

    <!-- Background Image with Dark Gradient Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?php echo e(asset('images/login-bg.jpg')); ?>" alt="Background Admin Register"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-[#172111]/95 via-[#172111]/80 to-black/50"></div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10 flex w-full h-full items-center p-6 md:p-16 lg:p-24">
        <div class="w-full max-w-md">
            <div class="absolute top-4 left-4">
                <a href="/" class="bg-white/10 hover:bg-white/20 rounded-lg p-2 flex items-center gap-2 text-white/60 text-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7m0 0l7 7-7 7M5 10v10a3 3 0 003 3h10a3 3 0 003-3v-10M2 7a2 2 0 012 2h2m2-5a2 2 0 012 2h2m2-5a2 2 0 012 2h2"></path></svg>
                    Kembali
                </a>
            </div>
            <div class="mb-8">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2 tracking-tight">Daftar Admin</h1>
                <p class="text-white/80 text-base md:text-lg">
                    Buat akun admin baru. Akun Anda akan menunggu persetujuan super admin sebelum dapat masuk.
                </p>
            </div>

            <form action="<?php echo e(route('admin.register.post')); ?>" method="POST" class="space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-white text-sm font-medium mb-1.5">Username</label>
                    <div class="relative">
                        <input type="text" name="username" placeholder="Masukkan username..."
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all"
                               required>
                    </div>
                </div>

                <div>
                    <label class="block text-white text-sm font-medium mb-1.5">E-mail</label>
                    <div class="relative">
                        <input type="email" name="email" placeholder="Masukkan e-mail Anda..."
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all"
                               required>
                    </div>
                </div>

                <div>
                    <label class="block text-white text-sm font-medium mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••"
                           class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all"
                           required>
                </div>

                <div>
                    <label class="block text-white text-sm font-medium mb-1.5">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••"
                           class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all"
                           required>
                </div>

                <?php if($errors->any()): ?>
                <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                    <?php echo e($errors->first()); ?>

                </div>
                <?php endif; ?>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-500 transition-all duration-200 shadow-lg shadow-emerald-900/40">
                    Daftar Admin
                </button>
            </form>

            <p class="mt-10 text-center text-white/80 text-sm">
                Sudah punya akun admin?
                <a href="<?php echo e(route('admin.login')); ?>" class="text-emerald-400 hover:text-emerald-300 font-medium ml-1">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rplsm\Downloads\sapa-trantib\resources\views\auth\admin-register.blade.php ENDPATH**/ ?>