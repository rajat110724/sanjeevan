<?php
if($to!="")
{
 
	$mail = new PHPMailer();
	$mail->IsSMTP();                                   // send via SMTP
	$mail->Host     = "mail.oamagencies.com"; // SMTP server
	$mail->SMTPAuth = true;     // turn on SMTP authentication
	$mail->Username = "noreply@oamagencies.com";  // SMTP username
	$mail->Password = "tIScK28ocOa#"; // SMTP password
	$mail->From     = "noreply@oamagencies.com";
	$mail->FromName = "Ratnavali Gems & Pearls";                        
     $mail->SMTPSecure = 'tls';                       
     $mail->Port = 587;   
	$mail->IsHTML(true); 
	
	$mail->AddAddress($to);
	$mail->addBCC('rajatdh07@gmail.com');
	
	$mail->AddReplyTo("noreply@oamagencies.com");
	
	$mail->WordWrap = 100;                              // set word wrap
	//$mail->AddAttachment($attachment);      // attachment
	$mail->IsHTML(true);                               // send as HTML
	$mail->Subject  =  $subject;
	$mail->Body   =  $body;
	
	 //temp disable
	if(!$mail->Send())
	{
	echo "Message was not sent";
	echo "Mailer Error: " . $mail->ErrorInfo;
	exit;
	}
	else
	{
	//echo "Message was sent";
	}
	

} ?>