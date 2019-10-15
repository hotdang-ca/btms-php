<?php
require 'merchantservices.class.php';
$merchantServices = new MerchantServices();

if (isset($_POST['merchantId'])) {
	$merchantId = $_POST['merchantId'];
	// there is a merchant ID..

	if (isset($_POST['user']) && isset($_POST['pass'])) {
		if ($merchantServices->doLogin($_POST['user'], $_POST['pass'])) {
			session_start();
			$_SESSION['merchantId'] = $merchantId;
			header("Location: merchants_orders.php");
		} else {
			header("Location: login.php");
		}
	} else {
		// merchant id, but no login info
		echo<<<EOF
<h1>Merchant Login</h1>
<form method="POST" id="loginForm" action="">
	<input id="merchantId" name="merchantId" type="text" placeholder="Merchant ID" value="$merchantId" disabled="disabled" /><br/>
	<input name="user" type="text" placeholder="username" /><br/>
	<input name="pass" type="password" placeholder="password" /><br/>
	<input name="smsverify" id="smsverify" type="text" placeholder="mobilecode" /> <input type="button" value="Send Code" onClick="sendCode();"/><br/>
	<input type="button" value="Login" onClick="doVerify();" />
</form>
<script src="verifysmscode.js"></script>
<script>
	function doVerify() {
		if (verifySms()) {
			// don't forget to also check username and password!
			
			document.getElementById("merchantId").removeAttribute("disabled");
			document.getElementById("loginForm").submit();
			return true;
		} else {
			return false;
		}
	}

	function sendCode() {
		requestNewCode();
		return false;
	}

</script>
EOF;
	}
} else {
	echo<<<GETMERCHANTID

	<form method="POST" action="login.php">
		<input name="merchantId" type="text" placeholder="Merchant ID" /><br/>
		<input type="submit"/>
	</form>
GETMERCHANTID;
}

?>