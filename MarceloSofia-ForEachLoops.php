<?php
$stars = [
    'Choi Yeonjun' => 'Oldest',
    'Choi Soobin' => 'Leader',
    'Choi Beomgyu' => 'Loudest',
    'Kang Taehyun' => 'Strongest',
    'Huening Kai' => 'Cutest',
];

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
        table, tr, td {
            font-size: 40px;
            margin-left: 650px;
            margin-top: 50px;
            margin-bottom: 50px;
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
    <table>
        <tr>
            <th>Names</th>
            <th>Roles</th>
        </tr> 
       <?php foreach ($stars as $star => $role) { ?>
            <tr>
                <td><?= $star ?></td>
                <td> - <?= $role ?></td>
            </tr>
        <?php } ?>
    </table>
    <?php include 'includes/footer.php'; ?>
</body>
</html>