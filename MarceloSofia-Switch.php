<?php
$star = 'Huening Kai';

switch ($star) {
    case 'Choi Yeonjun':
        $message = "You Picked Choi Yeonjun!";
        break;
    case 'Choi Soobin':
        $message = "You Picked Choi Soobin!";
        break;
    case 'Choi Beomgyu':
        $message = "You Picked Choi Beomgyu!";
        break;
    case 'Kang Taehyun':
        $message = "You Picked Kang Taehyun!";
        break;
    case 'Huening Kai':
        $message = "You Picked Huening Kai!";
        break;
    default:
        $message = "You pick Them All!";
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