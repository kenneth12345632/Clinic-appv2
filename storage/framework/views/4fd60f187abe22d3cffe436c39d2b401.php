

<?php $__env->startSection('content'); ?>

<style>[x-cloak] { display: none !important; }</style>

<div class="p-8 bg-slate-50 min-h-screen" x-data="{ activeTab: 'all' }" x-cloak>
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-800">Health Services</h1>
        <p class="text-slate-500 mt-1">Free health services offered by the barangay clinic</p>
    </div>

    
    <div class="flex gap-4 mb-8">
        <button @click="activeTab = 'all'" 
                :class="activeTab === 'all' ? 'bg-slate-800 text-white shadow-lg' : 'bg-white text-slate-600 border border-slate-200'"
                class="px-6 py-2 rounded-full font-medium text-sm transition-all duration-200">
            All Services
        </button>
        
        <button @click="activeTab = 'active'" 
                :class="activeTab === 'active' ? 'bg-slate-800 text-white shadow-lg' : 'bg-white text-slate-600 border border-slate-200'"
                class="px-6 py-2 rounded-full font-medium text-sm transition-all duration-200">
            Active Today
        </button>

        <button @click="activeTab = 'stats'" 
                :class="activeTab === 'stats' ? 'bg-slate-800 text-white shadow-lg' : 'bg-white text-slate-600 border border-slate-200'"
                class="px-6 py-2 rounded-full font-medium text-sm transition-all duration-200">
            Statistics
        </button>
    </div>

    
    <div x-show="activeTab === 'all'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="<?php echo e($service['color']); ?> w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-lg">
                            <i class="fa-solid <?php echo e($service['icon']); ?> text-2xl"></i>
                        </div>
                        <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            <?php echo e($service['total']); ?> patients
                        </span>
                    </div>

                    <h3 class="text-2xl font-bold text-slate-800 mb-2"><?php echo e($service['name']); ?></h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6"><?php echo e($service['desc']); ?></p>

                    <div class="border-t border-slate-50 pt-4 space-y-3">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-400 font-medium">This Month:</span>
                            <span class="text-slate-800 font-bold"><?php echo e($service['month']); ?> patients</span>
                        </div>
                        <div class="flex flex-col text-sm">
                            <span class="text-slate-400 font-medium text-xs">Schedule:</span>
                            <span class="text-slate-800 font-bold mt-1"><?php echo e($service['schedule']); ?></span>
                        </div>
                    </div>
                </div>

                
               <a href="<?php echo e(route('services.show', $service['name'])); ?>" class="block w-full text-center px-6 py-3 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition">
    View Details
</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div x-show="activeTab === 'active'" x-transition class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
        <h2 class="text-xl font-bold text-slate-800 mb-6 px-4">Services Available Today</h2>
        <div class="space-y-2">
            <?php $hasActive = false; ?>
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(in_array($currentDay, $service['days'])): ?>
                    <?php $hasActive = true; ?>
                    <div class="flex items-center justify-between p-5 rounded-2xl hover:bg-slate-50 transition-all group">
                        <div class="flex items-center gap-5">
                            <div class="<?php echo e($service['color']); ?> w-12 h-12 rounded-xl flex items-center justify-center text-white shadow-lg">
                                <i class="fa-solid <?php echo e($service['icon']); ?> text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800"><?php echo e($service['name']); ?></h4>
                                <p class="text-slate-400 text-xs"><?php echo e($service['schedule']); ?></p>
                            </div>
                        </div>
                        <span class="px-4 py-1 bg-green-50 text-green-600 text-[10px] font-bold rounded-full uppercase border border-green-100">Active</span>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if(!$hasActive): ?>
                <div class="py-12 text-center">
                    <p class="text-slate-400">No services scheduled for today (<?php echo e($currentDay); ?>).</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div x-show="activeTab === 'stats'" x-transition class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
            <h2 class="text-xl font-bold text-slate-800 mb-8">Service Utilization</h2>
            <div class="space-y-8">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-600 font-medium"><?php echo e($service['name']); ?></span>
                            <span class="font-bold text-slate-800"><?php echo e($service['total']); ?></span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <?php 
                                // Calculate percentage (max 100%)
                                $percent = $service['total'] > 0 ? min(($service['total'] / 100) * 100, 100) : 0; 
                            ?>
                            <div class="<?php echo e($service['color']); ?> h-2 rounded-full transition-all duration-1000" 
     style="--pg-width: <?php echo e($percent); ?>%; width: var(--pg-width);">
</div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
            <h2 class="text-xl font-bold text-slate-800 mb-8">Monthly Activity</h2>
            <div class="divide-y divide-slate-50">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="py-5 flex justify-between items-center px-2">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full <?php echo e($service['color']); ?>"></div>
                            <span class="text-slate-600 font-medium"><?php echo e($service['name']); ?></span>
                        </div>
                        <span class="font-bold text-slate-800">
                            <?php echo e($service['month']); ?> 
                            <span class="text-slate-400 font-normal text-xs ml-1">enrolled</span>
                        </span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clinic-app\resources\views/services.blade.php ENDPATH**/ ?>