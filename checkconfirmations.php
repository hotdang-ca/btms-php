<?php
include 'receivepayments.class.php';
$merchantId = $_POST["merchantId"];
$transactionId = $_POST["transactionId"];

$db = new receivePayments();
$db->logtoconsole("checking for confirmations in open transactions database.");
$opentransactionquery = "SELECT * FROM opentransactions WHERE transactionId = '" . $transactionId . "';";
$results = $db->query($opentransactionquery);
$row = $results->fetchArray();
$numVerifications = intval($row['numVerifications']);
$amountOwing = $row['amountOwingInBTC'];

$db->logtoconsole("number of verifications for $transactionId is $numVerifications; amount owing: $amountOwing");

echo("$numVerifications,$amountOwing");

?>