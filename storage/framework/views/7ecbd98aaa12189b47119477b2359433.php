

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-sm text-gray-500 mt-1">Overview of all booklet acquisitions</p>
</div>

<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Total Booklets</p>
        <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo e($totalBooklets); ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Uploaded</p>
        <p class="text-3xl font-bold text-blue-600 mt-1"><?php echo e($totalUploaded); ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Not Uploaded</p>
        <p class="text-3xl font-bold text-yellow-500 mt-1"><?php echo e($totalNotUploaded); ?></p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-base font-semibold text-gray-800">Booklet Count by University</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">University</th>
                <th class="px-6 py-3 text-left">Abbreviation</th>
                <th class="px-6 py-3 text-left">Total Booklets</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $university): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800"><?php echo e($university->name); ?></td>
                <td class="px-6 py-4 text-gray-500"><?php echo e($university->abbreviation ?? '—'); ?></td>
                <td class="px-6 py-4 text-gray-800"><?php echo e($university->booklet_entries_count); ?></td>
                <td class="px-6 py-4">
                    <a href="<?php echo e(route('admin.booklets.index', ['university_id' => $university->id])); ?>"
                       class="text-blue-600 hover:underline text-xs">View Booklets</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-gray-400">No universities found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HomePC\Desktop\peldarg-booklet-acquisition\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>