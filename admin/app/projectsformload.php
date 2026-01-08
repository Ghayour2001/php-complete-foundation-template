<?php
include_once("restricted.php");

$pkprojectid = $_REQUEST['id'] ?? null;
$project = null;

if (!empty($pkprojectid)) {
    $projectsData = $AccessDB->getRecords('tblprojects', "*", "pkprojectid = '$pkprojectid'");
    $project = !empty($projectsData) ? $projectsData[0] : null;
}

$btnText  = 'Save';
$btnClass = 'btn-primary btn-sm';
?>

<form method="post" id="ProjectsForm" enctype="multipart/form-data" class="ProjectsForm">
    <div id="projectsRepeater">
        <div class="project-item border rounded p-3 mb-3">
            <input type="hidden" name="pkprojectid" value="<?php echo $project['pkprojectid'] ?? ''; ?>">

            <div class="form-row">
                <!-- Title -->
                <div class="form-group col-md-6">
                    <label>Title</label>
                    <input type="text" class="form-control" name="projecttitle"
                           value="<?php echo htmlspecialchars($project['projecttitle'] ?? ''); ?>" required>
                </div>
               

                <!-- Status -->
                <div class="form-group col-md-6">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">-- Select Status --</option>
                        <option value="1" <?php echo (!empty($project['status']) && $project['status'] == '1') ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo (isset($project['status']) && $project['status'] != '' && $project['status'] == '0') ? 'selected' : ''; ?>>In-Active</option>
                    </select>
                </div>
                <!-- Category -->
                <div class="form-group col-md-6">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="0" <?php echo (isset($project['category']) && $project['category'] == 0) ? 'selected' : ''; ?>>Ongoing</option>
                        <option value="1" <?php echo (isset($project['category']) && $project['category'] == 1) ? 'selected' : ''; ?>>Complete</option>
                    </select>
                </div>


                <!-- Description -->
                <div class="form-group col-md-12">
                    <label>Project Description</label>
                    <textarea class="form-control" name="projectdescription" rows="5" required><?php echo htmlspecialchars($project['projectdescription'] ?? ''); ?></textarea>
                </div>

                <!-- Project Image -->
                <div class="form-group col-md-6">
                    <label for="projectimage">Upload Project Image <span class="redstar text-danger">*</span></label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input image-input"
                               id="projectimage" name="projectimage" accept="image/*"
                               data-preview="projectimagepreview"
                               data-label="labelProjectimage">
                        <label class="custom-file-label" for="projectimage" id="labelProjectimage">Choose file</label>
                    </div>
                </div>

                <!-- Image Preview -->
                <div class="form-group col-md-6">
                    <label for="projectimagepreview">Preview</label>
                    <div id="projectimagePreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <img id="projectimagepreview"
                             src="<?php echo !empty($project['projectimage']) ? $_SESSION['websiteupload_url'].'/projects/'.$project['projectimage'] : ''; ?>"
                             alt="Preview"
                             style="width:100%; height:100%; object-fit:contain; <?php echo empty($project['projectimage']) ? 'display:none;' : ''; ?>">
                        <input type="hidden" id="oldprojectimage" name="oldprojectimage"
                               value="<?php echo $project['projectimage'] ?? ''; ?>">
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
            "saveRecord('{$_SESSION['app_url']}websiteprojectaction.php','ProjectsForm')"
        ); 
    ?>  
</form>

<script type="text/javascript">
    document.querySelectorAll('.image-input').forEach(function(input) {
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
