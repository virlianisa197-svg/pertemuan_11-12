<?php
    $server= "localhost";
    $user= "root";
    $pass= "";
    $database= "database_baru";
    $conn =mysqli_connect ($server, $user, $pass, $database);
    IF (!$conn){
        die("<script>alert('gagal koneksi')</script>");}
        else {
            echo "sukses terhubung";
        }
    ?>