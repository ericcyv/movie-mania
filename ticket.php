<?php
/**
 * Seat Selection Page - Movie Mania
 * Interactive seat map for ticket booking
 */
session_start();
require_once 'includes/db.php';

date_default_timezone_set('Asia/Kolkata');

// Check if we have required session data
if (!isset($_SESSION['theatre_n']) || !isset($_SESSION['timer'])) {
    header('location:booking.php');
    exit();
}

$theatre = $_SESSION['theatre_n'];
$showtime = $_SESSION['timer'];
$movie = $_SESSION['movie_n'];
$location = $_SESSION['location'];

// Get timing info
$qry = "SELECT * FROM timings WHERE Theatre_Name='$theatre' AND showtime='$showtime'";
$result = mysqli_query($con, $qry);
$timingInfo = mysqli_fetch_assoc($result);

if (!$timingInfo || $timingInfo['seats'] <= 0) {
    $allSeatsBooked = true;
} else {
    $allSeatsBooked = false;
    $_SESSION['seats'] = $timingInfo['seats'];
    
    // Get already booked seats
    $today = date("d-m-Y");
    $qry = "SELECT seats FROM bookings 
            WHERE theatre='$theatre' AND movie_time='$showtime' 
            AND movie='$movie' AND date='$today' AND location='$location'";
    $result = mysqli_query($con, $qry);
    
    $bookedSeats = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $seats = explode(" ", $row['seats']);
        $bookedSeats = array_merge($bookedSeats, $seats);
    }
}

// Page config
$pageTitle = 'Select Seats';
$showBackButton = true;

// Handle seat confirmation
if (isset($_POST['submit_seat']) && isset($_POST['a'])) {
    $selectedSeats = $_POST['a'];
    $amount = 0;
    
    foreach ($selectedSeats as $seat) {
        $row = substr($seat, 0, 1);
        if (in_array($row, ['A', 'B', 'C', 'D', 'E'])) {
            $amount += $timingInfo['ticket_rate_Gold'];
        } else {
            $amount += $timingInfo['ticket_rate_Silver'];
        }
    }
    
    $_SESSION['seatings'] = $selectedSeats;
    $_SESSION['amt'] = $amount;
    $showConfirmation = true;
}

require_once 'includes/header.php';
?>

