<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport Arena Booking</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Main CSS -->
    <link rel="stylesheet" href="/sport_booking_mvc/assets/css/style.css">

    <!-- Pass session flags to JS via data attributes on body -->
    <?php if(isset($_SESSION['user_id'])): ?>
    <script>document.addEventListener('DOMContentLoaded',function(){document.body.setAttribute('data-user-id','<?= $_SESSION["user_id"] ?>')});</script>
    <?php elseif(isset($_SESSION['admin_id'])): ?>
    <script>document.addEventListener('DOMContentLoaded',function(){document.body.setAttribute('data-admin-id','<?= $_SESSION["admin_id"] ?>')});</script>
    <?php endif; ?>
</head>
<body>
