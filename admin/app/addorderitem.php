<?php
session_start();
include_once("restricted.php");
$categories =   $AccessDB->getRecords("tblcategories","*","1");
//dump($_SESSION['orderItems']);
unset($_SESSION['orderItems']);
?>
<div class="modal-header">
    <h5 class="modal-title">Add Order Item</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="multi-select2">Category</label>
            <select class="form-control select2 fkcategoryid" id="multi-select2" multiple="multiple" onchange="loadCategoryItems()">
                <?php
                if(!empty($categories))
                {
                    foreach($categories as $category)
                    {
                        ?>
                        <option value="<?php echo $category['pkcategoryid']; ?>"><?php echo $category['name'] ?></option>
                        <?php
                    }
                }
                ?>
            </select>
        </div>
        <div class="col-md-12">
            <div id="categoryitems">
                <!-- Load Category Items Here -->
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-primary" onclick="saveOrderItems()">Save Items</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>
<script>
$('.select2').select2({
    placeholder: "Select multiple",
    allowClear: true,
    closeOnSelect: true
});

function loadCategoryItems()
{
    var categoryIDs	=	$(".fkcategoryid").select2("val");
	if(categoryIDs !=   '')
	{
        mainLoader('show');
        $("#categoryitems").load("<?php echo $_SESSION['app_url'] ?>loadcategoryitems.php?categoryIDs="+categoryIDs,function(){
            mainLoader('hide');
        });
        return;
	}
}
</script>