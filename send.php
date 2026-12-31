<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {

$mail->isSMTP();

$config = require __DIR__ . '/config.php';

$mail->Host = $config['smtp_host'];
$mail->SMTPAuth = true;
$mail->Username = $config['smtp_username'];
$mail->Password = $config['smtp_password'];

$mail->SMTPSecure=PHPMailer::ENCRYPTION_STARTTLS;

$mail->Port=587;


$mail->setFrom(
'info@riwaajevents.com',
'Riwaaj Event'
);


/* JISKO DETAILS BHEJNI HAI */
$mail->addAddress(
'info@riwaajevents.com'
);

$mail->isHTML(true);

$mail->Subject='New Event Booking';


$mail->Body="

<h2>New Event Booking</h2>

<b>Name:</b> ".$_POST['name']."<br>

<b>Phone:</b> ".$_POST['phone']."<br>

<b>Event:</b> ".$_POST['event_type']."<br>

<b>Guest Count:</b> ".$_POST['guest_count']."<br>

<b>Event Date:</b> ".$_POST['event_date']."<br>

<b>City:</b> ".$_POST['city'];

$mail->send();

header("Location:thankyou.html");

}

catch(Exception $e){

echo "Mail Error: ".$mail->ErrorInfo;

}

?>