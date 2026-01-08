<?php
class TrioSoftDocumentViewer
{
	public $dontEmptyDocumentsArray;
	public function deriveDocumentUploadForm($recordID,$idparametername,$tablename,$varuid,$loadphpfile,$loaddivid,$callFromPage='otherPages')
	{
		//dump($tablename);
		global $AccessDB;
		$stringAction	=	"'$recordID','$idparametername','$tablename','$varuid','$loadphpfile','$loaddivid','$callFromPage'";
	
	?>
    <div class="row">
    	<div class="col-md-6">
    	<div class="panel panel-primary" style="border-color:#eaeaea !important; margin-top:5px">
          <div class="panel-heading" style="border-color:#eaeaea !important; background-color:#eaeaea !important; color:#6a6c7f"><h4> Attachment From MIR Drive</h4></div>
          <div class="panel-body">
          <div class="col-md-12">
            <div class="input-group file-caption-main">
                <div class="file-caption form-control  kv-fileinput-caption" tabindex="500">
                    <span class="file-caption-icon"></span>
                    <?php /*?><input type="text" id="attachmentuid_<?php echo $tablename; ?>" name="attachmentuid_<?php echo $tablename; ?>"  placeholder="MIR Drive UID " value="" class="file-caption-name"  ><?php */?>
				   <?php
                    if ($callFromPage == 'manualpurchaseorderjobdataload'|| $callFromPage == 'variancepomultiplejobdataload') 
					{
                        echo '<input type="text" id="attachmentuid_' . $recordID . '" name="attachmentuid_' . $tablename . '" placeholder="MIR Drive UID " value="" class="file-caption-name">';
                    }   
					else 
					{
                        echo '<input type="text" id="attachmentuid_' . $tablename . '" name="attachmentuid_' . $tablename . '" placeholder="MIR Drive UID " value="" class="file-caption-name">';
                    }
                    ?>

                </div>
                <div class="input-group-btn input-group-append">
                    <div tabindex="500" class="btn btn-success btn-file">
                        <a href="javascript:;" style="padding: 0px;" name="design_btn" id="design_btn"  class="btn btn-success"  onclick="attachmentFormSubmit('<?php echo $recordID; ?>','<?php echo $idparametername; ?>','<?php echo $tablename;?>','<?php echo $varuid; ?>','<?php echo $loadphpfile; ?>','<?php echo $loaddivid; ?>','<?php echo $callFromPage; ?>')"><i class="fa fa-paperclip"></i> Attach</a>
                    </div>
                </div>
            </div>
            <small>Put MIR Drive Reference UID</small>
            </div>  
            </div>
            </div>
        </div>
        <div class="col-md-6">
    	<div class="panel panel-primary" style="border-color:#eaeaea !important; margin-top:5px">
          <div class="panel-heading" style="border-color:#eaeaea !important; background-color:#eaeaea !important; color:#6a6c7f"><h4> Search Files In MIR Drive<?php /*?><small><b>Notes:</b> Folder names omitted.</small><?php */?></h4></div>
          <div class="panel-body">
          <div class="col-md-12">
          <div class="input-group file-caption-main col-md-4">
                <div class="file-caption form-control  kv-fileinput-caption" tabindex="500">
                    <span class="file-caption-icon"></span>
                    <input type="text" id="searchinmirdrivefiles_<?php echo $tablename; ?>" name="searchinmirdrivefiles"    placeholder="File name or MIR drive reference UID" value="" class="file-caption-name"  >
                	
                </div>
                
                <div class="input-group-btn input-group-append">
                    <div tabindex="500" class="btn btn-success btn-file">
                        <a href="javascript:;" style="padding: 0px;" name="searchInMirDrive" id="searchInMirDrive" class="btn btn-success"  onclick="searchInUploadedDrive(<?php echo $stringAction; ?>)"> <i class="fa fa-search"></i> Search Files</a>
                    </div>
                </div>
               
            </div>
                <small>At least 3 characters. (Only files)</small>
          </div>  
            </div>
            </div>  
        </div>  
         <div id="searchDriveFileDiv_<?php echo $tablename; ?>" class="col-md-12"></div>
   </div>
        
        <?php
		$this->includeJavaScript();
	}
	function document($documentDataArray,$showDeleteButton=0)
	{
		//dump($documentDataArray);
		global $AccessDB,$pageUsing,$owneraddressbookid,$addressbookid,$currentPageSearchDetails,$tableName,$ownerDownloadFolderSign,$ownergroupid,$groupid;
		//$tableName	=	'tblsigndocumentattachments';
		//echo $owneraddressbookid;
		//echo $showDeleteButton;
		//echo $pageUsing;
		
		//dump($tableName);
		$videoFileExtensions	=	array("mp4","mov","mkv");
		$imageFileExtensions	=	array('jpg','jpeg', 'png', 'gif','webp');
		$docFileExtensions		=	array('doc', 'docx', 'xls','xlsx','ppt','pptx','txt');
		$fileTypes				=	array(
											"pdf"=>"fa-file-pdf-o fa-3x text-danger",
											"doc"=>"fa-file-word-o fa-3x text-info",
											"docx"=>"fa-file-word-o fa-3x text-info",
											"gif"=>"fa-file-image-o fa-3x text-danger",
											"jpg"=>"fa-file-image-o fa-3x text-warning",
											"jpeg"=>"fa-file-image-o fa-3x text-parimary",
											"png"=>"fa-file-image-o fa-3x text-info",
											"csv"=>"fa-file-excel-o fa-3x text-success",
											"xlsx"=>"fa-file-excel-o fa-3x text-success",
											"other"=>"fa-file-o fa-3x text-dark",
											"ppt"=>"fa-file-powerpoint-o fa-3x text-danger",
											"pptx"=>"fa-file-powerpoint-o fa-3x text-danger",
											"txt"=>"fa-file-text-o fa-3x text-info",
											"zip"=>"fa-file-archive-o fa-3x text-warning",
											"mp3"=>"fa-file-audio-o fa-3x text-danger",
											"mp4"=>"fa-file-video-o  fa-3x text-warning",
											"mov"=>"fa-file-video-o  fa-3x text-warning",
											"mkv"=>"fa-file-video-o  fa-3x text-warning",
											"hevc"=>"fa-file-video-o  fa-3x text-warning",
											"avi"=>"fa-file-video-o  fa-3x text-warning"
										);
		?>
         <style>
			.custom-table-responsive 
			{
				max-height: 250px;
				margin-top:10px !important;  
				overflow-y: scroll;scrollbar-width: thin;
			}
		</style>
        <div class="table-responsive custom-table-responsive">
    	 <?php /*?>   <h3>Already Upload</h3><?php */?>
        <table class="table table-bordered table-hover table-striped">
            <tr>
                <th>#</th>
                <th>File</th>
                <?php
				if($tableName == 'tblsigndocumentattachments')
				{
                ?>
                    <th style="text-align:center">Signed By</th>
                    <th style="text-align:center">Party</th>
                <?php
				}
				?>
                <th>Name</th>
                <?php
				if($tableName == 'tblpurchaseorderattachments')
				{
                ?>
                    <th style="text-align:center">Notes</th>
                <?php
				}
				?>
               <?php /*?> <th>Reference ID</th><?php */?>
                <th>Uploaded By</th>
                <th>Uploaded On</th>
                <?php
				if($showDeleteButton != 127)//IF NOT MIR DRIVE
				{
				?>
                <th>Action</th>
                <?php
				}
				?>
            </tr>
            <?php
			$counter	=	0;
            if(sizeof($documentDataArray)>0)
            {
				
				$randnum = rand(1111111111,9999999999);
                foreach($documentDataArray['uid'] as $key=>$value)
                {
                    $i++;
					$attachmentUID	=	$documentDataArray['uid'][$key];
					$signeddocs		=	$AccessDB->getRecords("tblsigndocumentattachments","*","uid = '$attachmentUID'");
					$signeddocs		=	$signeddocs[0];
					$signdatetime1	=	$signeddocs['signaturedatetime1'];
					$signdatetime2	=	$signeddocs['signaturedatetime2'];
					$signpersonid1	=	$signeddocs['fkaddressbooksignatureid1'];
					$signpersonid2	=	$signeddocs['fkaddressbooksignatureid2'];
					$fkaddressbooksubscriberid	=	$signeddocs['fkaddressbooksubscriberid'];
					$fkaddressbookvendorid	=	$signeddocs['fkaddressbookvendorid'];
					$fkaddressbookclientid	=	$signeddocs['fkaddressbookclientid'];
					$fkaddressbookstaffid	=	$signeddocs['fkaddressbookstaffid'];
					$issigned		=	$signeddocs['issigned'];
					$needssignature =	$signeddocs['needssignature'];
					$signtype		=	$signeddocs['type'];
					$createdBy		=	$signeddocs['created_by'];
					$signedattachment	=	$signeddocs['signedattachment'];
					$orignalName	=	$documentDataArray['orignal_name'][$key];
                    $fileExtension	=	strtolower(end(explode('.',$documentDataArray['orignal_name'][$key])));
					$updated_by		=	$documentDataArray['updated_by'][$key];
					$POID			=	$documentDataArray['POID'][$key];
					$referenceUID	=	$documentDataArray['referenceUID'][$key];
					$fileDownload	=	$documentDataArray['downloadUrl'][$key];
					if($POID == '')
					{
						$POID	=	0;	
					}
					$uploadedBy		=	"-";
					if($tableName == 'tblsigndocumentattachments')
					{
						$updated_by	=	$signeddocs['created_by'];
					}
					if(!empty($updated_by))
					{
						$ownerData		=	$AccessDB->getUserData($updated_by);
						$uploadedBy		=	$ownerData['firstname']." ".$ownerData['lastname'];//getVendorDetails($ownerData);
						//echo $owneraddressbookid." ".$updated_by."<br>";
						if($pageUsing == "sharedAttachments")
						{
							if($owneraddressbookid != $updated_by)
							{
								$showDeleteButton = 1;	
							}
							else
							{
								$showDeleteButton =	0;	
							}
						}
					}
					$fileIcon			=	$fileTypes[$fileExtension];
					$viewer				=	displayDocumentViewer($fileExtension,$attachmentUID,$fileDownload,$fileIcon,$orignalName,"table");
					//dump($viewer);
					$actionsID			=	$viewer['actionsID'];
					$copyUIDButtonID	=	$viewer['copyUIDButtonID'];
					$fileLink			=	$viewer['fileLink'];
					//dump($fileLink);
				?>
                    <tr id="currentRow<?php echo $randnum.$i;?>">
                        <td>
						<?php 
							echo $i;
							//If search in drive 
							if($pageUsing == 'searchInDrive' && !empty($referenceUID))
							{
							?> 
                            	<input class="searchfiles_<?php echo $tableName;?>" type="checkbox" name="searchfiles[]" value="<?php echo $referenceUID;?>" /> 
							<?php 
							} 
							?> 
                        </td>
                        <?php
						/*if($tableName == 'tblsigndocumentattachments')
						{
						?>
						 <td>
							<?php 
                            echo $fileLink;
                            ?>
                        	</td>
                        <?php
						}*/
						
						?>
                        <td>
                            <?php 
							echo $fileLink;
							?>
                        </td>
                        <?php
						
                        if($tableName == 'tblsigndocumentattachments')
						{
							//$ownerData		=	$AccessDB->getUserData($updated_by);
							//$uploadedBy		=	$ownerData['firstname']." ".$ownerData['lastname'];
							//dump($issigned);
						?>
							<?php 
                        
                            if(!empty($signpersonid1))
                            {
                                $ownerData		=	$AccessDB->getUserData($signpersonid1);
                                $signedBy1		=	$ownerData['firstname']." ".$ownerData['lastname'];
                                //dump($signedBy1);
                            }
                            if(!empty($signpersonid2))
                            {
                                $ownerData		=	$AccessDB->getUserData($signpersonid2);
                                $signedBy2		=	$ownerData['firstname']." ".$ownerData['lastname'];
                                //dump($signedBy2);
                            }
                            ?>
                          <td class="text-center"> 
                          <?php 
                                if($needssignature==0)
                                {

                                    if(!empty($signpersonid1))
                                    {
                                    ?>
                                    <p style="color:#31b03b"> <?php echo $signedBy1;?> <?php (gp($signdatetime1))?></p>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <p style="color:#F00"> <?php echo "Not signed";?> </p>
                                    <?php	
                                    }
                                    if(!empty($signpersonid2))
                                    {
                                    ?>
                                    <p style="color:#31b03b"> <?php echo $signedBy2. ' on ' ;gp($signdatetime2)?></p>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <p style="color:#F00"> <?php echo "Not signed";?> </p>
                                    <?php	
                                    }
                                }
                                else
                                {
                                    if(!empty($signpersonid1))
                                    {
                                    ?>
                                    <p style="color:#31b03b"> <?php echo $signedBy1. ' on ' ;gp($signdatetime1)?></p>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <p style="color:#F00"> <?php echo "Not signed yet";?> </p>
                                    <?php	
                                    }	
                                }
                                 if(!empty($signpersonid1) || !empty($signpersonid2))
                                {
                                    ?>
                                    <a  href="<?php echo $ownerDownloadFolderSign.$signedattachment; ?>" download target="_blank"><i class="fa fa-download fa-2x" title="Download Signed Document" style="cursor:pointer"></i></a>
                                    <?php
                                }
                            ?>
                          </td>
                          <td> 
                              <?php 
								if($needssignature==0)
								{
									echo "Both Parties";										
								}
								else if($needssignature==1)
								{
									echo "Client Only ";
								}
								else if($needssignature==2)
								{
									echo "Subscriber Only ";
								}
								else if($needssignature==3)
								{
									echo "Staff Only ";
								}
								else if($needssignature==4)
								{
									echo "Vendor Only ";
								}
								?>
                              </td>
                        <?php
						}
						?>
                        <td><?php echo $documentDataArray['orignal_name'][$key]; ?></td>
                        <?php
						if($tableName == 'tblpurchaseorderattachments')
						{
						?>
                        <td class="text-center">
                        	<div class="form-group">
                              <!--<label for="usr">Notes:</label>-->
                              <textarea class="form-control notescls attachmentnotes" id="poattachmentnotes_<?php echo $attachmentUID; ?>" name="attachmentnotes[<?php echo $attachmentUID; ?>]" placeholder='Add Attachment Note...' required><?php echo $documentDataArray['notes'][$key];?> </textarea>
                            </div>
                            <button type="button" onclick="updatePoAttachmentNotes('<?php echo $attachmentUID; ?>')"  class="btn btn-success btn-sm" >Update</button>

                        </td>
						<?php
						}
						?>
                         <?php /*?><td><?php echo $referenceUID; ?></td><?php */?>
                        <td><?php echo $uploadedBy; ?></td>
                        <td><?php gp($documentDataArray['updated_at'][$key]); ?></td>
                        <?php
						if($showDeleteButton != 127)//Not MIR Drive Screen
						{
						?>
                        	<td id="<?php echo $actionsID;?>" width="12%">
                           	<a style="cursor:pointer; margin-right:8px;" href="<?php echo $documentDataArray['downloadUrl'][$key]; ?>" download target="_blank"> <i class='fa fa-download fa-2x' title="Download" style="cursor:pointer"></i></a>
                           <?php
                           if($showDeleteButton == 0)
                           {
                           ?>
                                <i class='fa fa-trash fa-2x' title="Delete" style="cursor:pointer;margin-right:8px;" onclick="deleteAttachment('<?php echo $documentDataArray['deleteUrl'][$key]; ?>',<?php echo $randnum.$i;?>,<?php echo $POID; ?>)"></i>
                            <?php
                           }
                           ?>
                           <span id="<?php echo $copyUIDButtonID;?>" class="<?php echo $copyUIDButtonID;?>" style="display:none" ><?php if(!empty($referenceUID)){ echo $referenceUID;}?></span>
                        	<?php
							if($tableName == 'tblsigndocumentattachments')
							{
								if(!in_array($addressbookid,array($signpersonid1,$signpersonid2)))
								{
									if($needssignature == 0 && $issigned == 0)
									{
									?>
										<i class='fa fa-pencil-square-o fa-2x' title="Sign Document" style="cursor:pointer" onclick="signDocumentsModal('<?php echo $attachmentUID; ?>')"></i>
									<?php
									//0=Both Parties, 1=Client Only, 2=Subscriber Only, 3=Staff Only,4=Vendor Only 
									}
									else if($needssignature != 0 &&  $issigned == 0)
									{
										$canSigned	=	0;
										if($groupid == 3 && $needssignature == 2)//
										{
											$canSigned	=	1;
										}
										else if($groupid == 6 && $needssignature == 4)
										{
											$canSigned	=	1;
										}
										else if($groupid == 9 && $needssignature == 1)
										{
											$canSigned	=	1;
										}
										else if(!in_array($groupid,array(3,6,9)) && in_array($ownergroupid,array(3,6,9)) && $needssignature == 3)
										{
											$canSigned	=	1;
										}
										//echo "Else IF - $ownergroupid - $needssignature - $addressbookid - $createdBy";
										if($canSigned == 1)
										{
										?>
                                    		<i class='fa fa-pencil-square-o fa-2x' title="Sign Document" style="cursor:pointer" onclick="signDocumentsModal('<?php echo $attachmentUID; ?>')"></i>
										<?php	
										}
									}
								}
							}
							?>
                        </td>
                        <?php
						}
						?>
                    </tr>
                  <?php
                }
            }
            ?>
        </table>
        </div>
		<?php
		if($pageUsing == 'searchInDrive')
		{
		?>
        	<br />
        	<a href="javascript:;" name="attachSearchedDriveFileBtn" id="attachSearchedDriveFileBtn" class="btn btn-success"  onclick="attachSearchedDriveFiles(<?php echo $currentPageSearchDetails; ?>)"> <i class="fa fa-paperclip"></i> Attach</a>
		<?php
		}
		$this->dontEmptyDocumentsArray	=	1;
		$this->includeJavaScript();
	}
	
