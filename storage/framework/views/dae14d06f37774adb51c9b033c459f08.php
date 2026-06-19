

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-sm text-gray-500 mt-1">Welcome back, <?php echo e(auth()->user()->name); ?></p>
</div>

<!-- Stats Bar -->
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">My Total Entries</p>
        <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo e($totalBooklets); ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Uploaded</p>
        <p class="text-3xl font-bold text-green-600 mt-1"><?php echo e($totalUploaded); ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Not Uploaded</p>
        <p class="text-3xl font-bold text-yellow-500 mt-1"><?php echo e($totalNotUploaded); ?></p>
    </div>
</div>

<!-- Recent Entries -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="text-base font-semibold text-gray-800">Recent Entries</h3>
        <a href="<?php echo e(route('staff.booklets.index')); ?>" class="text-blue-600 text-sm hover:underline">View all</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">University</th>
                <th class="px-6 py-3 text-left">Session</th>
                <th class="px-6 py-3 text-left">Upload Status</th>
                <th class="px-6 py-3 text-left">Payment</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $recentBooklets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booklet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800"><?php echo e($booklet->university->name); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($booklet->session); ?></td>
                <td class="px-6 py-4">
                    <?php if($booklet->upload_status === 'uploaded'): ?>
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Uploaded</span>
                    <?php else: ?>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Not Uploaded</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4">
                    <?php if($booklet->payment?->status === 'paid'): ?>
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Paid</span>
                    <?php else: ?>
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Unpaid</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4">
                    <a href="<?php echo e(route('staff.booklets.show', $booklet)); ?>"
                       class="text-blue-600 hover:underline text-xs">View</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">No entries yet. Add your first booklet entry.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.staff', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HomePC\Desktop\peldarg-booklet-acquisition\resources\views/staff/dashboard.blade.php ENDPATH**/ ?>