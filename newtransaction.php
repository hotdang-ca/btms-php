<!DOCTYPE html>
<html>
	<head>
		<meta name="viewport" content="width=device-width">
		<title>BitTeller Transaction</title>
		<link rel="stylesheet" type="text/css" href="admin.css"/>
		<style>
			table {
				display: table;
				margin: 0 auto;
			}
		</style>
	</head>
	<body>
		<div id="header">
			<img src="img/bitlogomini.png" />
		</div>
		<div id="content">
<?php
include 'receivepayments.class.php';

$merchantId = $_GET['merchantId'];
$amountInCAD = $_GET['amount'];
$itemDescription = $_GET['desc'];
$phoneNumberFiltering = array("-", ".", "~", " ");
$smscode = $_GET['smscode'];

$customerCell = str_replace($phoneNumberFiltering, "", $_GET['cell']);
$tip = $_GET['tip'];

if (!$tip) {
	$totalDue = $amountInCAD;
} else {
	$totalDue = $amountInCAD + $tip;	
}

$amountOwingInBTC = file_get_contents("http://blockchain.info/tobtc?currency=CAD&value=$totalDue");


if (! $merchantId) {

	// get lists of merchants
	$db = new receivePayments();

	$merchants = $db->getMerchants();
	// build option code
	$merchantListCode = "";
	while ($row = $merchants->fetchArray()) {
		$thisMerchantId = $row['merchantId'];
		$thisMerchantName = $row['merchantName'];
		$merchantListCode .= "\n<option value=\"$thisMerchantId\">$thisMerchantName</option>";
	}

	echo<<<NEWPAGE
<form id="new" method="GET" action="newtransaction.php">
	<h1>New Transaction</h1>
		<table cellpadding="1" cellspacing="0" border="0">
		<!-- <tr><td><b>Merchant ID</b>: </td><td><input name="merchantId" type="text"/></td></tr> -->
		<tr><td><b>Merchant:</b> </td><td><select name="merchantId">$merchantListCode</select></td></tr>
		<tr><td><b>Amount (in CAD)</b>: </td><td><input name="amount" value="$amountInCAD" type="number" placeholder="0.00"/></td></tr>
		<tr><td><b>Item Description</b>: </td><td><input name="desc" type="text" value="$itemDescription" placeholder="Cup-o-Joe"/></td></tr>
		<tr><td><b>Customer Cell #</b>: </td><td><input name="cell" type="phone" value="$customerCell" placeholder="000-000-0000"/></td></tr>
		<tr><td>&nbsp;</td><td><input type="button" value="New Transaction" onClick="verify();" /></td></tr>
	</table>
	
</form>

	<script>
		function verify() {
			var inputFields = document.getElementsByTagName("input");
			var needsAttention = 0;

			for (var i = 0; i < inputFields.length; i++) {
				if (inputFields[i].type === 'button') {
					continue;
				}

				if (inputFields[i].value === '') {
					needsAttention++;
					inputFields[i].style.border = "2px solid #ff0000";
					// inputFields[i].focus();
				} else {
					inputFields[i].style.border = "1px solid #00ff00";
				}
			}

			if (needsAttention > 0) {
				alert("All fields must be specified. Please correct the " + needsAttention + " fields that require attention.");
				return false;
			} 

			// if we're here, we are all validated.
			document.getElementById("new").submit();
			return true;
		}
	</script>
	</div>
</body></html>
NEWPAGE;

	exit();
}

