<?php
session_start();
include_once("restricted.php");

$contactusDetails       =   $AccessDB->getRecords('tblcontactusdetails', "*", "1 ORDER BY pkcontactusdetailid DESC");
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h3 mb-0 page-title">Contact Us Details</h2>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>contactsusdetails.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
                </div>
            </div>
            <!-- table -->
            <div class="row">
                <!-- Striped rows -->
                <div class="col-md-12 my-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="toolbar row mb-3">
                                    <div class="col">
                                        <form class="form-inline">
                                            <div class="form-row">
                                                <div class="form-group col-auto">
                                                    <label for="search" class="sr-only">Search</label>
                                                    <input type="text" class="form-control" id="search" value="" placeholder="Search">
                                                </div>
                                                <div class="form-group col-auto ml-3">
                                                    <label class="my-1 mr-2 sr-only" for="inlineFormCustomSelectPref">Status</label>
                                                    <select class="custom-select my-1 mr-sm-2" id="inlineFormCustomSelectPref">
                                                        <option selected>Choose...</option>
                                                        <option value="1">Processing</option>
                                                        <option value="2">Success</option>
                                                        <option value="3">Pending</option>
                                                        <option value="3">Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- <div class="col ml-auto">
                                        <div class="dropdown float-right">
                                            <button class="btn btn-secondary dropdown-toggle" type="button" id="actionMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action </button>
                                            <div class="dropdown-menu" aria-labelledby="actionMenuButton">
                                                <a class="dropdown-item" href="#">Export</a>
                                                <a class="dropdown-item" href="#">Delete</a>
                                                <a class="dropdown-item" href="#">Something else here</a>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                                <!-- table -->
                                <table class="table table-bordered">
                                    <thead>
                                        <tr role="row">
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="all">
                                                    <label class="custom-control-label" for="all"></label>
                                                </div>
                                            </th>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Service Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if(!empty($contactusDetails))
                                        {
                                            $counter    =   1;
                                            foreach($contactusDetails as $detail)
                                            {
                                                ?>
                                                <tr style="cursor: pointer;">
                                                <td onclick="event.stopPropagation();">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="<?php echo $detail['pkcontactusdetailid']; ?>">
                                                        <label class="custom-control-label" for="<?php echo $detail['pkcontactusdetailid']; ?>"></label>
                                                    </div>
                                                </td>

                                                <td onclick="loadcontactusdetails('<?php echo $detail['pkcontactusdetailid']; ?>')">
                                                    <?php echo $counter++; ?>
                                                </td>
                                                <td onclick="loadcontactusdetails('<?php echo $detail['pkcontactusdetailid']; ?>')">
                                                    <?php echo $detail['isread'] == 0 ? '<strong>' . $detail['name'] . '</strong>' : $detail['name']; ?>
                                                </td>
                                                <td onclick="loadcontactusdetails('<?php echo $detail['pkcontactusdetailid']; ?>')">
                                                    <?php echo $detail['isread'] == 0 ? '<strong>' . $detail['email'] . '</strong>' : $detail['email']; ?>
                                                </td>
                                                <td onclick="loadcontactusdetails('<?php echo $detail['pkcontactusdetailid']; ?>')">
                                                    <?php echo $detail['isread'] == 0 ? '<strong>' . $detail['phone'] . '</strong>' : $detail['phone']; ?>
                                                </td>
                                                <td onclick="loadcontactusdetails('<?php echo $detail['pkcontactusdetailid']; ?>')">
                                                    <?php echo $detail['isread'] == 0 ? '<strong>' . $detail['servicetype'] . '</strong>' : $detail['servicetype']; ?>
                                                </td>

                                                <td >
                                                    <button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <span class="text-muted sr-only">Action</span>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a class="dropdown-item" href="javascript:;" onclick="deleteContactusdetail('<?php echo $detail['pkcontactusdetailid']; ?>')">Remove</a>
                                                        <a class="dropdown-item" href="javascript:;" onclick="markasRead('<?php echo $detail['pkcontactusdetailid']; ?>')">Mark as read</a>
                                                    </div>
                                                </td>
                                            </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                </div> <!-- simple table -->
            </div>
        </div> <!-- .col-12 -->
    </div> <!-- .row -->
</div>
<script>
function markasRead(id)
{
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    // formData.append('csrf_token', csrfToken);
    $.post('<?php echo $_SESSION['app_url']; ?>updatenotificationstatus.php', { isread: 1,csrf_token:csrfToken,fromPage:'contactUs',id:id})
    .done(function(response) {
        if (response.trim() == "success") 
        {
            selectTab('<?php echo $_SESSION['app_url'];?>contactsusdetails.php');
        } 
    });
}
function loadcontactusdetails(id)
{
    $("#simpleModalToLoadFileContent").load("<?php echo $_SESSION['app_url'];?>loadcontactusdetails.php?id=" + id, function(response, status, xhr) {
        // Show the Bootstrap modal (works for Bootstrap 4)
        $('#simpleModalToLoadFile').modal('show');
    });
    
}
function deleteContactusdetail(id)
{
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    // formData.append('csrf_token', csrfToken);
    $.post('<?php echo $_SESSION['app_url']; ?>deletecontactusdetail.php', { csrf_token:csrfToken,id:id})
    .done(function(response) {
        var response = JSON.parse(response);
        if (response.msgtype == 2) 
        {
            selectTab('<?php echo $_SESSION['app_url'];?>contactsusdetails.php');
        }
        customMsg(response.msgtype, response.messagetext);
    });
}
</script>
