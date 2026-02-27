<?php
/**
 * Admin - Bookings Management - Movie Mania
 */
session_start();
$pageTitle = 'Bookings';

include('dbcon.php');

// Get all bookings
$bookings = [];
$qry = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($con, $qry);
while ($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}

// Calculate stats
$totalRevenue = 0;
$todayBookings = 0;
$today = date("d-m-Y");
foreach ($bookings as $booking) {
    $totalRevenue += $booking['amount'];
    if ($booking['date'] === $today) {
        $todayBookings++;
    }
}

require_once 'includes/admin_header.php';
?>

<!-- Stats Row -->
<div class="stats-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
            <i class="fas fa-ticket-alt"></i>
        </div>
        <div class="stat-info">
            <h3>
                <?php echo count($bookings); ?>
            </h3>
            <p>Total Bookings</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div class="stat-info">
            <h3>
                <?php echo $todayBookings; ?>
            </h3>
            <p>Today's Bookings</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <h3>RM
                <?php echo number_format($totalRevenue, 2); ?>
            </h3>
            <p>Total Revenue</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-ticket-alt"></i> All Bookings</h2>
        <span class="badge badge-success">
            <?php echo count($bookings); ?> records
        </span>
    </div>

    <?php if (count($bookings) > 0): ?>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Movie</th>
                        <th>Theatre</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Seats</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $index => $booking): ?>
                        <tr>
                            <td>
                                <?php echo $index + 1; ?>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div
                                        style="width: 32px; height: 32px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.75rem;">
                                        <?php echo strtoupper(substr($booking['username'], 0, 1)); ?>
                                    </div>
                                    <strong>
                                        <?php echo htmlspecialchars($booking['username']); ?>
                                    </strong>
                                </div>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($booking['movie']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($booking['theatre']); ?>
                            </td>
                            <td>
                                <span class="badge badge-warning">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo htmlspecialchars($booking['location']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($booking['date']); ?>
                            </td>
                            <td>
                                <span class="badge badge-success">
                                    <i class="fas fa-clock"></i>
                                    <?php echo htmlspecialchars($booking['movie_time']); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $seats = explode(' ', $booking['seats']);
                                foreach ($seats as $seat): ?>
                                    <span
                                        style="display: inline-block; padding: 2px 6px; background: rgba(99, 102, 241, 0.2); border: 1px solid #6366f1; border-radius: 4px; font-size: 0.7rem; margin: 1px;">
                                        <?php echo htmlspecialchars($seat); ?>
                                    </span>
                                <?php endforeach; ?>
                            </td>
                            <td style="font-weight: 600; color: #10b981;">RM
                                <?php echo htmlspecialchars($booking['amount']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>No Bookings Yet</h3>
            <p>Bookings will appear here when users make reservations</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/admin_footer.php'; ?>