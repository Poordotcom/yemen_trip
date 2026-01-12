<?php
global $pdo;

// Handle Delete
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM companies WHERE id = ?");
    $stmt->execute([$_POST['delete_id']]);
    $success = "Company deleted successfully.";
}

// Fetch Companies
$stmt = $pdo->query("SELECT c.*, u.name as owner_name FROM companies c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
$companies = $stmt->fetchAll();

ob_start();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><?php echo __('companies'); ?></h1>
    <a href="<?php echo url('admin/companies/create'); ?>" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Company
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
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php foreach ($companies as $company): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="ml-4 rtl:mr-4 rtl:ml-0">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($company['name']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($company['address']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($company['owner_name']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($company['phone']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="<?php echo url('admin/companies/edit&id=' . $company['id']); ?>" class="text-indigo-600 hover:text-indigo-900 mr-3 rtl:ml-3 rtl:mr-0"><?php echo __('edit'); ?></a>
                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="delete_id" value="<?php echo $company['id']; ?>">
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