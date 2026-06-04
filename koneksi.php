<?php
$koneksi = mysqli_connect("localhost", "root", "", "PERPUS SYIFA");

//CHEK CPNECTION
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL : " . mysqli_connect_error();
}
