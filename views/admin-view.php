<?php
global $tours;
require_once __DIR__ . '/layout/menu.php';
require_once __DIR__ . '/tour-view.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
</head>
<body>
<h1>Create Tour</h1>
<form method="post" action="">
    <label for="name">Tour Name:</label><br>
    <input type="text" id="name" name="name"><br>

    <label for="price">Price:</label>
    <span>£</span>
    <input type="number" id="price" name="price" min="0" max="100" step="0.01"><br>

    <label for="description">Description:</label><br>
    <textarea id="description" name="description" rows="4" cols="50" maxlength="255"></textarea><br>

    <input type="submit" name="add" value="Add Tour">
</form>

<h1>View / Edit Tours</h1>
<?php renderToursAsManager($tours); ?>

<h1>View / Edit Bookings</h1>
</body>
</html>
