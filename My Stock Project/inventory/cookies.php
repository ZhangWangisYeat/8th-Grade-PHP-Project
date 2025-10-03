<?php 
	setcookie("name", "Alex", time(), 86400);

	$_SESSION['name'] = 'Alex';

	create_session();

	recode(line(2));

 ?>
 