<?php
global $pdo;

$id = $_GET['id'] ?? null;
if (!$id) redirect(url('admin/drivers'));

// Fetch Driver
$stmt = $pdo->prepare("SELECT * FROM drivers WHERE id = ?");
$stmt->execute([$id]);
$driver = $stmt->fetch();

if (!$driver) redirect(url('admin/drivers'));

// Fetch Companies
$stmt = $pdo->query("SELECT id, name FROM companies");
$companies = $stmt->fetchAll();

// Fetch Users
$stmt = $pdo->query("SELECT id, name, email FROM users");
$users = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $company_id = $_POST['company_id'];
    $license_number = $_POST['license_number'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE drivers SET user_id = ?, company_id = ?, license_number = ?, status = ? WHERE id = ?");
    if ($stmt->execute([$user_id, $company_id, $license_number, $status, $id])) {
        redirect(url('admin/drivers'));
    } else {
        $error = "Failed to update driver.";
    }
}

ob_start();
?>

<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Driver</h1>

    <form method="POST">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">User Account</label>
            <select name="user_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <?php foreach ($users as $u): ?>
                    <option value="<?php echo $u['id']; ?>" <?php echo $u['id'] == $driver['user_id'] ? 'selected' : ''; ?>>
                        <?php echo $u['name'] . ' (' . $u['email'] . ')'; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
            <select name="company_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <?php foreach ($companies as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $driver['company_id'] ? 'selected' : ''; ?>>
                        <?php echo $c['name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">License Number</label>
            <input type="text" name="license_number" value="<?php echo htmlspecialchars($driver['license_number']); ?>" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <select name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="active" <?php echo $driver['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $driver['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                <option value="suspended" <?php echo $driver['status'] == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
            </select>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-primary hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Update Driver
            </button>
            <a href="<?php echo url('admin/drivers'); ?>" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/app.php';
?>