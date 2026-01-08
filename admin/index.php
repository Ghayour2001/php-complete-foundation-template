<?php
ob_start();

$domain  =  "";
require_once("settings.php");
$_SESSION['includes_path']  =  $_SESSION['system_path'] . "includes/";

require_once("{$_SESSION['framework_path']}head.php");

?>
<!-- Simple splash screen-->
<!-- Header -->

<body class="vertical  light  ">
  <!-- <div id="overlay" style="display:none"><img src="" id="imageloaderid"></div> -->
  <!-- Main Wrapper -->
  <div id="wrapper" class="loading wrapper">
    <?php require_once($_SESSION['framework_path'] . "header.php");?>
    
    <?php require_once($_SESSION['framework_path'] . "leftmenu.php"); ?>

    <main role="main" class="main-content" style="padding-top: 10px;">
      <div class="loadmaincontent" id="loadmaincontent">
          <?php require_once("app/dashboard.php"); ?>
      </div>
       <div class="main-loader">
          <div class="main-inner-loader"></div>
      </div>
    </main>
    <?php

    require_once($_SESSION['framework_path'] . "footer.php");
    ob_end_flush();

    

    ?>
  <script type="text/javascript">
      $(document).ready(function()
      {
         mainLoader('hide');
         
      })

      
      mainLoader('hide');
      function selectTab(url)
      {
          mainLoader('show');
          // Add 'active' class to the parent <li> of the clicked element
        //   $('#side-menu li').removeClass('active');
        //   $(event.target).closest('li').addClass('active');

          $("#loadmaincontent").load(url,function()
          {
              mainLoader('hide');
              //initialize();
          });

      }

      function mainLoader(isShow = 'hide')
      {
          if(isShow == 'hide')
          {
              document.querySelector('.main-loader').style.display = 'none';
          }
          else if(isShow == 'show')
          {
              document.querySelector('.main-loader').style.display = 'flex';
          }
          else
          {
              document.querySelector('.main-loader').style.display = 'none';
          }
      }
</script>