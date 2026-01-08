<?php
@session_start();
/* *********************************** */
/* User Security and User rights class */
/***************************************/
class userSecurity
{
	function getScreenActions($screenid,$addressbookid)
	{
		global $AccessDB;
		$actionsAllowed	=	$AccessDB->getRecords("system_addressbookaction, system_action","group_concat(pkactionid) as allowedActions","pkactionid = fkactionid AND fkscreenid = '$screenid' and fkaddressbookid = '$addressbookid'" );
		if(!empty($actionsAllowed))
		{
			//dump($actionsAllowed);
			return array_unique(explode(",",$actionsAllowed[0]['allowedActions']));
		}
		else
		{
			return array();
		}
	}
	function getRights($screen)
	{
		$fieldslabels['fields']		=	$_SESSION['screens'][$screen]['fields'];
		$fieldslabels['labels']		=	$_SESSION['screens'][$screen]['labels'];
		$fieldslabels['actions']	=	$_SESSION['screens'][$screen]['actions'];
		return $fieldslabels;
	}
	
	function checkActions($screenID,$actionID)
	{
		$screenRights	=	$this->getRights($screenID);
		//dump($screenRights);
		if(@in_array($actionID,(array)$screenRights['actions']))
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	function checkScreen($screenid,$addressbookid)
	{
		global $AccessDB;
		$actionsAllowed	=	$AccessDB->getRecords("system_addressbookscreen, system_screen","*"," 	pkscreenid =  fkscreenid AND pkscreenid = '$screenid' and fkaddressbookid = '$addressbookid'" );
		if(!empty($actionsAllowed))
		{
			return true;
		}
		else
		{
			return array();
		}
	}
}//end class