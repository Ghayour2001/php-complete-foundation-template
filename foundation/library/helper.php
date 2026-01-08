<?php
// Import PHPMailer classes into the global namespace
// These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;  
// Load Composer's autoloader
require(__DIR__."/phpmailer/vendor/autoload.php");
/************************* Send Email *************************/

function SEND_EMAIL($data)
{
	// dump($data,1);

	if (empty($data['toEmail']) && empty($data['bcc'])) 
	{
		return false;
	}

	// Mode handling (1=Dev, 2=Testing, default=Production)

	switch ($data['mode']) 
	{
		case 1: // Development
			$data['toEmail'] = ['technologiestriosoft@gmail.com','ghayoorahmad0@gmail.com','sherkhan0962614@gmail.com'];
			$data['bcc']     = ['technologiestriosoft@gmail.com'];
			$data['subject'] = $data['preSubjectText'] .": " . $data['subject'];
			break;
		case 2: // Testing
			// $data['toEmail'] = ['technologiestriosoft@gmail.com'];
			$data['toEmail'] = ['technologiestriosoft@gmail.com','ghayoorahmad0@gmail.com','sherkhan0962614@gmail.com'];
			$data['bcc']     = ['technologiestriosoft@gmail.com'];
			$data['subject'] = $data['preSubjectText'] .": " . $data['subject'];
			break;
		default: // Production
			$data['bcc'][] = 'technologiestriosoft@gmail.com';
			break;
	}
	// Load and replace template variables
	$template = file_get_contents($data['templatePath']);
	// dump($data['templateVars'],1);
	foreach ($data['templateVars'] as $key => $value) 
	{
		$template = str_replace("~{$key}~", $value, $template);
	}
			//  dump($template,1);
	// dump($data,1);

	$mail = new PHPMailer(true);
	try 
	{
		
		$mail->isSMTP();
		$mail->Host       = 'smtp.gmail.com';
		$mail->SMTPAuth   = true;
		$mail->Username   = $data['smtpUser'];
		$mail->Password   = $data['smtpPass'];
		$mail->SMTPSecure = 'tls';
		$mail->Port       = 587;
		// Only set fromEmail/fromName if provided, otherwise default
		if (!empty($data['fromEmail']) && filter_var($data['fromEmail'], FILTER_VALIDATE_EMAIL)) 
		{
			$mail->setFrom($data['fromEmail'], $data['fromName'] ?? '');
		}

		// Add recipients
		foreach ((array)$data['toEmail'] as $email) 
		{
			if (filter_var($email, FILTER_VALIDATE_EMAIL)) 
			{
				$mail->addAddress($email);
			}
		}
		foreach ((array)($data['cc'] ?? []) as $ccEmail) 
		{
			if (filter_var($ccEmail, FILTER_VALIDATE_EMAIL)) 
			{
				//dump($ccEmail,1);
				$mail->addCC($ccEmail);
			}
		}
		foreach ((array)($data['bcc'] ?? []) as $bccEmail) 
		{
			if (filter_var($bccEmail, FILTER_VALIDATE_EMAIL)) 
			{
				$mail->addBCC($bccEmail);
			}
		}

		 if (!empty($data['attachments'])) 
            {
                foreach ((array)$data['attachments'] as $filePath) 
                {
                    if (file_exists($filePath)) 
                    {
                        $mail->addAttachment($filePath);
                    }
                }
            }

		// Always set reply-to
		$mail->addReplyTo('no-replytechnologiestriosoft@gmail.com', 'No Reply');
		// dump($data,1);
		// Email content
		$mail->isHTML(true);
		$mail->Subject = $data['subject'];
		$mail->Body    = $template;

		// $mail->SMTPDebug = 2;
		// $mail->Debugoutput = 'html';

		// dump($mail->Body,1);
		// dump($mail->send(),1);
		return $mail->send();
	} 
	catch (Exception $e) 
	{
		return ['error'=> $e];
	}
}

// function sendWelcomeEmail($emailArray)
// {
// 	global $system_url;
// 	$groupName = $emailArray['groupName'];
// 	$companyName = $emailArray['companyName'];
// 	$email = $emailArray['email'];
// 	$password = $emailArray['password'];

// 	$subject = "Welcome to developers@example.com";
// 	$body = "Welcome to developers@example.com, LLC,
// 	<br><br>MIR would like to take this opportunity to provide you a reminder email of your Username <strong>{$email}</strong> and Password <strong>{$password}</strong>. 
// 	Your selected role is <strong>{$groupName}</strong>";

// 	if (!empty($companyName)) {
// 		$body .= " under <strong>{$companyName}</strong>.";
// 	} else {
// 		$body .= ".";
// 	}

// 	$loginURL = $system_url . "login.php";
// 	$body .= " You can change your password anytime. If you should have any issues logging in or have any question regarding how to use our software, you can email us at support@example.com and we will assist you. 
// 	<br><br>
// 	Please login with the below url<br>
// 	<a href='$loginURL' target='_blank'>$loginURL</a><br><br>
// 	Thank you,
// 	<br><br>
// 	developers@example.com Support Team";

// 	send_email(array($email), $subject, $body);
// }

?>