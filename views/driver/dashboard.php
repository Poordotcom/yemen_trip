<?php
global $pdo;

$driver_user_id = $_SESSION['user_id'];

// Get Driver ID from User ID
$stmt = $pdo->prepare("SELECT id FROM drivers WHERE user_id = ?");
$stmt->execute([$driver_user_id]);
$driver = $stmt->fetch();

if (!$driver) {
    echo "Driver profile not found.";
    exit;
}

$driver_id = $driver['id'];

// Fetch Assigned Trips
$stmt = $pdo->prepare("
    SELECT t.*, 
           c.name as company_name,
           v.plate_number,
           city1.name_en as origin_en, city1.name_ar as origin_ar,
           city2.name_en as dest_en, city2.name_ar as dest_ar
    FROM trips t 
    JOIN companies c ON t.company_id = c.id
    JOIN vehicles v ON t.vehicle_id = v.id
    JOIN cities city1 ON t.origin_city_id = city1.id
    JOIN cities city2 ON t.destination_city_id = city2.id
    WHERE t.driver_id = ?
    ORDER BY t.departure_time ASC
");
$stmt->execute([$driver_id]);
$trips = $stmt->fetchAll();

ob_start();
?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">👨‍✈️ Driver Dashboard</h1>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">My Assigned Trips</h3>
    </div>

    <?php if (empty($trips)): ?>
        <div class="p-6 text-center text-gray-500">
            No trips assigned to you yet.
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($trips as $trip):
                        $origin = get_dir() == 'rtl' ? $trip['origin_ar'] : $trip['origin_en'];
                        $dest = get_dir() == 'rtl' ? $trip['dest_ar'] : $trip['dest_en'];
                    ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo date('Y-m-d H:i', strtotime($trip['departure_time'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo $origin . ' ➝ ' . $dest; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($trip['plate_number']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $trip['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                    <?php echo $trip['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>