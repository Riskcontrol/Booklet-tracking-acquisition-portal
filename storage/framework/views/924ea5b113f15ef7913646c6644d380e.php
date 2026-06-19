

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Booklet Availability Matrix</h2>
        <p class="text-sm text-gray-500 mt-1">AV = Available (click to open booklet link). Blank = Not Available.</p>
    </div>
    <a href="<?php echo e(route('admin.booklets.index')); ?>"
       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">List View</a>
</div>
<div class="mb-4">
    <input type="text" id="matrixSearch" placeholder="Search institution..."
           onkeyup="filterMatrix()"
           class="w-full max-w-md border border-gray-300 rounded-lg px-4 py-2 text-sm">
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
    <table class="text-xs border-collapse w-full">
        <thead class="bg-gray-50 sticky top-0">
            <tr>
                <th class="px-3 py-2 text-left border border-gray-200 sticky left-0 bg-gray-50 z-10 min-w-[250px]">Institution</th>
                <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th class="px-2 py-2 text-center border border-gray-200 whitespace-nowrap"><?php echo e($session); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <th class="px-3 py-2 text-center border border-gray-200 min-w-[60px]">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone => $categories): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td colspan="<?php echo e(count($sessions) + 2); ?>" class="px-3 py-2 bg-gray-800 text-white font-bold sticky left-0">
                        <?php echo e($zone); ?>

                    </td>
                </tr>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $universities): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td colspan="<?php echo e(count($sessions) + 2); ?>" class="px-3 py-2 bg-gray-200 text-gray-700 font-semibold sticky left-0">
                            <?php echo e($category); ?>

                        </td>
                    </tr>
                    <?php $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $university): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-blue-50 university-row" data-name="<?php echo e(strtolower($university->name)); ?>">
                            <td class="px-3 py-2 border border-gray-200 sticky left-0 bg-white font-medium text-gray-800 min-w-[250px]">
                                <?php echo e($university->name); ?>

                            </td>
                            <?php $total = 0; ?>
                            <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $link = $map[$university->id][$session] ?? null; ?>
                                <?php if($link): ?>
                                    <?php $total++; ?>
                                    <td class="px-2 py-2 border border-gray-200 text-center bg-green-100">
                                        <a href="<?php echo e($link); ?>" target="_blank" class="text-green-700 font-bold hover:underline">AV</a>
                                    </td>
                                <?php elseif(isset($map[$university->id][$session])): ?>
                                    <?php $total++; ?>
                                    <td class="px-2 py-2 border border-gray-200 text-center bg-green-100 text-green-700 font-bold">AV</td>
                                <?php else: ?>
                                    <td class="px-2 py-2 border border-gray-200 text-center text-gray-300">—</td>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <td class="px-3 py-2 border border-gray-200 text-center font-bold text-gray-800 bg-gray-50">
                                <?php echo e($total); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<script>
function filterMatrix() {
    const term = document.getElementById('matrixSearch').value.toLowerCase();
    document.querySelectorAll('.university-row').forEach(row => {
        row.style.display = row.dataset.name.includes(term) ? '' : 'none';
    });
}
</script>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HomePC\Desktop\peldarg-booklet-acquisition\resources\views/admin/booklets/matrix.blade.php ENDPATH**/ ?>