<?php
include_once("restricted.php");

$url        =   '';
$btnText    =   'Save';
$btnClass   =   'btn-primary btn-md';

//$userData   =   $AccessDB->getRecords('system_addressbook', "*", "pkaddressbookid =:id ",array(":id" => $addressbookid));
//$userData   =   !empty($userData) ? $userData[0] : [];

?>
<form name="passwordForm" id="passwordForm" method="post">
    <!-- <hr class="my-4"> -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="form-group">
                <label for="inputPassword4">Old Password <span class="redstar text-danger">*</span></label>
                <input type="password" class="form-control" id="inputPassword4" name="confirmoldpassword" placeholder="******">
            </div>
            <div class="form-group">
                <label for="inputPassword5">New Password <span class="redstar text-danger">*</span></label>
                <input type="password" class="form-control" id="inputPassword5" name="newpassword" placeholder="******">
            </div>
            <div class="form-group">
                <label for="inputPassword6">Confirm Password <span class="redstar text-danger">*</span></label>
                <input type="password" class="form-control" id="inputPassword6" name="confirmpassword" placeholder="******">
            </div>
        </div>
        <div class="col-md-6">
            <p class="mb-2">Password requirements</p>
            <p class="small text-muted mb-2">To create a new password, you have to meet all of the following requirements:</p>
            <ul class="small text-muted pl-4 mb-0">
                <!-- <li>Minimum 8 characters</li> -->
                <!-- <li>At least one special character</li> -->
                <!-- <li>At least one number</li> -->
                <!-- <li>Can’t be the same as a previous password</li> -->
                 <li>Enter Old password.</li>
                 <li>Enter New password & Confirm password.</li>
            </ul>
        </div>
    </div>
    <?php 
    echo saveBtn(
        $btnClass, 
        $btnText, 
        "saveRecord('{$_SESSION['app_url']}changepasswordaction.php','passwordForm')"
    ); 
    ?>
</form>