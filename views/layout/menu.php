<?php
if (!function_exists('url')) {
    require_once __DIR__ . '/../../config/config.php';
}

require_once __DIR__ . '/../../models/Basket.php';

use models\Basket;

$basket = new Basket();
$itemCount = $basket->getItemCount();
?>
<nav>
    <ul>
        <li><a href="<?php echo url('/'); ?>">Home</a></li>
        <li><a href="<?php echo url('/tours'); ?>">Tours</a></li>
        <li><a href="<?php echo url('/booking'); ?>">Book</a></li>
        <li>
            <a href="<?php echo url('/basket'); ?>">
                Cart <?php if ($itemCount > 0): ?>(<?php echo $itemCount; ?>)<?php endif; ?>
            </a>
        </li>
        <li><a href="<?php echo url('/admin'); ?>">Admin</a></li>
    </ul>
</nav>