<?php
if (!function_exists('url')) {
    require_once __DIR__ . '/../../config/config.php';
}

use models\Basket;

$basket = new Basket();
$itemCount = $basket->getItemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Shopping Basket'); ?></title>
    <link rel="stylesheet" href="<?php echo url('/public/css/style.css'); ?>">
</head>
<body>

<div class="container">
    <h1>Shopping Basket</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            $message = match ($_GET['success']) {
                'added' => 'Tour added to basket!',
                'removed' => 'Item removed from basket.',
                'updated' => 'Basket updated successfully.',
                'checkout' => 'Booking confirmed!',
                default => 'Success!'
            };
            echo htmlspecialchars($message);

            if ($_GET['success'] === 'checkout' && isset($_GET['bookings'])) {
                echo '<p>Booking IDs: ' . htmlspecialchars($_GET['bookings']) . '</p>';
            }
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?php
            $message = match ($_GET['error']) {
                'empty_basket' => 'Your basket is empty.',
                'missing_info' => 'Please provide your name and email.',
                default => 'An error occurred.'
            };
            echo htmlspecialchars($message);
            ?>
        </div>
    <?php endif; ?>

    <?php if (empty($basketItems)): ?>
        <div class="empty-basket">
            <p>Your basket is empty.</p>
            <a href="<?php echo url('/tours'); ?>" class="btn btn-primary">Browse Tours</a>
        </div>
    <?php else: ?>
        <form method="post" action="<?php echo url('/basket?action=update'); ?>">
            <table class="basket-table">
                <thead>
                <tr>
                    <th>Tour</th>
                    <th>Date</th>
                    <th>Price</th>
                    <th>People</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($basketItems as $key => $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['tour_name']); ?></td>
                        <td><?php echo htmlspecialchars($item['booking_date']); ?></td>
                        <td>£<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <input type="number" name="quantity[<?php echo $key; ?>]"
                                   value="<?php echo $item['number_of_people']; ?>"
                                   min="1" max="20" style="width: 60px;">
                        </td>
                        <td>£<?php echo number_format($item['subtotal'], 2); ?></td>
                        <td>
                            <form method="post" action="<?php echo url('/basket?action=remove'); ?>"
                                  style="display: inline;">
                                <input type="hidden" name="remove_key" value="<?php echo $key; ?>">
                                <button type="submit" class="btn btn-danger btn-small">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="4" style="text-align: right;"><strong>Total:</strong></td>
                    <td colspan="2"><strong>£<?php echo number_format($basketTotal, 2); ?></strong></td>
                </tr>
                </tfoot>
            </table>
            <button type="submit" name="update_basket" class="btn btn-secondary">Update Basket</button>
        </form>

        <div class="checkout-section">
            <h2>Checkout</h2>
            <form method="post" action="<?php echo url('/basket?action=checkout'); ?>" class="checkout-form">
                <div class="form-group">
                    <label for="customer_name">Your Name:</label>
                    <input type="text" id="customer_name" name="customer_name" required>
                </div>

                <div class="form-group">
                    <label for="customer_email">Email Address:</label>
                    <input type="email" id="customer_email" name="customer_email" required>
                </div>

                <button type="submit" name="checkout" class="btn btn-primary btn-large">Complete Booking</button>
                <a href="<?php echo url('/tours'); ?>" class="btn btn-secondary">Continue Shopping</a>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>