<?php
$star = 'Choi Beomgyu';

$message = match($star) {
    'Choi Yeonjun', 'Choi Soobin', 'Choi Beomgyu' => 'You Picked one of The Choi Line!',
    'Kang Taehyun' => 'You Picked Kang Taehyun!',
    'Huening Kai' => 'You Picked Huening Kai!',
    default => 'You pick Them All!',
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        p {
            text-align: center;
            font-size: 30px;
        }
    </style>
    <title>Star Store</title>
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