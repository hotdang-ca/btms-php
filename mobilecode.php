<?php
if (isset($_POST['new'])) {
	// this could even be a merchant ID that's passed in here.
	$smscode = (substr(uniqid(), -6));
	$merchantId = $_POST['merchantId'];
	$recipient = "2046886211";
	echo($smscode);
	// TODO: get merchantId, figure out their mobile number.

	sendSmsTo("Your BitTeller Merchant Services One-Time SMS Login Code: $smscode", $recipient);
	exit();
}

function sendSmsTo($message, $recipient) {
	// this line loads the library 
	require('twilio-php/Services/Twilio.php'); 

	$account_sid = '***REMOVED***'; 
	$auth_token = '***REMOVED***';

	$client = new Services_Twilio($account_sid, $auth_token); 
	$client->account->messages->create(array( 
		'To' => "+1" . $recipient . "", 
		'From' => "+12048099804", 
		'Body' => "" . $message . ": " . $smscode
	));
}


?>