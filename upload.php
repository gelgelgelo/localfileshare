<?php
$upload_dir = "uploads/";

if (isset($_POST["submit"])) {
	$file_path = $upload_dir . basename($_FILES["file"]["name"]);
	if (move_uploaded_file($_FILES["file"]["tmp_name"], $file_path)) {
		$host = $_SERVER['HTTP_HOST'];
		$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
		$url = base64_encode("$protocol://$host/$file_path");
		header("Location: ../index.html?link=$url");
		exit();
	}
	else {
		echo "file not uploaded";
		header("Location: ../index.html?file_upload=error");
		exit();
	}
}
?>
