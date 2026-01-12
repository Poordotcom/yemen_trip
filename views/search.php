<?php
global $pdo;

$origin = $_GET['origin'] ?? '';
$destination = $_GET['destination'] ?? '';
$date = $_GET['date'] ?? '';

$query = "
    SELECT t.*, 
           c.name as company_name,
           city1.name_en as origin_en, city1.name_ar as origin_ar,
           city2.name_en as dest_en, city2.name_ar as dest_ar
    FROM trips t 
    JOIN companies c ON t.company_id = c.id
    JOIN cities city1 ON t.origin_city_id = city1.id
    JOIN cities city2 ON t.destination_city_id = city2.id
    WHERE t.status = 'scheduled'
";

$params = [];

if ($origin) {
    $query .= " AND city1.province_id = ?";
    $params[] = $origin;
}
if ($destination) {
    $query .= " AND city2.province_id = ?";
    $params[] = $destination;
}
if ($date) {
    $query .= " AND DATE(t.departure_time) = ?";
    $params[] = $date;
}

$query .= " ORDER BY t.departure_time ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$trips = $stmt->fetchAll();

ob_start();
?>

<div class="mb-6">
    <a href="<?php echo url('home'); ?>" class="text-primary hover:underline">← Back to Search</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Search Results</h1>
</div>

<?php if (empty($trips)): ?>
    <div class="bg-white p-8 rounded-lg shadow text-center">
        <p class="text-gray-500 text-lg">No trips found matching your criteria.</p>
        <a href="<?php echo url('home'); ?>" class="mt-4 inline-block bg-primary text-white px-4 py-2 rounded hover:bg-blue-700">Try Different Search</a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 gap-4">
        <?php foreach ($trips as $trip):
            $origin_name = get_dir() == 'rtl' ? $trip['origin_ar'] : $trip['origin_en'];
            $dest_name = get_dir() == 'rtl' ? $trip['dest_ar'] : $trip['dest_en'];
        ?>
            <div class="bg-white rounded-lg shadow p-6 flex flex-col md:flex-row justify-between items-center hover:shadow-md transition">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center mb-2">
                        <span class="text-xs font-bold bg-gray-200 text-gray-700 px-2 py-1 rounded mr-2 rtl:ml-2 rtl:mr-0"><?php echo htmlspecialchars($trip['company_name']); ?></span>
                        <span class="text-sm text-gray-500"><?php echo date('Y-m-d', strtotime($trip['departure_time'])); ?></span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900"><?php echo $origin_name . ' ➝ ' . $dest_name; ?></h3>
                    <p class="text-gray-600"><?php echo date('h:i A', strtotime($trip['departure_time'])); ?> - <?php echo date('h:i A', strtotime($trip['arrival_time'])); ?></p>
                </div>

                <div class="text-center md:text-right rtl:md:text-left">
                    <div class="text-2xl font-bold text-primary mb-2"><?php echo number_format($trip['price']); ?> YER</div>
                    <a href="<?php echo url('booking/create&trip_id=' . $trip['id']); ?>" class="inline-block bg-secondary text-white font-bold py-2 px-6 rounded hover:bg-yellow-600 transition">
                        <?php echo __('book_now'); ?>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/layouts/app.php';
?>