	public function showIcons($extention)
	{
		switch ($extention) 
		{
		  case "doc":
			echo '<i class="fa fa-file-word-o fa-3x" aria-hidden="true"></i>';
			break;
		  case "docx":
			echo '<i class="fa fa-file-word-o fa-3x" aria-hidden="true"></i>';
			break;
		  case "xls":
			echo '<i class="fa fa-file-excel-o fa-3x" aria-hidden="true"></i>';
			break;
		  case "xlsx":
			echo '<i class="fa fa-file-excel-o fa-3x" aria-hidden="true"></i>';
			break;
		  case "ppt":
			echo '<i class="fa fa-file-powerpoint-o fa-3x" aria-hidden="true"></i>';
			break;
		  case "pptx":
			echo '<i class="fa fa-file-powerpoint-o fa-3x" aria-hidden="true"></i>';
			break;
			case "mp4":
			echo '<i class="fa fa-solid fa-video fa-3x" aria-hidden="true"></i>';
			break;
			case "mov":
			echo '<i class="fa fa-solid fa-video fa-3x" aria-hidden="true"></i>';
			break;
			case "mkv":
			echo '<i class="fa fa-solid fa-video fa-3x" aria-hidden="true"></i>';
			break;
			case "avi":
			echo '<i class="fa fa-solid fa-video fa-3x" aria-hidden="true"></i>';
			break;
		  default:
			echo '<i class="fa fa-file-text-o fa-3x" aria-hidden="true"></i>';
		}
	}
	public function includeJavaScript()
	{
		?>
        <style>
		.modal-header {
			padding: 15px 15px !important;
			background: #f7f9fa;
		}
		.modal-dialog {
			margin-top: 35px;
		}

		.portfolio-menu{
			text-align:center;
		}
		.portfolio-menu ul li{
			display:inline-block;
			margin:0;
			list-style:none;
			padding:10px 15px;
			cursor:pointer;
			-webkit-transition:all 05s ease;
			-moz-transition:all 05s ease;
			-ms-transition:all 05s ease;
			-o-transition:all 05s ease;
			transition:all .5s ease;
		}
		
		.portfolio-item{
			/*width:100%;*/
		}
		.portfolio-item .item{
			/*width:303px;*/
			float:left;
			margin-bottom:10px;
		}
		/*.mfp-wrap{ z-index: 9999 !important;}
		.mfp-bg{ z-index: 9999 !important;}
		.mfp-download {
					  display: block;
					  padding: 10px;
					  background-color: #000;
					  color: #fff;
					  text-align: center;
					  text-decoration: none;
					  font-weight: bold;
					}*/
				
		</style>
        <div id="documentModal" class="modal fade" tabindex="-1" style="z-index:999999;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title"><span id="modalTitle" style="font-size:18px;"></span> <button type="button" class="close text-right" onclick="closeMyModal();" style="margin-top:14px">&times;</button></h2>
                    
                </div>
                <div class="modal-body" id="modalBodyFileShow" style="width:100%; height:100%;">        
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeMyModal()">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo $_SESSION['vendor_url']; ?>pdfthumbnail/pdfThumbnails.js" data-pdfjs-src="<?php echo $_SESSION['vendor_url']; ?>pdfthumbnail/pdf.js"></script>
    <script src="<?php echo $_SESSION['vendor_url']; ?>pdfobject.min.js" integrity="sha512-K4UtqDEi6MR5oZo0YJieEqqsPMsrWa9rGDWMK2ygySdRQ+DtwmuBXAllehaopjKpbxrmXmeBo77vjA2ylTYhRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
	<?php /*?>    <link rel="stylesheet" href="<?php echo VENDOR_URL;?>modallery/bootstrap.modallery.min.css">
	<script src='<?php echo VENDOR_URL;?>modallery/bootstrap.modallery.min.js'></script>
	<?php */?>	
    <link rel="stylesheet" href="<?php echo VENDOR_URL;?>magnific-popup/magnific-popup.css" />
	<?php /*?><script src="<?php echo VENDOR_URL;?>magnific-popup/isotope.pkgd.js"></script><?php */?>
	<script src="<?php echo VENDOR_URL;?>magnific-popup/magnific-popup.js"></script>	
    
	<script type="text/javascript">
         $(document).ready(function() 
		 {
			  $('.popup-btn').magnificPopup({
			  type: 'image',
			  gallery: {
				enabled: true
			  },
			  /*callbacks: {
							open: function() {
							  var magnificPopup = $.magnificPopup.instance;
							  magnificPopup.content.append('<a class="mfp-download" href="' + magnificPopup.currItem.src + '" download>Download</a>');
							}
						  }*/
			});
         });
		 	
		/*$(document).modallery({
		  //title: '',
		  navigate: true,
		  arrows: true,
		  keypress: true
		});*/
		
		/*
		 *	Load Signature Modal 
		 */
		function signDocumentsModal(attachmentUID)
		{
			$("#simpleModalSizeToLoadFile").removeClass('modal-lg');
			$("#simpleModalSizeToLoadFile").addClass('modal-md');
			$("#simpleModalToLoadFileContent").html('');
			overlay('show');		
			$("#simpleModalToLoadFileContent").load("<?php echo $_SESSION['app_url'];?>signdocumentmodalform.php?attachmentUID="+attachmentUID,function(){
				overlay('hide');		
				$("#simpleModalToLoadFile").modal({backdrop: 'static', keyboard: false});
			});
		}
		
		
		function copyToClipboard(element) 
		{
		  var $temp = $("<input>");
		  $("body").append($temp);
		  $temp.val($(element).text()).select();
		  document.execCommand("copy");
		  $temp.remove();
		  customMsg(2,"Copied.");
		}
		function closeMyModal()
		{
			$('#documentModal').modal('hide');
			$('.modal').css('overflow-y', 'auto'); 
		}
		
		/******************NEXT & previous buttons**********/
		<?php
		if($this->dontEmptyDocumentsArray==0)
		{
		?>
			var storageFiles		=	[];
			var currentIndex		=	0;
		<?php
		}
		?>
		//var actionButtonsHTML	=	"";
		function loadNextDocument(action)
		{
			currentIndex	=	parseInt(currentIndex);
			<?php /*?>if(currentIndex < 0 )
			{
				currentIndex	=	0;
			}<?php */?>
			if(action=="next")
			{
				currentIndex	=	currentIndex+1; 
			}
			else if(action=="previous")
			{
				currentIndex	=	currentIndex-1;
			}
			/*else
			{
				currentIndex	=	action;
			}*/
			//currentIndex	=	parseInt(currentIndex);
			
			var currentFile	=	storageFiles[currentIndex];
			//alert(currentIndex);
			//alert(currentFile);
			if(currentFile!== undefined)
			{
				//actionButtonsHTML	=	currentFile.actionButtons;
				showDocument(currentFile.fileURL,currentFile.extension,"loadNextDocument");
				console.log(currentFile);
				
			}
			
		}
		
		function showDocument(imgurl,ext,driveNewDocUnReadUID='')
		{
			//alert(imgurl);
			//alert(imgurl+' ***** '+ext+' ***** '+driveNewDocUnReadUID);
			//console.log(storageFiles);
			var downloadUrl	=	imgurl;
			
			if(ext.includes('#'))
			{
				var extensionSplit	=	[];
				var extensionSplit	=	ext.split("#");
				ext					=	extensionSplit[0];
				//If NOT called from NEXT or PREVIOUS buttons clicks
				//loaded directly
				if(driveNewDocUnReadUID !="loadNextDocument")
				{
					currentIndex	=	extensionSplit[1];
				}
			}
			if(ext=="jpg" || ext=="png" || ext=="jpeg" || ext=="gif" || ext=="webp"  )
			{
				var iframe = '<div  class="text-center"><img class="img-responsive" width="70%"  height="70%" src="' + downloadUrl + '" style="margin-left:auto; margin-right:auto;" onerror="this.onerror=null;this.src=`<?php echo $_SESSION['upload_url'].'NoImageFound.jpg.png'?>`;" /></div>';
			}
			else if(ext=="heic" )
			{
				overlay('show');
				var iframe		=	'<div class="text-center" id="heicImages"></div>';
				fetch(downloadUrl)
				  .then((res) => res.blob())
				  .then((blob) => heic2any({
					blob
				  }))
				  .then((conversionResult) => {
					 
					var url = URL.createObjectURL(conversionResult);
					document.getElementById("heicImages").innerHTML = `<img class="img-responsive" src="${url}">`;
				 	 overlay('hide');
				  })
				  .catch((e) => {
					console.log(e);
					 overlay('hide');
				  });
				   //overlay('hide');
			}
			else if(ext=="mp4" || ext=="mov" || ext=="mkv" )
			{
				//width="75%" height="75%"
				//var iframe = '<iframe width="100%" height="100%" src="' + downloadUrl + '" frameborder="0" allowfullscreen></iframe>';
				var iframe = '<div  class="text-center"><video width="95%" height="550px" controls onerror="this.onerror=null;this.src=\'<?php echo $_SESSION['upload_url'].'NoVideoFound.mp4.mkv.mov'?>\'">'
							+ '<source src="' + downloadUrl + '" type="video/mp4">'
							+ 'Your browser does not support the video tag.'
							+ '</video></div>';
			}
			else
			{
				var iframe		=	'<iframe src="https://docs.google.com/gview?url='+downloadUrl+'&embedded=true" height="800px" width="100%"></iframe>';
			}
			//alert(currentIndex);
			
			var arrowsPrevious = `<a href='javascript:;' class='btn btn-sm btn-success'  onclick='loadNextDocument("previous")'>
								<< Previous
							</a>
							`;
			
			var arrowsNext =`
							<a href='javascript:;' class='btn btn-sm btn-success' onclick='loadNextDocument("next")'>
								Next >>
							</a>
							`;
			if(currentIndex == 0)
			{
				//don't show previous button
				arrowsPrevious	=	"";
			}
			if(currentIndex == (storageFiles.length -1))
			{
				//don't show next button
				arrowsNext =	"";
			}
					
			if(driveNewDocUnReadUID!="" )
			{
				if(driveNewDocUnReadUID!="loadNextDocument")
				{
					arrowsNext = "";
					arrowsPrevious="";
				}
			}	
			var actionButtons	= $('#actions_'+currentIndex).html();
			var copyUIDButton	= $('.copyUIDButton_'+currentIndex).html();
			var currentfileName	= $('#currentfileName_'+currentIndex).html();
			//$("#actionButtonsDiv > .fa-copy").hide();
			
			var arrows	=	`<div class='row' style='margin-bottom:10px;'>
			<div class='col-md-2 text-left' id='previousDiv'>
			`+
				arrowsPrevious
			+`
			</div>
			<div class='col-md-8 text-center' id='actionButtonsDiv'>
			`+
				  actionButtons +'<br>'+copyUIDButton
			+`
			</div>
			<div class='col-md-2 text-right' id='nextDiv'>
			`+
				arrowsNext
			+`
			</div>
			
			</div>`;
			
			$('#modalTitle').html(currentfileName ) ;
			
			$("#modalBodyFileShow").html(arrows + iframe); 
			//$('#documentModal').appendTo("body").modal({backdrop: 'static', keyboard: false});
			$('#documentModal').modal({backdrop: 'static', keyboard: false});
			$('#gridcopyUIDButton_'+currentIndex).hide();//Hide Copy Icon On Grid
			if(driveNewDocUnReadUID != '')
			{
				 $.post("<?php echo $_SESSION['app_url']; ?>sharedwithmestorageunreadaction.php",{driveNewDocUnReadUID:driveNewDocUnReadUID}, function( response ) {
					 if(response == "success")
					 {
					 	$("#currentRow"+driveNewDocUnReadUID).remove();
					 }
				});	
			}
		}
		function deleteAttachment(deleteURL,currentRow,IFpoDetailsIDImages)
		{
			var params 		=	new URLSearchParams(deleteURL);
			var isParam		=	params.has('table');
			var paramValue	=	params.get('table');
			
			swal({
				  title: "Do you want to delete it?",
				  type: "warning",
				  showCancelButton: true,
				  confirmButtonClass: "btn-danger",
				  confirmButtonText: "Yes",
				  cancelButtonText: "No, cancel!",
				  closeOnConfirm: true, 
				  closeOnCancel: true
				},
				function(isConfirm) {
				  if (isConfirm) 
				  {
					   
					  $.post( deleteURL, function( data ) {
							msg('{"pkerrorid":"1","messagetype":"2","messagetext":"Attachment deleted successfully."}');
							$("#currentRow"+currentRow).remove();
							//$('tr').parent().parent().remove();
							if(isParam == true && paramValue == "tblpurchaseorderattachments" && IFpoDetailsIDImages > 0)
							{
								$("#loadPOUploads").load("<?php echo $_SESSION['app_url'];?>loadpodetailsupload.php?purchaseOrderID="+IFpoDetailsIDImages);	
							}
								
					  });
				  }
				});
		}
		function attachmentFormSubmit(id,idparametername,tablename,varuid,loadphpfile,loaddiv,callFromPage)
		{
			//alert(tablename);
			//return;
			if(callFromPage == 'manualpurchaseorderjobdataload' || callFromPage == 'variancepomultiplejobdataload')
			{
				var attachmentuid	=	$('#attachmentuid_'+id).val();
			}
			else
			{
				var attachmentuid	=	$('#attachmentuid_'+tablename).val();
			}
			
			if(attachmentuid=='')
			{
				customMsg(4,"MIR Drive UID cannot be left blank");
				return false;
			}
			$("#searchDriveFileDiv").html('');
			$.post("<?php echo $_SESSION['app_url']?>derivefileuploadaction.php",{attachmentuid:attachmentuid,pkid:id,tablename:tablename,pkidname:idparametername,callFromPage:callFromPage,varuid:varuid}).done(function(resp)
			{
				if(resp!=1)
				{
					if(resp == "limitOver" && tablename == "tblpurchaseorderattachments")
					{
						customMsg(4,"Upload limit over.");
						$("#loadPOUploads").load("<?php echo $_SESSION['app_url'];?>loadpodetailsupload.php?purchaseOrderID="+id);
						return;
					}
					else if(resp == "limitOver" && tablename == "ledger_transaction_attachment")
					{
						customMsg(4,"Upload limit over.");
						return;
					}
					else if(resp == "imageOrVideo" && tablename == "tblpromotionattachments")
					{
						customMsg(4,"Please select image or video.");
						return;
					}
					if(callFromPage == 'manualpurchaseorderjobdataload' || callFromPage == 'variancepomultiplejobdataload')
					{
						$('#attachmentuid_'+id).val('');
					}
					$('#attachmentuid_'+tablename).val('');
					$('#'+loaddiv).load("<?php echo $_SESSION['app_url']?>"+loadphpfile+"?ids="+id+"&varuid="+varuid+"&callFromPage="+callFromPage);
					customMsg(2,"MIR Drive Attachment successfully added.");
				}
				else
				{
					customMsg(4,"Reference id is invalid, please put a valid id from MIR Drive.");
				}
			});	
			
		}
		 function searchInUploadedDrive(id,idparametername,tablename,varuid,loadphpfile,loaddiv,callFromPage)
		 {
			
			var searchFileName	=	$('#searchinmirdrivefiles_'+tablename).val();
			if(searchFileName	==	'')
			{
				customMsg(4,"Please provide file name or reference UID which you want to get from MIR Drive.");
				return false;
			}
			else if($.trim(searchFileName).length < 3)
			{
				customMsg(4,"Atleast 3 characters required.");
				return false;	
			}
			overlay("show");
			$("#searchDriveFileDiv_"+tablename).load("<?php echo $_SESSION['app_url']?>searchindrive.php",{searchFileName:searchFileName,id:id,idparametername:idparametername,tablename:tablename,varuid:varuid,loadphpfile:loadphpfile,loaddiv:loaddiv,callFromPage:callFromPage},function(resp)
			{	
				overlay("hide");
				if(resp == '')
				{
					$("#"+loaddiv).show();
					customMsg(4,"File not available with this name.");
					return false;	
				}
				else
				{
					$("#searchDriveFileDiv_"+tablename).show();
					$("#"+loaddiv).hide();	
				}
			})
		 }
		 
		 function attachSearchedDriveFiles(id,idparametername,tablename,varuid,loadphpfile,loaddiv,callFromPage)
		 {
			//return;
			//searchfiles 
			var attachmentuids = []; 
            $(".searchfiles_"+tablename+":checked").each(function(k,uid) { 
                attachmentuids.push(uid.value); 
            });
			if(attachmentuids == '')
			{
				customMsg(4,"Please select files.");
				return false;	
			}
			else
			{
				overlay("show");
				$.post("<?php echo $_SESSION['app_url']?>searchindriveaction.php",{attachmentuids:attachmentuids,pkid:id,tablename:tablename,pkidname:idparametername,callFromPage:callFromPage,varuid:varuid}).done(function(resp)
				{
					overlay("hide");
					if(resp!=1)
					{
						if(resp == "limitOver" && tablename == "tblpurchaseorderattachments")
						{
							customMsg(4,"Upload limit over.");
							$("#loadPOUploads").load("<?php echo $_SESSION['app_url'];?>loadpodetailsupload.php?purchaseOrderID="+id);
							return;
						}
						else if(resp == "limitOver" && tablename == "ledger_transaction_attachment")
						{
							customMsg(4,"Upload limit over.");
							return;
						}
						else if(resp == "imageOrVideo" && tablename == "tblpromotionattachments")
						{
							customMsg(4,"Please select image or video.");
							return;
						}
						//overlay("show");
						$('#'+loaddiv).load("<?php echo $_SESSION['app_url']?>"+loadphpfile+"?ids="+id+"&varuid="+varuid+"&callFromPage="+callFromPage,function(){
							$('#searchinmirdrivefiles_'+tablename).val('');
							$("#searchDriveFileDiv_"+tablename).hide();
							$("#"+loaddiv).show();
							///overlay("hide");	
						});
						customMsg(2,"MIR Drive Attachment successfully added.");
					}
					else
					{
						customMsg(4,"Something going wrong in attachment.");
					}
				});		
			} 
			//console.log(uids);
		 }
		</script>
    <?php
	}
}
?>