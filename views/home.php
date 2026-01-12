<?php
// Fetch provinces for search
global $pdo;
$stmt = $pdo->query("SELECT * FROM provinces");
$provinces = $stmt->fetchAll();

ob_start();
?>

<div class="bg-white rounded-lg shadow-lg p-6 mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-4"><?php echo __('welcome'); ?> <?php echo __('app_name'); ?></h1>
    <p class="text-gray-600 mb-6">Book your inter-city ground transport easily.</p>

    <!-- Search Form -->
    <form action="<?php echo url('search'); ?>" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="hidden" name="page" value="search">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"><?php echo __('origin'); ?></label>
            <select name="origin" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary p-2 border">
                <option value="">Select Origin</option>
                <?php foreach ($provinces as $p): ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo get_dir() == 'rtl' ? $p['name_ar'] : $p['name_en']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"><?php echo __('destination'); ?></label>
            <select name="destination" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary p-2 border">
                <option value="">Select Destination</option>
                <?php foreach ($provinces as $p): ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo get_dir() == 'rtl' ? $p['name_ar'] : $p['name_en']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"><?php echo __('date'); ?></label>
            <input type="date" name="date" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary p-2 border">
        </div>

        <div class="flex items-end">
            <button type="submit" class="w-full bg-primary text-white p-2 rounded-md hover:bg-blue-700 transition">
                <?php echo __('search'); ?>
            </button>
        </div>
    </form>
</div>

<!-- Featured / Recent Trips (Placeholder) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Example Card -->
    <div class="bg-white rounded-lg shadow p-4 border-t-4 border-secondary">
        <div class="flex justify-between items-start mb-2">
            <h3 class="font-bold text-lg">Sana'a ➝ Aden</h3>
            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Scheduled</span>
        </div>
        <p class="text-gray-600 text-sm mb-4">Al-Burraq Transport</p>
        <div class="flex justify-between items-center">
            <span class="text-primary font-bold text-xl">15,000 YER</span>
            <button class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-800 py-1 px-3 rounded">
                <?php echo __('view'); ?>
            </button>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layouts/app.php';
?>