if (! isset($smscode) ) {
	// if $tip has a value, then this should NOT execute.
	$request = new receivePayments();
	$smscode = substr(uniqid(), -6); // let's take the last few characters of these

	$merchant = $request->getMerchant($merchantId);
	// build option code
	$merchantListCode = "";
	while ($row = $merchant->fetchArray()) {
		$thisMerchantName = $row['merchantName'];
	}
//
	// this sms is confirmed working, we may as well disable for now.
	$request->sendConfirmation("Winnipeg One Stop Web Shop", $smscode, $customerCell);
	echo<<<SMSCODE
	<h1>New Purchase from $thisMerchantName</h1>
	<p>You have been sent an SMS code to verify. Please enter that here:</p>
	<table>
		<tr><td>
			<input type="text" name="smscode" id="smscode" placeholder="enter sms code here" />
			<input type="hidden" name="smsverify" id="smsverify" value="$smscode" />
			<input type="hidden" name="merchantId" value="$merchantId"/>
			<input type="hidden" name="amount" value="$amountInCAD"/>
			<input type="hidden" name="desc" value="$itemDescription"/>
			<input type="hidden" name="cell" value="$customerCell"/>
			<button id="verifycode">Verify Code</button><br/>
			<span id="smsresult"></span>
		</td></tr>
	</table>

	<script>
		var btnVerify = document.getElementById("verifycode");
		var txtSmsCode = document.getElementById("smscode");
		var smsVerify = document.getElementById("smsverify");
		var smsResult = document.getElementById("smsresult");

		btnVerify.addEventListener('click', function(){
			if (txtSmsCode.value === smsVerify.value) {
				console.log("It's the same!");
				smsResult.innerHTML = "Matched! Forwarding to payment page...";
				var stringParams = "merchantId=$merchantId&amount=$amountInCAD&desc=$itemDescription&cell=$customerCell&smscode=$smscode";
				window.location.assign("http://ms.bitteller.ca/newtransaction.php?" + stringParams);
			} else {
				console.log("It's NOT the same!!");
				smsResult.innerHTML = "Not the same! Try again!";
			}
		}, false);
	</script>
	</div>
	</body></html>
SMSCODE;


	exit();
}

if (! isset($tip)) {
	$message = $_GET['message'];

	if (isset($message)) {
		echo("<div style=\"width:100%; background-color: #f5a9a9; border: 2px solid #ff0000;\">$message</div>");
	}
	echo<<<EOF
	<h1>Tip Amount</h1>
	<table><tr><td>
		<form name="form" method="GET" action="newtransaction.php">
			<b>Subtotal</b>: $<span id="subtotal">$amountInCAD</span> ($amountOwingInBTC BTC) for <br/>$itemDescription.<br/><br/>
			<b>Enter tip amount</b>
			<input type="number" name="tip" id="tip" placeholder="0.00" value="0.00" step="0.01" style="display: block; width:50%; margin: 0 auto;"/> <br/>
			<button onClick="document.getElementById('tip').value = (parseFloat('0.00')).toFixed(2); return false;">NO TIP</button>
			<button onClick="document.getElementById('tip').value = (parseFloat(document.getElementById('subtotal').innerHTML) * 0.05).toFixed(2); return false;">5%</button>
			<button onClick="document.getElementById('tip').value = (parseFloat(document.getElementById('subtotal').innerHTML) * 0.10).toFixed(2); return false;">10%</button>
			<button onClick="document.getElementById('tip').value = (parseFloat(document.getElementById('subtotal').innerHTML) * 0.15).toFixed(2); return false;">15%</button>
			<button onClick="document.getElementById('tip').value = (parseFloat(document.getElementById('subtotal').innerHTML) * 0.20).toFixed(2); return false;">20%</button><br/>
			<input type="hidden" name="merchantId" value="$merchantId"/>
			<input type="hidden" name="amount" value="$amountInCAD"/>
			<input type="hidden" name="desc" value="$itemDescription"/>
			<input type="hidden" name="cell" value="$customerCell"/>
			<input type="hidden" name="smscode" value="$smscode"/><br/>
			<input type="submit" style="width:75%; height: 44px; margin: 0 auto;"></input>
		</form>
	</td></tr></table>
</div>
</body></html>
EOF;
	exit();
}


