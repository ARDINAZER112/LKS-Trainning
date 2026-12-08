<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<section id="homepage" class="space-y-6 scroll-mt-10">
                    <div
                        class="border-b border-black pb-3 flex justify-between items-end"
                    >
                        <h1
                            data-testid="homepage-title"
                            class="text-xl font-bold uppercase tracking-tight"
                        >
                            Dashboard
                        </h1>
                    </div>

                    <!-- Stats Grid -->
                    <div
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"
                    >
                        <div class="border border-black p-4">
                            <p
                                class="text-xs uppercase tracking-wider text-stone-500 font-bold mb-1"
                            >
                                Total Tiket Terjual
                            </p>
                            <p
                                class="text-2xl font-bold"
                                data-testid="total-tickets-sold"
                            >
                                <?php echo e($paidTickets); ?>

                            </p>
                        </div>
                        <div class="border border-black p-4">
                            <p
                                class="text-xs uppercase tracking-wider text-stone-500 font-bold mb-1"
                            >
                                Sisa Kuota Total
                            </p>
                            <p
                                class="text-2xl font-bold"
                                data-testid="total-remaining-quota"
                            >
                                <?php echo e($remainingQuota); ?>

                            </p>
                        </div>
                        <div class="border border-black p-4">
                            <p
                                class="text-xs uppercase tracking-wider text-stone-500 font-bold mb-1"
                            >
                                Total Pendapatan
                            </p>
                            <p
                                class="text-2xl font-bold"
                                data-testid="total-revenue"
                            >
                                <?php echo e($revenue); ?>

                            </p>
                        </div>
                    </div>
                </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /run/media/ardianzer/Windows11_AtlasOS/Users/Ardinazer/Project/LKSTrainning/FWCTicketSystem/BACKEND/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>