<style>
    .seat-selection-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .booking-info {
        display: flex;
        flex-wrap: wrap;
        gap: var(--spacing-md);
        justify-content: center;
        margin-bottom: var(--spacing-xl);
    }
    
    .info-chip {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
        padding: var(--spacing-sm) var(--spacing-lg);
        background: var(--bg-card);
        border-radius: var(--radius-full);
        font-size: 0.875rem;
    }
    
    .info-chip i {
        color: var(--primary);
    }
    
    .info-chip.price {
        background: linear-gradient(135deg, var(--gold) 0%, #b8860b 100%);
        color: white;
    }
    
    .info-chip.price i {
        color: white;
    }
    
    /* Seat Selection Card */
    .selection-card {
        background: var(--bg-card);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-xl);
        padding: var(--spacing-xl);
    }
    
    /* Number Input */
    .seat-count-section {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: var(--spacing-lg);
        margin-bottom: var(--spacing-2xl);
        padding: var(--spacing-lg);
        background: rgba(255, 255, 255, 0.03);
        border-radius: var(--radius-lg);
    }
    
    .seat-count-section label {
        font-weight: 500;
    }
    
    .seat-count-input {
        width: 80px;
        padding: var(--spacing-sm) var(--spacing-md);
        background: var(--bg-card);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: var(--radius-md);
        color: var(--text-primary);
        font-size: 1.25rem;
        text-align: center;
    }
    
    .seat-count-input:focus {
        outline: none;
        border-color: var(--primary);
    }
    
    .start-btn {
        padding: var(--spacing-sm) var(--spacing-xl);
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border: none;
        border-radius: var(--radius-md);
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition-normal);
    }
    
    .start-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }
    
    /* Seat Legend */
    .seat-legend {
        display: flex;
        justify-content: center;
        gap: var(--spacing-xl);
        margin-bottom: var(--spacing-xl);
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
        font-size: 0.875rem;
        color: var(--text-secondary);
    }
    
    .legend-box {
        width: 24px;
        height: 24px;
        border-radius: 6px;
    }
    
    .legend-box.available {
        background: var(--bg-card);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }
    
    .legend-box.selected {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    }
    
    .legend-box.booked {
        background: var(--error);
    }
    
    /* Seat Map */
    .seat-map-container {
        overflow-x: auto;
        padding: var(--spacing-md);
    }
    
    .seat-map {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--spacing-sm);
        min-width: fit-content;
    }
    
    .seat-section-label {
        width: 100%;
        text-align: center;
        padding: var(--spacing-sm);
        font-weight: 600;
        margin: var(--spacing-md) 0 var(--spacing-sm);
    }
    
    .seat-section-label.gold {
        color: var(--gold);
    }
    
    .seat-section-label.silver {
        color: #c0c0c0;
    }
    
    .seat-row {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .row-label {
        width: 30px;
        text-align: center;
        font-weight: 600;
        color: var(--text-secondary);
    }
    
    .seat-gap {
        width: 30px;
    }
    
    .seat {
        position: relative;
        width: 36px;
        height: 36px;
    }
    
    .seat input {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    .seat label {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: var(--bg-card);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px 8px 12px 12px;
        font-size: 0.65rem;
        color: var(--text-muted);
        cursor: pointer;
        transition: var(--transition-fast);
    }
    
    .seat input:not(:disabled):hover + label {
        border-color: var(--primary);
        transform: scale(1.1);
    }
    
    .seat input:checked + label {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border-color: transparent;
        color: white;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .seat input:disabled + label {
        background: var(--error);
        border-color: transparent;
        color: white;
        cursor: not-allowed;
        opacity: 0.8;
    }
    
    .seat-numbers {
        display: flex;
        gap: 6px;
        margin-left: 30px;
        margin-bottom: var(--spacing-sm);
    }
    
    .seat-num {
        width: 36px;
        text-align: center;
        font-size: 0.75rem;
        color: var(--text-muted);
    }
    
    /* Screen */
    .screen {
        width: 70%;
        margin: var(--spacing-2xl) auto var(--spacing-lg);
        padding: var(--spacing-sm);
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border-radius: 50% 50% 0 0 / 100% 100% 0 0;
        text-align: center;
        font-weight: 600;
        color: white;
        box-shadow: 0 -10px 30px rgba(102, 126, 234, 0.3);
    }
    
    /* Confirm Section */
    .confirm-section {
        margin-top: var(--spacing-xl);
        padding-top: var(--spacing-xl);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        text-align: center;
    }
    
    .notification {
        padding: var(--spacing-md);
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid var(--warning);
        border-radius: var(--radius-md);
        color: var(--warning);
        margin-bottom: var(--spacing-lg);
    }
    
    .confirm-btn {
        padding: var(--spacing-md) var(--spacing-2xl);
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        border: none;
        border-radius: var(--radius-lg);
        color: white;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition-normal);
    }
    
    .confirm-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    }
    
    .confirm-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* Confirmation Modal */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        animation: fadeIn 0.3s ease;
    }
    
    .modal-content {
        background: var(--bg-dark);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-xl);
        padding: var(--spacing-2xl);
        max-width: 500px;
        width: 90%;
        text-align: center;
        animation: fadeInUp 0.3s ease;
    }
    
    .modal-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto var(--spacing-lg);
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
    }
    
    .modal-title {
        font-size: 1.5rem;
        margin-bottom: var(--spacing-md);
    }
    
    .booking-summary {
        background: rgba(255, 255, 255, 0.05);
        border-radius: var(--radius-lg);
        padding: var(--spacing-lg);
        margin: var(--spacing-lg) 0;
        text-align: left;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: var(--spacing-sm) 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .summary-row:last-child {
        border-bottom: none;
        font-weight: 600;
        font-size: 1.25rem;
        color: var(--success);
    }
    
    .summary-label {
        color: var(--text-secondary);
    }
    
    .modal-actions {
        display: flex;
        gap: var(--spacing-md);
        margin-top: var(--spacing-lg);
    }
    
    .modal-actions button, .modal-actions a {
        flex: 1;
        padding: var(--spacing-md);
        border-radius: var(--radius-md);
        font-weight: 600;
        text-align: center;
        transition: var(--transition-fast);
    }
    
    .close-modal {
        background: var(--bg-card);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-primary);
    }
    
    .pay-btn {
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        border: none;
        color: white;
        text-decoration: none;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<?php if ($allSeatsBooked): ?>
<div class="seat-selection-container">
    <div class="selection-card text-center">
        <i class="fas fa-exclamation-circle" style="font-size: 4rem; color: var(--error); margin-bottom: var(--spacing-lg);"></i>
        <h2>All Seats Booked</h2>
        <p style="color: var(--text-secondary); margin-bottom: var(--spacing-xl);">
            Sorry, all seats for this show have been booked. Please select a different showtime.
        </p>
        <a href="booking.php" class="btn btn-primary btn-lg">
            <i class="fas fa-arrow-left"></i> Choose Another Show
        </a>
    </div>
</div>
<?php else: ?>

<div class="seat-selection-container">
    <!-- Booking Info -->
    <div class="booking-info">
        <div class="info-chip">
            <i class="fas fa-film"></i>
            <?php echo e($movie); ?>
        </div>
        <div class="info-chip">
            <i class="fas fa-building"></i>
            <?php echo e($theatre); ?>
        </div>
        <div class="info-chip">
            <i class="fas fa-map-marker-alt"></i>
            <?php echo e($location); ?>
        </div>
        <div class="info-chip">
            <i class="fas fa-clock"></i>
            <?php echo e($showtime); ?>
        </div>
        <div class="info-chip price">
            <i class="fas fa-crown"></i>
            Gold: RM<?php echo e($timingInfo['ticket_rate_Gold']); ?>
        </div>
        <div class="info-chip" style="background: #c0c0c0; color: #333;">
            <i class="fas fa-star" style="color: #333;"></i>
            Silver: RM<?php echo e($timingInfo['ticket_rate_Silver']); ?>
        </div>
    </div>
    
    <div class="selection-card">
        <!-- Seat Count Input -->
        <div class="seat-count-section">
            <label for="numSeats">Number of Seats:</label>
            <input type="number" id="numSeats" class="seat-count-input" min="1" max="<?php echo $timingInfo['seats']; ?>" value="1">
            <button type="button" class="start-btn" onclick="startSelection()">
                <i class="fas fa-check"></i> Start Selecting
            </button>
        </div>
        
        <!-- Legend -->
        <div class="seat-legend">
            <div class="legend-item">
                <div class="legend-box available"></div>
                <span>Available</span>
            </div>
            <div class="legend-item">
                <div class="legend-box selected"></div>
                <span>Selected</span>
            </div>
            <div class="legend-item">
                <div class="legend-box booked"></div>
                <span>Booked</span>
            </div>
        </div>
        
        <!-- Seat Map -->
        <form method="post" id="seatForm">
            <div class="seat-map-container">
                <div class="seat-map">
                    <!-- Column Numbers -->
                    <div class="seat-numbers">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <?php if ($i == 6): ?><div class="seat-gap"></div><?php endif; ?>
                            <div class="seat-num"><?php echo $i; ?></div>
                        <?php endfor; ?>
                    </div>
                    
                    <!-- Gold Section -->
                    <div class="seat-section-label gold"><i class="fas fa-crown"></i> GOLD SECTION</div>
                    
                    <?php 
                    $goldRows = ['A', 'B', 'C', 'D', 'E'];
                    foreach ($goldRows as $row): 
                    ?>
                    <div class="seat-row">
                        <span class="row-label"><?php echo $row; ?></span>
                        <?php for ($i = 1; $i <= 12; $i++): 
                            $seatId = $row . $i;
                            $isBooked = in_array($seatId, $bookedSeats);
                        ?>
                            <?php if ($i == 6): ?><div class="seat-gap"></div><?php endif; ?>
                            <div class="seat">
                                <input type="checkbox" name="a[]" value="<?php echo $seatId; ?>" 
                                       id="seat_<?php echo $seatId; ?>"
                                       <?php echo $isBooked ? 'checked disabled' : 'disabled'; ?>>
                                <label for="seat_<?php echo $seatId; ?>"><?php echo $seatId; ?></label>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Silver Section -->
                    <div class="seat-section-label silver"><i class="fas fa-star"></i> SILVER SECTION</div>
                    
                    <?php 
                    $silverRows = ['F', 'G', 'H', 'I', 'J'];
                    foreach ($silverRows as $row): 
                    ?>
                    <div class="seat-row">
                        <span class="row-label"><?php echo $row; ?></span>
                        <?php for ($i = 1; $i <= 12; $i++): 
                            $seatId = $row . $i;
                            $isBooked = in_array($seatId, $bookedSeats);
                        ?>
                            <?php if ($i == 6): ?><div class="seat-gap"></div><?php endif; ?>
                            <div class="seat">
                                <input type="checkbox" name="a[]" value="<?php echo $seatId; ?>" 
                                       id="seat_<?php echo $seatId; ?>"
                                       <?php echo $isBooked ? 'checked disabled' : 'disabled'; ?>>
                                <label for="seat_<?php echo $seatId; ?>"><?php echo $seatId; ?></label>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Screen -->
            <div class="screen">
                <i class="fas fa-tv"></i> SCREEN
            </div>
            
            <!-- Confirm Section -->
            <div class="confirm-section">
                <p id="notification" class="notification" style="display: none;">
                    Please select your seats. Click "Start Selecting" first!
                </p>
                <button type="submit" name="submit_seat" class="confirm-btn" id="confirmBtn" disabled>
                    <i class="fas fa-check-circle"></i> Confirm Selection
                </button>
            </div>
        </form>
    </div>
</div>

<?php endif; ?>

<?php if (isset($showConfirmation) && $showConfirmation): ?>
<!-- Confirmation Modal -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fas fa-check"></i>
        </div>
        <h2 class="modal-title">Seats Selected!</h2>
        <p style="color: var(--text-secondary);">Review your booking details below</p>
        
        <div class="booking-summary">
            <div class="summary-row">
                <span class="summary-label">Movie</span>
                <span><?php echo e($movie); ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Theatre</span>
                <span><?php echo e($theatre); ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Showtime</span>
                <span><?php echo e($showtime); ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Seats</span>
                <span><?php echo e(implode(', ', $_SESSION['seatings'])); ?></span>
            </div>
            <div class="summary-row">
                <span>Total Amount</span>
                <span>RM <?php echo e($_SESSION['amt']); ?></span>
            </div>
        </div>
        
        <div class="modal-actions">
            <button class="close-modal" onclick="document.getElementById('confirmModal').style.display='none'">
                Change Seats
            </button>
            <a href="receipt.php" class="pay-btn">
                <i class="fas fa-credit-card"></i> Pay Now
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
let numSeats = 1;
let bookedCount = <?php echo count($bookedSeats); ?>;

function startSelection() {
    numSeats = parseInt(document.getElementById('numSeats').value);
    const availableSeats = <?php echo $timingInfo['seats']; ?>;
    
    if (!numSeats || numSeats < 1) {
        showToast('Please enter a valid number of seats', 'error');
        return;
    }
    
    if (numSeats > availableSeats) {
        showToast('Only ' + availableSeats + ' seats available', 'error');
        return;
    }
    
    // Enable all available seats
    document.querySelectorAll('.seat input:not([disabled])').forEach(function(checkbox) {
        checkbox.disabled = false;
    });
    
    // Also enable seats that were disabled but not booked
    document.querySelectorAll('.seat input').forEach(function(checkbox) {
        if (!checkbox.checked) {
            checkbox.disabled = false;
        }
    });
    
    document.getElementById('notification').style.display = 'block';
    document.getElementById('notification').innerHTML = '<i class="fas fa-hand-pointer"></i> Select ' + numSeats + ' seat(s) from the map above';
    
    showToast('Select ' + numSeats + ' seats from the map', 'info');
}

document.querySelectorAll('.seat input').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        const checked = document.querySelectorAll('.seat input:checked:not([disabled])').length;
        const confirmBtn = document.getElementById('confirmBtn');
        const notification = document.getElementById('notification');
        
        if (checked === numSeats) {
            // Disable unchecked seats
            document.querySelectorAll('.seat input:not(:checked)').forEach(function(cb) {
                cb.disabled = true;
            });
            confirmBtn.disabled = false;
            notification.innerHTML = '<i class="fas fa-check-circle"></i> Perfect! Click "Confirm Selection" to proceed';
            notification.style.background = 'rgba(16, 185, 129, 0.1)';
            notification.style.borderColor = 'var(--success)';
            notification.style.color = 'var(--success)';
        } else {
            // Enable unchecked seats
            document.querySelectorAll('.seat input:not(:checked)').forEach(function(cb) {
                if (!cb.defaultChecked) {
                    cb.disabled = false;
                }
            });
            confirmBtn.disabled = true;
            notification.innerHTML = '<i class="fas fa-hand-pointer"></i> Select ' + (numSeats - checked) + ' more seat(s)';
            notification.style.background = 'rgba(245, 158, 11, 0.1)';
            notification.style.borderColor = 'var(--warning)';
            notification.style.color = 'var(--warning)';
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
