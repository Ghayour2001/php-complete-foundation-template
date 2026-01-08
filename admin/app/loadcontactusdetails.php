<?php
session_start();
include_once("restricted.php");
// dump($_REQUEST);
$id =   $_REQUEST['id'];
$contactusDetails       =   $AccessDB->getRecords('tblcontactusdetails', "*", "pkcontactusdetailid = '$id' ORDER BY pkcontactusdetailid DESC");
$detail = $contactusDetails[0];

$AccessDB->updateRecord('tblcontactusdetails',array("isread"), array("1"),"pkcontactusdetailid = '$id'");
?>
<div class="modal-header">
    <h5 class="modal-title">Contact Us Details</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body">
    <table class="table table-bordered">
        <tbody>
            <tr>
                <th style="width: 30%;">Name</th>
                <td><?php echo htmlspecialchars($detail['name']); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($detail['email']); ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo htmlspecialchars($detail['phone']); ?></td>
            </tr>
            <tr>
                <th>Service Type</th>
                <td><?php echo htmlspecialchars($detail['servicetype']); ?></td>
            </tr>
            <tr>
                <th>Message</th>
                <td><?php echo nl2br(htmlspecialchars($detail['message'])); ?></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    <!-- Optional: Add actions like mark as read, reply, etc. -->
</div>