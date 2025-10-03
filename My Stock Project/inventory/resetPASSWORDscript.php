<?php 

	if (isset($_POST["reset-button-0"])) {
		
		setcookie("DaCookie");
		$selector = bin2hex(random_bytes(8));
		$token = random_bytes(32);

		$url = "http://localhost/PHP/My Stock Project/createNewPassword.php?selector=" . $selector . "&validator=" . bin2hex($token);
		$expires = date("U") + 1800;

		require 'db.php';

		$userEmail = $_POST['email'];

		$sql = "DELETE FROM pwdReset WHERE ";

	} else {
		header("Location:index.php");
	}


 //CREATE TABLE pwdReset (
	//pwdResetID int(11) PRIMARY KEY AUTO_INCREMENT NOT NULL,
   //pwdResetEmail TEXT NOT NULL,
   //pwdResetSelector TEXT NOT NULL,
   //pwdResetToken LONGTEXT NOT NULL,
   //pwdResetExpires TEXT NOT NULL );

 ?>

 