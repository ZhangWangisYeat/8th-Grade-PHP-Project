<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>




	
	<input type="file" name="fileToUpload1" id="fileToUpload1">

	<?php 

	


  	$result = filter_input ( INPUT_GET , 'fileToUpload1' );
    	if (isset($result) && !empty($result)) {
        echo '<img src="img/avatar/'.$result.'.jpg">';
    }

#if (!empty($_FILES['fileToUpload1']['name'])) {
#
#
	#	$target_dir = "img/avatar/";
	#	$target_file = $target_dir . basename($_FILES["fileToUpload1"]["name"]);
#
	#					}
	#	if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
	#						$sql = "UPDATE user SET avatar='$target_file'";
						
							 
					     	
					#echo '<img src = "img/avatar/download.jpg"/>';	


    ?>











	
							
				



</body>
</html>

