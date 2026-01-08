<?php
include_once("restricted.php");

$pkserviceid = $_REQUEST['id'] ?? null;
$service = null;

if (!empty($pkserviceid)) {
    $servicesData = $AccessDB->getRecords('tblservices', "*", "pkserviceid = '$pkserviceid'");
    $service = !empty($servicesData) ? $servicesData[0] : null;
}

$btnText  = 'Save';
$btnClass = 'btn-primary btn-sm';
?>

<form method="post" id="ServicesForm" enctype="multipart/form-data" class="ServicesForm">
    <div id="servicesRepeater">
        <div class="service-item border rounded p-3 mb-3">
            <input type="hidden" name="pkserviceid" value="<?php echo $service['pkserviceid'] ?? ''; ?>">

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Title</label>
                    <input type="text" class="form-control" name="title"
                           value="<?php echo htmlspecialchars($service['title'] ?? ''); ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label for="icon">Upload Icon</label>
                    <div class="custom-file">
                        <input 
                            type="file" 
                            class="custom-file-input image-input" 
                            id="icon" 
                            name="icon" 
                            accept="image/*"
                            data-preview="iconPreview" 
                            data-label="labelIcon"
                        >
                        <label class="custom-file-label" for="icon" id="labelIcon">
                            Choose icon file
                        </label>
                    </div>
                </div>

                <!-- Preview -->
                <div class="form-group col-md-6">
                    <label for="iconPreview">Preview</label>
                    <div id="iconPreviewContainer" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:100px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <img 
                            id="iconPreview"
                            src="<?php echo !empty($service['icon']) ? $_SESSION['websiteupload_url'].'/icon/'.$service['icon'] : '' ?>"
                            alt="Icon Preview"
                            style="max-height:100%; max-width:100%; object-fit:contain;"
                        >
                    </div>
                    <input type="hidden" name="old_icon" value="<?php echo htmlspecialchars($service['icon'] ?? ''); ?>">
                </div>


                <div class="form-group col-md-12">
                    <label>Description</label>
                    <textarea class="form-control" name="description"><?php echo htmlspecialchars($service['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group col-md-6">
                    <label for="serviceimage">Upload Image <span class="redstar text-danger">*</span></label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input image-input"
                               id="serviceimage" name="serviceimage" accept="image/*"
                               data-preview="serviceimagepreview"
                               data-label="labelServiceimage">
                        <label class="custom-file-label" for="serviceimage" id="labelServiceimage">Choose file</label>
                    </div>
                </div>

                <div class="form-group col-md-6">
                    <label for="imagePreview">Preview</label>
                    <div id="imagePreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <img id="serviceimagepreview"
                             src="<?php echo !empty($service['serviceimage']) ? $_SESSION['websiteupload_url'].'/services/'.$service['serviceimage'] : ''; ?>"
                             alt="Preview"
                             style="width:100%; height:100%; object-fit:contain; <?php echo empty($service['serviceimage']) ? 'display:none;' : ''; ?>">
                            <input type="hidden" id="oldServiceimage" name="oldServiceimage"
                               value="<?php echo $service['serviceimage'] ?? ''; ?>">
                    </div>
                    <small class="d-block text-muted">Image dimension: 550 x 550</small>
                </div>
            </div>
        </div>
    </div>

    <?php 
        echo saveBtn(
            $btnClass, 
            $btnText, 
            "saveRecord('{$_SESSION['app_url']}websiteservicesaction.php','ServicesForm')"
        ); 
    ?>  
</form>
<script type="text/javascript">
    document.querySelectorAll('.image-input').forEach(function(input) 
    {
        input.addEventListener('change', function(e) {
        const file = e.target.files[0];

        const previewImgId = e.target.getAttribute('data-preview');
        const labelId = e.target.getAttribute('data-label');

        const previewImg = document.getElementById(previewImgId);
        const label = document.getElementById(labelId);

        if (file) {
            if (label) label.textContent = file.name;

            const reader = new FileReader();
            reader.onload = function(event) {
            if (previewImg) {
                previewImg.src = event.target.result;
                previewImg.style.display = "block";
            }
            };
            reader.readAsDataURL(file);
        } else {
            if (previewImg) {
            previewImg.src = "";
            previewImg.style.display = "none";
            }
            if (label) label.textContent = "Choose file";
        }
        });
    });
</script>
