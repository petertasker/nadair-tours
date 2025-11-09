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
    <title><?php echo htmlspecialchars($pageTitle ?? 'Manage Tours'); ?></title>
    <link rel="stylesheet" href="<?php echo url('/public/css/style.css'); ?>">
</head>
<body>

<div class="container">
    <h1>Manage Tours</h1>
    <a href="<?php echo url('/admin'); ?>" class="btn btn-secondary">Back to Dashboard</a>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            $message = match ($_GET['success']) {
                'created' => 'Tour created successfully!',
                'updated' => 'Tour updated successfully!',
                'deleted' => 'Tour deleted successfully!',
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
                'invalid_data' => 'Please provide valid tour information.',
                'create_failed' => 'Failed to create tour. Please try again.',
                'update_failed' => 'Failed to update tour. Please try again.',
                'delete_failed' => 'Failed to delete tour. Please try again.',
                default => 'An error occurred. Please try again.'
            };
            echo htmlspecialchars($message);
            ?>
        </div>
    <?php endif; ?>

    <!-- Create Tour Form -->
    <section class="create-section">
        <h2>Create New Tour</h2>
        <form method="post" action="<?php echo url('/admin?resource=tours&action=create'); ?>" class="tour-form">
            <div class="form-group">
                <label for="name">Tour Name:</label>
                <input type="text" id="name" name="name" required maxlength="100">
            </div>

            <div class="form-group">
                <label for="price">Price (£):</label>
                <input type="number" id="price" name="price" min="0" max="100" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" maxlength="255"></textarea>
            </div>

            <button type="submit" name="add" class="btn btn-primary">Add Tour</button>
        </form>
    </section>

    <!-- View/Edit Tours -->
    <section class="list-section">
        <h2>Existing Tours</h2>

        <?php if (empty($tours)): ?>
            <p>No tours available. Create your first tour above!</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tours as $tour): ?>
                    <tr>
                        <form method="post" action="<?php echo url('/admin?resource=tours&action=update'); ?>">
                            <td><?php echo htmlspecialchars($tour['tour_id']); ?></td>
                            <td>
                                <input type="text" name="name"
                                       value="<?php echo htmlspecialchars($tour['name']); ?>"
                                       required maxlength="100">
                            </td>
                            <td>
                                <input type="number" name="price"
                                       value="<?php echo htmlspecialchars($tour['price']); ?>"
                                       min="0" max="10000" step="0.01" required>
                            </td>
                            <td>
                                <textarea name="description" rows="2"
                                          maxlength="255"><?php echo htmlspecialchars($tour['description']); ?></textarea>
                            </td>
                            <td>
                                <input type="hidden" name="tour_id" value="<?php echo $tour['tour_id']; ?>">
                                <button type="submit" name="save" class="btn btn-primary btn-small">Save</button>
                        </form>
                        <form method="post" action="<?php echo url('/admin?resource=tours&action=delete'); ?>"
                              style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $tour['tour_id']; ?>">
                            <button type="submit" class="btn btn-danger btn-small"
                                    onclick="return confirm('Are you sure you want to delete this tour?')">Delete
                            </button>
                            </td>
                        </form>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</div>
</body>
</html>