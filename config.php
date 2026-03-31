<?php


date_default_timezone_set("Asia/Jakarta");
error_reporting(0);

	// sesuaikan dengan server anda
	$host 	= 'localhost'; // host server
	$user 	= 'root';  // username server
	$pass 	= ''; // password server, kalau pakai xampp kosongin saja
	$dbname = 'db_toko'; // nama database anda
	
	try {
    $config = new PDO("mysql:host=localhost;dbname=db_toko", "root", "");
    $config->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Koneksi Berhasil!";
	} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
	}
	
	$view = 'fungsi/view/view.php'; // direktori fungsi select data
?>

