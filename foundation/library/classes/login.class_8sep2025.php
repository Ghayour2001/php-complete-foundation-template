<?php
@session_start();
class Login extends AccessDB
{
	var $loginDAO	=	"";
	function Login($dao)
	{
		$this->loginDAO	=	$dao;
	}
	function userlogin($email,$pass,$type='',$fkgroupid='',$companyname='')
	{
		global $paidClientGroupID,$paidVendorGroupID;
		//$userdata		=	$this->loginDAO->getRecords("system_addressbook,system_groups","*","pkgroupid = fkgroupid AND email = '$email' AND password = '$pass'");
		//$this->loginDAO->displayquery = 1;
		$groupWhere	=	'';
		if(!empty($fkgroupid))
		{
			$groupWhere	=	" AND fkgroupid = '$fkgroupid'";	
		}
		if(!empty($companyname))
		{
			$groupWhere	.=	" AND companyname = '$companyname'";	
		}
		//echo "$email - $pass - $type - $fkgroupid";
		//$this->loginDAO->dq=1;
		$userdata		=	$this->getRecords("system_addressbook,system_groups","*, IF(system_addressbook.fkscreenid>0,system_addressbook.fkscreenid,system_groups.fkscreenid) AS defaultscreen","pkgroupid = fkgroupid AND email = :email {$groupWhere}", array(":email"=>$email));
		//dump($userdata,1); 
		if(!empty($userdata))
		{
			if ($pass !=$userdata[0]['password'])//(!password_verify($pass, $userdata[0]['password']))
			{
			  $response	=	"2"; //invalid username or password
			}
			else if($userdata[0]['emailverified']==0)
			{
				$response	=	5;
			}
			else if($userdata[0]['isblocked']==0 || $userdata[0]['isblocked']==2 || $type == 'loginanotheraccount')
			{
				
				/****** Check For Staff Login if Owner Cancelled Account ****/
				$subUserOwnerID		=	$userdata[0]['fkaddressbookid'];
				$subUserOwnerData	=	$this->getRecords("system_addressbook","isblocked"," pkaddressbookid = '$subUserOwnerID'");
				if(!empty($subUserOwnerData) && $subUserOwnerData[0]['isblocked'] == 2 && @$_SESSION['loginBy'] != "admin")
				{
					return 420;// Msg Number for Cancelled Account 	
					exit;
				}
				
				$_SESSION['addressbookid']		=	$userdata[0]['pkaddressbookid'];
				$_SESSION['name']				=	$userdata[0]['firstname']." ".$userdata[0]['lastname'];
				$_SESSION['groupid']			=	$userdata[0]['fkgroupid'];
				$_SESSION['paidGroupID']		=	$userdata[0]['fkgroupid'];	
				if(!empty($userdata[0]['fksubscriptionid']))
				{
					if($userdata[0]['fkgroupid'] == 6)//Vendor
					{
						$_SESSION['paidGroupID']	=	$paidVendorGroupID;	
					}
					else if($userdata[0]['fkgroupid'] == 9)//Client
					{
						$_SESSION['paidGroupID']	=	$paidClientGroupID;	
					}		
				}
				$_SESSION['groupname']			=	$userdata[0]['groupname'];
				$_SESSION['email']				=	$userdata[0]['email'];
				$_SESSION['isBlockedCompany']	=	$userdata[0]['isblocked'];
				$_SESSION['uid']				=	$userdata[0]['uid'];
				$_SESSION['companyName']		=	$userdata[0]['companyname'];
				$response	=	1;
			}
			else if($userdata[0]['isblocked'] == 2)
			{
				$response	=	420;
			}
			else
			{
				$response	=	4;
			}
		}
		else
		{
			$response	=	"2"; //invalid username or password
		}
		return $response;
	}// end of function login
	function history($ip,$logintime,$addressbookid)
	{
			return;
			$fields			=	array('fkaddressbookid','logintime','ipaddress');
			$data			=	array($addressbookid,$logintime,$ip);
			$insertid		=	$this->insertRecord("loginhistory",$fields,$data);
			return $insertid;
	}
	function lastLogin($addressbookid)
	{
		$historylogs	=	$this->getRecords("loginhistory","FROM_UNIXTIME(logintime) as logintime","fkaddressbookid = '$addressbookid'", "logintime", "DESC");
		if(!empty($historylogs))
		{
			foreach($historylogs as $historylog)
			{
				$logintime[]	=	$historylog['logintime'];
			}
			return $logintime[1];
		}
		else
		{
			return 0;
		}
	}
	function getscreens($groupid)
	{
		
		$groupscreens	=	$this->getRecords("system_groupscreen, system_screen","*","(pkscreenid = fkscreenid AND fkgroupid = :groupid AND isdeleted  = 0 )", array(":groupid"=>$groupid));
		//print_r($groupscreens);
		//exit;
		if(!empty($groupscreens))
		{
			foreach($groupscreens	as $groupscreen)
			{
				$screenid[] =	$groupscreen['fkscreenid'];
			}
			return $screenid;
		}
		else
		{
			return 0;
		}
	}
	function userRights($screen,$groupid)//getting screen rights
	{
		$fields	=	$this->getRecords("system_groupfield gf, system_field f","*"," f.fkscreenid = :screen AND gf.fkgroupid = :groupid AND f.pkfieldid = gf.fkfieldid",array(":screen"=>$screen, ":groupid"=>$groupid),"sortorder","ASC");
		for($i=0;$i<sizeof($fields);$i++)
		{
			/*if($_SESSION['language']=='hebrew')
			{
				$label[]	=	$fields[$i]['fieldlabelherbew'];
			}else*/
			$label[]	=	$fields[$i]['fieldlabel'];
			$field[]	=	$fields[$i]['fieldname'];
		}
		$actions	=	$this->getRecords("system_groupaction ga, system_action a","*"," a.fkscreenid = :screen AND ga.fkgroupid = :groupid AND a.pkactionid = ga.fkactionid",array(":screen"=>$screen, ":groupid"=>$groupid));
		for($i=0;$i<sizeof($actions);$i++)
		{
			$action[]	=	$actions[$i]['fkactionid'];
		}
		/*$fieldslabels['fields']		=	@array_unique($field);
		$fieldslabels['labels']		=	@array_unique($label);
		$fieldslabels['actions']	=	@array_unique($action);*/
		
		$fieldslabels['fields']		=	array_unique((array)$field);
		$fieldslabels['labels']		=	array_unique((array)$label);
		$fieldslabels['actions']	=	array_unique((array)$action);
		return $fieldslabels;
	}
	
