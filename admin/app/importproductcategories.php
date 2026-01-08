<?php
session_start();
include_once("restricted.php");

$btnText    =   'Save';
$btnClass   =   'btn-primary btn-sm';
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h3 mb-0 page-title">Import Product Category</h2>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>importproductcategories.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
                </div>
            </div>
            <!-- table -->
            <div class="card shadow">
                <div class="card-body">
                    <form id="importForm" name="importForm" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="name">Select CSV <span class="redstar text-danger">*</span></label>
                                <input type="file" class="form-control" id="csvfiles" name="csvfiles" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <p class="mb-2">Import requirements</p>
                                <ul class="small text-muted pl-4 mb-0">
                                    <li>Selected file must be a csv.</li>
                                    <li>Category name must be unique.</li>
                                </ul>
                                <p><b><a download href="<?php echo $_SESSION['upload_url']?>/csv/product_category_sample_file.csv"><i class="fa fa-download" aria-hidden="true"></i> Download Sample File</a></b></p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="button" class="btn btn-primary" onclick="submitFunction()">Save <i class="fas fa-save text-white"></i></button>
                        </div>
                    </form>
                    <br>
                    <br>
                    <div id="loadHtmlDiv"></div>
                </div>
            </div>
        </div> <!-- .col-12 -->
    </div> <!-- .row -->
</div>
<script>
/*function saveRecord(actionUrl,formID)
{
    var loadOn      = "<?php echo $_SESSION['app_url'];?>productcategories.php";
    var method      = "post";
    saveAjaxData(formID, actionUrl, loadOn, method, function(response) 
    {

    });
}*/
function submitFunction()
{
	mainLoader('show');
	$("#loadHtmlDiv").html("");
	
	var formData = new FormData(document.getElementById("importForm"));
    $.ajax({
       url: "<?php echo $_SESSION['app_url']?>/importproductcategoriesaction.php",
       type: 'POST',
       data: formData,
       async: false,
       cache: false,
       dataType: "json",
       contentType: false,
       enctype: 'multipart/form-data',
       processData: false,
       success: function (data) 
	   {
		   mainLoader("hide");
		   document.getElementById("importForm").reset();
		   var response = data;
           //console.log(response.extra_html);
		   if(response.msgtype == 2)
		   {
				$("#loadHtmlDiv").html(response.extra_html);
		   }
		   else if(response.msgtype == 4)
		   {
               customMsg('4',response.messagetext);
               $("#loadHtmlDiv").html(response.extra_html);
		   }  
       }
   });
	
}
</script>