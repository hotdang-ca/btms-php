<?php

// $callbackUrl = "http://direct.hotdang.ca/apps/btms/callback.php?transactionId=" . $lastRow . "&secret=" . $sharedSecret;
include 'receivepayments.class.php';

$sharedSecret = $_GET['secret'];

$real_secret = '***REMOVED***';
$transactionId = $_GET['transactionId'];
$transaction_hash = $_GET['transaction_hash'];
$input_transaction_hash = $_GET['input_transaction_hash'];
$input_address = $_GET['input_address'];
$value_in_satoshi = $_GET['value'];
$value_in_btc = $value_in_satoshi / 100000000;

$confirmations = $_GET['confirmations'];

error_log("BTMS: received callback that $value_in_btc was received with $confirmations confirmations for transaction # $transactionId");
$db = new receivePayments();
// update record with numVerifications
	// get total amount owing
$howmuchowingQuery = "SELECT amountOwingInBTC FROM opentransactions WHERE transactionId = '" . $transactionId . "';";
$howMuchOwing = $db->querySingle($howmuchowingQuery);
	// subtract what was received
$remainingBalance = $howMuchOwing - $value_in_btc;
error_log("Owing: $howMuchOwing | Received: $value_in_btc | Difference: " . $remainingBalance);
	
// update with difference
$updateopentransactionsQuery = "UPDATE opentransactions SET numVerifications = '". $confirmations ."', amountOwingInBTC = '" . $remainingBalance . "' WHERE transactionId = '" . $transactionId . "';";
$db->exec($updateopentransactionsQuery);

if ($confirmations >= 1 && $howMuchOwing <= 0) {
	error_log("BTMS: received enough confirmations.");
	$transactionTime = time();
	$updateopentransactionsQuery = "UPDATE opentransactions SET datePaid ='" . $transactionTime . "' WHERE transactionId = '" . $transactionId . "';";
	$updateledgertransactionQuery = "UPDATE ledger SET datePaid ='" . $transactionTime . "', cleared = '1' WHERE invoiceId = '" . $transactionId . "';";

	$db->exec($updateopentransactionsQuery);
	$db->exec($updateledgertransactionQuery);

	echo("*ok*");
} else {
	echo("Waiting for more confirmations.");	
	error_log("BTMS: not enough confirmations.");
}

$db->close();

?>