	/*********************** Get Addressbook Rights *********************/
	function getAddressbookScreens($fkaddressbookid)
	{
		
		$groupscreens	=	$this->getRecords("system_addressbookscreen, system_screen","*","(pkscreenid = fkscreenid AND fkaddressbookid = :fkaddressbookid AND isdeleted  = 0 )", array(":fkaddressbookid"=>$fkaddressbookid));
		//echo "<pre>";
//		print_r($groupscreens);
		//echo "</pre>";
		//exit;
		if(!empty($groupscreens))
		{
			foreach($groupscreens	as $groupscreen)
			{
				$screenid[] =	$groupscreen['fkscreenid'];
			}
			return $screenid;
		}
		else
		{
			return 0;
		}
	}
	function getAddressRights($screen,$fkaddressbookid)//getting screen rights
	{
		$fields	=	$this->getRecords("system_addressbookfield af, system_field f","*"," f.fkscreenid = :screen AND af.fkaddressbookid = :fkaddressbookid AND f.pkfieldid = af.fkfieldid",array(":screen"=>$screen, ":fkaddressbookid"=>$fkaddressbookid),"sortorder","ASC");
		for($i=0;$i<sizeof($fields);$i++)
		{
			/*if($_SESSION['language']=='hebrew')
			{
				$label[]	=	$fields[$i]['fieldlabelherbew'];
			}else*/
			$label[]	=	$fields[$i]['fieldlabel'];
			$field[]	=	$fields[$i]['fieldname'];
		}
		$actions	=	$this->getRecords("system_addressbookaction aa, system_action a","*"," a.fkscreenid = :screen AND aa.fkaddressbookid = :fkaddressbookid AND a.pkactionid = aa.fkactionid",array(":screen"=>$screen, ":fkaddressbookid"=>$fkaddressbookid));
		for($i=0;$i<sizeof($actions);$i++)
		{
			$action[]	=	$actions[$i]['fkactionid'];
		}
		//php 7.4
		/*$fieldslabels['fields']		=	@array_unique($field);
		$fieldslabels['labels']		=	@array_unique($label);
		$fieldslabels['actions']	=	@array_unique($action);*/
		
		//php 8.4
		$fieldslabels['fields']		=	array_unique((array)$field);
		$fieldslabels['labels']		=	array_unique((array)$label);
		$fieldslabels['actions']	=	array_unique((array)$action);
		return $fieldslabels;
	}
	
	
	function loginprocess($email, $password, $usertype='',$fkgroupid='',$companyname='')
	{
		if($email == "" || $password == "")
		{
			return 2;
		}
		else
		{
			$result	=	$this->userlogin($email, $password, $usertype,$fkgroupid,$companyname); //user authentication
			
			if($result == 1)
			{
				$ip							=	$_SERVER['REMOTE_ADDR'];
				$logintime					=	time();
				$addressbookid				=	$_SESSION['addressbookid'];
				$pagingoptions				=	$this->getRecords("system_setting","pagingoptions,userlevelpermission");
				$_SESSION['pagingoptions']	=	$pagingoptions[0]['pagingoptions'];
				$userlevelpermission		=	$pagingoptions[0]['userlevelpermission'];
				//$historyid				=	$this->history($ip,$logintime,$addressbookid); //inserting login history
				//$lastlogintime			=	$this->lastlogin($addressbookid); //getting last login time
				//$_SESSION['lastlogin']	=	$lastlogintime;
				
				if($userlevelpermission == 0 || $_SESSION['groupid'] == 1)//Group And if Developer
				{
					$userscreens			=	$this->getscreens($_SESSION['groupid']);//fetching user screens
					$_SESSION['screenids']	=	$userscreens;
					for($s=0;$s<sizeof($userscreens);$s++)
					{
						$userscreenpriviliges	=	$this->userRights($userscreens[$s],$_SESSION['groupid']);
						$_SESSION['screens'][$userscreens[$s]]	=	$userscreenpriviliges;
					}
				}
				else //User
				{
					$userscreens			=	$this->getAddressbookScreens($addressbookid);//fetching user screens
					$_SESSION['screenids']	=	$userscreens;
					if(!empty($userscreens))
					{
						for($s=0;$s<sizeof($userscreens);$s++)
						{
							$userscreenpriviliges	=	$this->getAddressRights($userscreens[$s],$addressbookid);
							$_SESSION['screens'][$userscreens[$s]]	=	$userscreenpriviliges;
						}
					}
				}
				//	print_r($_SESSION);
				//exit;
							//------------Code of Daily log in user login start-----------
				
				$datetime	=	date("Y-m-d H:i:s");
				$sessionid	=	$_SESSION['addressbookid'];
				$this->getAlwaysShowScreens();
			/*	$query = "INSERT INTO
					system_activity
				SET
					fkaddressbookid		=	'$sessionid',
					what				=	'$what',
					activitydatetime	=	'$datetime',
					oldrecord			=	'',
					newrecord			=	''
				";
				//mysql_query($query);
				insertRecord(,$field,$value);
				$this->loginDAO->executeQuery($query);
				//------------Code of Daily log in user login start-----------*/
				return $result;
			}
			else
			{
				return $result;
			}
		}
	}// end of function loginManager
	function loginSwitch($addressbookid)
	{
		//dump($addressbookid,1);
		if($addressbookid == "")
		{
			return 2;
		}
		else
		{
			$userdata		=	$this->getRecords("system_addressbook,system_groups","*","pkgroupid = fkgroupid AND pkaddressbookid = :pkaddressbookid ", array(":pkaddressbookid"=>$addressbookid));
			//dump($userdata,1);
			$email 		= $userdata[0]['email'];
			$password 	= $userdata[0]['password'];
			$_SESSION['addressbookid']	=	$userdata[0]['pkaddressbookid'];
			$_SESSION['name']			=	$userdata[0]['firstname']." ".$userdata[0]['lastname'];
			$_SESSION['groupid']		=	$userdata[0]['fkgroupid'];
			$_SESSION['paidGroupID']	=	$userdata[0]['fkgroupid'];	
			if(!empty($userdata[0]['fksubscriptionid']))
			{
				if($userdata[0]['fkgroupid'] == 6)//Vendor
				{
					$_SESSION['paidGroupID']	=	$paidVendorGroupID;	
				}
				else if($userdata[0]['fkgroupid'] == 9)//Client
				{
					$_SESSION['paidGroupID']	=	$paidClientGroupID;	
				}		
			}
			$_SESSION['groupname']		=	$userdata[0]['groupname'];
			$_SESSION['email']			=	$userdata[0]['email'];
			$_SESSION['uid']			=	$userdata[0]['uid'];
			$_SESSION['companyName']	=	$userdata[0]['companyname'];
			$ip							=	$_SERVER['REMOTE_ADDR'];
			$logintime					=	time();
			$addressbookid				=	$_SESSION['addressbookid'];
			$pagingoptions				=	$this->getRecords("system_setting","pagingoptions,userlevelpermission");
			$_SESSION['pagingoptions']	=	$pagingoptions[0]['pagingoptions'];
			$userlevelpermission		=	$pagingoptions[0]['userlevelpermission'];
			
			
			if($userlevelpermission == 0 || $_SESSION['groupid'] == 1)//Group And if Developer
			{
				$userscreens			=	$this->getscreens($_SESSION['groupid']);//fetching user screens
				$_SESSION['screenids']	=	$userscreens;
				for($s=0;$s<sizeof($userscreens);$s++)
				{
					$userscreenpriviliges	=	$this->userRights($userscreens[$s],$_SESSION['groupid']);
					$_SESSION['screens'][$userscreens[$s]]	=	$userscreenpriviliges;
				}
			}
			else //User
			{
				$userscreens			=	$this->getAddressbookScreens($addressbookid);//fetching user screens
				$_SESSION['screenids']	=	$userscreens;
				if(!empty($userscreens))
				{
					for($s=0;$s<sizeof($userscreens);$s++)
					{
						$userscreenpriviliges	=	$this->getAddressRights($userscreens[$s],$addressbookid);
						$_SESSION['screens'][$userscreens[$s]]	=	$userscreenpriviliges;
					}
				}
			}
			//------------Code of Daily log in user login start-----------
			
			$datetime	=	date("Y-m-d H:i:s");
			$sessionid	=	$_SESSION['addressbookid'];
			$this->getAlwaysShowScreens();
			return 1;
		}
	}// end of function
	
	
	function getAlwaysShowScreens()
	{
		global $_SESSION;
		//dump($_SESSION['screenids']);
		$alwaysShowScreens	=	$this->getRecords("system_screen","*"," showscreenalways = 1 ");
		//dump($alwaysShowScreens,1);
		if(!empty($alwaysShowScreens))
		{
			$_SESSION['screenids']	=	array();
			foreach($alwaysShowScreens as $alwaysShowScreen)
			{
				$screenID						=	$alwaysShowScreen['pkscreenid'];
				//echo $screenID."<br>";continue;
				@$_SESSION['screenids'][]		=	$screenID;
				@$_SESSION['showAlwaysScreens'][]=	$screenID;
				//dump($_SESSION['screenids'],1);
				$fields	=	$this->getRecords("system_field f","*"," f.fkscreenid = :screen",array(":screen"=>$screenID),"sortorder","ASC");
				if(!empty($fields))
				{
					for($i=0;$i<sizeof($fields);$i++)
					{
						$fieldname					=	$fields[$i]['fieldname'];
						$fieldlabel					=	$fields[$i]['fieldlabel'];
						$_SESSION['screens'][$screenID]['fields'][]	=	$fieldname;
						$_SESSION['screens'][$screenID]['labels'][]	=	$fieldlabel;
					}
				}
				$actions	=	$this->getRecords("system_action a","*"," a.fkscreenid = :screen ",array(":screen"=>$screenID));
				if(!empty($actions))
				{
					for($i=0;$i<sizeof($actions);$i++)
					{
						$pkactionid	=	$actions[$i]['pkactionid'];
						$_SESSION['screens'][$screenID]['actions'][]	=	$pkactionid;
					}
				}
			}
		}
	} 
}// end of class Login
?>