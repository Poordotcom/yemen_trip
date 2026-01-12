<?php
global $pdo;

// Fetch Data for Dropdowns
$companies = $pdo->query("SELECT id, name FROM companies")->fetchAll();
$vehicles = $pdo->query("SELECT id, plate_number, company_id FROM vehicles WHERE status = 'active'")->fetchAll();
$drivers = $pdo->query("SELECT id, license_number, company_id FROM drivers WHERE status = 'active'")->fetchAll(); // Should join user to get name
$cities = $pdo->query("SELECT * FROM cities")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = $_POST['company_id'];
    $driver_id = $_POST['driver_id'];
    $vehicle_id = $_POST['vehicle_id'];
    $origin_city_id = $_POST['origin_city_id'];
    $destination_city_id = $_POST['destination_city_id'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];
    $status = 'scheduled';

    $stmt = $pdo->prepare("INSERT INTO trips (company_id, driver_id, vehicle_id, origin_city_id, destination_city_id, departure_time, arrival_time, price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$company_id, $driver_id, $vehicle_id, $origin_city_id, $destination_city_id, $departure_time, $arrival_time, $price, $status])) {
        redirect(url('admin/trips'));
    } else {
        $error = "Failed to create trip.";
    }
}

ob_start();
?>

<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Add New Trip</h1>

    <form method="POST">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
                <select name="company_id" id="company_select" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Select Company</option>
                    <?php foreach ($companies as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Price (YER)</label>
                <input type="number" name="price" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Origin</label>
                <select name="origin_city_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <?php foreach ($cities as $c): ?>
                        <option value="<?php echo $c['id']; ?>">
                            <?php echo get_dir() == 'rtl' ? $c['name_ar'] : $c['name_en']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Destination</label>
                <select name="destination_city_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <?php foreach ($cities as $c): ?>
                        <option value="<?php echo $c['id']; ?>">
                            <?php echo get_dir() == 'rtl' ? $c['name_ar'] : $c['name_en']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Departure Time</label>
                <input type="datetime-local" name="departure_time" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Arrival Time (Est.)</label>
                <input type="datetime-local" name="arrival_time" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Vehicle</label>
                <select name="vehicle_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <?php foreach ($vehicles as $v): ?>
                        <option value="<?php echo $v['id']; ?>"><?php echo $v['plate_number']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Driver</label>
                <select name="driver_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <?php foreach ($drivers as $d): ?>
                        <option value="<?php echo $d['id']; ?>"><?php echo $d['license_number']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-primary hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Create Trip
            </button>
            <a href="<?php echo url('admin/trips'); ?>" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/app.php';
?>