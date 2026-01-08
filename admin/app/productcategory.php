<?php
session_start();
include_once("restricted.php");

$url        =   '';
$btnText    =   'Save';
$btnClass   =   'btn-primary btn-sm';
$uid        =   isset($_GET['uid']) ? $_GET['uid'] : '';
$category    =   $AccessDB->getRecords('tblcategories', "*", "uid='$uid'");
$category        =   !empty($category) ? $category[0] : [];
?>

<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="row align-items-center mb-2">
        <div class="col">
          <h2 class="h3 mb-0 page-title">Product Category</h2>
        </div>
        <div class="col-auto">
          <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>websitesetting.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
        </div>
      </div>
      <!-- table -->
      <div class="card shadow">
        <div class="card-body">
            <form method="post" id="productCategoryForm" class="productCategoryForm" enctype="multipart/form-data">
              <input type="hidden" name="id" value ="<?php echo $category['pkcategoryid'] ?? ''; ?>" />
              <div class="form-row">
                <!-- Name -->
                <div class="form-group col-md-6">
                    <label for="name">Name <span class="redstar text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter name"
                        value="<?php echo $category['name'] ?? ''; ?>">
                </div>

                <!-- Slug -->
                <div class="form-group col-md-6">
                    <label for="slug">Slug <span class="redstar text-danger">*</span></label>
                    <input type="text" class="form-control" id="slug" name="slug" placeholder="Enter slug"
                        value="<?php echo $category['slug'] ?? ''; ?>" readonly>
                </div>

                
                <!-- Description -->
                <div class="form-group col-md-12">
                  <label for="description">Description <span class="redstar text-danger">*</span></label>
                  <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description"><?php echo $category['description'] ?? ''; ?></textarea>
                </div>

                <!-- Status -->
                <div class="form-group col-md-6">
                  <label class="d-block">Status <span class="redstar text-danger">*</span></label>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" id="statusActive" value="1"<?php echo (!isset($category['status']) || $category['status'] == 1) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="statusActive">Active</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" id="statusInactive" value="0"<?php echo (isset($category['status']) && $category['status'] == 0) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="statusInactive">Inactive</label>
                  </div>
                </div>
                
              </div>

              <?php 
                  echo saveBtn(
                      $btnClass, 
                      $btnText, 
                      "saveRecord('{$_SESSION['app_url']}productcategoryaction.php','productCategoryForm')"
                  ); 
              ?>
              <button type="button" class="btn btn-secondary btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>productcategories.php')">Cancel</button>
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
    var loadOn      = "<?php echo $_SESSION['app_url'];?>productcategories.php";
    var method      = "post";
    saveAjaxData(formID, actionUrl, loadOn, method); 
}
$('#name').on('keyup', function() {
    let name = $(this).val();
    // Convert to slug: lowercase, replace spaces/symbols, remove invalid chars
    let slug = name
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')     // remove non-alphanumeric chars
        .replace(/\s+/g, '-')             // replace spaces with dashes
        .replace(/-+/g, '-');             // collapse multiple dashes

    $('#slug').val(slug);
});
</script>