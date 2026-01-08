<?php
include_once("restricted.php");

$pkteamid = $_REQUEST['id'] ?? null;
$member = null;

if (!empty($pkteamid)) {
    $teamData = $AccessDB->getRecords('tblteam', "*", "pkteamid = '$pkteamid'");
    $member = !empty($teamData) ? $teamData[0] : null;
}

$btnText  = 'Save';
$btnClass = 'btn-primary btn-sm';
?>

<form method="post" id="TeamForm" enctype="multipart/form-data" class="TeamForm">
    <div id="teamRepeater">
        <div class="team-item border rounded p-3 mb-3">
            <input type="hidden" name="pkteamid" value="<?php echo $member['pkteamid'] ?? ''; ?>">

            <div class="form-row">
                <!-- Name -->
                <div class="form-group col-md-6">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name"
                           value="<?php echo htmlspecialchars($member['name'] ?? ''); ?>" required>
                </div>

                <!-- Designation -->
                <div class="form-group col-md-6">
                    <label>Designation</label>
                    <input type="text" class="form-control" name="designation"
                           value="<?php echo htmlspecialchars($member['designation'] ?? ''); ?>" required>
                </div>

                <!-- Status -->
                <div class="form-group col-md-6">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">-- Select Status --</option>
                        <option value="1" <?php echo (!empty($member['status']) && $member['status'] == '1') ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo (isset($member['status']) && $member['status'] != '' && $member['status'] == '0') ? 'selected' : ''; ?>>In-Active</option>
                    </select>
                </div>

                <!-- Social Links -->
                <div class="form-group col-md-6">
                    <label>Facebook URL</label>
                    <input type="url" class="form-control" name="facebook"
                           value="<?php echo htmlspecialchars($member['facebook'] ?? ''); ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>Twitter URL</label>
                    <input type="url" class="form-control" name="twitter"
                           value="<?php echo htmlspecialchars($member['twitter'] ?? ''); ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>Instagram URL</label>
                    <input type="url" class="form-control" name="instagram"
                           value="<?php echo htmlspecialchars($member['instagram'] ?? ''); ?>">
                </div>

                <!-- Profile Image -->
                <div class="form-group col-md-6">
                    <label for="teamimage">Upload Profile Image</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input image-input"
                               id="teamimage" name="image" accept="image/*"
                               data-preview="teamimagepreview"
                               data-label="labelTeamimage">
                        <label class="custom-file-label" for="teamimage" id="labelTeamimage">Choose file</label>
                    </div>
                </div>

                <!-- Image Preview -->
                <div class="form-group col-md-6">
                    <label for="teamimagepreview">Preview</label>
                    <div id="teamimagePreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <img id="teamimagepreview"
                             src="<?php echo !empty($member['image']) ? $_SESSION['websiteupload_url'].'/team/'.$member['image'] : ''; ?>"
                             alt="Preview"
                             style="width:100%; height:100%; object-fit:contain; <?php echo empty($member['image']) ? 'display:none;' : ''; ?>">
                        <input type="hidden" id="oldimage" name="oldimage"
                               value="<?php echo $member['image'] ?? ''; ?>">
                    </div>
                    <small class="d-block text-muted">Image dimension: 550 x 650</small>
                </div>
            </div>
        </div>
    </div>

    <?php 
        echo saveBtn(
            $btnClass, 
            $btnText, 
            "saveRecord('{$_SESSION['app_url']}teamaction.php','TeamForm')"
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
