<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Manage Bookings'); ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

<div class="container">
    <h1>Manage Bookings</h1>
    <a href="<?php echo url('/admin'); ?>" class="btn btn-secondary">Back to Dashboard</a>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            $message = match ($_GET['success']) {
                'status_updated' => 'Booking status updated successfully!',
                'deleted' => 'Booking deleted successfully!',
                default => 'Operation completed successfully!'
            };
            echo htmlspecialchars($message);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?php
            $message = match ($_GET['error']) {
                'invalid_data' => 'Invalid data provided.',
                'update_failed' => 'Failed to update booking.',
                'delete_failed' => 'Failed to delete booking.',
                default => 'An error occurred.'
            };
            echo htmlspecialchars($message);
            ?>
        </div>
    <?php endif; ?>

    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Tour</th>
            <th>Date</th>
            <th>Booked At</th>
            <th>People</th>
            <th>Total</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($bookings)): ?>
            <tr>
                <td colspan="9" style="text-align: center;">No bookings found.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?php echo htmlspecialchars($booking['booking_id']); ?></td>
                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($booking['customer_email']); ?></td>
                    <td><?php echo htmlspecialchars($booking['tour_name']); ?></td>
                    <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                    <td><?php echo htmlspecialchars(date('M j, Y g:i A', strtotime($booking['created_at']))); ?></td>
                    <td><?php echo htmlspecialchars($booking['number_of_people']); ?></td>
                    <td>£<?php echo number_format($booking['total_price'], 2); ?></td>
                    <td>
                        <form method="post" action="/admin.php?resource=bookings&action=update_status"
                              style="display: inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                        </form>
                    </td>
                    <td>
                        <form method="post" action="/admin.php?resource=bookings&action=delete"
                              style="display: inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $booking['booking_id']; ?>">
                            <button type="submit" class="btn btn-danger btn-small"
                                    onclick="return confirm('Delete this booking?')">Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>