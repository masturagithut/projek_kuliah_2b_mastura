<style>
    .navbar-nav .nav-item .nav-link.active {
        background-color: #808080; /* Change this to the desired gray color */
        color: rgb(128.128.128); /* Change this to the desired text color */
    }
</style>
<div class="col-lg-3">
                <nav class="navbar navbar-expand-lg bg-body-secondary rounded border mt-2">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="width: 200px">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo ((isset($_GET['x']) && $_GET['x']=='home')  || !isset($_GET['x'])) ? 'active link-light' : 'link-dark' ; ?>  " aria-current="page" href="home"><i class="bi bi-house-door"></i> Dashboard</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo ((isset($_GET['x']) && $_GET['x']=='menu')  || !isset($_GET['x'])) ? 'active link-light' : 'link-dark' ; ?>  " aria-current="page" href="menu"><i class="bi bi-house-door"></i> Daftar pelaminan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo ((isset($_GET['x']) && $_GET['x']=='katmenu')  || !isset($_GET['x'])) ? 'active link-light' : 'link-dark' ; ?>  " aria-current="page" href="katmenu"><i class="bi bi-bookmark-heart"></i> kategori menu</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='order') ? 'active link-light' : 'link-dark' ; ?>" href="order"><i class="bi bi-journal-bookmark-fill"></i> Riwayat Pemesanan</a>
                                    </li>
                                    <?php if($hasil['level']==1) {?>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='informasi') ? 'active link-light' : 'link-dark' ; ?>" href="informasi"><i class="bi bi-person-badge"></i> Informasi Pelanggan</a>
                                    </li>
                                    <?php }?>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='kalender') ? 'active link-light' : 'link-dark' ; ?>" href="kalender"><i class="bi bi-calendar2-heart"></i> Kalender interaktif</a>
                                    </li>
                                    <?php if($hasil['level']==1) {?>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='user') ? 'active link-light' : 'link-dark' ; ?>" href="user"><i class="bi bi-pass-fill"></i> User</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='report') ? 'active link-light' : 'link-dark' ; ?>" href="report"><i class="bi bi-person-lines-fill"></i> Report</a>
                                    </li>
                                    <?php }?>
                                    
                                    </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>