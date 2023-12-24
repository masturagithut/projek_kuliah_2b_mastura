<?php 
session_start();
include "connect.php";

$kode_order = isset($_POST['kode_order']) ? htmlentities($_POST['kode_order']) : "";
$telfon = isset($_POST['telfon']) ? htmlentities($_POST['telfon']) : "";
$pelanggan = isset($_POST['pelanggan']) ? htmlentities($_POST['pelanggan']) : "";

if (!empty($_POST['input_order_validate'])) {
    $select = mysqli_query($conn, "SELECT * FROM tb_order_copy WHERE id_order = '$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("Order yang dimasukkan telah ada") window.location="../order"</script>';
    } else {
        // Check if $_SESSION['id_order'] is set
        $pelayan = isset($_SESSION['id_order']) ? (int)$_SESSION['id_order'] : 0;

        // Use prepared statement
        $query = mysqli_prepare($conn, "INSERT INTO tb_order_copy (id_order, telfon, pelanggan, pelayan) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($query, "sssi", $kode_order, $telfon, $pelanggan, $pelayan);
        $result = mysqli_stmt_execute($query);

        if ($result) {
            $message = '<script>alert("Data berhasil dimasukkan") window.location="../?x=orderitem&order=' . $kode_order . '&telfon=' . $telfon . '&pelanggan=' . $pelanggan . '"</script>';
        } else {
            $message = '<script>alert("Data gagal dimasukkan")</script>';
        }
    }
}

echo $message;
?>

/*session_start();
include "connect.php";
$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : "";
$telfon = (isset($_POST['telfon'])) ? htmlentities($_POST['telfon']) : "";
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : "";

if(!empty($_POST['input_order_validate'])){
    $select = mysqli_query($conn, "SELECT * FROM tb_order_copy WHERE id_order = '$kode_order'");
    if(mysqli_num_rows($select) > 0){
        $message = '<script>alert("Order yang dimasukan telah ada")
        window.location="../order"</script>';
    }else{
        $query = mysqli_query($conn, "INSERT INTO tb_order_copy (id_order,telfon,pelanggan,pelayan)values('$kode_order','$telfon','$pelanggan','$_SESSION[id_order]')");
        if($query){
            $message = '<script>alert("Data berhasil dimasukkan")
            window.location="../?x=orderitem&order='.$kode_order.'&telfon='.$telfon.'&pelanggan='.$pelanggan.'"</script>';
        }else{
            $message = '<script>alert("Data gagal dimasukkan")</script>';
        }
    }

}echo $message;
