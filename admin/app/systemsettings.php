 <?php
session_start();
include_once("restricted.php");

$url        =   '';
$btnText    =   'Save';
$btnClass   =   'btn-primary btn-sm';

$systemSettings     =   $AccessDB->getRecords('system_setting', "*", "1 LIMIT 1");
$systemSetting      =   !empty($systemSettings) ? $systemSettings[0] : [];
?>

<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="row align-items-center mb-2">
        <div class="col">
          <h2 class="h3 mb-0 page-title">System Setting</h2>
        </div>
        <div class="col-auto">
          <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>websitesetting.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
        </div>
      </div>
      <!-- table -->
      <div class="card shadow">
        <div class="card-body">
            <form method="post" id="systemSettingsForm" class="systemSettingsForm" enctype="multipart/form-data">
                <input type="hidden" name="id" value ="<?php echo $systemSetting['pksettingid'] ?? ''; ?>" />

                <div class="form-row">
                    <!-- <div class="form-group col-md-12">
                        <label for="title">Use Title / Logo <span class="redstar text-danger">*</span></label>
                        <div class="form-check form-check-inline">
                            <input style="margin-left: 20px;margin-right: 15px;" class="form-check-input" type="radio" name="usetitlelogo" id="titleOption" value="0" <?php echo $settings['usetitlelogo'] == '1' ? 'checked' : ''; ?> checked>
                            <label class="form-check-label" for="titleOption">Title</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input style="margin-left: 20px;margin-right: 15px;" class="form-check-input" type="radio" name="usetitlelogo" id="logoOption" value="1" <?php echo $settings['usetitlelogo'] == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="logoOption">Logo</label>
                        </div>
                    </div> -->

                    <div class="form-group col-md-6">
                        <label for="system_title"> Title <span class="redstar text-danger">*</span></label>
                        <input type="text" class="form-control" id="system_title" name="system_title" placeholder="Enter system title" value="<?php echo $systemSetting['system_title'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="system_description"> Description <span class="redstar text-danger">*</span></label>
                        <textarea class="form-control" id="system_description" name="system_description" placeholder="Enter system description"><?php echo $systemSetting['system_description'] ?? ''; ?></textarea>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="system_email">Email <span class="redstar text-danger">*</span></label>
                        <input type="email" class="form-control" id="system_email" name="system_email" placeholder="Enter system email" value="<?php echo $systemSetting['system_email'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="support_email">Support Email <span class="redstar text-danger">*</span></label>
                        <input type="email" class="form-control" id="support_email" name="support_email" placeholder="Enter support email" value="<?php echo $systemSetting['support_email'] ?? ''; ?>">
                    </div>

                    <!-- <div class="form-group col-md-6">
                        <label for="admin_email">Admin Email <span class="redstar text-danger">*</span></label>
                        <input type="email" class="form-control" id="admin_email" name="admin_email" placeholder="Enter admin email" value="<?php echo $systemSetting['admin_email'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="info_email">Info Email <span class="redstar text-danger">*</span></label>
                        <input type="email" class="form-control" id="info_email" name="info_email" placeholder="Enter info email address" value="<?php echo $systemSetting['info_email'] ?? ''; ?>">
                    </div> -->

                    <div class="form-group col-md-6">
                        <label for="system_logo">System Logo <span class="redstar text-danger">*</span></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input image-input" id="system_logo" name="system_logo" accept="image/*" data-preview="previewLogo" data-label="labelLogo">
                            <label class="custom-file-label" for="system_logo" id="labelLogo">Choose file</label>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="previewLogo">System Logo Preview</label>
                        <div id="logoPreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:150px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                            <img id="previewLogo" src="<?php echo !empty($systemSetting['system_logo']) ? $_SESSION['upload_url'].'/settings/'.$systemSetting['system_logo'] : $_SESSION['upload_url'].'noimage.png'; ?>"
                                alt="Logo Preview" style="width:auto; height:100%; object-fit:contain; display:block;">
                            <input type="hidden" id="systemlogoold" name="systemlogoold" value="<?php echo $systemSetting['system_logo'] ?? ''; ?>">
                        </div>
                    </div>

                    <!-- Header Logo Small -->
                    <div class="form-group col-md-6">
                        <label for="headerlogosmall">Header Logo Small <span class="redstar text-danger">*</span></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input image-input" id="headerlogosmall" name="headerlogosmall" accept="image/*" data-preview="previewHeaderLogoSmall" data-label="labelHeaderLogoSmall">
                            <label class="custom-file-label" for="headerlogosmall" id="labelHeaderLogoSmall">Choose file</label>
                        </div>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="previewHeaderLogoSmall">Header Logo Small Preview</label>
                        <div id="headerLogoSmallPreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:150px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                            <img id="previewHeaderLogoSmall" src="<?php echo !empty($systemSetting['headerlogosmall']) ? $_SESSION['upload_url'].'/settings/'.$systemSetting['headerlogosmall'] : $_SESSION['upload_url'].'noimage.png'; ?>"
                                alt="Header Logo Small Preview" style="width:auto; height:100%; object-fit:contain; display:block;">
                            <input type="hidden" id="headerlogosmallold" name="headerlogosmallold" value="<?php echo $systemSetting['headerlogosmall'] ?? ''; ?>">
                        </div>
                    </div>

                </div>
                

                <?php 
                    echo saveBtn(
                        $btnClass, 
                        $btnText, 
                        "saveRecord('{$_SESSION['app_url']}systemsettingsaction.php','systemSettingsForm')"
                    ); 
                ?>
            </form>

        </div>
      </div>
    </div> <!-- .col-12 -->

    
  </div> <!-- .row -->
</div>

<!-- JS -->
<script>

function saveRecord(actionUrl,formID)
{
    var loadOn      = "<?php echo $_SESSION['app_url'];?>systemsettings.php";
    var method      = "post";
    saveAjaxData(formID, actionUrl, loadOn, method, function(response) 
    {

    });
}
  
document.querySelectorAll('.image-input').forEach(function(input) 
{
    input.addEventListener('change', function(e) {
        const file = e.target.files[0];

        const previewImgId = e.target.getAttribute('data-preview');
        const labelId = e.target.getAttribute('data-label');

        const previewImg = document.getElementById(previewImgId);
        const label = document.getElementById(labelId);

        if (file) 
        {
            if (label) label.textContent = file.name;

            const reader = new FileReader();
            reader.onload = function(event) {
                if (previewImg) {
                previewImg.src = event.target.result;
                previewImg.style.display = "block";
                }
            };
            reader.readAsDataURL(file);
        } 
        else 
        {
            if (previewImg) 
            {
                previewImg.src = "";
                previewImg.style.display = "none";
            }
            if (label) label.textContent = "Choose file";
        }
    });
});

</script>