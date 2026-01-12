<?php
global $pdo;

$id = $_GET['id'] ?? null;
if (!$id) redirect(url('admin/vehicles'));

// Fetch Vehicle
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) redirect(url('admin/vehicles'));

// Fetch Companies
$stmt = $pdo->query("SELECT id, name FROM companies");
$companies = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = $_POST['company_id'];
    $plate_number = $_POST['plate_number'];
    $model = $_POST['model'];
    $capacity = $_POST['capacity'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE vehicles SET company_id = ?, plate_number = ?, model = ?, capacity = ?, status = ? WHERE id = ?");
    if ($stmt->execute([$company_id, $plate_number, $model, $capacity, $status, $id])) {
        redirect(url('admin/vehicles'));
    } else {
        $error = "Failed to update vehicle.";
    }
}

ob_start();
?>

<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Vehicle</h1>

    <form method="POST">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
            <select name="company_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <?php foreach ($companies as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $vehicle['company_id'] ? 'selected' : ''; ?>>
                        <?php echo $c['name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Plate Number</label>
            <input type="text" name="plate_number" value="<?php echo htmlspecialchars($vehicle['plate_number']); ?>" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Model</label>
            <input type="text" name="model" value="<?php echo htmlspecialchars($vehicle['model']); ?>" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Capacity (Seats)</label>
            <input type="number" name="capacity" value="<?php echo htmlspecialchars($vehicle['capacity']); ?>" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <select name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="active" <?php echo $vehicle['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="maintenance" <?php echo $vehicle['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                <option value="inactive" <?php echo $vehicle['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-primary hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Update Vehicle
            </button>
            <a href="<?php echo url('admin/vehicles'); ?>" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/app.php';
?>