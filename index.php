
<?php
$appName = "PHP Demo Application";
$version = "1.0.0";
$status = "Running Successfully";
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Demo Application</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1><?php echo $appName; ?></h1>

    <h3>Welcome to DevOps World!</h3>

    <p>Application: <?php echo $appName; ?></p>

    <p>Language: PHP</p>

    <p>Version: <?php echo $version; ?></p>

    <p>Status: <?php echo $status; ?></p>

    <p>Server Time: <?php echo date("Y-m-d H:i:s"); ?></p>

</div>

</body>
</html>
