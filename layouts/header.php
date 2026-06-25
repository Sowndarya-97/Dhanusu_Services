<?php
$pageTitle = $pageTitle ?? "Dhanusu Facility Solutions";
$pageCss   = $pageCss ?? "";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle; ?></title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Global CSS -->

    <link rel="stylesheet"
          href="assets/css/topbar.css">

    <link rel="stylesheet"
          href="assets/css/navbar.css">

    <!-- Page CSS -->

    <?php if(!empty($pageCss)): ?>
        <link rel="stylesheet"
              href="assets/css/<?= $pageCss; ?>">
    <?php endif; ?>

</head>

<body>

    <?php include __DIR__ . '/topbar.php'; ?>

    <?php include __DIR__ . '/navbar.php'; ?>