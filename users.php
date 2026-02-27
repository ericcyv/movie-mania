<?php
/**
 * Admin - Users Management - Movie Mania
 */
session_start();
$pageTitle = 'Users';

include('dbcon.php');

// Get all users with their bookings count
$users = [];
$qry = "SELECT u.*, COUNT(b.id) as booking_count 
        FROM users u 
        LEFT JOIN bookings b ON u.username = b.username 
        GROUP BY u.username 
        ORDER BY u.username ASC";
$result = mysqli_query($con, $qry);
while ($row = mysqli_fetch_assoc($result)) {
	$users[] = $row;
}

require_once 'includes/admin_header.php';
?>

<div class="card">
	<div class="card-header">
		<h2 class="card-title"><i class="fas fa-users"></i> Registered Users</h2>
		<span class="badge badge-success"><?php echo count($users); ?> users</span>
	</div>

	<?php if (count($users) > 0): ?>
		<table class="data-table">
			<thead>
				<tr>
					<th>#</th>
					<th>Username</th>
					<th>Email</th>
					<th>Bookings</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($users as $index => $user): ?>
					<tr>
						<td><?php echo $index + 1; ?></td>
						<td>
							<div style="display: flex; align-items: center; gap: 12px;">
								<div
									style="width: 36px; height: 36px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">
									<?php echo strtoupper(substr($user['username'], 0, 1)); ?>
								</div>
								<strong><?php echo htmlspecialchars($user['username']); ?></strong>
							</div>
						</td>
						<td><?php echo htmlspecialchars($user['email']); ?></td>
						<td>
							<span class="badge badge-<?php echo $user['booking_count'] > 0 ? 'success' : 'warning'; ?>">
								<?php echo $user['booking_count']; ?> bookings
							</span>
						</td>
						<td>
							<button class="btn-icon edit"
								onclick="viewUserBookings('<?php echo htmlspecialchars($user['username']); ?>')">
								<i class="fas fa-eye"></i>
							</button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php else: ?>
		<div class="empty-state">
			<i class="fas fa-users-slash"></i>
			<h3>No Users Found</h3>
			<p>Users will appear here when they register</p>
		</div>
	<?php endif; ?>
</div>

<!-- User Bookings Modal -->
<div class="modal-overlay" id="userBookingsModal">
	<div class="modal-content">
		<div class="modal-header">
			<h3 class="modal-title">User Bookings</h3>
			<button class="modal-close" onclick="closeModal('userBookingsModal')">
				<i class="fas fa-times"></i>
			</button>
		</div>
		<div class="modal-body" id="userBookingsContent">
			<!-- Content will be loaded dynamically -->
		</div>
	</div>
</div>

<script>
	function viewUserBookings(username) {
		// For simplicity, we'll show an alert. In production, you'd fetch via AJAX
		alert('Viewing bookings for: ' + username);
	}
</script>

<?php require_once 'includes/admin_footer.php'; ?>