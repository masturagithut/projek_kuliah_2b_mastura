<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
</head>

<body style="height:410px; background-image: url('img/4.jpg'); background-size: cover; background-position: center">
    <!-- header -->
    <?php include "header.php"; ?>
    <!-- end header -->
    <div class="container-lg">
        <div class="row">
            <!-- sidebar -->
                <?php include "sidebar.php"; ?>
            <!-- end sidebar -->

            <!-- content -->
                <?php 
                if(isset($_GET['x']) && $_GET['x']=='home'){
                    include "home.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='riwayat'){
                    include "riwayat.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='informasi'){
                    include "informasi.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='paket'){
                    include "paket.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='kalender'){
                    include "kalender.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='report'){
                    include "report.php";
                }
                ?>
            <!-- end content -->
        </div>
    </div>

    <div class="fixed-bottom text-center mb-2">
        copyright 2023 mastura
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

</html>