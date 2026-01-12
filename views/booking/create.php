<?php
global $pdo;

$trip_id = $_GET['trip_id'] ?? null;
if (!$trip_id) redirect(url('home'));

// Fetch Trip Details
$stmt = $pdo->prepare("
    SELECT t.*, 
           c.name as company_name,
           v.capacity,
           city1.name_en as origin_en, city1.name_ar as origin_ar,
           city2.name_en as dest_en, city2.name_ar as dest_ar
    FROM trips t 
    JOIN companies c ON t.company_id = c.id
    JOIN vehicles v ON t.vehicle_id = v.id
    JOIN cities city1 ON t.origin_city_id = city1.id
    JOIN cities city2 ON t.destination_city_id = city2.id
    WHERE t.id = ?
");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch();

if (!$trip) redirect(url('home'));

// Fetch Booked Seats
$stmt = $pdo->prepare("SELECT seat_number FROM bookings WHERE trip_id = ? AND status != 'cancelled'");
$stmt->execute([$trip_id]);
$booked_seats = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Handle Booking Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!auth()) redirect(url('login'));

    $seat_number = $_POST['seat_number'];
    $user_id = $_SESSION['user_id'];

    // Validate seat availability
    if (in_array($seat_number, $booked_seats)) {
        $error = "Seat already booked.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO bookings (trip_id, user_id, seat_number, status, total_price) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$trip_id, $user_id, $seat_number, 'confirmed', $trip['price']])) {
            redirect(url('user/bookings'));
        } else {
            $error = "Booking failed.";
        }
    }
}

$origin = get_dir() == 'rtl' ? $trip['origin_ar'] : $trip['origin_en'];
$dest = get_dir() == 'rtl' ? $trip['dest_ar'] : $trip['dest_en'];

ob_start();
?>

<div class="max-w-4xl mx-auto bg-white rounded-lg shadow overflow-hidden">
    <div class="bg-primary px-6 py-4 text-white">
        <h1 class="text-2xl font-bold">Book Trip: <?php echo $origin . ' ➝ ' . $dest; ?></h1>
        <p class="text-blue-100"><?php echo date('l, d M Y - h:i A', strtotime($trip['departure_time'])); ?></p>
    </div>

    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Trip Details -->
        <div>
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Trip Details</h2>
            <div class="space-y-3 text-gray-600">
                <p><strong>Company:</strong> <?php echo htmlspecialchars($trip['company_name']); ?></p>
                <p><strong>Price:</strong> <span class="text-green-600 font-bold text-lg"><?php echo number_format($trip['price']); ?> YER</span></p>
                <p><strong>Vehicle Capacity:</strong> <?php echo $trip['capacity']; ?> Seats</p>
                <p><strong>Estimated Arrival:</strong> <?php echo date('h:i A', strtotime($trip['arrival_time'])); ?></p>
            </div>
        </div>

        <!-- Seat Selection -->
        <div>
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Select Seat</h2>

            <form method="POST">
                <div class="grid grid-cols-4 gap-2 mb-6">
                    <?php for ($i = 1; $i <= $trip['capacity']; $i++): ?>
                        <?php $is_booked = in_array($i, $booked_seats); ?>
                        <label class="relative">
                            <input type="radio" name="seat_number" value="<?php echo $i; ?>" <?php echo $is_booked ? 'disabled' : 'required'; ?> class="peer sr-only">
                            <div class="h-10 w-10 flex items-center justify-center rounded cursor-pointer border 
                                <?php echo $is_booked ? 'bg-red-200 text-red-800 cursor-not-allowed' : 'bg-gray-100 hover:bg-blue-100 peer-checked:bg-primary peer-checked:text-white'; ?>">
                                <?php echo $i; ?>
                            </div>
                        </label>
                    <?php endfor; ?>
                </div>

                <div class="flex gap-4 text-sm text-gray-500 mb-6">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-gray-100 border mr-2"></div> Available
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-primary mr-2"></div> Selected
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-200 mr-2"></div> Booked
                    </div>
                </div>

                <button type="submit" class="w-full bg-secondary text-white font-bold py-3 px-4 rounded hover:bg-yellow-600 transition">
                    Confirm Booking
                </button>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>