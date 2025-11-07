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
    <title><?php echo htmlspecialchars($pageTitle ?? 'Available Tours'); ?></title>
    <link rel="stylesheet" href="<?php echo url('/public/css/style.css'); ?>">
</head>
<body>
<div class="container">
    <?php include_once __DIR__ . "/../layout/menu.php"; ?>
    <h1>Available Tours</h1>
    <p class="subtitle">Book a Tour</p>

    <?php if (empty($tours)): ?>
        <div class="no-tours">
            <p>No tours are currently available. Please check back later!</p>
        </div>
    <?php else: ?>
        <div class="tours-grid">
            <?php foreach ($tours as $tour): ?>
                <div class="tour-card">
                    <div class="tour-header">
                        <h2><?php echo htmlspecialchars($tour['name']); ?></h2>
                        <p class="tour-price">£<?php echo number_format($tour['price'], 2); ?></p>
                    </div>
                    <div class="tour-body">
                        <p class="tour-description">
                            <?php echo htmlspecialchars($tour['description']); ?>
                        </p>
                    </div>
                    <div class="tour-footer">
                        <a href="<?php echo url('/booking?tour_id=' . $tour['tour_id']); ?>"
                           class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>