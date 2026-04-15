<?php
$title =  "404 Not Found";
$description =  "The page you are looking for does not exist.";
$icon = "fas fa-exclamation-triangle";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .error-box {
            margin-top: 100px;
        }
    </style>
</head>

<body>

    <div class="container text-center error-box">

        <i class="<?= $icon ?> fa-5x text-warning mb-4"></i>

        <h1 class="display-4 fw-bold">
            <?= $title ?>
        </h1>

        <p class="lead text-muted mt-3">
            <?= $description ?>
        </p>

        <a href="index.php?page=home" class="btn btn-primary btn-lg mt-4">
            <i class="fas fa-home me-2"></i> Back to Home
        </a>

    </div>

</body>

</html>