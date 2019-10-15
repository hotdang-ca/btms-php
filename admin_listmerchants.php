<html>
	<head>
		<meta name="viewport" content="width=device-width, intial-scale=1">
		<title>BitTeller Merchant Admin -- list merchants</title>
		<!-- table sorting -->
		<script type='text/javascript' src='standardista/common.js'></script>
		<script type='text/javascript' src='standardista/css.js'></script>
		<script type='text/javascript' src='standardista/standardista-table-sorting.js'></script>
		<!-- end table sorting -->
		<link href="admin.css" rel="stylesheet" type="text/css"></link>
	</head>
	<body>
	<?php include '_merchants_sidebar.html'; ?>

<?php

include 'adminservices.class.php';
$admin = new AdminServices();

$merchants = $admin->listAllMerchants();

// if (! isset($_SESSION['merchantId'])) {
// 	die("need to login!");
// } else {
// 	$merchantId = $_SESSION['merchantId'];	
// }
// 		merchantNumber  merchantId  merchantName  merchantWalletAddress  merchantPrimaryContactName  merchantPrimaryAddress  
//		merchantPrimaryCity  merchantPrimaryProvince  merchantPrimaryPostalCode  merchantBillingPreference merchantBillingNotes

echo("<style>thead {font-weight: bold;}</style>");
echo("<h1>Merchants</h1><div id=\"largetable\"><table cellpadding=\"2\" cellspacing=\"0\" class=\"sortable\" border=\"1\">");
echo("<thead>");
echo("<tr><td>Merchant ID</td><td>Merchant Name</td><td>Contact Name</td><td>Address</td><td>City</td><td>Province</td><td>Postal Code</td><td>Phone Number</td><td>Email</td><td>Start Date</td></tr>");
echo("</thead><tbody>");
while ($row = $merchants->fetchArray()) {
	echo("<tr>");
	echo("<td>" . $row['merchantId'] . "</td>");
	echo("<td>" . $row['merchantName'] . "</td>");
	echo("<td>" . $row['merchantPrimaryContactName'] . "</td>");
	echo("<td>" . $row['merchantPrimaryAddress'] . "</td>");
	echo("<td>" . $row['merchantPrimaryCity'] . "</td>");
	echo("<td>" . $row['merchantPrimaryProvince'] . "</td>");
	echo("<td>" . $row['merchantPrimaryPostalCode'] . "</td>");
	echo("<td>" . $row['merchantPrimaryPhone'] . "</td>");
	echo("<td>" . $row['merchantEmail'] . "</td>");

	// these ones are special
	
	$dateStarted = $row['startDate'];
	if ($dateStarted == "" || $dateStarted == null) {
		$dateStarted = "<em>Inactive</em>";
	} else {
		$dateStarted = date("F j, Y, g:i a", $dateStarted);
	}
	
	echo("<td>$dateStarted</td>");
	echo("</tr>");
}
echo("</tbody></table></div>");

?>
	<div style="position: absolute; bottom: 0px; right: 0px;">
		<a href="logout.php">Log out</a>
	</div>
	</body>
</html>