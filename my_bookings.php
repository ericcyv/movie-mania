<?php
/**
 * My Bookings Page - Movie Mania
 * Shows user's booking history with seat diagrams
 */
session_start();

$pageTitle = 'My Bookings';
$showBackButton = true;

require_once 'includes/db.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

// Fetch user bookings
$bookings = [];
$user = mysqli_real_escape_string($con, $_SESSION['name']);
$qry = "SELECT * FROM bookings WHERE username='$user' ORDER BY id DESC";
$result = mysqli_query($con, $qry);
while ($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}

require_once 'includes/header.php';
?>

<style>
    .bookings-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: var(--spacing-xl);
    }

    .page-header {
        margin-bottom: var(--spacing-2xl);
    }

    .page-header h1 {
        font-size: 2rem;
        margin-bottom: var(--spacing-sm);
    }

    .page-header p {
        color: var(--text-muted);
    }

    .bookings-list {
        display: flex;
        flex-direction: column;
        gap: var(--spacing-xl);
    }

    .booking-card {
        background: var(--bg-card);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-xl);
        overflow: hidden;
        animation: fadeInUp 0.5s ease;
    }

    .booking-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--spacing-lg);
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    }

    .booking-movie-title {
        font-size: 1.25rem;
        font-weight: 700;
    }

    .booking-id {
        font-size: 0.75rem;
        background: rgba(255, 255, 255, 0.2);
        padding: 4px 12px;
        border-radius: 20px;
    }

    .booking-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--spacing-xl);
        padding: var(--spacing-xl);
    }

    @media (max-width: 768px) {
        .booking-body {
            grid-template-columns: 1fr;
        }
    }

    /* Booking Details */
    .booking-details {
        display: flex;
        flex-direction: column;
        gap: var(--spacing-md);
    }

    .detail-row {
        display: flex;
        align-items: flex-start;
        gap: var(--spacing-md);
    }

    .detail-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(102, 126, 234, 0.1);
        border-radius: var(--radius-md);
        color: var(--primary);
        flex-shrink: 0;
    }

    .detail-content {
        flex: 1;
    }

    .detail-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 2px;
    }

    .detail-value {
        font-weight: 600;
        font-size: 1rem;
    }

    /* Seat Diagram */
    .seat-diagram {
        background: var(--bg-secondary);
        border-radius: var(--radius-lg);
        padding: var(--spacing-lg);
    }

    .seat-diagram h4 {
        text-align: center;
        margin-bottom: var(--spacing-lg);
        color: var(--text-muted);
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .screen {
        background: linear-gradient(90deg, transparent, var(--primary), transparent);
        height: 4px;
        border-radius: 10px;
        margin-bottom: var(--spacing-xl);
        position: relative;
    }

    .screen::after {
        content: 'SCREEN';
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.65rem;
        color: var(--text-muted);
        letter-spacing: 0.2em;
    }

    .seat-grid {
        display: grid;
        grid-template-columns: repeat(10, 1fr);
        gap: 6px;
        max-width: 300px;
        margin: 0 auto;
    }

    .seat {
        aspect-ratio: 1;
        background: var(--bg-card);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.6rem;
        color: var(--text-muted);
    }

    .seat.booked {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border-color: var(--primary);
        color: white;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
    }

    .seat-legend {
        display: flex;
        justify-content: center;
        gap: var(--spacing-xl);
        margin-top: var(--spacing-lg);
        font-size: 0.75rem;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
    }

    .legend-box {
        width: 16px;
        height: 16px;
        border-radius: 3px;
    }

    .legend-box.available {
        background: var(--bg-card);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .legend-box.your-seat {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    }

    /* Price Summary */
    .price-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--spacing-lg);
        background: rgba(16, 185, 129, 0.1);
        border-top: 1px solid rgba(16, 185, 129, 0.2);
    }

    .price-label {
        font-weight: 500;
    }

    .price-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: #10b981;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--bg-card);
        border-radius: var(--radius-xl);
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--text-muted);
        margin-bottom: var(--spacing-lg);
    }

    .empty-state h2 {
        margin-bottom: var(--spacing-sm);
    }

    .empty-state p {
        color: var(--text-muted);
        margin-bottom: var(--spacing-xl);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="bookings-page">
    <div class="page-header">
        <h1><i class="fas fa-ticket-alt text-gradient"></i> My Bookings</h1>
        <p>View your booking history and reserved seats</p>
    </div>

    <?php if (count($bookings) > 0): ?>
        <div class="bookings-list">
            <?php foreach ($bookings as $index => $booking):
                // Parse seats
                $seats = explode(' ', trim($booking['seats']));
                $seats = array_filter($seats); // Remove empty values
                ?>
                <div class="booking-card" style="animation-delay: <?php echo $index * 0.1; ?>s">
                    <div class="booking-header">
                        <span class="booking-movie-title">
                            <i class="fas fa-film"></i>
                            <?php echo e($booking['movie']); ?>
                        </span>
                        <span class="booking-id">ID: #
                            <?php echo e($booking['id']); ?>
                        </span>
                    </div>

                    <div class="booking-body">
                        <div class="booking-details">
                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="detail-content">
                                    <div class="detail-label">Theatre</div>
                                    <div class="detail-value">
                                        <?php echo e($booking['theatre']); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="detail-content">
                                    <div class="detail-label">Location</div>
                                    <div class="detail-value">
                                        <?php echo e($booking['location']); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div class="detail-content">
                                    <div class="detail-label">Date & Time</div>
                                    <div class="detail-value">
                                        <?php echo e($booking['date']); ?> at
                                        <?php echo e($booking['movie_time']); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-chair"></i>
                                </div>
                                <div class="detail-content">
                                    <div class="detail-label">Reserved Seats</div>
                                    <div class="detail-value">
                                        <?php foreach ($seats as $seat): ?>
                                            <span
                                                style="display: inline-block; padding: 4px 10px; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); border-radius: 6px; margin: 2px; font-size: 0.875rem;">
                                                <?php echo e($seat); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="seat-diagram">
                            <h4>Your Seat Location</h4>
                            <div class="screen"></div>
                            <div class="seat-grid">
                                <?php
                                // Generate seat grid (A1-J10)
                                $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
                                foreach ($rows as $row) {
                                    for ($col = 1; $col <= 10; $col++) {
                                        $seatId = $row . $col;
                                        $isBooked = in_array($seatId, $seats);
                                        ?>
                                        <div class="seat <?php echo $isBooked ? 'booked' : ''; ?>">
                                            <?php echo $seatId; ?>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                            <div class="seat-legend">
                                <div class="legend-item">
                                    <div class="legend-box available"></div>
                                    <span>Other Seats</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-box your-seat"></div>
                                    <span>Your Seats</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="price-summary">
                        <span class="price-label">
                            <i class="fas fa-receipt"></i> Total Amount Paid
                        </span>
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <span class="price-amount">RM
                                <?php echo e($booking['amount']); ?>
                            </span>
                            <a href="print_ticket.php?id=<?php echo e($booking['id']); ?>" class="btn btn-primary"
                                style="padding: 10px 20px; font-size: 14px;">
                                <i class="fas fa-print"></i> Print Ticket
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-ticket-alt"></i>
            <h2>No Bookings Yet</h2>
            <p>You haven't made any bookings. Start by booking your favorite movie!</p>
            <a href="booking.php" class="btn btn-primary btn-lg">
                <i class="fas fa-ticket"></i> Book Now
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>