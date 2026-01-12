<?php
global $pdo;

// Handle Delete
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM trips WHERE id = ?");
    $stmt->execute([$_POST['delete_id']]);
    $success = "Trip deleted successfully.";
}

// Fetch Trips
$stmt = $pdo->query("
    SELECT t.*, 
           c.name as company_name,
           v.plate_number,
           d.license_number,
           city1.name_en as origin_en, city1.name_ar as origin_ar,
           city2.name_en as dest_en, city2.name_ar as dest_ar
    FROM trips t 
    JOIN companies c ON t.company_id = c.id
    JOIN vehicles v ON t.vehicle_id = v.id
    JOIN drivers d ON t.driver_id = d.id
    JOIN cities city1 ON t.origin_city_id = city1.id
    JOIN cities city2 ON t.destination_city_id = city2.id
    ORDER BY t.departure_time DESC
");
$trips = $stmt->fetchAll();

ob_start();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><?php echo __('trips'); ?></h1>
    <a href="<?php echo url('admin/trips/create'); ?>" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Trip
    </a>
</div>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Time</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php foreach ($trips as $trip):
                $origin = get_dir() == 'rtl' ? $trip['origin_ar'] : $trip['origin_en'];
                $dest = get_dir() == 'rtl' ? $trip['dest_ar'] : $trip['dest_en'];
            ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <?php echo $origin . ' ➝ ' . $dest; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo date('Y-m-d H:i', strtotime($trip['departure_time'])); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($trip['company_name']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($trip['plate_number']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo number_format($trip['price']); ?> YER
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $trip['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                            <?php echo $trip['status']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="<?php echo url('admin/trips/edit&id=' . $trip['id']); ?>" class="text-indigo-600 hover:text-indigo-900 mr-3 rtl:ml-3 rtl:mr-0"><?php echo __('edit'); ?></a>
                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="delete_id" value="<?php echo $trip['id']; ?>">
                            <button type="submit" class="text-red-600 hover:text-red-900"><?php echo __('delete'); ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/app.php';
?>