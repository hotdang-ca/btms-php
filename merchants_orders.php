<?php
session_start();
?>

<html>
	<head>
		<meta name="viewport" content="width=device-width">
		<title>BitTeller Merchant Services -- merchant name</title>
		<!-- table sorting -->
		<script type='text/javascript' src='standardista/common.js'></script>
		<script type='text/javascript' src='standardista/css.js'></script>
		<script type='text/javascript' src='standardista/standardista-table-sorting.js'></script>
		<!-- end table sorting -->
		<link href="admin.css" rel="stylesheet" type="text/css"></link>
	</head>
	<body>
	<?php include '_merchants_sidebar.html'; ?>
<?
include 'merchantservices.class.php';


if (! isset($_SESSION['merchantId'])) {
	die("need to login!");
} else {
	$merchantId = $_SESSION['merchantId'];	
}

$merchant = new MerchantServices();

$transactions = $merchant->listTransactions($merchantId);

echo("<style>thead {font-weight: bold;}</style>");
echo("<h1>Transactions</h1><div id=\"largetable\"><table cellpadding=\"2\" cellspacing=\"0\" class=\"sortable\" border=\"1\" style=\"width:100%;\">");
echo("<thead>");
echo("<tr><td>Invoice ID</td><td>Amount</td><td>BTC Amount</td><td>Exchange Rate</td><td>Description</td><td>Customer Cell</td><td>Date Charged</td><td>Date Paid</td><td>Cleared?</td></tr>");
echo("</thead><tbody>");
while ($row = $transactions->fetchArray()) {
	echo("<tr>");
	echo("<td>" . $row['invoiceId'] . "</td>");
	echo("<td>" . $row['amountInCAD'] . "</td>");
	echo("<td>" . $row['amountInBTC'] . "</td>");
	echo("<td>" . $row['exchangeRate'] . "</td>");
	echo("<td>" . $row['itemDescription'] . "</td>");
	echo("<td>" . $row['customerCell'] . "</td>");
	
	// these ones are special
	$dateCharged = date("F j, Y, g:i a", $row['dateCharged']);
	$datePaid = $row['datePaid'];
	if ($datePaid == "" || $datePaid == null) {
		$datePaid = "<em>Not paid</em>";
	} else {
		$datePaid = date("F j, Y, g:i a", $datePaid);
	}
	
	echo("<td>$dateCharged</td>");
	echo("<td>$datePaid</td>");
	echo("<td></td>");
	// echo("<td>" . (boolval($transaction['cleared']) ? "Y" : "N") . "</td>");
	echo("</tr>");
}
echo("</tbody></table></div>");

?>
	<div style="position: absolute; bottom: 0px; right: 0px;">
		<a href="logout.php">Log out</a>
	</div>
	</body>
</html>
