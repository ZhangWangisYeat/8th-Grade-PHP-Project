<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="css/indexAndAccountManageStyle.css">
		<title></title>
</head>
<body>

<input type="file" name="image" id="image" onchange="loadfile(event)">
<img class="preimage" height="200px" width="200px">
	<script type="text/javascript">
		function loadfile(event) {
			var output = document.getElementById('preimage');
			output.src = URL.createObjectURL(event.target.files[0]);
		}
	</script>

</body>
</html>