<?php
/**
 * Print Ticket Page - Movie Mania
 * GSC-style printable ticket with QR code
 */
session_start();
require_once 'includes/db.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

// Get booking ID
$bookingId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($bookingId <= 0) {
    header('Location: my_bookings.php');
    exit();
}

// Fetch booking details
$user = mysqli_real_escape_string($con, $_SESSION['name']);
$qry = "SELECT * FROM bookings WHERE id=$bookingId AND username='$user'";
$result = mysqli_query($con, $qry);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    header('Location: my_bookings.php');
    exit();
}

// Parse seats
$seats = explode(' ', trim($booking['seats']));
$seats = array_filter($seats);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket -
        <?php echo e($booking['movie']); ?> | Movie Mania
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #000;
            color: #fff;
            min-height: 100vh;
            padding: 20px;
        }

        .print-controls {
            max-width: 800px;
            margin: 0 auto 20px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #FFD700;
            color: #000;
        }

        .btn-primary:hover {
            background: #FFE44D;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: transparent;
            color: #FFD700;
            border: 2px solid #FFD700;
        }

        .btn-secondary:hover {
            background: rgba(255, 215, 0, 0.1);
        }

        /* Ticket Container */
        .ticket-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            color: #000;
        }

        /* Ticket Header */
        .ticket-header {
            background: linear-gradient(135deg, #FFD700 0%, #E5C100 100%);
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .ticket-logo {
            font-size: 24px;
            font-weight: 700;
            color: #000;
        }

        .ticket-logo span {
            color: #333;
        }

        .ticket-type {
            background: #000;
            color: #FFD700;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Ticket Body */
        .ticket-body {
            display: grid;
            grid-template-columns: 1fr 200px;
            gap: 24px;
            padding: 24px;
        }

        /* Movie Info */
        .movie-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .movie-title {
            font-size: 28px;
            font-weight: 700;
            color: #000;
            line-height: 1.2;
        }

        .movie-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .detail-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #000;
        }

        .seats-info {
            margin-top: 8px;
        }

        .seat-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .seat-badge {
            background: linear-gradient(135deg, #FFD700 0%, #E5C100 100%);
            color: #000;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
        }

        /* QR Section */
        .qr-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-left: 2px dashed #ddd;
        }

        #qrcode {
            background: #fff;
            padding: 12px;
            border-radius: 8px;
        }

        .qr-label {
            margin-top: 12px;
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
        }

        .confirmation-id {
            margin-top: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #000;
        }

        /* Ticket Footer */
        .ticket-footer {
            background: #f5f5f5;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 2px dashed #ddd;
        }

        .amount-section {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .amount-label {
            font-size: 12px;
            color: #666;
        }

        .amount-value {
            font-size: 24px;
            font-weight: 700;
            color: #000;
        }

        .ticket-terms {
            font-size: 10px;
            color: #999;
            max-width: 300px;
            text-align: right;
        }

        /* Print Styles */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .print-controls {
                display: none !important;
            }

            .ticket-container {
                box-shadow: none;
                max-width: 100%;
            }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .ticket-body {
                grid-template-columns: 1fr;
            }

            .qr-section {
                border-left: none;
                border-top: 2px dashed #ddd;
                padding-top: 24px;
            }

            .movie-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="print-controls">
        <button class="btn btn-primary" onclick="window.print()">
            🖨️ Print Ticket
        </button>
        <a href="my_bookings.php" class="btn btn-secondary">
            ← Back to Bookings
        </a>
    </div>

    <div class="ticket-container">
        <div class="ticket-header">
            <div class="ticket-logo">MOVIE<span>MANIA</span></div>
            <div class="ticket-type">E-Ticket</div>
        </div>

        <div class="ticket-body">
            <div class="movie-info">
                <h1 class="movie-title">
                    <?php echo e($booking['movie']); ?>
                </h1>

                <div class="movie-details">
                    <div class="detail-item">
                        <span class="detail-label">Cinema</span>
                        <span class="detail-value">
                            <?php echo e($booking['location']); ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Hall</span>
                        <span class="detail-value">
                            <?php echo e($booking['theatre']); ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Date</span>
                        <span class="detail-value">
                            <?php echo e($booking['date']); ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Time</span>
                        <span class="detail-value">
                            <?php echo e($booking['movie_time']); ?>
                        </span>
                    </div>
                </div>

                <div class="seats-info">
                    <span class="detail-label">Reserved Seats (
                        <?php echo count($seats); ?>)
                    </span>
                    <div class="seat-badges">
                        <?php foreach ($seats as $seat): ?>
                            <span class="seat-badge">
                                <?php echo e($seat); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="qr-section">
                <div id="qrcode"></div>
                <div class="qr-label">Scan at entry</div>
                <div class="confirmation-id">#
                    <?php echo e($booking['id']); ?>
                </div>
            </div>
        </div>

        <div class="ticket-footer">
            <div class="amount-section">
                <span class="amount-label">Total Paid</span>
                <span class="amount-value">RM
                    <?php echo e($booking['amount']); ?>
                </span>
            </div>
            <div class="ticket-terms">
                Present this ticket at the cinema entrance.
                Please arrive 15 minutes before showtime.
            </div>
        </div>
    </div>

    <script>
        // Generate QR code with booking information
        const qrData = JSON.stringify({
            id: <?php echo $booking['id']; ?>,
            movie: "<?php echo addslashes($booking['movie']); ?>",
            seats: "<?php echo addslashes($booking['seats']); ?>",
            date: "<?php echo addslashes($booking['date']); ?>",
            time: "<?php echo addslashes($booking['movie_time']); ?>"
        });

        new QRCode(document.getElementById("qrcode"), {
            text: qrData,
            width: 150,
            height: 150,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>

</html>