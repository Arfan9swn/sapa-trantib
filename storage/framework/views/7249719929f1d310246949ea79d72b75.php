<?php $__env->startSection('title', 'Edit Kategori - SapaTrantib'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-col lg:flex-row lg:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white mb-1">Edit Kategori</h1>
            <p class="text-white/60 text-sm">Perbarui nama dan sub kategori</p>
        </div>

        <a href="<?php echo e(route('admin-categories.index')); ?>" class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-medium text-white bg-[#4b6b43] rounded-xl hover:bg-[#3d5835] transition-colors">
            ← Kembali ke daftar kategori
        </a>
    </div>

    <?php if(session('warning')): ?>
        <div class="mb-6 p-4 bg-yellow-500/10 border border-yellow-500/30 rounded-xl text-yellow-200 text-sm">
            <?php echo e(session('warning')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-200 text-sm">
            <ul class="list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div id="noChangeWarning" class="hidden mb-6 p-4 bg-yellow-500/10 border border-yellow-500/30 rounded-xl text-yellow-200 text-sm">
        Tidak ada perubahan. Silakan rename kategori, tambah sub kategori, atau rename sub kategori sebelum menyimpan.
    </div>
    <div class="bg-[#2d4a3a] rounded-2xl p-8 sm:p-12 border border-[#4a6a56] shadow-xl">
        <form action="<?php echo e(route('admin-categories.update', $category->category_id)); ?>" method="POST" class="space-y-8" id="editCategoryForm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div>
                <label class="block text-sm font-medium text-white/90 mb-2">Nama kategori</label>
                <input type="text" name="name" value="<?php echo e(old('name', $category->name)); ?>"
                    placeholder="Ketik Nama kategori..."
                    class="w-full px-4 py-3 rounded-xl bg-white text-[#1a3326] text-base border-0 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
            </div>

            <div>
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-sm font-medium text-white/90">Sub kategori</label>
                    <button type="button" onclick="addSubCategory()"
                        class="flex items-center justify-center w-10 h-10 rounded-xl border-2 border-dashed border-white/30 bg-white/5 hover:bg-white/10 hover:border-white/50 text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                </div>

                <div id="subCategoriesContainer" class="space-y-3">
                    <?php $__currentLoopData = $category->subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="sub-category-row flex items-center gap-3 bg-white/5 rounded-xl p-3 border border-white/10 hover:bg-white/10 transition-colors" data-id="<?php echo e($subCat->sub_category_id); ?>">
                            <input type="hidden" name="sub_category_ids[]" value="<?php echo e($subCat->sub_category_id); ?>">
                            <input type="text" name="sub_categories[]" value="<?php echo e(old('sub_categories.' . $loop->index, $subCat->name)); ?>"
                                class="flex-1 px-3 py-2 rounded-lg bg-white text-[#1a3326] text-sm border-0 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <button type="button" onclick="removeSubCategory(this)"
                                class="text-white/50 hover:text-red-400 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="pt-4 flex flex-col sm:flex-row gap-3">
                <a href="<?php echo e(route('admin-categories.index')); ?>"
                    class="w-full sm:w-auto px-6 py-4 rounded-xl border border-white/20 text-white font-semibold text-base text-center hover:bg-white/10 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="w-full py-4 rounded-xl bg-emerald-600 text-white font-semibold text-base hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-900/40">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    const originalCategoryName = <?php echo json_encode($category->name, 15, 512) ?>;
    const originalSubCategoryNames = <?php echo json_encode($category->subCategories->pluck('name', 'sub_category_id'), 512) ?>;
    const deletedSubCategoryIds = [];

    function hasChanges() {
        const nameInput = document.querySelector('input[name="name"]');
        if (nameInput.value.trim() !== originalCategoryName.trim()) {
            return true;
        }

        const rows = document.querySelectorAll('#subCategoriesContainer .sub-category-row, #subCategoriesContainer .new-sub-row');
        // New subcategories (rows without id input) with non-empty value
        document.querySelectorAll('#subCategoriesContainer > div').forEach((row) => {
            const idInput = row.querySelector('input[name="sub_category_ids[]"]');
            const textInput = row.querySelector('input[name="sub_categories[]"]');
            if (!textInput) return;
            const value = textInput.value.trim();
            if (!idInput) {
                if (value !== '') {
                    // added
                    window.__added = true;
                }
            } else {
                const id = idInput.value;
                const original = (originalSubCategoryNames[id] || '').trim();
                if (original !== '' && value !== original) {
                    window.__renamed = true;
                }
            }
        });

        if (window.__added || window.__renamed) return true;
        if (deletedSubCategoryIds.length > 0) return true;
        return false;
    }

    const form = document.getElementById('editCategoryForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            window.__added = false;
            window.__renamed = false;
            if (!hasChanges()) {
                e.preventDefault();
                const warning = document.getElementById('noChangeWarning');
                if (warning) warning.classList.remove('hidden');
                return false;
            }
        });
    }

    function addSubCategory() {
        const container = document.getElementById('subCategoriesContainer');
        const row = document.createElement('div');
        row.className = 'flex items-center gap-3 bg-white/5 rounded-xl p-3 border border-white/10 hover:bg-white/10 transition-colors new-sub-row';
        row.innerHTML = `
            <input type="text" name="sub_categories[]" placeholder="Nama sub kategori..."
                class="flex-1 px-3 py-2 rounded-lg bg-white text-[#1a3326] text-sm border-0 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <button type="button" onclick="removeSubCategory(this)" class="text-white/50 hover:text-red-400 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        `;
        container.appendChild(row);
    }

    function removeSubCategory(button) {
        const row = button.parentElement;
        const idInput = row.querySelector('input[name="sub_category_ids[]"]');
        if (idInput) {
            row.style.display = 'none';
            deletedSubCategoryIds.push(idInput.value);
            const deletedInput = document.createElement('input');
            deletedInput.type = 'hidden';
            deletedInput.name = 'deleted_sub_category_ids[]';
            deletedInput.value = idInput.value;
            document.querySelector('form').appendChild(deletedInput);
        } else {
            row.remove();
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rplsm\Downloads\sapa-trantib\resources\views\categories\edit.blade.php ENDPATH**/ ?>