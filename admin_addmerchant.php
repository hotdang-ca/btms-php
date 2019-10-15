<!DOCTYPE html>
<html>
	<head>
		<meta name="viewport" content="width=device-width">
		<title>BitTeller Merchant Admin -- add merchant</title>
		<link rel="stylesheet" type="text/css" href="admin.css"/>
	</head>
	<body>
		<?php include '_merchants_sidebar.html'; ?>
		
		<h1>Add New Merchant</h1>
<?php
	if (! isset($_POST['merchantname'])) {
		// print the form

		echo<<<CREATE
		
		<form method="POST" id="newmerchantform">
			<input name="merchantname" placeholder="merchant name" type="text" />
			<input name="contactname" placeholder="Primary Contact Name" type="text" />
			<input name="address" placeholder="Address" type="text" />
			<input name="city" placeholder="City" type="text" />
			<input name="prov" placeholder="Province" type="text" />
			<input name="pc" placeholder="Postal Code" type="text" />
			<input name="phone" placeholder="Phone Number" type="tel" />
			<input name="smsnumber" placeholder="Cell Phone for SMS Codes (leave blank if same as above)" type="tel" />
			<input name="email" placeholder="Email Address" type="email" />
			<input name="billingnotes" placeholder="Billing Notes (Account #, etc)" type="text" />
			<input name="merchantWalletAddress" placeholder="Public Wallet Address (Copy &amp; Paste)" type="text" size="34" maxlength="34" />
			<br/><input name="Create" type="button" value="Create" onClick="verifyForm();" />
		</form>

		<script>
			function verifyForm() {
				var inputFields = document.getElementsByTagName("input");
				var needsAttention = 0;

				for (var i = 0; i < inputFields.length; i++) {
					if (inputFields[i].value === '') {
						// there ARE some exceptions to the rule...
						if (inputFields[i].name === "merchantWalletAddress") {
							console.log("Wallet Address is blank... using system wallet.");
							continue;
						}

						if (inputFields[i].name === "Create") {
							console.log("The submit button is an exceptoion.");
							continue;
						}

						if (inputFields[i].name === "smsnumber") {
							console.log("Number for SMS code blank... that's okay.");
							continue;
						}

						if (inputFields[i].name === "billingnotes") {
							continue;
						}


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
				document.getElementById("newmerchantform").submit();
				return true;
			}
		</script>
CREATE;
	} else {
		// insert the record
		require 'adminservices.class.php';
		$admin = new AdminServices();

		$success = "Undetermined.";
		if ($admin->addMerchant($_POST['merchantname'], $_POST['merchantWalletAddress'],  $_POST['contactname'],  $_POST['address'],  $_POST['city'],  $_POST['prov'],  $_POST['pc'], $_POST['phone'],  $_POST['smsnumber'],  $_POST['email'], 1,  $_POST['billingnotes'])) {

			$success = "Successfully inserted " . $_POST['merchantname'] . " into the database.";
		} else {
			$success = "Failed to insert the record: " . $admin->lastErrorMsg;
		}

		echo<<<DONE
		<div>
			<b>Result:</b> <em>$success</em><br/>
			<a href="admin_listmerchants.php">Back to List</a>
		</div>
DONE;
	}
?>
	<div style="position: absolute; bottom: 0px; right: 0px;">
		<a href="logout.php">Log out</a>
	</div>
	</body>
</html>