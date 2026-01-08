<?php
@session_start();
require_once("settings.php");
require_once($_SESSION['library_path']."classes/unrestricted.php");    
require_once($_SESSION['library_path']."helper.php");	 

// Get Order ID from request
$pkcontactusdetailid = $_REQUEST['pkcontactusdetailid'] ?? '';
// $orderID = 1;

if (!empty($pkcontactusdetailid)) 
{
  
    $contactusDetails       =   $AccessDB->getRecords('tblcontactusdetails', "*", "pkcontactusdetailid = '$pkcontactusdetailid' ORDER BY pkcontactusdetailid DESC");
    $detail                 =   $contactusDetails[0];
    $clientname             =   $detail['name'];

    $systemSettings      =   $AccessDB->getRecords('system_setting', "*", "1 LIMIT 1");
    $systemSetting       =   !empty($systemSettings) ? $systemSettings[0] : [];
    $systemSupport_email =   $systemSetting['support_email'];

    $clientName   = htmlspecialchars($detail['name']);
    $clientEmail  = htmlspecialchars($detail['email']);
    $clientPhone  = htmlspecialchars($detail['phone']);
    $serviceType  = htmlspecialchars($detail['servicetype']);
    $message      = nl2br(htmlspecialchars($detail['message']));

    // Email Body
    $body = "
    <h3>New Support Request from Website</h3>

    <table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>
        <tr>
            <th style='background: #f5f5f5; width: 25%;'>Name</th>
            <td>$clientName</td>
        </tr>
        <tr>
            <th style='background: #f5f5f5;'>Email</th>
            <td>$clientEmail</td>
        </tr>
        <tr>
            <th style='background: #f5f5f5;'>Phone</th>
            <td>$clientPhone</td>
        </tr>
        <tr>
            <th style='background: #f5f5f5;'>Service Type</th>
            <td>$serviceType</td>
        </tr>
    </table>

    <br><br>

    <h4>Message</h4>
    <div style='padding: 10px; background: #fafafa; border:1px solid #ddd; text-align: left;'>
        $message
    </div>
    ";


    
    
    $modulePrefix = 'contactus_'; // Later you can make this dynamic (e.g. $_REQUEST['module'])
    $emailSetting = $AccessDB->getRecords('system_emailsetting e LEFT JOIN tblmode m ON m.pkmodeid = e.fkmodeid','e.*, m.mode','1 LIMIT 1')[0];

    $fromEmail       = $emailSetting[$modulePrefix . 'emailaddress'] ?? '';
    $password        = $emailSetting[$modulePrefix . 'emailpassword'] ?? '';
    $fromName        = $emailSetting[$modulePrefix . 'fromname'] ?? '';
    $isEmailSend     = $emailSetting[$modulePrefix . 'isemailsend'] ?? 0;
    $additionalEmail = $emailSetting[$modulePrefix . 'additionalemail'] ?? '';
    $ccEmail         = $emailSetting[$modulePrefix . 'ccemail'] ?? [];
    $bccEmail        = $emailSetting[$modulePrefix . 'bccemail'] ?? [];
    $projectName     = $systemSetting['system_title'];
    $systemlogo      = $systemSetting['system_logo'];
    $currentMode     = $emailSetting['fkmodeid'] ?? '';
    $preSubjectText  = $emailSetting['mode'];

    $uploadURL      = $_SESSION['upload_url'].'/';
    $uploadPATH     = $_SESSION['upload_path'].'/';

    $toEmail         = [];

    if(!empty($additionalEmail))
    {
        $toEmail   =   explode(',', $additionalEmail);
    }
    if(!empty($clientEmail))
    {
        $toEmail[]   =   $clientEmail;
    }

    if($systemSupport_email)
    {
       $toEmail[] = $systemSupport_email;
    }

    if(!empty($ccEmail))
    {
        $ccEmail   =   explode(',', $ccEmail);
    }
    if(!empty($bccEmail))
    {
        $bccEmail   =   explode(',', $bccEmail);
    }

    $attachmentsArray = [];
    // if(!empty($orderpdffilename))
    // {
    //     $attachmentsArray[]   =   $uploadPATH .''. $orderpdffilename;
    // }

    //dump($attachmentsArray);
    
    $toEmail = array_unique($toEmail);
    $ccEmail = array_unique($ccEmail);
    $bccEmail = array_unique($bccEmail);

    $mailData = [
                    'fromEmail'    => $fromEmail,
                    'fromName'     => $fromName,
                    'toEmail'      => $toEmail,
                    'cc'           => $ccEmail,
                    'bcc'          => $bccEmail,
                    'subject'      => "New Support Request from Website",
                    'templatePath' => "emailgernaltemplate.php",
                    'templateVars' => [
                        'clientName'          => $clientname,
                        'projectName'         => $projectName,
                        'emailBody'           => $body,
                        // 'emailfooter'         => file_get_contents("../emailfooter.php"),
                        'root_url'              => $_SESSION['root_url'],
                        'upload_url'            => $_SESSION['upload_url'],
                        'systemlogo'            => $_SESSION['upload_url']. $systemlogo,
                       
                    ],
                    // 'attachments'       => [],
                    'attachments'       => $attachmentsArray,
                    'smtpUser'          => $fromEmail,
                    'smtpPass'          => $password,
                    'mode'              => $currentMode,
                    'preSubjectText'    => $preSubjectText
                ];

                $isSendEmail = false;
                if ($isEmailSend == 1) 
                {
                    $isSendEmail = SEND_EMAIL($mailData);
                }


                if($isSendEmail)
                {
                    echo json_encode(['status' => 'success','message' => 'Contact Us Request Received.']);
                }
                else
                {
                    echo json_encode(['status' => 'error','message' => 'Contact Us Request failed.']);
                }

}




?>
