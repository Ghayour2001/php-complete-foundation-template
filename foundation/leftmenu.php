<?php
@session_start();
// $addressbookid			=	$_SESSION['addressbookid'];
$contactusdetails   = $AccessDB->getRecords("tblcontactusdetails","COUNT(pkcontactusdetailid) as notificationCount"," isseen = 0");
$notificationCount  = $contactusdetails[0]['notificationCount']; 

$systemsettings	=	$AccessDB->getRecords("system_setting","*","pksettingid=:pksettingid", array(":pksettingid"=>1));
if(!empty($systemsettings))
{
	$systemsetting    = $systemsettings[0];
	$headerlogosmall	=	$systemsetting['headerlogosmall'];
	$headerlogo	      =	$systemsetting['system_logo'];
}
?>
<style>

</style>
 <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar >
        <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
          <i class="fe fe-x"><span class="sr-only"></span></i>
        </a>
        <nav class="vertnav navbar navbar-light" >

        <div class="w-100 mb-4 d-flex">
          <a class="navbar-brand mx-auto flex-fill text-center" href="<?php echo $system_url; ?>index.php">
            <img class="navbar-brand-img brand-sm" id="logo-big" src="<?php echo $_SESSION['upload_url'] .'/settings/'.$headerlogo; ?>" onerror="this.onerror=null;this.src='<?php echo $_SESSION['upload_url']; ?>/logos/mar.png';" />
            <img class="navbar-brand-img" id="logo-small" style="display: none;width: 3rem;" src="<?php echo $_SESSION['upload_url'] .'/settings/'.$headerlogosmall; ?>" onerror="this.onerror=null;this.src='<?php echo $_SESSION['upload_url']; ?>/logos/marlogo.png';" alt="">
          </a>
        </div>
        <!-- nav bar -->
        <!-- <div class="w-100 mb-4 d-flex" id="collapsedHeader ">
          <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="<?php echo $system_url;?>index.php">
            <img id="smallHeaderLogo" class="navbar-brand-img brand-sm" src="<?php echo $_SESSION['upload_url'] .'/settings/'.$headerlogosmall; ?>" alt="">
             <svg version="1.1" id="logo" class="navbar-brand-img brand-sm" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
              <g>
                <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
              </g>
            </svg>
          </a>
        </div> -->
          <ul class="navbar-nav flex-fill w-100 mb-2">
            <li class="nav-item w-100">
              <a class="nav-link" href="<?php echo $system_url;?>index.php">
                <i class="fe fe-home fe-16"></i>
                <span class="ml-3 item-text">Dashboard</span>
              </a>
            </li>
          </ul>
         
          <p class="text-muted nav-heading mt-4 mb-1">
            <span>Apps</span>
          </p>
          <ul class="navbar-nav flex-fill w-100 mb-2">
            <!-- <li class="nav-item w-100">
              <a class="nav-link" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>websitecontent.php')">
                <i class="fe fe-calendar fe-16"></i>
                <span class="ml-3 item-text">Website</span>
              </a>
            </li> -->
            <li class="nav-item dropdown">
                <a href="#myprofile" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-user fe-16"></i>
                <span class="ml-3 item-text">My Account</span>
                </a>
              <ul class="collapse list-unstyled pl-4 w-100" id="myprofile">
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>profile.php')">
                  <i class="fe fe-user fe-16"></i>
                  <span class="ml-2">My Profile</span>
                </a>
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>systemsettings.php')">
                  <i class="fe fe-settings fe-16"></i>
                  <span class="ml-2">System Settings</span>
                </a>
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>emailsettings.php')">
                  <i class="fe fe-settings fe-16"></i>
                  <span class="ml-2">Email Settings</span>
                </a>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a href="#WebsiteContent" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-book fe-16"></i>
                <span class="ml-3 item-text">Website</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100" id="WebsiteContent">
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>websitecontent.php')">
                  <i class="fe fe-file-text fe-16"></i>
                  <span class="ml-2">Website Content</span>
                </a>
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>websitesetting.php')">
                  <i class="fe fe-settings fe-16"></i>
                  <span class="ml-2">Website Settings</span>
                </a>
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>contactsusdetails.php'); updateNotificationStatus()">
                  <i class="fe fe-mail fe-16"></i>
                  <span class="ml-2 position-relative d-inline-block">
                  Contact Us Details
                  <?php if ($notificationCount > 0): ?>
                    <span id="contactUsNotificationBadge" class="badge badge-danger position-absolute top-0 start-0 translate-middle-y" style="font-size: 0.6rem; padding: 4px 6px; border-radius: 50%;top: -7px">
                    <?php echo $notificationCount; ?>
                    </span>
                  <?php endif; ?>
                  </span>
                </a>
                <!-- <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php //echo $_SESSION['app_url'];?>contactsusdetails.php')">
                  <i class="fe fe-settings fe-16"></i>
                  <span class="ml-2">Contact Us Details</span>
                </a> -->
                <a class="nav-link pl-3" href="<?php echo $frontWebsiteURL; ?>" target="_blank">
                  <i class="fe fe-external-link fe-16"></i>
                  <span class="ml-2">Website Link</span>
                </a>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a href="#productsettings" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-book fe-16"></i>
                <span class="ml-3 item-text">Product Setting</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100" id="productsettings">
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>productcategories.php')">
                  <i class="fe fe-list fe-16"></i>
                  <span class="ml-2">Product Category</span>
                </a>
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>product.php')">
                  <i class="fe fe-list fe-16"></i>
                  <span class="ml-2">Manage Products</span>
                </a>
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>customerquote.php')">
                  <i class="fe fe-list fe-16"></i>
                  <span class="ml-2">Customer Quote</span>
                </a>
              </ul>
            </li>
            <!-- <li class="nav-item dropdown">
              <a href="#customersOrders" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-book fe-16"></i>
                <span class="ml-3 item-text">Customers & Orders</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100" id="customersOrders">
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>customerslist.php')">
                  <i class="fe fe-list fe-16"></i>
                  <span class="ml-2">Customers</span>
                </a>
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>orderslist.php')">
                  <i class="fe fe-list fe-16"></i>
                  <span class="ml-2">Orders</span>
                </a>
              </ul>
            </li> -->
            <li class="nav-item dropdown">
              <a href="#customersOrders" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-book fe-16"></i>
                <span class="ml-3 item-text">Customers</span>
              </a>
              <ul class="collapse list-unstyled pl-4 w-100" id="customersOrders">
                <a class="nav-link pl-3" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>client.php')">
                  <i class="fe fe-list fe-16"></i>
                  <span class="ml-2">Customers</span>
                </a>
              </ul>
            </li>
          </ul>
        </nav>
      </aside>
      <script>
        function updateNotificationStatus()
        {
          var csrfToken = $('meta[name="csrf-token"]').attr('content');
          $.post('<?php echo $_SESSION['app_url']; ?>updatenotificationstatus.php', { isseen: 1,csrf_token:csrfToken,fromPage:'leftmenu'})
          .done(function(response) 
          {
            if (response.trim() === "success") 
            {
              $('#contactUsNotificationBadge').hide();
            } 
          });
        }
        // setInterval(function () 
        // {
        //   updateNotificationStatus();
        // }, 2000);
      </script>