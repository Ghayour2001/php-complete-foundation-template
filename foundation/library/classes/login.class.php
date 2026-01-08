<?php
@session_start();

class Login extends AccessDB
{
    private $loginDAO;

    public function __construct($dao)
    {
        $this->loginDAO = $dao;
    }

    public function userLogin($email, $password, $type = '', $fkGroupId = '', $companyName = '')
    {
        $groupWhere = '';
        if (!empty($fkGroupId)) 
		{
            $groupWhere = " AND fkgroupid = :fkgroupid";
        }
        if (!empty($companyName))
		{
            $groupWhere .= " AND companyname = :companyname";
        }

        $params = [":email" => $email];
        if (!empty($fkGroupId)) 
		{
            $params[":fkgroupid"] = $fkGroupId;
        }
        if (!empty($companyName)) 
		{
            $params[":companyname"] = $companyName;
        }

        $userData = $this->getRecords(
            "system_addressbook,system_groups",
            "*",
            "pkgroupid = fkgroupid AND email = :email $groupWhere",
            $params
        );

        //dump($userData);
        if (empty($userData)) 
		{
			return ["msgtype" => 4, "messagetext" => "Invalid username or password"];
        }

        if ($password !== $userData[0]['password'])
		{
          return ["msgtype" => 4, "messagetext" => "Invalid username or password"];
        }

        if ($userData[0]['emailverified'] == 0) 
		{
			return ["msgtype" => 4, "messagetext" => "Email not verified"];
        }

        if ($userData[0]['isblocked'] == 0 || $userData[0]['isblocked'] == 2 || $type == 'loginanotheraccount') 
		{
            $subUserOwnerID = $userData[0]['fkaddressbookid'];
            $subUserOwnerData = $this->getRecords("system_addressbook", "isblocked", "pkaddressbookid = :ownerid", [":ownerid" => $subUserOwnerID]);

            if (!empty($subUserOwnerData) && $subUserOwnerData[0]['isblocked'] == 2 && $_SESSION['loginBy'] != "admin") 
			{
               return ["msgtype" => 4, "messagetext" => "Account cancelled"];
            }

            $_SESSION['addressbookid'] = $userData[0]['pkaddressbookid'];
            $_SESSION['name'] = $userData[0]['firstname'] . " " . $userData[0]['lastname'];
            $_SESSION['groupid'] = $userData[0]['fkgroupid'];
            $_SESSION['paidGroupID'] = $userData[0]['fkgroupid'];
            $_SESSION['groupname'] = $userData[0]['groupname'];
            $_SESSION['email'] = $userData[0]['email'];
            $_SESSION['isBlockedCompany'] = $userData[0]['isblocked'];
            $_SESSION['uid'] = $userData[0]['uid'];
            $_SESSION['companyName'] = $userData[0]['companyname'];

			 return ["msgtype" => 1, "messagetext" => "Login successful"];
            //return 1; // Successful login
        }

        if ($userData[0]['isblocked'] == 2) 
		{
          return ["msgtype" => 4, "messagetext" => "Account cancelled"];
        }

        //return 4; // Account blocked or other issue
		return ["msgtype" => 4, "messagetext" => "Account blocked or other issue"];
    }

    public function history($ip, $loginTime, $addressBookId)
    {
        $fields = ['fkaddressbookid', 'logintime', 'ipaddress'];
        $data = [$addressBookId, $loginTime, $ip];
        return $this->insertRecord("loginhistory", $fields, $data);
    }

    public function lastLogin($addressBookId)
    {
        $historyLogs = $this->getRecords("loginhistory",
            "FROM_UNIXTIME(logintime) as logintime",
            "fkaddressbookid = :addressbookid",
            [":addressbookid" => $addressBookId],
            "logintime",
            "DESC"
        );

        if (!empty($historyLogs) && isset($historyLogs[1])) 
		{
            return $historyLogs[1]['logintime'];
        }

        return 0;
    }

    public function loginProcess($email, $password, $userType = '', $fkGroupId = '', $companyName = '')
    {
        if (empty($email) || empty($password)) 
		{
            return ["msgtype" => 4, "messagetext" => "Missing email or password"];
            //return 2; // Missing email or password
        }

        $result = $this->userLogin($email, $password, $userType, $fkGroupId, $companyName);

        if ($result == 1) 
		{
            $ip = $_SERVER['REMOTE_ADDR'];
            $loginTime = time();
            $addressBookId = $_SESSION['addressbookid'];

            return $result;
        }

        return $result;
    }
}
?>