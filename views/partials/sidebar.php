<aside class="w-64 bg-gray-800 text-white min-h-screen hidden md:block">
    <div class="p-4">
        <h2 class="text-xl font-semibold mb-4 text-gray-400"><?php echo __('dashboard'); ?></h2>
        <nav class="space-y-2">
            <?php if (has_role('admin')): ?>
                <a href="<?php echo url('admin/dashboard'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 <?php echo strpos($_GET['page'] ?? '', 'admin/dashboard') !== false ? 'bg-gray-700' : ''; ?>">
                    📊 <?php echo __('dashboard'); ?>
                </a>
                <a href="<?php echo url('admin/companies'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                    🏢 <?php echo __('companies'); ?>
                </a>
                <a href="<?php echo url('admin/drivers'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                    👨‍✈️ <?php echo __('drivers'); ?>
                </a>
                <a href="<?php echo url('admin/vehicles'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                    🚌 <?php echo __('vehicles'); ?>
                </a>
                <a href="<?php echo url('admin/trips'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                    📍 <?php echo __('trips'); ?>
                </a>
            <?php elseif (has_role('driver')): ?>
                <a href="<?php echo url('driver/dashboard'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                    📅 <?php echo __('trips'); ?>
                </a>
            <?php else: ?>
                <a href="<?php echo url('home'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                    🏠 <?php echo __('home'); ?>
                </a>
                <a href="<?php echo url('user/bookings'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                    🎟 <?php echo __('my_bookings'); ?>
                </a>
            <?php endif; ?>
        </nav>
    </div>
</aside>