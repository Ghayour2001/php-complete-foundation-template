<?php

function custom_msg($arr)
{
	$msgarray		=	array("msgno"=>$arr['pksysmessageid'],"type"=>$arr['msgtype'],"msg"=>$arr['sysmessage']);
	echo json_encode($msgarray);
	exit;
}

function msgprint($arr)
{
	//$msgarray		=	array("type"=>$arr['msgtype'],"msg"=>$arr['sysmessage']);
	$msgarray		=	$arr['sysmessage'];
	if($msgarray)
	{
		echo json_encode($msgarray);
	}
	else
	{
		echo 11;
	}
	exit;
}
function successmsg($msg)
{
	$msgarray		=	array("success"=>'1',"msg"=>$msg);
	echo json_encode($msgarray);
	exit;
}
function errormsg($msg)
{
	$msgarray		=	array("success"=>'0',"msg"=>$msg);
	echo json_encode($msgarray);
	exit;
}
function valid($field,$label)
{
	if(empty($field))
	{
		msg(array("msgtype"=>0,"sysmessage"=>"$label cannot be left blank."));
		//errormsg("$label cannot be left blank.");
	}
}
function validnumber($field,$label)
{
 if(!is_numeric($field))
 {
  msg(array("msgtype"=>0,"sysmessage"=>"$label must be numbers only, no symbols or comas."));
 }
}
function validemail($field,$label)
{
	if(filter_var($field,FILTER_VALIDATE_EMAIL) === false)
	{
		msg(array("msgtype"=>0,"sysmessage"=>"$label is not a valid email address."));
		//errormsg("$label is not a valid email address.");
	}
}
function pretty_filesize($size)
{
	if($size<1024){$size=$size." Bytes";}
	elseif(($size<1048576)&&($size>1023)){$size=round($size/1024, 1)." KB";}
	elseif(($size<1073741824)&&($size>1048575)){$size=round($size/1048576, 1)." MB";}
	else{$size=round($size/1073741824, 1)." GB";}
	return $size;
}
function validpassword($field1,$field2,$label1,$label2)
{
	valid($field1,$label1);
	valid($field2,$label2);
	if($field1 != $field2)
	{
		msg(array("msgtype"=>0,"sysmessage"=>"The $label1 and $label2 do not match."));//The "Password" and "Confirm Password" do not match.
		//errormsg("$label1 and $label2 are not same.");
	}
}

function validpasswordlimit($field1,$label1)
{
	
    if ((strlen($field1) < 8)) {//(strlen(preg_replace('/[^A-Za-z]/', '', $field1)) < 1) || (preg_match('/\d/', $field1) < 1) || should contain alphabets and numbers and its
        msg(array("msgtype" => 0, "sysmessage" => "$label1 length should be 8 characters at least."));
    }
}
/***************************************************************************/

