<?php // <--- do NOT put anything before this PHP tag
	include('functions.php');
	$cookieMessage = getCookieMessage();
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" /> 
	<title>Khalid's Electronics - Customer List</title>
	<link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>
<body>
	<header>
		<h1>Khalid's Electronics</h1>
		<nav style="margin-top: 1rem;">
			<a href="Homepage.php" style="font-weight: 600; color: var(--primary-color);">Home</a> | 
			<a href="CustomerList.php" style="font-weight: 600; color: var(--primary-color);">Customers</a>
		</nav>
	</header>

	<div class="container">
		<?php
			if($cookieMessage != "") {
				echo "<div class='cookie-message'>$cookieMessage</div>";
			}
		?>
		<h2>Customer List</h2>
		
		<table style="width: 100%; border-collapse: collapse; margin-top: 2rem; box-shadow: var(--card-shadow); border-radius: 8px; overflow: hidden;">
			<thead>
				<tr style="background-color: var(--primary-color); color: var(--white); text-align: left;">
					<th style="padding: 1rem;">CustomerID</th>
					<th style="padding: 1rem;">UserName</th>
					<th style="padding: 1rem;">Name</th>
					<th style="padding: 1rem;">Address</th>
					<th style="padding: 1rem;">City</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$dbh = connectToDatabase();
				$statement = $dbh->prepare("SELECT * FROM Customers");
				$statement->execute();
				
				while($row = $statement->fetch(PDO::FETCH_ASSOC))
				{
					$CustomerID = makeOutputSafe($row['CustomerID']); 
					$UserName = makeOutputSafe($row['UserName']); 
					$FirstName = makeOutputSafe($row['FirstName']); 
					$LastName = makeOutputSafe($row['LastName']); 
					$Address = makeOutputSafe($row['Address']); 
					$City = makeOutputSafe($row['City']);
					
					echo "<tr style='background-color: var(--white); border-bottom: 1px solid #eee;'>";
					echo "<td style='padding: 1rem;'>$CustomerID</td>";
					echo "<td style='padding: 1rem;'>$UserName</td>";
					echo "<td style='padding: 1rem;'>$FirstName $LastName</td>";
					echo "<td style='padding: 1rem;'>$Address</td>";
					echo "<td style='padding: 1rem;'>$City</td>";
					echo "</tr>";
				}
				?>
			</tbody>
		</table>
	</div>
</body>
</html>
