<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $pageTitle ?> </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?= $sheetPath ?>">
</head>

<body>

<div class="page-header">
    <div class="container">
        <h1 class="mb-0">
            <i class="<?= $icon ?? 'fas fa-info-circle' ?>"></i><?= $title ?? 'Page Title' ?>
        </h1>
        <p class="mb-0 mt-2 opacity-75"><?= $description ?? " " ?></p>
    </div>
</div>