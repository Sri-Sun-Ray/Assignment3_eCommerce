<?php // <--- do NOT put anything before this PHP tag
	include('functions.php');
	$cookieMessage = getCookieMessage();
?>
<html lang="en">
<head>
  <title>Khalid's Electronics</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container" style="margin-top:50px;box-shadow:0px 3px 20px 3px rgb(0, 0, 0, 0.25);">
 <h1 style="width:100%;text-align:center"><br>Customer list</h1><br>          
  <table class="table table-bordered" style="width:90%;margin-left:5%">
    <thead>
      <tr>
        <th style="background-color:green;color:white">CustomerID</th>
        <th style="background-color:green;color:white" >UserName</th>
        <th style="background-color:green;color:white">Name</th>
        <th style="background-color:green;color:white">Address</th>
        <th style="background-color:green;color:white">City</th>
      </tr>
    </thead>
    <tbody>

<?php
	$dbh = connectToDatabase();
    // TODO prepare and execute your database query here:
    
    while($row = $statement->fetch(PDO::FETCH_ASSOC))
		    
		{ ?>
      <tr>
        <td><?php echo $row['CustomerID']?></td>
        <td><?php echo $row['UserName']?></td>
        <td><?php echo $row['FirstName']."&nbsp;&nbsp;".$row['LastName']?></td>
        <td><?php echo $row['Address']?></td>
        <td><?php echo $row['City']?></td>
      </tr>
     <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>
