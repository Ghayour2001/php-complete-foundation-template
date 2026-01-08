<?php
@session_start();
//echo "111111";

require_once($_SESSION['framework_path']."restricted.php");
$addressbookDetails = $AccessDB->getRecords('system_addressbook', '*', 'pkaddressbookid = :id', array(':id' => $_SESSION['addressbookid']));
$userImage = !empty($addressbookDetails) && !empty($addressbookDetails[0]['userimage']) ? $addressbookDetails[0]['userimage'] : 'avatar.jpg';

?>
 <nav class="topnav navbar navbar-light bg-white" >
        <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
          <i class="fe fe-menu navbar-toggler-icon"></i>
        </button>
        <form class="form-inline mr-auto searchform text-muted">
          <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted" type="search" placeholder="Type something..." aria-label="Search">
        </form>
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
              <i class="fe fe-sun fe-16"></i>
            </a>
          </li>
          <!-- <li class="nav-item">
            <a class="nav-link text-muted my-2" href="./#" data-toggle="modal" data-target=".modal-shortcut">
              <span class="fe fe-grid fe-16"></span>
            </a>
          </li> -->
          <li class="nav-item nav-notif">
            <a class="nav-link text-muted my-2" href="./#" data-toggle="modal" data-target=".modal-notif">
              <span class="fe fe-bell fe-16"></span>
              <span class="dot dot-md bg-success"></span>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <!-- <span class="avatar avatar-sm mt-2"> -->
                <!-- <img src="<?php //echo $_SESSION['upload_url']."profiles/".$userImage?>" alt="..." class="avatar-img rounded-circle"> -->
              <img 
                  src="<?php echo $_SESSION['upload_url'].'profiles/'.$userImage; ?>" 
                  alt="Profile" 
                  class="rounded-circle" 
                  width="40" 
                  height="40" 
                  style="object-fit: cover;"
                >
              <!-- </span> -->
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
              <a class="dropdown-item" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>profile.php')"><i class="fe fe-user fe-16"></i> Profile</a>
              <a class="dropdown-item" href="javascript:;" onclick="selectTab('<?php echo $_SESSION['app_url'];?>systemsettings.php')"><i class="fe fe-settings fe-16"></i> Settings</a>
              <!-- <a class="dropdown-item" href="#"><i class="fe fe-list fe-16"></i> Activities</a> -->
              <a class="dropdown-item" href="<?php echo $system_url;?>signout.php"><i class="fe fe-log-out fe-16"></i> Logout</a>
            </div>
          </li>
        </ul>
      </nav>