function validate($field,$label,$message="")
{
	if(empty($field))
	{
		if($message)
		{
			echo $message;
		}
		else
		{
			echo "Please provide $label";
		}
		exit;
	}
}
function filter($input)
	{
		 /*if (get_magic_quotes_gpc()==1) 
		 {
		  return(htmlentities(trim($input),ENT_QUOTES));
		 }
		 else
		 {
		  return(htmlentities((trim($input)),ENT_QUOTES));
		 }*/
		 return htmlentities(trim($input), ENT_QUOTES);
	}
	
	function encodeInput($input)
	{
		return htmlspecialchars($input, ENT_DISALLOWED, 'UTF-8' );
	}
	// function filterRequest()
	// {
	// 	//array_walk_recursive($_REQUEST,$this->filter);
	// 	foreach($_REQUEST as $key=>$val)
	// 	{
	// 		$ob	=	@json_decode($val);
	// 		if($ob !== null) // JSON valid then don't filter it out...
	// 		{
	// 			continue;
	// 		}
	// 		else if(is_array($val))
	// 		{
	// 			foreach($val as $k=>$v)
	// 			{
	// 				if(is_array($v))
	// 				{
						
	// 					foreach($v as $k1=>$v1)
	// 					{
	// 						//echo "$v1 ...";
	// 						$v[$k1]	=	$v1;//$this->filter($v1);
	// 					}
	// 					$val[$k]	=	$v;
	// 				}
	// 				else
	// 				{
	// 					$val[$k]	=	$this->filter($v);
	// 				}
	// 			}
	// 			$_REQUEST[$key]	=	$val;
	// 			//print_r($val);
	// 		}
	// 		else
	// 		{
	// 			$_REQUEST[$key]	=	$this->filter($val);
	// 		}
	// 	}
		
	// 	foreach($_POST as $key=>$val)
	// 	{
	// 		$ob	=	@json_decode($val);
	// 		if($ob !== null) // JSON valid then don't filter it out...
	// 		{
	// 			continue;
	// 		}
	// 		else if(is_array($val))
	// 		{
	// 			foreach($val as $k=>$v)
	// 			{
	// 				if(is_array($v))
	// 				{
						
	// 					foreach($v as $k1=>$v1)
	// 					{
	// 						//echo "$v1 ...";
	// 						$v[$k1]	=	$v1;//$this->filter($v1);
	// 					}
	// 					$val[$k]	=	$v;
	// 				}
	// 				else
	// 				{
	// 					$val[$k]	=	$this->filter($v);
	// 				}
	// 			}
	// 			$_POST[$key]	=	$val;
	// 			//print_r($val);
	// 		}
	// 		else
	// 		{
	// 			$_POST[$key]	=	$this->filter($val);
	// 		}
	// 	}
		
	// 	foreach($_GET as $key=>$val)
	// 	{
	// 		$ob	=	json_decode($val);
	// 		if($ob !== null) // JSON valid then don't filter it out...
	// 		{
	// 			continue;
	// 		}
	// 		else if(is_array($val))
	// 		{
	// 			foreach($val as $k=>$v)
	// 			{
	// 				if(is_array($v))
	// 				{
						
	// 					foreach($v as $k1=>$v1)
	// 					{
	// 						//echo "$v1 ...";
	// 						$v[$k1]	=	$v1;//$this->filter($v1);
	// 					}
	// 					$val[$k]	=	$v;
	// 				}
	// 				else
	// 				{
	// 					$val[$k]	=	$this->filter($v);
	// 				}
	// 			}
	// 			$_GET[$key]	=	$val;
	// 			//print_r($val);
	// 		}
	// 		else
	// 		{
	// 			$_GET[$key]	=	$this->filter($val);
	// 		}
	// 	}
	// }
	
	
function fdate($date)
{
	$date			=	date("D d M Y",strtotime($date));
	return $date;
}
function numbers($num,$pr=2)
{
	return round($num,$pr);
}
function dump($var,$exit=0, $comments	=	"")
{
    echo "<script> $('#spinner').removeClass('show');</script>";
	//echo "<h1>Variable Name: $comments</h1>";
	$backTrace	=	debug_backtrace();
	
	echo "<pre><h2>Variable Name: $comments<br>File Name: ".$backTrace[0]['file']." <br>Line Number: ".$backTrace[0]['line']."</h2>";

	
	print_r($var);
	print"</pre>";
	//generateCallTrace();
	if($exit!=0)
	{
		exit('System stopped in functions.php on line '.__LINE__);
	}
	
	
}
function GPField($str)
{
	return htmlentities(stripslashes(utf8_decode($str)));
} 
function formatDateOnly($date)
{
	return (date("D d M Y", strtotime($date)));
} 
function formatDate($date)
{
	return (date("D d M Y H:i:s", strtotime($date)));
} 
function formatdatedb($date)
{
	$time	=	strtotime($date);
	return(date('M jS , Y', $time));
}
function formatdatetimedb($date)
{
	$time	=	strtotime($date);
	return(date('M d, Y h:m A', $time));
}

function formattimedb($time)
{
	$time	=	strtotime($time);
	return(date('h:m A', $time));
}
function formatdatetime($datetime)
{
	$datetime	=	strtotime($datetime);
	return (date('m/d/Y H:i', $datetime));
}

function generateCSRF()
{
	$CSRFtoken				=	bin2hex(random_bytes(32));
	$_SESSION['CSRFtoken']	=	$CSRFtoken;
	//dump($_SESSION['CSRFtoken']);
	return "<input type='hidden' name='csrf_token' value='{$CSRFtoken}'>";	
}
// function buttons($action,$form,$div,$file,$place=0,$apporframeworkfile='app')
// {
// 	global $AccessDB;
// 	list($exp_data,$pkscreenid)	=	explode('=',$file);
// 	$screendata		=	$AccessDB->getRecords('system_screen',"*","pkscreenid = '$pkscreenid'");
// 	$issystemscreen	=	$screendata[0]['issystemscreen'];
// 	if($apporframeworkfile == 'app')
// 	{
// 		$action	=	$_SESSION['app_url'].$action;
// 		$file	=	$_SESSION['app_url'].$file;
		
