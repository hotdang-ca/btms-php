var statusArea = document.getElementById("confirmations");

var txtMerchantId = document.getElementById("merchantId").innerHTML;
var txtBTCAddress = document.getElementById("btc_address").innerHTML;
var txtTransactionId = document.getElementById("transactionId").innerHTML;
var txtAmountOwing = document.getElementById("btc_owing").innerHTML;

statusArea.innerHTML = " Initiating transaction...";

		// + txtBTCAddress + " for merchant "
		// + txtMerchantId + " with transaction #" 
		// + txtTransactionId + " in the amount of "
		// + txtAmountOwing + "...";

		// repeat this every so often

function checkVerifications() {
	console.log("running a repeating function.");

	var xmlhttp=new XMLHttpRequest();
	if (xmlhttp) {
		xmlhttp.onreadystatechange=function(){
			if (xmlhttp.readyState==4) {
				if (xmlhttp.status == 200) {
					var responseArray = xmlhttp.responseText.split(",");
					var amountOwingInBTC = parseFloat(responseArray[1]).toFixed(8);
					var numVerifications = parseInt(responseArray[0]);
					console.log("Amount owing: " + amountOwingInBTC + ", Verifications: " + numVerifications);
					if (numVerifications === -1) {
						statusArea.innerHTML = "Waiting for full payment confirmation. " + amountOwingInBTC + " remaining.";
					} else if (numVerifications === 0) {
						if (amountOwingInBTC <= 0) {
							statusArea.innerHTML = "Payment received IN FULL. Waiting for more verifications " + numVerifications + " verifications. ";
						} else {
							// if it's an ugly ugly number, make it friendly

							statusArea.innerHTML = "Partial payment received. Waiting for more verifications: " + numVerifications + " verifications received. <br/>Remaining balance:" + amountOwingInBTC + " remaining.";	
						}
						
					} else if (numVerifications > 0) {
						if (amountOwingInBTC <= 0) {
							statusArea.innerHTML = "<big>Payment verified and received in full. " + numVerifications + " verifications.</big><br/><a href=\"receipt.php?t=" + txtTransactionId + "\">View Receipt.</a>";
							clearInterval(myVar);
						} else {
							statusArea.innerHTML = "Payment confirmed with " + numVerifications + " verifications.  Waiting for remaining balance. " + amountOwingInBTC + " remaining.";
						}
					} else {
						statusArea.innerHTML = "Unsure about status. " + numVerifications + " verifications.";
					}				
				} else {
					// readyStatus and state is something different.				
				}
			}
		} /* onReadyState */
		
		// establish connection
		xmlhttp.open("POST","checkconfirmations.php",true);
		// set up for POST
		xmlhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		// grab values, and send, all in one fell swoop!
		var parameterString = "merchantId=" + txtMerchantId + "&transactionId=" + txtTransactionId;
		xmlhttp.send(parameterString);
	}		
}

var myVar=setInterval(function(){checkVerifications()},5000);