if (floatval($amountOwingInBTC) < 0.001) {
	$message = "Minimum transaction size must be greater than 0.001 BTC.";
	$headerString = "Location: http://ms.bitteller.ca/newtransaction.php?message=$message&merchantId=$merchantId&amount=$amountInCAD&desc=$itemDescription&cell=$customerCell&smscode=$smscode";
	header($headerString);
	exit();
}

$tickerData = json_decode(file_get_contents("https://api.vaultofsatoshi.com/public/ticker?order_currency=BTC&payment_currency=CAD"));
$cadRate = $tickerData->data->average_price->value;
$sharedSecret = uniqid();
$dateCharged = time();

$db = new receivePayments();
$db->logtoconsole("creating new transaction for merchant $merchantId in the amount of $amountInCAD CAD, which is $itemDescription. Customer Cell: $customerCell");
$merchant = $db->getMerchant($merchantId);
$merchantListCode = "";
while ($row = $merchant->fetchArray()) {
	$thisMerchantName = $row['merchantName'];
}

$ledgerQuery = "INSERT INTO ledger (invoiceId, merchantId, amountInCAD, amountInBTC, exchangeRate, itemDescription, customerCell, dateCharged, cleared) VALUES (NULL, '" . $merchantId . "', " . $totalDue . ", '" . $amountOwingInBTC . "', '" . $cadRate . "', '" . $itemDescription . "', '" . $customerCell . "', '" . $dateCharged . "', 0);";
$ledgerQueryResult = $db->exec($ledgerQuery);
$lastRow = $db->lastInsertRowID();

$publicBitcoinAddress = "156sECTsMkLxz49HX9b3HdMPd2itwziWyf";
$callbackUrl = "http://ms.bitteller.ca/callback.php?transactionId=" . $lastRow . "&secret=" . $sharedSecret;
$root_url = 'https://blockchain.info/api/receive';
$parameters = 'method=create&address=' . $publicBitcoinAddress . '&callback='. urlencode($callbackUrl);
$response = file_get_contents($root_url . '?' . $parameters);
$object = json_decode($response);

$bitcoinAddress = "bitcoin:" . $object->input_address . "?amount=" . $amountOwingInBTC . "&label=BitTellerMerchantServices";
$bitcoinQrImage = "https://blockchain.info/qr?data=" . urlencode($bitcoinAddress) . "&size=250";
echo("<h1>$thisMerchantName</h1>");
echo("<div style=\"width: 70%; margin: 0 auto; padding: 6px; border: 3px dotted rgb(255, 158, 53);\">");
echo("<span style=\"display:none\" id=\"merchantId\">$merchantId</span></h1>");
echo("<a href=\"$bitcoinAddress\"><img src=\"$bitcoinQrImage\" border=\"0\" style=\"float: left; margin-right:32px;\"/></a><br/>");
echo("Transaction #<span id=\"transactionId\">$lastRow</span>: $$totalDue ($$amountInCAD + $$tip tip)");
echo("<h2>Please pay $$totalDue<br/>BTC <span id=\"btc_owing\">$amountOwingInBTC</span><br/><small style=\"font-size: 0.5em;\">(1.0000 BTC = $cadRate CAD)</small></h2>To:<pre style=\"\"><span id=\"btc_address\">" . $object->input_address . "</span></pre>");
echo("<b>Number of confirmations: </b><span id=\"confirmations\"></span>");
echo("</div>");


$opentransactionsQuery = "INSERT INTO opentransactions (transactionId, sharedSecret, dateCharged, amountOwingInBTC, generatedAddress, numVerifications) VALUES ('" . $lastRow . "', '" . $sharedSecret . "', '". $dateCharged . "', '" . $amountOwingInBTC . "', '" . $object->input_address . "', '-1');";
if ($db->exec($opentransactionsQuery)) {
	// if it was successfully inserted...
	echo("<script src=\"checkconfirmations.js\"></script>");
}

$db->close();

?>