<?php
$stock_star = 0;
$orders = 3;

if ($stock_star > 0) {
    $message = 'There are Stars in the Store!';
} elseif ($orders <= 3) {
    $message = 'Some Stars has found a home...';
} else {
    $message = 'There are no more Stars!';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Star Store</title>
    <style>
        body {
            font-family: Monospace;
            padding: 20px;
            color: white;
            background: blue;
        }
        h1 {
            color: lightblue;
            text-align: center;
        }
        h2 {
            text-align: center;
            padding: 100px;
        }
        p {
            text-align: center;
            font-size: 30px;
        }
    </style>
</head>
<body>
    <h1>Welcome to the Star Store!</h1>
    <p>
        ˚₊‧꒰ა ☆ ໒꒱ ‧₊˚
    </p>
    <?php include 'includes/header.php'; ?>

    <h2><?= $message ?></h2>

    <?php include 'includes/footer.php'; ?>
</body>
</html>