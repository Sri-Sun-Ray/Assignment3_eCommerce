<?php // <--- do NOT put anything before this PHP tag
	include('functions.php');
	$cookieMessage = getCookieMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Khalid's Electronics</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&display=swap" rel="stylesheet">
</head>

<body>

<div class="container" style="margin-top:100px">
 <div style="width:100%;text-align:center;font-size:36px;font-weight:600">Order List</div><br>


  
<?php 
	$dbh = connectToDatabase();
  // TODO prepare and execute your database query here:

    while($row = $statement->fetch(PDO::FETCH_ASSOC))
		    
		{ ?>
          <table class="table table-bordered" style="margin-bottom:40px;box-shadow:0px 3px 25px 3px rgb(0,0,0,0.25);width:90%;margin-left:5%">
          <tbody>
          <tr><td colspan="5"><h4 style="background-color:green;color:white;padding:20px">OrderID:<?php echo $row['OrderID']?></h4></td></tr>
          <tr>
          
          <td colspan="5">
          <h5>
          <table class="table">
          <tr>
          <td style="text-align:left;font-size:16px">CustomerID: </td><td style="text-align:left;font-size:16px"><?php echo $row['CustomerID'] ?></td></tr>
          <tr><td style="text-align:left;font-size:16px">UserName:</td><td style="text-align:left;font-size:16px"><?php echo $row['UserName'] ?></td></tr>
          <tr><td style="text-align:left;font-size:16px">Customer Name:</td><td style="text-align:left;font-size:16px"> <?php echo $row['FirstName']."&nbsp&nbsp".$row['LastName'] ?></td></tr>
          </table>
          </h5></td>
          </tr>
          <tr>
            <td style="text-align:left;font-size:20px"><h4>ProductID:<?php echo $row['ProductID']?></h4></td>
            <td><img src="./assets/ProductPictures/<?php echo $row['ProductID'] ?>.jpg"><br><b>Brand:</b><?php echo $row['BrandName']?></td>
            <td colspan="2" style="text-align:left;font-size:20px"><h4>Description:<br><?php echo $row['Description']?><br><br>Price:&nbsp;$<?php echo $row['Price']?></h4></td>
            <td style="text-align:left;font-size:20px"><a href="ViewOrderDetails.php?OrderID=<?php echo $row['OrderID']?>"><button class="btn btn-primary" style="width:150px;padding:10px 20px;border:0px;background-color:green;color:white">View Order</button></a></td>
          <tr>
          </tbody>
          </table>
       <?php  } ?>
 
</div>

</body>
</html>
