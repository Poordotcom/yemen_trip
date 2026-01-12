<?php
// Fetch Stats
global $pdo;

// Total Users
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$total_users = $stmt->fetchColumn();

// Total Companies
$stmt = $pdo->query("SELECT COUNT(*) FROM companies");
$total_companies = $stmt->fetchColumn();

// Total Trips
$stmt = $pdo->query("SELECT COUNT(*) FROM trips");
$total_trips = $stmt->fetchColumn();

// Total Revenue (Paid Bookings)
$stmt = $pdo->query("SELECT SUM(total_price) FROM bookings WHERE status = 'paid'");
$total_revenue = $stmt->fetchColumn() ?: 0;

ob_start();
?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800"><?php echo __('dashboard'); ?></h1>
    <p class="text-gray-600">Welcome back, Admin.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4 rtl:ml-4 rtl:mr-0">
                👥
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Users</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo $total_users; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4 rtl:ml-4 rtl:mr-0">
                🏢
            </div>
            <div>
                <p class="text-gray-500 text-sm">Companies</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo $total_companies; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-500 mr-4 rtl:ml-4 rtl:mr-0">
                🚌
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Trips</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo $total_trips; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4 rtl:ml-4 rtl:mr-0">
                💰
            </div>
            <div>
                <p class="text-gray-500 text-sm">Revenue</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_revenue); ?> YER</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Companies -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">New Companies</h3>
            <a href="<?php echo url('admin/companies'); ?>" class="text-sm text-primary hover:underline">View All</a>
        </div>
        <div class="p-0">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM companies ORDER BY created_at DESC LIMIT 5");
                    while ($company = $stmt->fetch()):
                    ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($company['name']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($company['phone']); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Trips -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Recent Trips</h3>
            <a href="<?php echo url('admin/trips'); ?>" class="text-sm text-primary hover:underline">View All</a>
        </div>
        <div class="p-0">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    $stmt = $pdo->query("
                        SELECT t.*, 
                               c1.name_en as origin_en, c1.name_ar as origin_ar,
                               c2.name_en as dest_en, c2.name_ar as dest_ar
                        FROM trips t
                        JOIN cities c1 ON t.origin_city_id = c1.id
                        JOIN cities c2 ON t.destination_city_id = c2.id
                        ORDER BY t.created_at DESC LIMIT 5
                    ");
                    while ($trip = $stmt->fetch()):
                        $origin = get_dir() == 'rtl' ? $trip['origin_ar'] : $trip['origin_en'];
                        $dest = get_dir() == 'rtl' ? $trip['dest_ar'] : $trip['dest_en'];
                    ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo $origin . ' ➝ ' . $dest; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    <?php echo $trip['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>