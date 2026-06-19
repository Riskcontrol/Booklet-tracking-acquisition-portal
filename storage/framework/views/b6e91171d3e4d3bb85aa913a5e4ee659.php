

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Providers</h2>
        <p class="text-sm text-gray-500 mt-1">Manage provider records</p>
    </div>
    <a href="<?php echo e(route('admin.providers.create')); ?>"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Add Provider</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Details</th>
                <th class="px-6 py-3 text-left">Total Booklets</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800"><?php echo e($provider->name); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e(Str::limit($provider->details, 60) ?? '—'); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($provider->booklet_entries_count); ?></td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="<?php echo e(route('admin.providers.show', $provider)); ?>"
                       class="text-blue-600 hover:underline text-xs">View</a>
                    <a href="<?php echo e(route('admin.providers.edit', $provider)); ?>"
                       class="text-yellow-600 hover:underline text-xs">Edit</a>
                    <form method="POST" action="<?php echo e(route('admin.providers.destroy', $provider)); ?>"
                          onsubmit="return confirm('Delete this provider?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">No providers found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        <?php echo e($providers->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HomePC\Desktop\peldarg-booklet-acquisition\resources\views/admin/providers/index.blade.php ENDPATH**/ ?>