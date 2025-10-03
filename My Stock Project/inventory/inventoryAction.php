
<?php
  	$message = "";

  	//If the user chooses to access the inventory, the action form will be added

  	//The variables in this access form are what they say they are, and will do what is set for them to do

   	if($_SERVER["REQUEST_METHOD"] == "POST") {

   		//These are the variables that appear when you want to add a sale, there is also a an insert sql statement here to insert the afore mentioned values

      	if(isset($_POST['add'])){
	      	$itemName = mysqli_real_escape_string($db,$_POST['item']);
	      	$itemStorage = mysqli_real_escape_string($db,$_POST['storage']); 
	      	$itemUnitPrice = mysqli_real_escape_string($db,$_POST['unitPrice']);
	      	$itemSellPrice = mysqli_real_escape_string($db,$_POST['sellPrice']); 
	      	$thedate = date('m/d/Y', strtotime($_POST['date']));
	      	$day = substr($thedate, 3, 2); 
	      	$month = substr($thedate, 0, 2); 
	      	$year = substr($thedate, 6, 4); 
	      	$itemDate = mysqli_real_escape_string($db,$day); 
	      	$itemMonth = mysqli_real_escape_string($db,$month); 
	      	$itemYear = mysqli_real_escape_string($db,$year); 
			$sql = "INSERT INTO product (item,storage,unitPrice,sellPrice,date,month,year)
			VALUES ('$itemName','$itemStorage','$itemUnitPrice','$itemSellPrice','$itemDate','$itemMonth','$itemYear')";
			
			//If the record was inserted, echo the below message

			if ($db->query($sql) === TRUE) {
				$message = "New record created successfully";
				header("Refresh:1");

				//Call an error for why the record was not created, and set the message variable equal to error

			} else {
				$message = "Error: " . $sql . "<br>" . $db->error;
			}

			//Otherwise, if you did none of the above, you will be deleting something from the table

      	}else if(isset($_POST['delete'])){
	      	$itemId = mysqli_real_escape_string($db,$_POST['itemId']); 
      	  	$sql = "SELECT * FROM product WHERE id = '$itemId'";
	      	$result = mysqli_query($db,$sql);
	      	$row = mysqli_fetch_array($result,MYSQLI_ASSOC); 
	      	$count = mysqli_num_rows($result);
	      	
	      	//If the variable count, which is just the number of that row, is equal to 0, than the item does not exist

	      	if($count == 0) {
	      		$message = "Item does not exist";

	      	//Otherwise, delete the record using the id of the record to complete the process.

	      	}else {
			    $sql = "DELETE FROM product WHERE id = '$itemId'";
				if ($db->query($sql) === FALSE) {
					$message = "item $itemId delete.";
				} else {
					$message = "Error: " . $sql . "<br>" . $db->error;
				}

				// THis creates an editor that creates many variables that correspond to parts of the action part of the form. 		


				
	      	}
	      	header("Refresh:1");
	   }else if(isset($_POST['edit'])){
	   		$message = "L";
	   		$sql = 'SELECT * FROM product';
			$result = mysqli_query($db,$sql); 
			$rows = array();
			while($row = mysqli_fetch_array($result)){
		    	$rows[] = $row;
			}
	   		for($i = 0; $i < count($rows);$i++){
	   			$theId = $rows[$i][0].'myId';
				$theItem = $rows[$i][0].'itemName';
				$theStorage = $rows[$i][0].'itemStrorage';
				$theUnitPrice = $rows[$i][0].'itemUnitPrice';
				$theSellPrice = $rows[$i][0].'itemSellPrice';
				$theDate = $rows[$i][0].'itemDate';
				$id = mysqli_real_escape_string($db,$_POST[$theId]);
		      	$itemName = mysqli_real_escape_string($db,$_POST[$theItem]);
		      	$itemStorage = mysqli_real_escape_string($db,$_POST[$theStorage]); 
		      	$itemUnitPrice = mysqli_real_escape_string($db,$_POST[$theUnitPrice]);
		      	$itemSellPrice = mysqli_real_escape_string($db,$_POST[$theSellPrice]); 
		      	$itemDate = mysqli_real_escape_string($db,$_POST[$theDate]); 
				$month = substr($itemDate, 0, 2); 
		      	$day = substr($itemDate, 3, 2); 
		      	$year = substr($itemDate, 6, 4);
	    		$sql = "SELECT * FROM product WHERE id = '$id'";
		      	$result = mysqli_query($db,$sql);
		      	$row = mysqli_fetch_array($result,MYSQLI_ASSOC); 
		      	$count = mysqli_num_rows($result);
		      	if($count == 0) {
		      		$message = $theId." Item does not exist, it cannot be deleted.";
		      	}else {
				    $sql = "UPDATE product SET 
						    item = '$itemName', 
						    storage = '$itemStorage', 
						    unitPrice = '$itemUnitPrice', 
						    sellPrice = '$itemSellPrice', 
						    date = '$day',
						    month = '$month',
						    year = '$year'
						  	WHERE id = '$id'";
					if ($db->query($sql) === TRUE) {
						$message = "change submitted.";
					} else {
						$message = "Error: " . $sql . "<br>" . $db->error;
					}
		    	}
	   		}
	   		header("Refresh:1");
    }else if(isset($_POST['updateSale'])){
    		$itemDate = date('m/d/Y', strtotime($_POST['date']));
	      	$day = substr($itemDate, 3, 2); 
	      	$month = substr($itemDate, 0, 2); 
	      	$year = substr($itemDate, 6, 4);
	      	$itemName = mysqli_real_escape_string($db,$_POST['item']); 
	      	$itemQuantity = mysqli_real_escape_string($db,$_POST['quantity']);
	      	$itemId = mysqli_escape_string($db,$_POST['itemId']); 
    		$sql = "SELECT * FROM product WHERE id = '$itemId'";
    		$result = mysqli_query($db,$sql);
	      	$row = mysqli_fetch_array($result, MYSQLI_ASSOC); 
	      	$count = mysqli_num_rows($result);
	      	if($count == 0) {
	      		$message = "Item does not exist";
	      	}else {
	      		$cost = $row["unitPrice"] * $itemQuantity;
	      		$revenue = $row["sellPrice"] * $itemQuantity;
	      		$profit = $revenue - $cost;
				$leave = $row["storage"] - $itemQuantity;
	      		$sql = "UPDATE product SET storage='$leave'";
				if ($db->query($sql) === TRUE) {
					$sql = "INSERT INTO sales(itemId,item,quantity,cost,revenue,profit,date,month,year)
					VALUES ('$itemId','$itemName','$itemQuantity','$cost','$revenue','$profit','$day','$month','$year')";
					$db->query($sql);		
					$message = "id $itemId updated.";
					header("Refresh:1");
				} else {
					$message = "Error: " . $sql . "<br>" . $db->error;
				}
	      	}
    	}
   	}
?>