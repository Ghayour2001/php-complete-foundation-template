<?php
session_start();
include_once("restricted.php");

$url        =   '';
$btnText    =   'Save';
$btnClass   =   'btn-primary btn-sm';

$settings    =   $AccessDB->getRecords('tblwebsitesettings', "*", "1 LIMIT 1");
$settings        =   !empty($settings) ? $settings[0] : [];
?>

<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="row align-items-center mb-2">
        <div class="col">
          <h2 class="h3 mb-0 page-title">Website Setting</h2>
        </div>
        <div class="col-auto">
          <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>websitesetting.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
        </div>
      </div>
      <!-- table -->
      <div class="card shadow">
        <div class="card-body">
            <form method="post" id="WebsiteSettingsForm" class="WebsiteSettingsForm" enctype="multipart/form-data">
                <input type="hidden" name="id" value ="<?php echo $settings['pkwebsitesettingid'] ?? ''; ?>" />

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="title">Use Title / Logo <span class="redstar text-danger">*</span></label>
                        <div class="form-check form-check-inline">
                            <input style="margin-left: 20px;margin-right: 15px;" class="form-check-input" type="radio" name="usetitlelogo" id="titleOption" value="0" <?php if(!empty($settings)){echo $settings['usetitlelogo'] == '1' ? 'checked' : '';} ?> checked>
                            <label class="form-check-label" for="titleOption">Title</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input style="margin-left: 20px;margin-right: 15px;" class="form-check-input" type="radio" name="usetitlelogo" id="logoOption" value="1" <?php if(!empty($settings)){echo $settings['usetitlelogo'] == '1' ? 'checked' : '';} ?>>
                            <label class="form-check-label" for="logoOption">Logo</label>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="title">Website Title <span class="redstar text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Enter website title" value="<?php echo $settings['title'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="email">Email <span class="redstar text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" value="<?php echo $settings['email'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="info_email">Info Email <span class="redstar text-danger">*</span></label>
                        <input type="email" class="form-control" id="info_email" name="info_email" placeholder="Enter email address" value="<?php echo $settings['info_email'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="phone">Phone <span class="redstar text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter phone number" value="<?php echo $settings['phone'] ?? ''; ?>">
                        <small>Comma separated for multiple.</small>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="address">Address <span class="redstar text-danger">*</span></label>
                        <input type="text" class="form-control" id="address" name="address" placeholder="Enter address" value="<?php echo $settings['address'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="facebookurl">Facebook URL</label>
                        <input type="url" class="form-control" id="facebookurl" name="facebookurl" placeholder="https://facebook.com/yourpage" value="<?php echo $settings['facebookurl'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="instagramurl">Instagram URL</label>
                        <input type="url" class="form-control" id="instagramurl" name="instagramurl" placeholder="https://instagram.com/yourpage" value="<?php echo $settings['instagramurl'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="linkedinurl">LinkedIn URL</label>
                        <input type="url" class="form-control" id="linkedinurl" name="linkedinurl" placeholder="https://linkedin.com/company/yourpage" value="<?php echo $settings['linkedinurl'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="twitterurl">Twitter (X) URL</label>
                        <input type="url" class="form-control" id="twitterurl" name="twitterurl" placeholder="https://twitter.com/yourpage" value="<?php echo $settings['twitterurl'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="youtubeurl">YouTube URL</label>
                        <input type="url" class="form-control" id="youtubeurl" name="youtubeurl" placeholder="https://youtube.com/yourchannel" value="<?php echo $settings['youtubeurl'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="footercopyrighttext">Footer Copyright Text <span class="redstar text-danger">*</span></label>
                        <input type="text" class="form-control" id="footercopyrighttext" name="footercopyrighttext" placeholder="Enter footer copyright text" value="<?php echo $settings['footercopyrighttext'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="mapcenter">Map Center</label>
                        <input type="text" class="form-control" id="mapcenter" name="mapcenter" placeholder="Enter map center address or coordinates" value="<?php echo $settings['mapcenter'] ?? ''; ?>">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="logo">Website Logo <span class="redstar text-danger">*</span></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input image-input" id="logo" name="logo" accept="image/*" data-preview="previewLogo" data-label="labelLogo">
                            <label class="custom-file-label" for="logo" id="labelLogo">Choose file</label>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="previewLogo">Logo Preview</label>
                        <div id="logoPreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:150px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                            <img id="previewLogo" src="<?php echo !empty($settings['logo']) ? $_SESSION['websiteupload_url'].'/logos/'.$settings['logo'] : $_SESSION['websiteupload_url'].'noimage.png'; ?>"
                                alt="Logo Preview" style="width:auto; height:100%; object-fit:contain; display:block;">
                            <input type="hidden" id="oldlogo" name="oldlogo" value="<?php echo $settings['logo'] ?? ''; ?>">
                        </div>
                    </div>
                </div>
                

                <?php 
                    echo saveBtn(
                        $btnClass, 
                        $btnText, 
                        "saveRecord('{$_SESSION['app_url']}websitesettingsaction.php','WebsiteSettingsForm')"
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
    var loadOn      = "<?php echo $_SESSION['app_url'];?>websitesetting.php";
    var method      = "post";
    saveAjaxData(formID, actionUrl, loadOn, method); 
}
  
document.querySelectorAll('.image-input').forEach(function(input) 
{
    input.addEventListener('change', function(e) 
    {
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