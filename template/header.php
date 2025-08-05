<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard SMP PGRI 363">
    <meta name="author" content="Admin">

    <title><?= isset($title) ? $title : 'SMP PGRI 363' ?></title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?= $main_url ?>asset/image/toga.png" type="image/x-icon">

    <!-- ✅ Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Simple DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">

    <!-- ✅ FontAwesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- ✅ Custom Styles -->
    <link href="<?= $main_url ?>asset/sb-admin/css/styles.css" rel="stylesheet">
</head>

<body>
    <div id="layoutSidenav">