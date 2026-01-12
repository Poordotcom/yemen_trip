<?php
global $pdo;

if (!auth()) redirect(url('login'));

$user_id = $_SESSION['user_id'];

// Fetch Bookings
$stmt = $pdo->prepare("
    SELECT b.*, 
           t.departure_time, t.price,
           c.name as company_name,
           city1.name_en as origin_en, city1.name_ar as origin_ar,
           city2.name_en as dest_en, city2.name_ar as dest_ar
    FROM bookings b
    JOIN trips t ON b.trip_id = t.id
    JOIN companies c ON t.company_id = c.id
    JOIN cities city1 ON t.origin_city_id = city1.id
    JOIN cities city2 ON t.destination_city_id = city2.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();

ob_start();
?>

<h1 class="text-2xl font-bold text-gray-800 mb-6"><?php echo __('my_bookings'); ?></h1>

<?php if (empty($bookings)): ?>
    <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
        You have no bookings yet. <a href="<?php echo url('home'); ?>" class="text-primary hover:underline">Book a trip now</a>.
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 gap-4">
        <?php foreach ($bookings as $booking):
            $origin = get_dir() == 'rtl' ? $booking['origin_ar'] : $booking['origin_en'];
            $dest = get_dir() == 'rtl' ? $booking['dest_ar'] : $booking['dest_en'];
        ?>
            <div class="bg-white rounded-lg shadow p-6 flex flex-col md:flex-row justify-between items-center border-r-4 <?php echo $booking['status'] == 'confirmed' ? 'border-green-500' : 'border-gray-300'; ?>">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-lg font-bold text-gray-900"><?php echo $origin . ' ➝ ' . $dest; ?></h3>
                    <p class="text-gray-600"><?php echo date('l, d M Y - h:i A', strtotime($booking['departure_time'])); ?></p>
                    <p class="text-sm text-gray-500 mt-1">Company: <?php echo htmlspecialchars($booking['company_name']); ?></p>
                </div>

                <div class="text-center md:text-right rtl:md:text-left">
                    <div class="text-2xl font-bold text-primary mb-1"><?php echo number_format($booking['total_price']); ?> YER</div>
                    <div class="text-sm text-gray-500 mb-2">Seat: <span class="font-bold text-gray-800"><?php echo $booking['seat_number']; ?></span></div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 uppercase">
                        <?php echo $booking['status']; ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>