// 	}
// 	else
// 	{
// 		$action	=	$_SESSION['framework_url'].$action;
// 		$file	=	$_SESSION['framework_url'].$file;
// 	}
// 	if($place =='1')
// 	{
// 		$float	=	"right";
// 	}//if
// 	else
// 	{
// 		$float	=	"left";
// 	}//else
// 	/*
	
// 		<button class="ladda-button btn btn-success" data-style="expand-left"><span class="ladda-label">Submit</span><span class="ladda-spinner"></span><div class="ladda-progress" style="width: 0px;"></div></button>
// 	*/
// 	echo generateCSRF();
// 	echo "<div id='loading' class='loading' style='display:none; position:absolute; color:#F00;'></div>
// 			<div style=\"float:{$float}\">
// 			<span class=\"buttons\">
// 				<button type=\"button\" class=\"ladda-button btn btn-success buttonid\" data-style=\"expand-left\" onclick=\"addform('$action','$form','$div','$file','$screenid');\">
// 					<i class=\"icon-ok bigger-110\"></i>
// 					<span class=\"ladda-label\">Save</span>
// 					<span class=\"ladda-spinner\"></span>
// 					<div class=\"ladda-progress\" style=\"width: 0px;\"></div>
// 				</button>
// 				 <a href=\"javascript:void(0);\" onclick=\"hidediv('sugrid','cancel_$pkscreenid');\" class=\"btn btn-danger buttonid cancelButton\">
// 					<i class=\"icon-remove bigger-110\"></i>
// 					Cancel
// 				</a>
// 			  </span>
// 			</div>";
	
// }

function buttonsave($action,$form,$div,$file,$place=0)
{
	global $AccessDB;
	list($exp_data,$pkscreenid)	=	explode('=',$file);
	if($pkscreenid != "")
	{
		$screendata		=	$AccessDB->getRecords('system_screen',"*","pkscreenid = '$pkscreenid'");
		$issystemscreen	=	$screendata[0]['issystemscreen'];
		$isresfresh		=	$screendata[0]['isresfresh'];
		if($issystemscreen == 1)
		{
			$action	=	@$_SESSION['framework_url'].$action;
			$file	=	@$_SESSION['framework_url'].$file;
		}
		else
		{
			$action	=	@$_SESSION['app_url'].$action;
			$file	=	@$_SESSION['framework_url'].$file;
		}
		if($isresfresh == 1)
		{
			$screenid	=	0;
		}
		else
		{
			$screenid	=	$pkscreenid;	
		}
	}
	echo generateCSRF();
	if($place =='1')
	{
		
		echo "<div id='loading' class='loading' style='display:none; position:absolute; color:#F00;'></div>
		<div style=\"float:right\">
		<span class=\"buttons\">
			<button type=\"button\" class=\"btn btn-success buttonid\" data-style=\"zoom-in\" onclick=\"addform('$action','$form','$div','$file','$screenid');\">
				<i class=\"icon-ok bigger-110\"></i>
				<span class='ladda-label' style='color:green !important;' >Save</span><span class='ladda-spinner'></span>
			</button>
		  </span><div id='error' class='notice msg'></div>
		</div>
		";
	
	}//if
	else
	{
		echo "<div id='loading' class='loading' style='display:none; position:absolute; color:#F00;'></div>
				<button type=\"button\"  class=\"btn btn-success buttonid\" data-style=\"zoom-in\" onclick=\"addform('$action','$form','$div','$file','$screenid');\">
				<i class=\"icon-ok bigger-110\"></i>
				<span class='ladda-label'>Save</span><span class='ladda-spinner'></span></button>
		 
		  ";
	}//else
}
function buttonupload($action,$form,$div,$file,$place=0)
{
	//echo "$action,$form,$div,$file";
	echo generateCSRF();
	if($place =='1')
	{
		
		echo "<div id='loading' class='loading' style='display:none; position:absolute; color:#F00;'></div>
		<div style=\"float:right\">
		<span class=\"buttons\">
			<button type=\"button\" class=\"btn btn-success buttonid\" onclick=\"addform('$action','$form','$div','$file');\">
				<i class=\"icon-ok bigger-110\"></i>
				Upload
			</button>
			
		  </span><div id='error' class='notice msg'></div>
		</div> 
		
		";
	
	}//if
	else
	{
		echo "<div id='loading' class='loading' style='display:none; position:absolute; color:#F00;'></div>
				<div style=\"float:left\">
			<button type=\"button\" class=\"btn btn-success buttonid\" onclick=\"addform('$action','$form','$div','$file');\">
				<i class=\"icon-ok bigger-110\"></i>
				Upload            </button>
			
			<div id='error1' class='notice msg'></div>
			</div>
		 
		  ";
	}//else
} 

