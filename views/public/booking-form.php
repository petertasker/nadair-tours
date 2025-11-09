<?php
if (!function_exists('url')) {
    require_once __DIR__ . '/../../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Book a Tour'); ?></title>
    <link rel="stylesheet" href="<?php echo url('/public/css/style.css'); ?>">
</head>
<body>

<div class="container">
    <h1>Book a Tour</h1>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?php
            $message = match ($_GET['error']) {
                'invalid_data' => 'Please fill in all required fields.',
                'tour_not_found' => 'Selected tour not found.',
                default => 'An error occurred.'
            };
            echo htmlspecialchars($message);
            ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo url('/basket?action=add'); ?>" class="booking-form">
        <div class="form-group">
            <label for="tour_id">Select Tour:</label>
            <select id="tour_id" name="tour_id" required onchange="updatePrice(this)">
                <option value="">-- Select a Tour --</option>
                <?php foreach ($tours as $tour): ?>
                    <option
                            value="<?php echo $tour['tour_id']; ?>"
                            data-price="<?php echo $tour['price']; ?>"
                            <?php echo ($selectedTour && $selectedTour['tour_id'] == $tour['tour_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($tour['name']); ?> -
                        £<?php echo number_format($tour['price'], 2); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="booking_date">Preferred Date:</label>
            <input type="date" id="booking_date" name="booking_date"
                   min="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label for="number_of_people">Number of People:</label>
            <input type="number" id="number_of_people" name="number_of_people"
                   min="1" max="20" value="1" required onchange="updateTotal()">
        </div>

        <div class="form-group">
            <label>Estimated Total:</label>
            <p class="total-price">£<span id="total">0.00</span></p>
        </div>

        <button type="submit" name="add_to_basket" class="btn btn-primary">Add to Basket</button>
        <a href="<?php echo url('/tours'); ?>" class="btn btn-secondary">Back to Tours</a>
    </form>
</div>

<script>
    function updatePrice(select) {
        updateTotal();
    }

    function updateTotal() {
        const select = document.getElementById('tour_id');
        const selectedOption = select.options[select.selectedIndex];
        const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        const people = parseInt(document.getElementById('number_of_people').value) || 1;
        const total = price * people;
        document.getElementById('total').textContent = total.toFixed(2);
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateTotal();
    });
</script>
</body>
</html>