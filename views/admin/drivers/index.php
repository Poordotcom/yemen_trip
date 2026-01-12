<?php
global $pdo;

// Handle Delete
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM drivers WHERE id = ?");
    $stmt->execute([$_POST['delete_id']]);
    $success = "Driver deleted successfully.";
}

// Fetch Drivers
$stmt = $pdo->query("
    SELECT d.*, u.name as driver_name, u.email, c.name as company_name 
    FROM drivers d 
    JOIN users u ON d.user_id = u.id 
    JOIN companies c ON d.company_id = c.id 
    ORDER BY d.created_at DESC
");
$drivers = $stmt->fetchAll();

ob_start();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><?php echo __('drivers'); ?></h1>
    <a href="<?php echo url('admin/drivers/create'); ?>" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Driver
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
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">License</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php foreach ($drivers as $driver): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="ml-4 rtl:mr-4 rtl:ml-0">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($driver['driver_name']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($driver['email']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($driver['company_name']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($driver['license_number']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $driver['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo $driver['status']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="<?php echo url('admin/drivers/edit&id=' . $driver['id']); ?>" class="text-indigo-600 hover:text-indigo-900 mr-3 rtl:ml-3 rtl:mr-0"><?php echo __('edit'); ?></a>
                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="delete_id" value="<?php echo $driver['id']; ?>">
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