function CompressURL($url) 
{
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, "http://to.ly/api.php?longurl=".urlencode($url));
  curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
  curl_setopt($ch, CURLOPT_HEADER, 0);
  $shorturl = curl_exec ($ch);
  curl_close ($ch);
  return $shorturl;
}
function getlabel($formid)
{
	$langid=$_SESSION['language'];
	global $AccessDB;
	$and   			=	"fkformid = '$formid' AND pkformid = fkformid";
	$formlabels		=	$AccessDB->getRecords('system_label, system_form',"*",$and);
	if($langid=="english")
	{
		foreach($formlabels as $formlabel)
		{
			$languagelabels[$formlabel['fieldname']] = $formlabel['label'];
		}
	}
	else
	{
		foreach($formlabels as $formlabel)
		{
			$languagelabels[$formlabel['fieldname']] = $formlabel['labelhebrew'];
		}
	}
	return $languagelabels;
} 

function columnmatch($matchingarray)
{
	global $AccessDB;
	$sessioncompanyid		=	$_SESSION['sessioncompanyid'];
	foreach($matchingarray as $marray)
	{
		$marray	=	trim($marray);
		//echo "<br>";
		//$AccessDB->displayquery = 1;
		$results		=	$AccessDB->getRecords('tblcolumnmatch',"matchingfield","fieldname	=	'$marray' AND fkcompanyid = '$sessioncompanyid'");
		foreach($results as $result)
		{
			$resultarray[$marray][]	=		$result['matchingfield'];
		}
	}
	return $resultarray;
}
/*
********************************** REPORTS ****************************************
********************************** Daily   ****************************************
*/
/*function getDaysc($addDays)
{
    $date		=	date("d.m.Y",time());
    $ddate		=	date( 'Y-m-d', strtotime( $date . ' -1 day' ) );
    $newdate	=	strtotime ( '+'.$addDays.' day' , strtotime ( $ddate ) ) ;
	$newdate[]	=	date ( 'Y-m-d' , $newdate );
    return $newdate;
}*/
function getDays()
{
	for($i=1; $i<= 11; $i++)
	{
		$startdate		=	date("Y-m-d", strtotime("+ $i day" . ' -1 day'));		 
		$dates[]		=	array("startdate"=>$startdate,"enddate" => $startdate);
	}
	return $dates;
}
//$date 		=	date("Y-m-d");
//$days		=	getDays($date);
/*
**********************************  Weekly   ****************************************
*/
function getWeekDates($date)
{
	$dates		=	array();
	$week		= 	date('W', strtotime($date));
	$year		= 	date('Y', strtotime($date));
	$from		=	date("Y-m-d", strtotime("{$year}-W{$week}-1")); //Returns the date of monday in week
	$to			=	date("Y-m-d", strtotime("{$year}-W{$week}-7"));   //Returns the date of sunday in week
	$dates[] 	=	array("startdate"=>$from,"enddate" => $to);
	for($i=1; $i<= 10; $i++)
	{
		$start_counter	=	$i * 7;
		$end_counter	=	$i * 7;
		$start			=	date('Y-m-d', strtotime($from. " + $start_counter days"));
		$end			=	date('Y-m-d', strtotime($to. " + $end_counter days")); 
		$dates[]		=	array("startdate"=>$start,"enddate" => $end);
	}
 return $dates;
}
//$date 		=	date("Y-m-d");
//$weekdays	=	getWeekDates($date);
/*
**********************************  Weekly   ****************************************
*/
function getsalemonths($numberofmonths=12)
{
	$months		=	array();
	$startdate	=	firstday();
	$enddate	=	lastday();
	$month		=	date("m",strtotime($startdate));
	$year		=	date("Y",strtotime($startdate));
	$months[]	=	array("startdate"=>$startdate,"enddate"=>$enddate);
	for($m=1;$m<$numberofmonths;$m++)
	{
		$month	=	$month + 1;
		
		if($month > 12)
		{
			$month	=	1;
			$year	=	$year+1;
		}
		$startdate	=	firstday($month,$year);
		$enddate	=	lastday($month,$year);
		$months[]	= array("startdate"=>$startdate,"enddate"=>$enddate);	
	}
	return $months;
} 
function getmonths($numberofmonths=13)
{
	$months		=	array();
	$startdate	=	firstday();
	$enddate	=	lastday();
	$month		=	date("m",strtotime($startdate));
	$year		=	date("Y",strtotime($startdate));
	$months[]	=	array("startdate"=>$startdate,"enddate"=>$enddate);
	for($m=1;$m<$numberofmonths;$m++)
	{
		$month	=	$month + 1;
		
		if($month > 12)
		{
			$month	=	1;
			$year	=	$year+1;
		}
		$startdate	=	firstday($month,$year);
		$enddate	=	lastday($month,$year);
		$months[]	= array("startdate"=>$startdate,"enddate"=>$enddate);	
	}
	return $months;
}
function lastday($month = '', $year = '') 
{
	if (empty($month)) 
	{
		$month	=	date('m');
	}
	if (empty($year)) 
	{
		$year = date('Y');
	}
	$result	=	strtotime("{$year}-{$month}-01");
	$result	=	strtotime('-1 second', strtotime('+1 month', $result));
	return date('Y-m-d', $result);
}
function firstDay($month = '', $year = '')
{
	if (empty($month)) 
	{
		$month	=	date('m');
	}
	if (empty($year))
	{
		$year	=	date('Y');
	}
	$result	=	strtotime("{$year}-{$month}-01");
	return date('Y-m-d', $result);
}
//$monthdays	=	getmonths();
/******************************************* Planning next Week days ***************************************/
function datesOfNextWeek($date="") 
{
  $dates = array();
  if($date=="")
  {
  	$date = time();                                 // get current date.
  }
  while (date('w', $date += 86400) != 1);         // find the next Monday.
  for ($w = 0; $w < 7; $w++) {                    // get the 7 dates from it. 
    $dates[$w+1] = date('Y-m-d', $date + $w * 86400);
  }
  return $dates;
}
/**************************************Is Image*******************/
function isImage($img)
{
      return (bool)getimagesize($img);
}
function currency($number,$decimalpoint='0',$seprated_with=',')
{
	//echo $number. " and". floatval(3000);
	//settype ($number,"float");
	//var_dump((float)$number);
	$number	=	(float)$number;
	//exit;
	$symbol	=	$_SESSION['currency_symbol'];
	$amount	=	number_format($number,$decimalpoint,'.',$seprated_with);
	if($amount < 0)
	{
		$amount	=	abs($amount);	
		$amount	=	"-".$symbol.$amount;
	}
	else
	{
		$amount	=	$symbol.$amount;
	}
	return $amount;
}

