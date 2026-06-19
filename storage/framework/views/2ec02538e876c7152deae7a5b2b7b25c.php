

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Booklet Entries</h2>
        <p class="text-sm text-gray-500 mt-1">All booklet acquisition records</p>
    </div>
    <a href="<?php echo e(route('admin.booklets.create')); ?>"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Add New Entry</a>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
    <form method="GET" action="<?php echo e(route('admin.booklets.index')); ?>" class="grid grid-cols-3 gap-4">
        <select name="university_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Universities</option>
            <?php $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $university): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($university->id); ?>" <?php echo e(request('university_id') == $university->id ? 'selected' : ''); ?>>
                    <?php echo e($university->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="session_year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Years</option>
            <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($year); ?>" <?php echo e(request('session_year') == $year ? 'selected' : ''); ?>><?php echo e($year); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="month" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Months</option>
            <?php $__currentLoopData = range(1,12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($month); ?>" <?php echo e(request('month') == $month ? 'selected' : ''); ?>>
                    <?php echo e(date('F', mktime(0,0,0,$month,1))); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="upload_status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            <option value="uploaded" <?php echo e(request('upload_status') == 'uploaded' ? 'selected' : ''); ?>>Uploaded</option>
            <option value="not_uploaded" <?php echo e(request('upload_status') == 'not_uploaded' ? 'selected' : ''); ?>>Not Uploaded</option>
        </select>
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search..."
               class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Filter</button>
            <a href="<?php echo e(route('admin.booklets.index')); ?>" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Reset</a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">University</th>
                <th class="px-6 py-3 text-left">Session</th>
                <th class="px-6 py-3 text-left">Year</th>
                <th class="px-6 py-3 text-left">Vendor</th>
                <th class="px-6 py-3 text-left">Upload Status</th>
                <th class="px-6 py-3 text-left">Date Acquired</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $booklets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booklet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800"><?php echo e($booklet->university->name); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($booklet->session); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($booklet->session_year); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($booklet->vendor->name); ?></td>
                <td class="px-6 py-4">
                    <?php if($booklet->upload_status === 'uploaded'): ?>
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Uploaded</span>
                    <?php else: ?>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Not Uploaded</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($booklet->date_acquired?->format('d M Y') ?? '—'); ?></td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="<?php echo e(route('admin.booklets.show', $booklet)); ?>" class="text-blue-600 hover:underline text-xs">View</a>
                    <a href="<?php echo e(route('admin.booklets.edit', $booklet)); ?>" class="text-yellow-600 hover:underline text-xs">Edit</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="px-6 py-8 text-center text-gray-400">No booklet entries found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        <?php echo e($booklets->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HomePC\Desktop\peldarg-booklet-acquisition\resources\views/admin/booklets/index.blade.php ENDPATH**/ ?>