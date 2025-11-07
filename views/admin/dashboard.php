<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="<?php echo url('/public/css/style.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . '/../layout/menu.php'; ?>

<div class="container">
    <h1>Admin Dashboard</h1>

    <div class="admin-sections">
        <div class="admin-card">
            <h2>Manage Tours</h2>
            <p>Create, edit, and delete tours</p>
            <a href="<?php echo url('/admin?resource=tours'); ?>" class="btn btn-primary">Go to Tours</a>
        </div>

        <div class="admin-card">
            <h2>Manage Bookings</h2>
            <p>View and manage customer bookings</p>
            <a href="<?php echo url('/admin?resource=bookings'); ?>" class="btn btn-primary">Go to Bookings</a>
        </div>
    </div>
</div>
</body>
</html>