/************************JEEFF**************************/
function buttoncancel($screenid,$url)
{
	echo "
			<a style='margin-left:5px;' href=\"javascript:void(0);\" onclick=\"selecttab('{$screenid}_tab','app/$url','$screenid');\" class=\"btn btn-danger buttonid cancelButton\">
				<i class=\"icon-remove bigger-110\"></i>
				Cancel
			</a>
		  ";
}
function getDraft($tblname,$pk,$where='')
{
	$addressbookid	=	$_SESSION['addressbookid'];
	global $AccessDB;
	if(!empty($where))
	{
		$where	=	" AND $where ";	
	}
	$result	=	$AccessDB->getRecords($tblname,$pk,"is_draft = '1' AND updated_by = '$addressbookid' $where");
	if(count($result)>0)
	{
		return  $result[0][$pk];
	}
	//$AccessDB->displayquery=1;
	/*if($where == '')
	{
		$result	=	$AccessDB->getRecords($tblname,$pk,"is_draft = '1' AND updated_by = '$addressbookid'");
		if(count($result)>0)
		{
			return  $result[0][$pk];
		}
	}
	else
	{
		echo "Else";
		$result	=	$AccessDB->getRecords($tblname,$pk,$where);
		if(count($result)>0)
		{
			return  $result[0][$pk];
		}
	}*/
	$fields		=	array($pk,'is_draft','updated_by');
	$values		=	array('NULL',1,$addressbookid);
	//$AccessDB->displayquery=0;
	return $AccessDB->insertRecord($tblname,$fields,$values);
}
function is_decimal( $val )
{
    return is_numeric( $val ) && floor( $val ) != $val;
}
// function gp($val,$type=0)
// {
// 	//$_SESSION['datetimeFormats']	=	array();
// 	global $AccessDB;
// 	//dump($_SESSION['datetimeFormats']);
// 	//$AccessDB->dq = 1;
// 	if(empty($_SESSION['datetimeFormats']))
// 	{
// 		$systemsetting					=	$AccessDB->getRecords("system_setting","datetimeformat,dateformat,timeformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
// 		$_SESSION['datetimeFormats']	=	array($systemsetting[0]['datetimeformat'],$systemsetting[0]['dateformat'],$systemsetting[0]['timeformat']);
// 	}
// 	//dump($_SESSION['datetimeFormats']);
// 	//else
// 	//{
// 	$datetimeformat	=	$_SESSION['datetimeFormats'][0];
// 	$dateformat		=	$_SESSION['datetimeFormats'][1];
// 	$timeformat		=	$_SESSION['datetimeFormats'][2];
// 	//}
// 	if (DateTime::createFromFormat('Y-m-d H:i:s', $val) !== FALSE) //date time
// 	{
// 		//global $AccessDB;
// 		//$systemsettings		=	$AccessDB->getRecords("system_setting","datetimeformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
// 		//$systemsetting		=	$systemsettings[0];
// 		$date			=	date($datetimeformat,strtotime($val));
// 		if($type!=0)//Don't show timie
// 		{
// 	  		list($date,$time)	=	explode(" ",$date);
// 		}
// 		echo $date;	
// 	}
// 	elseif (DateTime::createFromFormat('Y-m-d',$val) !== FALSE) //date only
// 	{
// 		//global $AccessDB;
// 		//$systemsettings		=	$AccessDB->getRecords("system_setting","dateformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
// 		//$systemsetting		=	$systemsettings[0];
// 	  	echo date($dateformat,strtotime($val));
// 	}
// 	elseif (DateTime::createFromFormat('H:i:s', $val) !== FALSE) //time only
// 	{
// 		//global $AccessDB;
// 	//		$systemsettings		=	$AccessDB->getRecords("system_setting","timeformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
// 	//		$systemsetting		=	$systemsettings[0];
// 	  	echo date($timeformat,strtotime($val));
// 	}
// 	elseif(is_numeric($val) && in_array($type,array(0,2,3)))
// 	{
// 		$isNegative = 0;
// 		if($val < 0)
// 		{
// 			$isNegative	=	1;
// 			$val = abs($val);
// 		}
// 		//if(is_decimal($val))//float
// 		{
// 			if($type==2)
// 			{
// 				$dataVal =  round($val,$_SESSION['decimal_point']);
// 			}
// 			elseif($type==3)
// 			{
// 				$dataVal =  sprintf('%0.2f',round($val,$_SESSION['decimal_point']));
// 			}
// 			else
// 			{
// 				$dataVal = currency($val,$_SESSION['decimal_point']);
// 			}
// 			if($isNegative == 1)
// 			{
// 				echo "-".$dataVal;
// 			}
// 			else
// 			{
// 				echo $dataVal;
// 			}
// 		}
// 		/*else
// 		{
// 			if($type==2)
// 			{
// 				echo ($val);
// 			}
// 			else
// 			{
// 				echo currency($val);
// 			}
// 		}*/
// 	}
// 	else //text
// 	{
// 		if($type==0)
// 		{
// 			echo $val;
// 		}
// 		else
// 		{
// 			echo html_entity_decode($val);
// 		}
// 	}
// }
function gp($val,$type=0)
{
	//$_SESSION['datetimeFormats']	=	array();
	global $AccessDB;
	//dump($_SESSION['datetimeFormats']);
	//$AccessDB->dq = 1;
	if(empty($_SESSION['datetimeFormats']))
	{
		$systemsetting					=	$AccessDB->getRecords("system_setting","datetimeformat,dateformat,timeformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
		$_SESSION['datetimeFormats']	=	array($systemsetting[0]['datetimeformat'],$systemsetting[0]['dateformat'],$systemsetting[0]['timeformat']);
	}
	//dump($_SESSION['datetimeFormats']);
	//else
	//{
	$datetimeformat	=	$_SESSION['datetimeFormats'][0];
	$dateformat		=	$_SESSION['datetimeFormats'][1];
	$timeformat		=	$_SESSION['datetimeFormats'][2];
	//}
	if (DateTime::createFromFormat('Y-m-d H:i:s', $val) !== FALSE) //date time
	{
		//global $AccessDB;
		//$systemsettings		=	$AccessDB->getRecords("system_setting","datetimeformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
		//$systemsetting		=	$systemsettings[0];
		$date			=	date($datetimeformat,strtotime($val));
		if($type!=0)//Don't show timie
		{
	  		list($date,$time)	=	explode(" ",$date);
		}
		echo $date;	
	}
	elseif (DateTime::createFromFormat('Y-m-d',$val) !== FALSE) //date only
	{
		//global $AccessDB;
		//$systemsettings		=	$AccessDB->getRecords("system_setting","dateformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
		//$systemsetting		=	$systemsettings[0];
	  	echo date($dateformat,strtotime($val));
	}
	elseif (DateTime::createFromFormat('H:i:s', $val) !== FALSE) //time only
	{
		//global $AccessDB;
	//		$systemsettings		=	$AccessDB->getRecords("system_setting","timeformat","pksettingid=:pksettingid", array(":pksettingid"=>1));
	//		$systemsetting		=	$systemsettings[0];
	  	echo date($timeformat,strtotime($val));
	}
	elseif (is_numeric($val) && in_array($type, [0, 2, 3], true)) {

    $decimalPoint = $_SESSION['decimal_point'] ?? 2;

    // Convert to string (no float)
    $val = (string)$val;

    // Detect negative
    $isNegative = str_starts_with($val, '-');
    $val = ltrim($val, '-');

    // If value is in minor units (fils)
    if (strlen(str_replace('.', '', $val)) > 6) {
        $val = bcdiv($val, '100', $decimalPoint);
    }

    if ($type === 2) {
        $dataVal = number_format($val, $decimalPoint, '.', '');
    } elseif ($type === 3) {
        $dataVal = number_format($val, 2, '.', '');
    } else {
        $dataVal = 'AED ' . number_format($val, $decimalPoint);
    }

    echo $isNegative ? '-' . $dataVal : $dataVal;
    return;
	}
	else //text
	{
		if($type==0)
		{
			echo $val;
		}
		else
		{
			echo html_entity_decode($val);
		}
	}
}
function convertDate($date)
{
	if(strpos($date,"/"))
	{
		list($month1,$day1,$year1)	=	explode("/",$date);
		$date	=	"$year1-$month1-$day1";
	}
	return $date;
		
}

function findNumberOfDays($date1, $date2) 
{
	$date1_ts 	= 	strtotime($date1);
	$date2_ts 	= 	strtotime($date2);
	$diff 		= 	$date2_ts - $date1_ts;
	return round($diff / 86400);
}

function addDays($startdate,$numberofdays, $excludeweekends=0)
{ 
	$d = new DateTime($startdate);
	$t = $d->getTimestamp();
	// loop for X days
	for($i=0; $i<$numberofdays; $i++)
	{
		// add 1 day to timestamp
		$addDay = 86400;
		// get what day it is next day
		$nextDay = date('w', ($t+$addDay));
		// if it's Saturday or Sunday get $i-1
		if($excludeweekends == 0)
		{
			if($nextDay == 0 || $nextDay == 6) 
			{
				$i--;
			}
		}
		// modify timestamp, add 1 day
		$t = $t+$addDay;
	}
	$d->setTimestamp($t);
	return $d->format('Y-m-d');
}


/****************** Outlook **************/

function runCurl($url, $post = null, $headers = null,$method=null) 
{
	//echo $method;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
	if($method == 'PATCH')
	{
   	 	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");	
	}
	else
	{
		curl_setopt($ch, CURLOPT_POST, $post == null ? 0 : 1);
	}
    if($post != null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    if($headers != null) {
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    $response = curl_exec($ch);
	//$response = json_decode($response,1);
	//echo "tere";
	//dump($response);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if($http_code >= 400) {
        return json_encode(array("result"=>0 , "message"=>"Error executing request to Office365 api with error code=$http_code"));
        //echo "<pre>"; print_r($response); echo "</pre>";
        die();
    }
    return $response;
}


function convertNumberToWords($number)
{
	$string	=	convertNumberToWordsOriginal($number);
	
	if (strpos($number, '.') !== false) 
	{
		list($numberamount, $fractionamount) = explode('.', $number);
	}
	
	if(!empty($fractionamount))
	{
		$stringFraction =	" And $fractionamount/100***";
	}
	else
	{
		$stringFraction =	" And NO Cents***";	
	}
	return $string.$stringFraction;
}
/**** convert Number Into Words ********/
function convertNumberToWordsOriginal($number) 
{
	
    $hyphen      = ' ';
    $conjunction = ' ';
    $separator   = ' ';
    $negative    = 'negative ';
    $decimal     = ' ';
    $dictionary  = array(
        0                   => 'Zero',
        1                   => 'One',
        2                   => 'Two',
        3                   => 'Three',
        4                   => 'Four',
        5                   => 'Five',
        6                   => 'Six',
        7                   => 'Seven',
        8                   => 'Eight',
        9                   => 'Nine',
        10                  => 'Ten',
        11                  => 'Eleven',
        12                  => 'Twelve',
        13                  => 'Thirteen',
        14                  => 'Fourteen',
        15                  => 'Fifteen',
        16                  => 'Sixteen',
        17                  => 'Seventeen',
        18                  => 'Eighteen',
        19                  => 'Nineteen',
        20                  => 'Twenty',
        30                  => 'Thirty',
        40                  => 'Fourty',
        50                  => 'Fifty',
        60                  => 'Sixty',
        70                  => 'Seventy',
        80                  => 'Eighty',
        90                  => 'Ninety',
        100                 => 'Hundred',
        1000                => 'Thousand',
        1000000             => 'Million',
        1000000000          => 'Billion',
        1000000000000       => 'Trillion',
        1000000000000000    => 'Quadrillion',
        1000000000000000000 => 'Quintillion'
    );

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convertNumberToWordsOriginal(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }
    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convertNumberToWordsOriginal($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convertNumberToWordsOriginal($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convertNumberToWordsOriginal($remainder);
            }
            break;
    }

    if (null !== $fraction) {
		/*$string .= $decimal;
        $words = array();
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);*/
		/*if(!empty($fraction))
		{
			$string .=	" And $fraction/100***";
		}
		else
		{
			$string .=	" And 00/100***";	
		}*/
        
    }
    return $string;
}

function msg($msgtype, $errormsg = '')
{
    $msg_array	=	array("msgtype"=>$msgtype, "messagetext"=>$errormsg);
    $json       =   json_encode($msg_array);
    echo $json;
    //return $json;
    if($msgtype ==4)
    {
        exit;
    }
}
function saveBtn($btnclass='btn-primary', $btntext='save',$functionname='')
{
	//dump($functionname);
	// echo ' <span class""><a href="javascript:;" onclick="'. $functionname .'" class="btn '. $btnclass .' saveBtn " > '. $btntext .' <i class="fas fa-save text-white"></i></a></span><span class="btnOverlay" style="display:none;"><img class="text-center loader" src="/assets/images/loader/overlyloader.gif" alt="Loading..."></span>';
	//echo generateCSRF();
	echo '<span class="">
	<a href="javascript:;" onclick="' . $functionname . '" class="btn ' . $btnclass . ' saveBtn">
		' . $btntext . ' <i class="fas fa-save text-white"></i>
	</a>
	</span>
	<span class="btnOverlay" style="display:none;">
	 <img class="text-center loader" src="' .$_SESSION['upload_url'] .'loader/overlyloader.gif' . '" alt="Loading...">
	</span>';

}

function uploadFile($inputName, $uploadDir, $oldFileName = null)
{
    // Default return
    $uploadedFileName = $oldFileName ?? '';

    if (!isset($_FILES[$inputName]) || empty($_FILES[$inputName]['name'])) 
	{
        return $uploadedFileName;
    }

    // Ensure the upload directory exists
	
    if (!is_dir($uploadDir)) 
	{
        mkdir($uploadDir, 0777, true); // recursive creation with proper permissions
    }

    // Generate new file name
    $originalName = basename($_FILES[$inputName]['name']);
    $newFileName  = time() . '_' . $originalName;
    $targetFile   = rtrim($uploadDir, '/') . '/' . $newFileName;

    // Move the uploaded file
    if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetFile)) 
	{
        $uploadedFileName = $newFileName;

        // Optionally delete the old file
        if (!empty($oldFileName)) 
		{
            $oldFilePath = rtrim($uploadDir, '/') . '/' . $oldFileName;
            if (file_exists($oldFilePath)) 
			{
                // Uncomment if you want to delete the old file
                // unlink($oldFilePath);
            }
        }
    }

    return $uploadedFileName;
}

function getCurrentDateTimeByZone() 
{
    $timezone = new DateTimeZone('Asia/Dubai');
	$dateTime = new DateTime('now', $timezone);
	return $dateTime->format('Y-m-d H:i:s');
}


?>

