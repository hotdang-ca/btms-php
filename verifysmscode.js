var merchantId = document.getElementById("merchantId").value;
var newSMScode = "";

function requestNewCode() {
	if (! merchantId) {
		alert("Please fill out merchant ID first.");
	} else {	
		smscoderequest=new XMLHttpRequest();
		smscoderequest.onreadystatechange=function() {
				if (smscoderequest.readyState==4 && smscoderequest.status==200) {
				newSMScode = smscoderequest.responseText;
				console.log("got new response code: " + newSMScode);
				alert("Your SMS code has been sent!");
			}
		}

		smscoderequest.open("POST","mobilecode.php",true);
		smscoderequest.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		var parameterString = "new=yes";
		smscoderequest.send(parameterString);	
	}	
}

function sendSmsCode(message, recipient) {
	// might not be needed
	var txtSmsCode = document.getElementById("smscode");

	xmlhttp=new XMLHttpRequest();

	xmlhttp.onreadystatechange=function() {
  		if (xmlhttp.readyState==4 && xmlhttp.status==200) {
    		return (xmlhttp.responseText);
		}
	}
	
	xmlhttp.open("POST","mobilecode.php",true);
	xmlhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");

	var parameterString = "message=" + message + "&recipient=" + recipient + "&smscode=" + newSMScode;
	xmlhttp.send(parameterString);
}

function verifySms() {
	var smsVerify = document.getElementById("smsverify");
	if (smsVerify.value === 0) {
		console.log("No SMS code entered.");
		alert("You must enter the SMS verification code provided to you. If you have not received it, press \"Send Code\" to generate a new one.");
		return false;
	}

	if (newSMScode === "") {
		console.log("No SMS code requested.");
		alert("SMS Two-Factor authentication is required. Please press \"Send Code\" to receive your One-time SMS verification code.");
		return false;
	}

	if (newSMScode === smsVerify.value) {
		console.log("It's the same!");
		return true;
	} else {
		console.log("It's NOT the same!!");
		alert("The SMS code you have entered was not correct. Please confirm, or press \"Send Code\" to receive another one.");
		return false;
	}
	
}
