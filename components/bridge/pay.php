<?php

	date_default_timezone_set("Asia/Kolkata");
	
	require '../includes/initialize.php';
	
	check_login();
	//die('d');
	require_once 'PHP_BridgePG/BridgePGUtil.php';
	
	
	$amt = '50';

	$bconn = new BridgePGUtil();
	$p = array(
	//  'csc_id' => $_SESSION['user']['username'],
		'csc_id' => $_SESSION['csc_id'],
		'merchant_receipt_no' => 'Recpt#' . rand(100,999),
		'txn_amount' => $amt,
		'return_url' => 'http://52.77.247.10/pet_app/public/vle/BridgePG/pay_success.php',
		'cancel_url' => 'http://52.77.247.10/pet_app/public/vle/BridgePG/pay_success.php',
		'txn_amount' => $amt,
		'product_id' => '5648623762',
		'merchant_txn' => 'MW' . rand(1000, 9999)
	);

	$bconn->set_params($p);
	$enc_text = $bconn->get_parameter_string();
	$frac = $bconn->get_fraction();
	?>


	<center>
		<img src="img/loading.gif" />
	</center>
	<form method="post" id="pay" action="http://pay.csccloud.in/pay/m2b/<?php echo $frac;?>">
	   <input type="hidden" name="message" value="<?=$enc_text;?>" />
	
	</form>
	<script src="js/jquery.min.js"></script>
	<script>
		$(function(){
			
			setTimeout(function(){
				
				$('#pay').submit();
			}, 1500);
			
			
			
		});
	</script>