<!-- Footer-->
<!--<footer class="footer text-center"> <span class="text-center"><i>Copyright &copy; <?PHP echo date('Y');?> <a href=""></a></i></span>  </footer>-->
		</div><!--Wrapper close-->
	<!--</div>--><!--Wrapper Parent Close-->
<!--</div>-->	<!-- close main-Container -->
<!-- Support Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header" style="padding:15px !important">
        <h4 class="modal-title" style="font-size:24px">Managing It Right Support</h4>
        <button style="margin-top: -30px;" type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <!-- Modal body -->
      <div class="modal-body">
            <form>
            <div class="row">
            <div class="col">
            <div class="form-group">
            <label for="comment">Enter your message:</label>
            <textarea class="form-control" rows="5" id="comment" name="comment"></textarea>
            </div> 
            </div>
            </div>
            </form> 
      </div>
      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-success" onclick="callsupport()">Send</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<!-- Review Modal -->
<div class="modal fade" id="reviewToMIRModal" tabindex="-1" role="dialog" aria-labelledby="reviewToMIRModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header" style="padding:15px !important">
        <h4 class="modal-title" style="font-size:24px">Managing It Right Review</h4>
        <button style="margin-top: -30px;" type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <!-- Modal body -->
          <form  name="mirreviewform" id="mirreviewform" class="form form-horizontal" method="post">
            <div class="modal-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Company Name <span class="redstar" style="color:#F00" title="This field is compulsory">*</span></label>
                <div class="col-sm-8">
                    <input type="text"  name="customercompanyname" id="customercompanyname" placeholder="Company" value="<?php echo $loginCompanyName;?>" class="form-control m-b"  >
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-2 control-label">Review<span class="redstar" style="color:#F00" title="This field is compulsory">*</span></label>
                <div class="col-sm-8">
                    <textarea  rows="6" style="resize: none;"  name="customerreview" id="customerreview" placeholder="Review"  class="form-control m-b"  ></textarea>
                </div>
            </div>
            
            <div class="form-group">
            <label class="col-sm-2 control-label">Image</label>
            <div class="col-md-4">
                <input type="file"  class="form-control m-b"  name="customerimage" id="customerimage">
            </div>
            </div>
          </div>
          <!-- Modal footer -->
          <div class="modal-footer">
            <?php
            //buttonsave('reviewtomiraction.php','mirreviewform','','main.php?pkscreenid=0',0)
            ?>
            </div>
    	</form> 
        </div>
      </div>
    </div>
<!-- Magnific Popup share file -->   
<div class="modal fade" id="shareFileMagnificPopupModal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style=" padding:15px 30px">
        <h4 class="modal-title" style="font-size:20px"><i class="fa fa-user-plus"></i> Share With People</h4>
        <i> You can share this with System Users and External Users</i>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        
      </div>
          <span  id="shareFileMagnificPopupModalBodyData"></span>
          
    </div>
  </div>
</div> 
 <!-- Google Map Modal -->  
<div class="modal fade" id="googleMapModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header" style="padding:10px !important">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"></h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12 modal_body_map">
              <div class="location-map" id="locationGoogleMap">
                <div style="width: 600px; height: 400px;" id="googleMapCanvas"></div>
            </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
</div>  
 <!-- General Modal -->  
<div class="modal fade" id="general_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style=" padding:15px 30px">
        <h5 class="modal-title" ><span id="general_modal_title">Modal Title</span> <button style="float:right" type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button></h5>
      </div>
      <div class="modal-body" id="load_general_modal_content">
        ...
      </div>
    </div>
  </div>
</div>
<style>
</style>
<div id="simpleModalToLoadFile" class="modal fade" role="dialog" >
  <div class="modal-dialog modal-lg " id="simpleModalSizeToLoadFile">
    <!-- Modal content-->
    <div class="modal-content" id="simpleModalToLoadFileContent"><!---content here---></div>
  </div>
</div>
</div>

<?php
require_once("{$_SESSION['system_path']}jsinclude.php");
	
?>
	

<!-- <script src="<?php echo VENDOR_URL;?>highcharts/highcharts.js"></script> 
<script src="<?php echo VENDOR_URL;?>highcharts/gantt.js"></script>  -->

<script>
//overlayloader   =   '<?php //echo $_SESSION['framework_url']?>assets/overlayloader/<?php //echo $loaderImage; ?>'; 

</script>
<script type="text/javascript">
$(document).ready(function()  
{
	
});

  function checksession()
   {
	  $.post( "<?php echo $_SESSION['framework_url'] ?>checksession.php",function( data )
	  {
		  //alert(data);
		   if(data == 'loggedout')
		   {
			 setTimeout(function(){ window.location.href = "<?php echo $_SESSION['system_url'] ?>signout.php";}, 1000);
		   }
		   else if(data == 'maintenancemode')
		   {
			 setTimeout(function(){ window.location.href = "<?php echo $_SESSION['system_url'] ?>signout.php?maintenance=1";}, 1000);
		   }
	   
	  });   
  }
	
	
	function isNumber(evt) {
		//onkeypress="return isNumber(event)"
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		//alert(evt.val());
		if ((charCode > 31 && (charCode < 48 || charCode > 57)) && (charCode != 46)) {
			return false;
		}
		return true;
	}
	function isRealNumber(evt) {
		//onkeypress="return isNumber(event)"
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		//alert(evt.val());
		if (charCode > 31 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		return true;
	}
	function isRealNumberNegative(e) {
		//onkeypress="return isNumber(event)"
	   if (e.which != 46 && e.which != 45 && e.which != 46 &&
		  !(e.which >= 48 && e.which <= 57)) {
		return false;
	  }
	}
	
</script>
</body>
</html>