<?php
class receivePayments extends SQLite3 {
	function __construct() {
		$dbToOpen = "./db/receivepayments.db";
		$this->open($dbToOpen);
		$this->busyTimeout(2000);
		$this->exec("CREATE TABLE IF NOT EXISTS ledger ( invoiceId INTEGER PRIMARY KEY, merchantId varchar(30), amountInCAD INTEGER, amountInBTC varchar(10), exchangeRate varchar(10), itemDescription varchar(250), customerCell varchar(11), dateCharged varchar(40), datePaid varchar(30), cleared INTEGER); ");
		$this->exec("CREATE TABLE IF NOT EXISTS opentransactions ( transactionId varchar(30) PRIMARY KEY UNIQUE, sharedSecret varchar(40), dateCharged varchar(40), datePaid varchar(30), amountOwingInBTC varchar(10), numVerifications varchar(2), generatedAddress varchar(40) ); ");
		$this->exec("CREATE TABLE IF NOT EXISTS merchants ( merchantNumber INTEGER PRIMARY KEY, merchantId VARCHAR(30), merchantName VARCHAR(40), merchantWalletAddress VARCHAR(34), merchantPrimaryContactName VARCHAR(40), merchantPrimaryAddress VARCHAR(40), merchantPrimaryCity VARCHAR(20), merchantPrimaryProvince VARCHAR(20), merchantPrimaryPostalCode VARCHAR(7), merchantPrimaryPhone VARCHAR(15), merchantTwoFactorNumber VARCHAR(15), merchantEmail VARCHAR(40), merchantBillingPreference INTEGER, merchantBillingNotes VARCHAR (100), startDate VARCHAR(20) ); ");		
	}

	function logtoconsole($message) {
		error_log("BTMS: $message");
	}

	function sendConfirmation($merchant, $smscode, $recipient) {
		// this line loads the library 
		require('twilio-php/Services/Twilio.php'); 
 
		$account_sid = '***REMOVED***'; 
		$auth_token = '***REMOVED***';

		$client = new Services_Twilio($account_sid, $auth_token); 
		$client->account->messages->create(array( 
			'To' => "+1" . $recipient . "", 
			'From' => "+12048099804", 
			'Body' => "Passcode: " . $smscode ." to pay " . $merchant. "."
		));
	}

	function sendSMS($recipient, $message) {
		// this line loads the library 
		require('twilio-php/Services/Twilio.php'); 
 
		$account_sid = '***REMOVED***'; 
		$auth_token = '***REMOVED***';

		$client = new Services_Twilio($account_sid, $auth_token); 
		$client->account->messages->create(array( 
			'To' => "+1" . $recipient . "", 
			'From' => "+12048099804", 
			'Body' => "" + $message + ""
		));
	}

	function getMerchants() {
		// return list of transactions for this merchant
		// TODO: only select active merchants
		$sqlQuery = "SELECT * FROM merchants;";
		return $this->query($sqlQuery);
	}

	function getMerchant($merchantId) {
		// return list of transactions for this merchant
		// TODO: only select active merchants
		$sqlQuery = "SELECT * FROM merchants WHERE merchantId = '" . $merchantId . "';";
		return $this->query($sqlQuery);
	}
}

?>