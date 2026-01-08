<?php
session_start();
include_once("restricted.php");

$url        = '';
$btnText    = 'Save';
$btnClass   = 'btn-primary btn-sm';

$systememailsettings = $AccessDB->getRecords('system_emailsetting', "*", "1 LIMIT 1");
$systememailsetting  = !empty($systememailsettings) ? $systememailsettings[0] : [];

$modes = $AccessDB->getRecords("tblmode", "*", "status = 'active'");
$currentMode = $systememailsetting['fkmodeid'] ?? '';

?>

<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="row align-items-center mb-2">
        <div class="col">
          <h2 class="h3 mb-0 page-title">Email Setting</h2>
        </div>
        <div class="col-auto">
          <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>emailsettings.php')">
            <span class="fe fe-refresh-ccw fe-16"></span>
          </button>
        </div>
      </div>

      <!-- Card -->
      <div class="card shadow">
        <div class="card-body">
          <form method="post" id="emailSettingsForm" class="emailSettingsForm" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $systememailsetting['pkemailsettingid'] ?? ''; ?>" />
            
            <!-- Product Order Email Configuration -->
            <div class="card shadow mt-4">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h4 class="mb-0">System Mode</h4>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                  <label for="fkmodeid">System Mode <span class="text-danger">*</span></label>
                  <select class="form-control" id="fkmodeid" name="fkmodeid" required>
                    <?php 
                      foreach ($modes as $mode) 
                      { 
                        ?>
                          <option 
                              value="<?php echo $mode['pkmodeid']; ?>" 
                              <?php echo ($currentMode == $mode['pkmodeid']) ? 'selected' : ''; ?>>
                              <?php echo $mode['mode']; ?>
                          </option>
                        <?php 
                      } 
                    ?>
                  </select>

                  </div>
                </div>
              </div>
            </div>
            <!-- Product Order Email Configuration -->
            <div class="card shadow mt-4">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h4 class="mb-0">Product Order Email Configuration</h4>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="productorder_emailaddress">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="productorder_emailaddress" name="productorder_emailaddress"
                      placeholder="Enter email address"
                      value="<?php echo $systememailsetting['productorder_emailaddress'] ?? ''; ?>" required>
                  </div>

                  <div class="form-group col-md-6">
                    <label for="productorder_emailpassword">Password <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="productorder_emailpassword" name="productorder_emailpassword"
                      placeholder="Enter email password"
                      value="<?php echo $systememailsetting['productorder_emailpassword'] ?? ''; ?>" required>
                  </div>

                  <div class="form-group col-md-6">
                    <label for="productorder_fromname">From Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="productorder_fromname" name="productorder_fromname"
                      placeholder="Enter sender name"
                      value="<?php echo $systememailsetting['productorder_fromname'] ?? ''; ?>" required>
                  </div>

                  <div class="form-group col-md-6">
                    <label for="productorder_isemailsend">Is Email Send <span class="text-danger">*</span></label>
                    <select class="form-control" id="productorder_isemailsend" name="productorder_isemailsend" required>
                      <option value="1" <?php echo (!empty($systememailsetting['productorder_isemailsend']) && $systememailsetting['productorder_isemailsend'] == 1) ? 'selected' : ''; ?>>Yes</option>
                      <option value="0" <?php echo (isset($systememailsetting['productorder_isemailsend']) && $systememailsetting['productorder_isemailsend'] == 0) ? 'selected' : ''; ?>>No</option>
                    </select>
                  </div>

                  <div class="form-group col-md-6">
                    <label for="productorder_additionalemail">Additional Email</label>
                    <input type="email" class="form-control" id="productorder_additionalemail" name="productorder_additionalemail"
                      placeholder="Enter additional email"
                      value="<?php echo $systememailsetting['productorder_additionalemail'] ?? ''; ?>">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="productorder_ccemail">CC Email</label>
                    <input type="email" class="form-control" id="productorder_ccemail" name="productorder_ccemail"
                      placeholder="Enter CC email"
                      value="<?php echo $systememailsetting['productorder_ccemail'] ?? ''; ?>">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="productorder_bccemail">BCC Email</label>
                    <input type="email" class="form-control" id="productorder_bccemail" name="productorder_bccemail"
                      placeholder="Enter BCC email"
                      value="<?php echo $systememailsetting['productorder_bccemail'] ?? ''; ?>">
                  </div>
                </div>
              </div>
            </div>

            <!-- Contact Us Email Configuration -->
            <div class="card shadow mt-4">
              <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Contact Us Email Configuration</h4>
              </div>

              <div class="form-row">
                <div class="form-group col-md-6">
                <label for="contactus_emailaddress">Email Address <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="contactus_emailaddress" name="contactus_emailaddress"
                  placeholder="Enter email address"
                  value="<?php echo $systememailsetting['contactus_emailaddress'] ?? ''; ?>" required>
                </div>

                <div class="form-group col-md-6">
                <label for="contactus_emailpassword">Password <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="contactus_emailpassword" name="contactus_emailpassword"
                  placeholder="Enter email password"
                  value="<?php echo $systememailsetting['contactus_emailpassword'] ?? ''; ?>" required>
                </div>

                <div class="form-group col-md-6">
                <label for="contactus_fromname">From Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="contactus_fromname" name="contactus_fromname"
                  placeholder="Enter sender name"
                  value="<?php echo $systememailsetting['contactus_fromname'] ?? ''; ?>" required>
                </div>

                <div class="form-group col-md-6">
                <label for="contactus_isemailsend">Is Email Send <span class="text-danger">*</span></label>
                <select class="form-control" id="contactus_isemailsend" name="contactus_isemailsend" required>
                  <option value="1" <?php echo (!empty($systememailsetting['contactus_isemailsend']) && $systememailsetting['contactus_isemailsend'] == 1) ? 'selected' : ''; ?>>Yes</option>
                  <option value="0" <?php echo (isset($systememailsetting['contactus_isemailsend']) && $systememailsetting['contactus_isemailsend'] == 0) ? 'selected' : ''; ?>>No</option>
                </select>
                </div>

                <div class="form-group col-md-6">
                <label for="contactus_additionalemail">Additional Email</label>
                <input type="email" class="form-control" id="contactus_additionalemail" name="contactus_additionalemail"
                  placeholder="Enter additional email"
                  value="<?php echo $systememailsetting['contactus_additionalemail'] ?? ''; ?>">
                </div>

                <div class="form-group col-md-6">
                <label for="contactus_ccemail">CC Email</label>
                <input type="email" class="form-control" id="contactus_ccemail" name="contactus_ccemail"
                  placeholder="Enter CC email"
                  value="<?php echo $systememailsetting['contactus_ccemail'] ?? ''; ?>">
                </div>

                <div class="form-group col-md-6">
                <label for="contactus_bccemail">BCC Email</label>
                <input type="email" class="form-control" id="contactus_bccemail" name="contactus_bccemail"
                  placeholder="Enter BCC email"
                  value="<?php echo $systememailsetting['contactus_bccemail'] ?? ''; ?>">
                </div>
              </div>
              </div>
            </div>

            <?php 
              echo saveBtn(
                $btnClass, 
                $btnText, 
                "saveRecord('{$_SESSION['app_url']}emailsettingsaction.php','emailSettingsForm')"
              ); 
            ?>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script>
function saveRecord(actionUrl, formID) {
  var loadOn = "<?php echo $_SESSION['app_url'];?>emailsettings.php";
  var method = "post";
  saveAjaxData(formID, actionUrl, loadOn, method, function(response) {
    // Optional callback handling
  });
}
</script>
