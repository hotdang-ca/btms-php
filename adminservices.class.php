<?php

class AdminServices extends SQLite3 {
	function __construct() {
		date_default_timezone_set('America/Winnipeg');
		$dbToOpen = "./db/receivepayments.db";
		$this->open($dbToOpen);
		$this->busyTimeout(2000);
		$this->exec("CREATE TABLE IF NOT EXISTS ledger ( invoiceId INTEGER PRIMARY KEY, merchantId varchar(30), amountInCAD INTEGER, amountInBTC varchar(10), exchangeRate varchar(10), itemDescription varchar(250), customerCell varchar(11), dateCharged varchar(40), datePaid varchar(30), cleared INTEGER); ");
		$this->exec("CREATE TABLE IF NOT EXISTS opentransactions ( transactionId varchar(30) PRIMARY KEY UNIQUE, sharedSecret varchar(40), dateCharged varchar(40), datePaid varchar(30), amountOwingInBTC varchar(10), numVerifications varchar(2), generatedAddress varchar(40) ); ");
		$this->exec("CREATE TABLE IF NOT EXISTS merchants ( merchantNumber INTEGER PRIMARY KEY, merchantId VARCHAR(30), merchantName VARCHAR(40), merchantWalletAddress VARCHAR(34), merchantPrimaryContactName VARCHAR(40), merchantPrimaryAddress VARCHAR(40), merchantPrimaryCity VARCHAR(20), merchantPrimaryProvince VARCHAR(20), merchantPrimaryPostalCode VARCHAR(7), merchantPrimaryPhone VARCHAR(15), merchantTwoFactorNumber VARCHAR(15), merchantEmail VARCHAR(40), merchantBillingPreference INTEGER, merchantBillingNotes VARCHAR (100), startDate VARCHAR(20) ); ");
		// $this->exec("CREATE TABLE IF NOT EXISTS logins ();");
	}

	function logtoconsole($message) {
		error_log("BTMS: $message");
	}

	function doLogin($user, $pass) {
		return (true);
	}

	function listAllMerchants() {
		$sqlQuery = "SELECT * FROM merchants;";
		return $this->query($sqlQuery);
	}

	function addMerchant($merchantName, $merchantWalletAddress, $merchantPrimaryContactName, $merchantPrimaryAddress, $merchantPrimaryCity, $merchantPrimaryProvince, $merchantPrimaryPostalCode, $merchantPrimaryPhone, $merchantTwoFactorNumber, $merchantEmail, $merchantBillingPreference, $merchantBillingNotes) {
		// date started will be NOW.
		
		// handle the parts that we don't require right away
		$merchantId = (substr(uniqid(), -6));

		// if the public wallet address is blank, use the system wallet
		if ($merchantWalletAddress == '') {
			// the main wallet address
			$merchantWalletAddress = "156sECTsMkLxz49HX9b3HdMPd2itwziWyf";
		}

		// if the two factor number is blank, use the primary telephone number
		if ($merchantTwoFactorNumber == '') {
			$merchantTwoFactorNumber = $merchantPrimaryPhone;
		}

		$dateStarted = time();

		$this->logtoconsole("Inserting new merchant into the database.");

		$sqlQuery = "INSERT INTO merchants (merchantNumber, merchantId, merchantName, merchantWalletAddress, merchantPrimaryContactName, merchantPrimaryAddress, merchantPrimaryCity, merchantPrimaryProvince, merchantPrimaryPostalCode, merchantPrimaryPhone, merchantTwoFactorNumber, merchantEmail, merchantBillingPreference, merchantBillingNotes, startDate ) VALUES (NULL, '" . $merchantId . "', '" . $merchantName . "','" . $merchantWalletAddress . "','" . $merchantPrimaryContactName . "', '" . $merchantPrimaryAddress . "', '" . $merchantPrimaryCity . "', '" . $merchantPrimaryProvince . "', '" . $merchantPrimaryPostalCode . "', '" . $merchantPrimaryPhone . "', '" . $merchantTwoFactorNumber . "', '" . $merchantEmail . "', '" . $merchantBillingPreference . "', '" . $merchantBillingNotes . "', '" . $dateStarted . "');";

		return $this->exec($sqlQuery);
	}

	function listAllTransactions() {
		// return list of transactions for this merchant
		$sqlQuery = "SELECT * FROM ledger ORDER BY merchantId;";
		return $this->query($sqlQuery);
	}
}

?>