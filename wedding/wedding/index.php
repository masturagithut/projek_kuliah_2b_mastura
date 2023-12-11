                <?php 
                session_start();
                if(isset($_GET['x']) && $_GET['x']=='home'){
                    $page = "home.php";
                    include "main.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='riwayat'){
                    $page = "riwayat.php";
                    include "main.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='informasi'){
                    $page = "informasi.php";
                    include "main.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='paket'){
                    $page = "paket.php";
                    include "main.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='kalender'){
                    $page = "kalender.php";
                    include "main.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='report'){
                    if($_SESSION['level_weddingup']==1){
                        $page = "report.php";
                        include "main.php";
                    }else{
                        $page = "home.php";
                        include "main.php";
                    }
                }elseif(isset($_GET['x']) && $_GET['x']=='menu'){
                    $page = "menu.php";
                    include "main.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='user'){
                    if($_SESSION['level_weddingup']==1){
                        $page = "user.php";
                        include "main.php";
                    }else{
                        $page = "home.php";
                        include "main.php";
                    }
                }elseif(isset($_GET['x']) && $_GET['x']=='login'){
                    include "login.php";
                }elseif(isset($_GET['x']) && $_GET['x']=='logout'){
                    include "proses/proses_logout.php";
                } else{
                    $page = "home";
                    include "main.php"; 
                }