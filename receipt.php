<!DOCTYPE html>
<html>
	<head>
		<meta name="viewport" content="width=device-width">
		<title>BitTeller Transaction</title>
		<link rel="stylesheet" type="text/css" href="admin.css"/>
	</head>
	<body>
		<div id="header">
			<img src="img/bitlogomini.png" />
		</div>
		<div id="content">

<?php
$transactionId = $_GET['t'];
$tip = $_GET['tip'];

if (! isset($_GET['tip'])) {
	$tip = 0.00;
}

if (! isset($_GET['t'])) {
	exit();
}

include 'receivepayments.class.php';
$db = new receivePayments();
// transactions from the Ledger
$transactionQuery = "SELECT * FROM ledger WHERE invoiceId = '" . $transactionId . "';";
$transactions = $db->query($transactionQuery);



while ($row = $transactions->fetchArray()) {
	$thisInvoiceId = $row['invoiceId'];
	$thisMerchantId = $row['merchantId'];
	$merchantNames = $db->getMerchant($thisMerchantId);
	$thisMerchantName = "";

	while ($merchantRow = $merchantNames->fetchArray()) {
		$thisMerchantName = $merchantRow['merchantName'];
	}

	$amountInCad = $row['amountInCAD'];
	$amountInBTC = $row['amountInBTC'];
	$exchangeRate = $row['exchangeRate'];
	$itemDescription = $row['itemDescription'];
	$customerCell = $row['customerCell'];
	
	$dateCharged = date("F j, Y, g:i a", $row['dateCharged']);
	$datePaid = $row['datePaid'];
	if ($datePaid == "" || $datePaid == null) {
		$datePaid = "<em>Not paid</em>";
	} else {
		$datePaid = date("F j, Y, g:i a", $datePaid);
	}

	// we have the goods.. now make it pretty.
	echo<<<ENDOFRECEIPT
	<h1>Transaction Receipt</h1>
	<div style="width: 55%; margin: 0 auto; text-align: left;">
		<div style="background-color: #efefef; padding: 6px;"><h2>$thisMerchantName</h2></div>
		<b>Date Billed: </b> $dateCharged<br/>
		<b>Date Paid: </b> $datePaid<br/>
		<b>Amount Paid: </b> $$amountInCad <small>(Tip Amount: $$tip)</small><br/>
		<b>Amount in BTC: </b> $amountInBTC<br/>
		<b>Exchange Rate</b> at time of transaction: 1 BTC = $$exchangeRate<br/>
		<br/>
		<b>Description of Product/Service:</b><br/>
		$itemDescription<br/><br/>
		<b>Sold To:</b><br/>
		Customer at Cellular Number: $customerCell<br/>
		<div style="width: 100%; background-color: #efefef; padding: 6px;"><small>all transaction disputes ...</small></div>
	</div>

ENDOFRECEIPT;

}

// cross reference with merchants table


?>
</div>
</body>
</html>