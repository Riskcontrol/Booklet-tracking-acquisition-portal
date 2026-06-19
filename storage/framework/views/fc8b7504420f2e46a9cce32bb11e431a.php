

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Booklet Entry Details</h2>
        <p class="text-sm text-gray-500 mt-1"><?php echo e($bookletEntry->university->name); ?> — <?php echo e($bookletEntry->session); ?></p>
    </div>
    <div class="flex gap-3">
        <a href="<?php echo e(route('admin.booklets.edit', $bookletEntry)); ?>"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-yellow-600">Edit Entry</a>
        <a href="<?php echo e(route('admin.booklets.index')); ?>"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Back</a>
    </div>
</div>

<div class="grid grid-cols-3 gap-6">
    <!-- Main Details -->
    <div class="col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Booklet Information</h3>
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs text-gray-500">University</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1"><?php echo e($bookletEntry->university->name); ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Session</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1"><?php echo e($bookletEntry->session); ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Session Year</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1"><?php echo e($bookletEntry->session_year); ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Date Acquired</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1"><?php echo e($bookletEntry->date_acquired?->format('d M Y') ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Upload Status</dt>
                    <dd class="mt-1">
                        <?php if($bookletEntry->upload_status === 'uploaded'): ?>
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Uploaded</span>
                        <?php else: ?>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Not Uploaded</span>
                        <?php endif; ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Booklet Link</dt>
                    <dd class="text-sm mt-1">
                        <?php if($bookletEntry->booklet_link): ?>
                            <a href="<?php echo e($bookletEntry->booklet_link); ?>" target="_blank" class="text-blue-600 hover:underline">Open Link</a>
                        <?php else: ?>
                            <span class="text-gray-400">—</span>
                        <?php endif; ?>
                    </dd>
                </div>
                <div class="col-span-2">
                    <dt class="text-xs text-gray-500">Remarks</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1"><?php echo e($bookletEntry->remarks ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Created By</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1"><?php echo e($bookletEntry->createdBy->name); ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Created At</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1"><?php echo e($bookletEntry->created_at->format('d M Y, h:i A')); ?></dd>
                </div>
            </dl>
        </div>

        <!-- Screenshots -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Screenshots</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500 mb-2">Front Page</p>
                    <?php if($bookletEntry->screenshot_front): ?>
                        <img src="<?php echo e(asset('storage/' . $bookletEntry->screenshot_front)); ?>"
                             alt="Front Page" class="w-full rounded-lg border border-gray-200">
                    <?php else: ?>
                        <div class="w-full h-40 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">No screenshot</div>
                    <?php endif; ?>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-2">Last Page</p>
                    <?php if($bookletEntry->screenshot_last): ?>
                        <img src="<?php echo e(asset('storage/' . $bookletEntry->screenshot_last)); ?>"
                             alt="Last Page" class="w-full rounded-lg border border-gray-200">
                    <?php else: ?>
                        <div class="w-full h-40 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">No screenshot</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Payment -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Payment</h3>
            <?php if($bookletEntry->payment): ?>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Status</p>
                        <?php if($bookletEntry->payment->status === 'paid'): ?>
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Paid</span>
                        <?php else: ?>
                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Unpaid</span>
                        <?php endif; ?>
                    </div>
                    <?php if($bookletEntry->payment->status === 'paid'): ?>
                        <div>
                            <p class="text-xs text-gray-500">Amount</p>
                            <p class="text-sm font-medium text-gray-800">₦<?php echo e(number_format($bookletEntry->payment->amount, 2)); ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Reference</p>
                            <p class="text-sm font-medium text-gray-800"><?php echo e($bookletEntry->payment->reference_number ?? '—'); ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Payment Date</p>
                            <p class="text-sm font-medium text-gray-800"><?php echo e($bookletEntry->payment->payment_date?->format('d M Y')); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p class="text-sm text-gray-400">No payment record found.</p>
            <?php endif; ?>
        </div>

        <!-- Vendor -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Vendor</h3>
            <p class="text-sm font-medium text-gray-800"><?php echo e($bookletEntry->vendor->name); ?></p>
            <?php $__currentLoopData = $bookletEntry->vendor->contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <p class="text-xs text-gray-500"><?php echo e($contact->phone); ?></p>
                    <p class="text-xs text-gray-500"><?php echo e($contact->email); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Provider -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Provider</h3>
            <p class="text-sm font-medium text-gray-800"><?php echo e($bookletEntry->provider->name); ?></p>
            <?php if($bookletEntry->provider->details): ?>
                <p class="text-xs text-gray-500 mt-2"><?php echo e($bookletEntry->provider->details); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HomePC\Desktop\peldarg-booklet-acquisition\resources\views/admin/booklets/show.blade.php ENDPATH**/ ?>