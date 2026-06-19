

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Payments</h2>
    <p class="text-sm text-gray-500 mt-1">Track and confirm booklet payment records</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
    <form method="GET" action="<?php echo e(route('admin.payments.index')); ?>" class="grid grid-cols-5 gap-4">
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            <option value="paid" <?php echo e(request('status') == 'paid' ? 'selected' : ''); ?>>Paid</option>
            <option value="unpaid" <?php echo e(request('status') == 'unpaid' ? 'selected' : ''); ?>>Unpaid</option>
        </select>
        <select name="university_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Universities</option>
            <?php $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $university): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($university->id); ?>" <?php echo e(request('university_id') == $university->id ? 'selected' : ''); ?>>
                    <?php echo e($university->name); ?>

                </option>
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
        <select name="year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Years</option>
            <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($year); ?>" <?php echo e(request('year') == $year ? 'selected' : ''); ?>><?php echo e($year); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Filter</button>
            <a href="<?php echo e(route('admin.payments.index')); ?>" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Reset</a>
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
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Amount</th>
                <th class="px-6 py-3 text-left">Reference</th>
                <th class="px-6 py-3 text-left">Payment Date</th>
                <th class="px-6 py-3 text-left">Confirmed By</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">
                    <?php echo e($payment->bookletEntry->university->name); ?>

                </td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($payment->bookletEntry->session); ?></td>
                <td class="px-6 py-4">
                    <?php if($payment->status === 'paid'): ?>
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Paid</span>
                    <?php else: ?>
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Unpaid</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 text-gray-600">
                    <?php echo e($payment->amount ? '₦' . number_format($payment->amount, 2) : '—'); ?>

                </td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($payment->reference_number ?? '—'); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($payment->payment_date?->format('d M Y') ?? '—'); ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo e($payment->confirmedBy?->name ?? '—'); ?></td>
                <td class="px-6 py-4">
                    <?php if($payment->status === 'unpaid'): ?>
                        <button onclick="openModal(<?php echo e($payment->id); ?>)"
                                class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-green-700">
                            Mark Paid
                        </button>
                    <?php else: ?>
                        <span class="text-gray-400 text-xs">Confirmed</span>
                    <?php endif; ?>
                </td>
            </tr>

            <!-- Mark Paid Modal -->
            <?php if($payment->status === 'unpaid'): ?>
            <tr id="modal-<?php echo e($payment->id); ?>" class="hidden">
                <td colspan="8" class="px-6 py-4 bg-blue-50 border border-blue-200">
                    <form method="POST" action="<?php echo e(route('admin.payments.markPaid', $payment)); ?>" class="flex items-end gap-4">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Amount (₦)</label>
                            <input type="number" name="amount" step="0.01" min="0" required
                                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Reference Number</label>
                            <input type="text" name="reference_number"
                                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-48">
                        </div>
                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700">
                            Confirm Payment
                        </button>
                        <button type="button" onclick="closeModal(<?php echo e($payment->id); ?>)"
                                class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">
                            Cancel
                        </button>
                    </form>
                </td>
            </tr>
            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="8" class="px-6 py-8 text-center text-gray-400">No payment records found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        <?php echo e($payments->withQueryString()->links()); ?>

    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById('modal-' + id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById('modal-' + id).classList.add('hidden');
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HomePC\Desktop\peldarg-booklet-acquisition\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>