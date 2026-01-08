<?php
session_start();
include_once("restricted.php");

$url        =   '';
$btnText    =   'Save';
$btnClass   =   'btn-primary btn-md';

$userData   =   $AccessDB->getRecords('system_addressbook', "*", "pkaddressbookid =:id ",array(":id" => $addressbookid));
$userData   =   !empty($userData) ? $userData[0] : [];

?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h3 mb-0 page-title">My Profile</h2>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url']; ?>profile.php')"><span class="fe fe-refresh-ccw fe-16"></span></button>
                </div>
            </div>
            <!-- table -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="col-12 col-lg-10 col-xl-8">
                        <div class="my-4">
                            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Profile</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Security</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <!-- Profile Tab Content -->
                                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                    <form name="profileForm" id="profileForm" method="post" enctype="multipart/form-data">
                                        <input type="hidden" value="<?php echo $userData['pkaddressbookid'];?>" name="userid">
                                        <div class="row mt-5 align-items-center">
                                            <div class="col-md-3 text-center mb-5 position-relative avatar-edit">
                                                <div class="avatar avatar-xl position-relative">
                                                    <?php 
                                                    $profileImagePath = $_SESSION['upload_path'] . '/profiles/' . ($userData['userimage'] ?? '');
                                                    $profileImageURL = $_SESSION['upload_url'] . '/profiles/' . ($userData['userimage'] ?? '');
                                                    $defaultAvatar = $_SESSION['upload_url'] . '/profiles/avatar.jpg';
                                                    $finalImageURL = (!empty($userData['userimage']) && file_exists($profileImagePath)) ? $profileImageURL : $defaultAvatar;
                                                    ?>
                                                    <img id="profileAvatar" src="<?php echo $finalImageURL; ?>" class="avatar-img rounded-circle shadow-lg" style="width: 120px; height: 120px; object-fit: cover;">
                                                    <label for="profileImage" class="edit-icon position-absolute" style="bottom: -5px; right: 0px; background-color: rgba(0,0,0,0.6); border-radius: 50%; padding: 5px; cursor: pointer;width: 30px;">
                                                        <i class="fe fe-edit text-white"></i>
                                                    </label>
                                                    <input type="file" id="profileImage" name="profile_image" class="d-none" accept="image/*" onchange="previewProfileImage(event)">
                                                    <input type="hidden" id="oldImage" name="old_image" value="<?php echo $userData['userimage'] ?? ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="row align-items-center">
                                                    <div class="col-md-7">
                                                        <h4 class="mb-1"><?php echo $userData['firstname'].' '. $userData['lastname']; ?></h4>
                                                        <p class="small mb-3"><span class="badge badge-dark" style="padding: 6px 8px 6px 8px;"><?php echo $userData['address']; ?></span></p>
                                                    </div>
                                                </div>
                                                <div class="row mb-4">
                                                    <div class="col">
                                                        <p class="small mb-0 text-muted"><?php echo $userData['companyname']; ?></p>
                                                        <p class="small mb-0 text-muted"><?php echo $userData['address']; ?></p>
                                                        <p class="small mb-0 text-muted"><?php echo $userData['phone']; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-4">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="firstname">Firstname</label>
                                                <input type="text" id="firstname" class="form-control" value="<?php echo $userData['firstname']; ?>" name="firstname" placeholder="Firstname">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="lastname">Lastname</label>
                                                <input type="text" id="lastname" class="form-control" value="<?php echo $userData['lastname']; ?>" name="lastname" placeholder="Lastname">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="inputEmail4">Email</label>
                                            <input type="email" class="form-control" id="inputEmail4" value="<?php echo $userData['email']; ?>" name="email" placeholder="example@gmail.com" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="inputPhone4">Phone</label>
                                            <input type="text" class="form-control" id="inputPhone4" value="<?php echo $userData['phone']; ?>" name="phone" placeholder="+971-29299299229">
                                        </div>
                                        <div class="form-group">
                                            <label for="inputAddress5">Address</label>
                                            <input type="text" class="form-control" id="inputAddress5" value="<?php echo $userData['address']; ?>" name="address" placeholder="Address">
                                        </div>
                                        <div class="form-group">
                                            <label for="inputCompany5">Company Name</label>
                                            <input type="text" class="form-control" id="inputCompany5" value="<?php echo $userData['companyname']; ?>" name="companyname" placeholder="Company name">
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="inputStreet5">Street</label>
                                                <input type="text" class="form-control" id="inputStreet5" value="<?php echo $userData['street']; ?>" name="street" placeholder="Street">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="inputCity5">City</label>
                                                <input type="text" class="form-control" id="inputCity5" value="<?php echo $userData['city']; ?>" name="city" placeholder="City">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="inputState5">State</label>
                                                <input type="text" class="form-control" id="inputState5" value="<?php echo $userData['state']; ?>" name="state" placeholder="State">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="inputZip5">Zip</label>
                                                <input type="text" class="form-control" id="inputZip5" value="<?php echo $userData['zip']; ?>" name="zip" placeholder="Zip">
                                            </div>
                                        </div>
                                        <?php 
                                        echo saveBtn(
                                            $btnClass, 
                                            $btnText, 
                                            "saveRecord('{$_SESSION['app_url']}profileaction.php','profileForm')"
                                        ); 
                                        ?>
                                    </form>
                                </div>
                                <!-- Security Tab Content -->
                                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                    <?php
                                        require_once("changepassword.php");
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- Modals (Notifications and Shortcuts) remain unchanged -->
                        <!-- <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-sm" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="list-group list-group-flush my-n3">
                                            <div class="list-group-item bg-transparent">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="fe fe-box fe-24"></span>
                                                    </div>
                                                    <div class="col">
                                                        <small><strong>Package has uploaded successfully</strong></small>
                                                        <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                                                        <small class="badge badge-pill badge-light text-muted">1m ago</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="list-group-item bg-transparent">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="fe fe-download fe-24"></span>
                                                    </div>
                                                    <div class="col">
                                                        <small><strong>Widgets are updated successfully</strong></small>
                                                        <div class="my-0 text-muted small">Just create new layout Index, form, table</div>
                                                        <small class="badge badge-pill badge-light text-muted">2m ago</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="list-group-item bg-transparent">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="fe fe-inbox fe-24"></span>
                                                    </div>
                                                    <div class="col">
                                                        <small><strong>Notifications have been sent</strong></small>
                                                        <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo</div>
                                                        <small class="badge badge-pill badge-light text-muted">30m ago</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="list-group-item bg-transparent">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="fe fe-link fe-24"></span>
                                                    </div>
                                                    <div class="col">
                                                        <small><strong>Link was attached to menu</strong></small>
                                                        <div class="my-0 text-muted small">New layout has been attached to the menu</div>
                                                        <small class="badge badge-pill badge-light text-muted">1h ago</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear All</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="defaultModalLabel">Shortcuts</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body px-5">
                                        <div class="row align-items-center">
                                            <div class="col-6 text-center">
                                                <div class="squircle bg-success justify-content-center">
                                                    <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                                                </div>
                                                <p>Control area</p>
                                            </div>
                                            <div class="col-6 text-center">
                                                <div class="squircle bg-primary justify-content-center">
                                                    <i class="fe fe-activity fe-32 align-self-center text-white"></i>
                                                </div>
                                                <p>Activity</p>
                                            </div>
                                        </div>
                                        <div class="row align-items-center">
                                            <div class="col-6 text-center">
                                                <div class="squircle bg-primary justify-content-center">
                                                    <i class="fe fe-droplet fe-32 align-self-center text-white"></i>
                                                </div>
                                                <p>Droplet</p>
                                            </div>
                                            <div class="col-6 text-center">
                                                <div class="squircle bg-primary justify-content-center">
                                                    <i class="fe fe-upload-cloud fe-32 align-self-center text-white"></i>
                                                </div>
                                                <p>Upload</p>
                                            </div>
                                        </div>
                                        <div class="row align-items-center">
                                            <div class="col-6 text-center">
                                                <div class="squircle bg-primary justify-content-center">
                                                    <i class="fe fe-users fe-32 align-self-center text-white"></i>
                                                </div>
                                                <p>Users</p>
                                            </div>
                                            <div class="col-6 text-center">
                                                <div class="squircle bg-primary justify-content-center">
                                                    <i class="fe fe-settings fe-32 align-self-center text-white"></i>
                                                </div>
                                                <p>Settings</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
      </div>
    </div> <!-- .col-12 -->
  </div> <!-- .row -->
</div>

<!-- JS -->
<script>

function saveRecord(actionUrl,formID)
{
    var loadOn      = "<?php echo $_SESSION['app_url'];?>profile.php";
    var method      = "post";
    saveAjaxData(formID, actionUrl, loadOn, method, function(response) 
    {
        var newImage = $("#profileImage").val(); // file input
        var oldImage = $("#oldImage").val();     // hidden field with previous image name

        // If a new file was selected, reload index
        if (newImage && newImage !== "" && newImage !== oldImage) 
        {
            window.location.href = '<?php echo $_SESSION['system_url']; ?>index.php';
        }
    });
}
function previewProfileImage(event) 
{
    const input = event.target;
    const reader = new FileReader();

    reader.onload = function() 
    {
        const avatar = document.getElementById('profileAvatar');
        avatar.src = reader.result;
    }

    if (input.files && input.files[0]) 
    {
        reader.readAsDataURL(input.files[0]);
    }
}
</script>