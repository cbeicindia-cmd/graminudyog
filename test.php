<?php
	// Authorisation details.
	$username = "graminudyogsevakendra@gmail.com";
	$hash = "bf96a5da7ecd48ca3e8d1baefaf81a4406917ab9d0698dfdd609ab168b7bfe5e";

	// Config variables. Consult http://api.textlocal.in/docs for more info.
	$test = "0";

	// Data for text message. This is the text message data.
	$sender = "GUSKIN"; // This is who the message appears to be from.
	$numbers = "918896167848"; // A single number or a comma-seperated list of numbers
	$message = "GUSK-%nDear partner, your TPIN reset otp is 1234Don%27t share with anyone Regards Gramin";

	// 612 chars or less
	// A single number or a comma-seperated list of numbers
	//$message = rawurlencode($message);

	$data = "username=".$username."&hash=".$hash."&message=".$message."&sender=".$sender."&numbers=".$numbers."&test=".$test;
	echo$data;
	$ch = curl_init('http://api.textlocal.in/send/?');
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$result = curl_exec($ch); // This is the result from the API
	echo $result;
	curl_close($ch);
?>