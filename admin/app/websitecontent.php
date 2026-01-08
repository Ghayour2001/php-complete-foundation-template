<?php
session_start();
include_once("restricted.php");

$url        =   '';
$btnText    =   'Save';
$btnClass   =   'btn-primary btn-sm';

?>

<style>
.mar-table th
{
    width:auto;

    font-size:14px;

    white-space: nowrap; 

    overflow: hidden;

}</style>
<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="row align-items-center mb-2">
        <div class="col">
          <h2 class="h3 mb-0 page-title">Website Content</h2>
        </div>
        <div class="col-auto">
          <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>websitecontent.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
        </div>
      </div>
      <!-- table -->
      <div class="card shadow">
        <div class="card-body">
          <div id="accordion">

            <!-- Accordion - Carousel Section -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingCarousel">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                          data-toggle="collapse" data-target="#collapseCarousel"
                          aria-expanded="true" aria-controls="collapseCarousel">
                    <strong>Home Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseCarousel" class="collapse" aria-labelledby="headingCarousel" data-parent="#accordion">
                <div class="card-body">
                  
                  <?php
                    $slides = $AccessDB->getRecords('tblcarousel', "*", "1 ORDER BY ordering ASC");
                  ?>

                  <form method="post" id="CarouselForm" class="CarouselForm" enctype="multipart/form-data">
                    <div id="carouselRepeater">
                      <?php 
                      if (!empty($slides)) 
                        {
                          foreach ($slides as $index => $slide) 
                          { ?>
                            <div class="carousel-item-form border rounded p-3 mb-3">
                              <input type="hidden" name="id[]" value="<?= $slide['pkcarouselid'] ?>">

                              <div class="form-row">
                                <div class="form-group col-md-6">
                                  <label>Title</label>
                                  <input type="text" name="title[]" class="form-control" value="<?= $slide['title'] ?>" required>
                                </div>
                                <div class="form-group col-md-6">
                                  <label>Order</label>
                                  <input type="number" name="ordering[]" class="form-control" value="<?= $slide['ordering'] ?>">
                                </div>
                                <div class="form-group col-md-6">
                                  <label>Button Text</label>
                                  <input type="text" name="button_text[]" class="form-control" value="<?= $slide['button_text'] ?>">
                                </div>

                                <!-- File Upload -->
                                <div class="form-group col-md-6">
                                  <label for="carouselimage<?= $index ?>">Upload Image <span class="redstar text-danger">*</span></label>
                                  <div class="custom-file">
                                    <input 
                                      type="file" 
                                      class="custom-file-input carouselimage" 
                                      id="carouselimage<?= $index ?>" 
                                      name="carouselimage[]" 
                                      accept="image/*"
                                      data-preview="previewImg<?= $index ?>" 
                                      data-label="labelCarousel<?= $index ?>"
                                    >
                                    <label class="custom-file-label" for="carouselimage<?= $index ?>" id="labelCarousel<?= $index ?>">Choose file</label>
                                  </div>
                                </div>

                                <!-- Preview -->
                                <div class="form-group col-md-6">
                                  <label for="imagePreview<?= $index ?>">Preview</label>
                                  <div id="imagePreview<?= $index ?>" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    <img 
                                      id="previewImg<?= $index ?>"
                                      src="<?= !empty($slide['carouselimage']) ? $_SESSION['websiteupload_url'].'/carousels/'.$slide['carouselimage'] : $_SESSION['websiteupload_url'].'noimage.png'; ?>"
                                      alt="Preview"
                                      style="width:100%; height:100%; object-fit:contain; display:block;"
                                    >
                                    <input 
                                      type="hidden" 
                                      name="old_image[]" 
                                      value="<?= $slide['carouselimage'] ?? ''; ?>"
                                    >
                                  </div>
                                  <small class="d-block text-muted">Image dimension: 1920 x 1080</small>
                                </div>

                              </div>
                              <button type="button" class="btn btn-danger btn-sm removeCarouselSlide">Remove</button>
                            </div>
                      <?php } 
                      } else { ?>
                          <!-- Default empty slide -->
                          <div class="carousel-item-form border rounded p-3 mb-3">
                            <input type="hidden" name="id[]" value="">
                            <div class="form-row">
                              <div class="form-group col-md-6">
                                <label>Title</label>
                                <input type="text" name="title[]" class="form-control" required>
                              </div>
                              <div class="form-group col-md-6">
                                <label>Order</label>
                                <input type="number" name="ordering[]" class="form-control">
                              </div>
                              <div class="form-group col-md-6">
                                <label>Button Text</label>
                                <input type="text" name="button_text[]" class="form-control" value="Explore More">
                              </div>

                              <!-- File Upload -->
                              <div class="form-group col-md-6">
                                <label for="carouselimage0">Upload Image <span class="redstar text-danger">*</span></label>
                                <div class="custom-file">
                                  <input 
                                    type="file" 
                                    class="custom-file-input carouselimage" 
                                    id="carouselimage0" 
                                    name="carouselimage[]" 
                                    accept="image/*"
                                    data-preview="previewImg0" 
                                    data-label="labelCarousel0"
                                  >
                                  <label class="custom-file-label" for="carouselimage0" id="labelCarousel0">Choose file</label>
                                </div>
                              </div>

                              <!-- Preview -->
                              <div class="form-group col-md-6">
                                <label for="imagePreview0">Preview</label>
                                <div id="imagePreview0" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                  <img 
                                    id="previewImg0"
                                    src="<?= $_SESSION['websiteupload_url'].'noimage.png'; ?>"
                                    alt="Preview"
                                    style="width:100%; height:100%; object-fit:contain; display:block;"
                                  >
                                  <input type="hidden" name="old_image[]" value="">
                                </div>
                                <small>Image dimension 1920 x 1080</small>
                              </div>

                            </div>
                            <button type="button" class="btn btn-danger btn-sm removeCarouselSlide">Remove</button>
                          </div>
                      <?php } ?>
                    </div>

                    <span style="display: flex; align-items:center; gap: 10px;">
                      <button type="button" class="btn btn-success btn-sm" id="addCarouselSlide">Add Slide</button>
                      <span>
                        <?php 
                          echo saveBtn(
                            $btnClass, 
                            $btnText, 
                            "saveRecord('{$_SESSION['app_url']}websitecarouselaction.php','CarouselForm')"
                          ); 
                        ?>   
                      </span>
                    </span>
                  </form>

                </div>
              </div>
            </div>

          <!-- Accordion - Top Feature Section -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingTopFeature">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                          data-toggle="collapse" data-target="#collapseTopFeature"
                          aria-expanded="true" aria-controls="collapseTopFeature">
                    <strong>Top Feature Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseTopFeature" class="collapse" aria-labelledby="headingTopFeature" data-parent="#accordion">
                <div class="card-body">
                     <div class="d-flex justify-content-end mb-2">
                        <small>
                            For the icon, 
                            <a href="https://fontawesome.com/v5/search?ic=free&o=r" target="_blank" rel="noopener">click here</a>. 
                            Example: <code>fa fa-users</code>
                        </small>
                    </div>
                  
                  <?php
                    $features = $AccessDB->getRecords('tbltopfeature', "*", "1 ORDER BY ordering ASC");
                  ?>

                  <form method="post" id="TopFeatureForm" class="TopFeatureForm">
                    <div id="featureRepeater">
                      <?php 
                      if (!empty($features)) 
                      {
                        foreach ($features as $feature) 
                        { 
                        ?>
                          <div class="feature-item border rounded p-3 mb-3">
                            <input type="hidden" name="id[]" value="<?= $feature['pktopfeatureid'] ?>">

                            <div class="form-row">
                              <div class="form-group col-md-5">
                                <label>Icon</label>
                                <input type="text" name="icon[]" class="form-control" value="<?= $feature['icon'] ?>" required>
                              </div>
                              <div class="form-group col-md-5">
                                <label>Title</label>
                                <input type="text" name="title[]" class="form-control" value="<?= $feature['title'] ?>" required>
                              </div>
                              <div class="form-group col-md-2">
                                <label>Order</label>
                                <input type="number" name="ordering[]" class="form-control" value="<?= $feature['ordering'] ?>">
                              </div>
                              <div class="form-group col-md-12">
                                <label>Description</label>
                                <textarea name="description[]" class="form-control" rows="2"><?= $feature['description'] ?></textarea>
                              </div>
                              
                            </div>

                            <button type="button" class="btn btn-danger btn-sm removeTopFeature">Remove</button>
                          </div>
                        <?php }
                      } else 
                      { ?>
                        <!-- Default empty row if no features exist -->
                        <div class="feature-item border rounded p-3 mb-3">
                          <input type="hidden" name="id[]" value="">

                          <div class="form-row">
                            <div class="form-group col-md-5">
                              <label>Icon</label>
                              <input type="text" name="icon[]" class="form-control" value="" required>
                            </div>
                            <div class="form-group col-md-5">
                              <label>Title</label>
                              <input type="text" name="title[]" class="form-control" value="" required>
                            </div>
                            <div class="form-group col-md-2">
                              <label>Order</label>
                              <input type="number" name="ordering[]" class="form-control" value="">
                            </div>

                            <div class="form-group col-md-12">
                              <label>Description</label>
                              <textarea name="description[]" class="form-control" rows="2"></textarea>
                            </div>
                          </div>

                          <button type="button" class="btn btn-danger btn-sm removeTopFeature">Remove</button>
                        </div>
                      <?php } ?>
                    </div>

                    <span style="display: flex; align-items:center; gap: 10px;">
                      <button type="button" class="btn btn-success btn-sm" id="addTopFeature">Add Feature</button>
                      <span>
                        <?php 
                          echo saveBtn(
                            $btnClass, 
                            $btnText, 
                            "saveRecord('{$_SESSION['app_url']}websitetopfeaturesaction.php','TopFeatureForm')"
                          ); 
                        ?>   
                      </span>
                    </span>
                  </form>
                </div>
              </div>
            </div>

           <?php
              $aboutusData = $AccessDB->getRecords('tblaboutus', "*", "1 LIMIT 1");
              $aboutus = !empty($aboutusData) ? $aboutusData[0] : [];
            ?>
            <!-- Accordion 1 -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingAboutUs">
                <h5 class="mb-0">
                 <button class="btn  d-flex justify-content-between align-items-center w-100" 
                      data-toggle="collapse" data-target="#collapseAboutUs" 
                      aria-expanded="true" aria-controls="collapseAboutUs">
                    <strong>About Us</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                  </h5>
              </div>

              <div id="collapseAboutUs" class="collapse " aria-labelledby="headingAboutUs" data-parent="#accordion">
                <div class="card-body">
                    <form method="post" id="AboutUsForm" class="AboutUsForm" enctype="multipart/form-data">
                      <input type="hidden" name="id" value ="<?php echo $aboutus['pkaboutusid'] ?? ''; ?>" />

                      <div class="form-row">
                        <div class="form-group col-md-3">
                          <label for="experienceYears">Years of Experience<span class="redstar text-danger">*</span></label>
                          <input type="number" class="form-control" id="experienceYears"
                                name="experienceyears"
                                placeholder="25"
                                value="<?php echo $aboutus['experienceyears'] ?? ''; ?>">
                        </div>

                        <div class="form-group col-md-9">
                          <label for="aboutTitle">Main Title<span class="redstar text-danger">*</span></label>
                          <input type="text" class="form-control" id="aboutTitle"
                                name="abouttitle"
                                placeholder="Enter Main Title"
                                value="<?php echo $aboutus['abouttitle'] ?? ''; ?>">
                        </div>
                      </div>

                      <div class="form-group">
                        <label for="aboutDescription">Description<span class="redstar text-danger">*</span></label>
                        <textarea class="form-control" id="aboutDescription" name="aboutdescription" rows="3"
                                  placeholder="Enter about us description..."><?php echo $aboutus['aboutdescription'] ?? ''; ?></textarea>
                      </div>

                      <div class="form-row">
                        <!-- Button Text -->
                        <div class="form-group col-md-4">
                          <label for="buttonText">Button Text<span class="redstar text-danger">*</span></label>
                          <input type="text" class="form-control" id="buttonText"
                                name="buttontext"
                                placeholder="Explore More"
                                value="<?php echo $aboutus['buttontext'] ?? ''; ?>">
                        </div>

                        <!-- File Upload -->
                        <div class="form-group col-md-4">
                          <label for="aboutusimage">Upload Image <span class="redstar text-danger">*</span></label>
                          <div class="custom-file">
                            <input 
                              type="file" 
                              class="custom-file-input image-input" 
                              id="aboutusimage" 
                              name="aboutusimage" 
                              accept="image/*"
                              data-preview="previewImg" 
                              data-label="labelAboutUs"
                            >
                            <label class="custom-file-label" for="aboutusimage" id="labelAboutUs">Choose file</label>
                          </div>
                        </div>

                        <!-- Preview -->
                        <div class="form-group col-md-4">
                          <label for="imagePreview">Preview <span class="redstar text-danger">*</span></label>
                          <div id="imagePreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                            <img 
                              id="previewImg"
                              src="<?php echo !empty($aboutus['imagepath']) ? $_SESSION['websiteupload_url'].'/aboutus/'.$aboutus['imagepath'] : $_SESSION['websiteupload_url'].'noimage.png'; ?>"
                              alt="Preview"
                              style="width:100%; height:100%; object-fit:contain; display:block;"
                            >
                            <input 
                              type="hidden" 
                              id="oldaboutusimage" 
                              name="oldaboutusimage" 
                              value="<?php echo $aboutus['imagepath']; ?>"
                            >
                          </div>
                          <small class="d-block text-muted">Image dimension: 550 x 550</small>
                        </div>

                      </div>

                      <hr>
                      <h5>Highlights</h5>

                      <div class="form-row">
                        <div class="form-group col-md-6">
                          <label for="highlight1Title">Highlight 1 Title<span class="redstar text-danger">*</span></label>
                          <input type="text" class="form-control" id="highlight1Title"
                                name="highlight1title"
                                value="<?php echo $aboutus['highlight1title'] ?? ''; ?>"
                                placeholder="Award Winning">
                        </div>
                        <div class="form-group col-md-6">
                          <label for="highlight1Icon">Highlight 1 Icon<span class="redstar text-danger">*</span></label>
                          <input type="text" class="form-control" id="highlight1Icon"
                                name="highlight1icon"
                                value="<?php echo $aboutus['highlight1icon'] ?? ''; ?>"
                                placeholder="e.g. fe-award">
                        </div>
                      </div>

                      <div class="form-group">
                        <label for="highlight1Desc">Highlight 1 Description<span class="redstar text-danger">*</span></label>
                        <textarea class="form-control" id="highlight1Desc" name="highlight1desc" rows="2"
                                  placeholder="Enter highlight 1 description..."><?php echo $aboutus['highlight1desc'] ?? ''; ?></textarea>
                      </div>

                      <div class="form-row">
                        <div class="form-group col-md-6">
                          <label for="highlight2Title">Highlight 2 Title<span class="redstar text-danger">*</span></label>
                          <input type="text" class="form-control" id="highlight2Title"
                                name="highlight2title"
                                value="<?php echo $aboutus['highlight2title'] ?? ''; ?>"
                                placeholder="Dedicated Team">
                        </div>
                        <div class="form-group col-md-6">
                          <label for="highlight2Icon">Highlight 2 Icon<span class="redstar text-danger">*</span></label>
                          <input type="text" class="form-control" id="highlight2Icon"
                                name="highlight2icon"
                                value="<?php echo $aboutus['highlight2icon'] ?? ''; ?>"
                                placeholder="e.g. fe-users">
                        </div>
                      </div>

                      <div class="form-group">
                        <label for="highlight2Desc">Highlight 2 Description<span class="redstar text-danger">*</span></label>
                        <textarea class="form-control" id="highlight2Desc" name="highlight2desc" rows="2"
                                  placeholder="Enter highlight 2 description..."><?php echo $aboutus['highlight2desc'] ?? ''; ?></textarea>
                      </div>

                      <?php 
                          echo saveBtn(
                                        $btnClass, 
                                        $btnText, 
                                        "saveRecord('{$_SESSION['app_url']}websiteaboutusaction.php','AboutUsForm')"
                                      ); 
                      ?>
                    </form>

                </div>
              </div>
            </div>

            <!-- Accordion 2 -->
            <?php
              $factsData = $AccessDB->getRecords('tblfacts', "*", "1 LIMIT 1");
              $facts = !empty($factsData) ? $factsData[0] : [];
            ?>
            <!-- Accordion 2 - Facts Section -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingFacts">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                      data-toggle="collapse" data-target="#collapseFacts"
                      aria-expanded="true" aria-controls="collapseFacts">
                    <strong>Facts Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseFacts" class="collapse" aria-labelledby="headingFacts" data-parent="#accordion">
                <div class="card-body">
                  <form method="post" id="FactsForm"  enctype="multipart/form-data"  class="FactsForm">

                    <input type="hidden" name="id" value ="<?php echo $facts['pkfactsid'] ?? ''; ?>" />

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="happyclients">Happy Clients Number</label>
                        <input type="number" class="form-control" id="happyclients" name="happyclients"
                          placeholder="1234" value="<?php echo $facts['happyclients'] ?? ''; ?>">
                      </div>

                      <div class="form-group col-md-6">
                        <label for="happyclientslabel">Happy Clients Label</label>
                        <input type="text" class="form-control" id="happyclientslabel" name="happyclientslabel"
                          placeholder="Happy Clients" value="<?php echo $facts['happyclientslabel'] ?? 'Happy Clients'; ?>">
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="gardenscompleted">Gardens Completed Number</label>
                        <input type="number" class="form-control" id="gardenscompleted" name="gardenscompleted"
                          placeholder="1234" value="<?php echo $facts['gardenscompleted'] ?? ''; ?>">
                      </div>

                      <div class="form-group col-md-6">
                        <label for="gardenscompletedlabel">Gardens Completed Label</label>
                        <input type="text" class="form-control" id="gardenscompletedlabel" name="gardenscompletedlabel"
                          placeholder="Gardens Completed" value="<?php echo $facts['gardenscompletedlabel'] ?? 'Gardens Completed'; ?>">
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="dedicatedstaff">Dedicated Staff Number</label>
                        <input type="number" class="form-control" id="dedicatedstaff" name="dedicatedstaff"
                          placeholder="1234" value="<?php echo $facts['dedicatedstaff'] ?? ''; ?>">
                      </div>

                      <div class="form-group col-md-6">
                        <label for="dedicatedstafflabel">Dedicated Staff Label</label>
                        <input type="text" class="form-control" id="dedicatedstafflabel" name="dedicatedstafflabel"
                          placeholder="Dedicated Staff" value="<?php echo $facts['dedicatedstafflabel'] ?? 'Dedicated Staff'; ?>">
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="awardsachieved">Awards Achieved Number</label>
                        <input type="number" class="form-control" id="awardsachieved" name="awardsachieved"
                          placeholder="1234" value="<?php echo $facts['awardsachieved'] ?? ''; ?>">
                      </div>

                      <div class="form-group col-md-6">
                        <label for="awardsachievedlabel">Awards Achieved Label</label>
                        <input type="text" class="form-control" id="awardsachievedlabel" name="awardsachievedlabel"
                          placeholder="Awards Achieved" value="<?php echo $facts['awardsachievedlabel'] ?? 'Awards Achieved'; ?>">
                      </div>
                    </div>

                    <div class="form-row">
                      <!-- File Upload -->
                      <div class="form-group col-md-6">
                        <label for="factsbackgroundimage">Upload Image <span class="redstar text-danger">*</span></label>
                        <div class="custom-file">
                          <input 
                            type="file" 
                            class="custom-file-input image-input" 
                            id="factsbackgroundimage" 
                            name="factsbackgroundimage" 
                            accept="image/*"
                            data-preview="factsImg"
                            data-label="labelFacts"
                          >
                          <label class="custom-file-label" for="factsbackgroundimage" id="labelFacts">Choose file</label>
                        </div>
                      </div>

                      <!-- Preview -->
                      <div class="form-group col-md-6">
                        <label for="imagePreview">Preview <span class="redstar text-danger">*</span></label>
                        <div id="imagePreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                          <img 
                            id="factsImg"
                            src="<?php echo !empty($facts['factsbackgroundimage']) ? $_SESSION['websiteupload_url'].'/facts/'.$facts['factsbackgroundimage'] : $_SESSION['websiteupload_url'].'noimage.png'; ?>"
                            alt="Preview"
                            style="width:100%; height:100%; object-fit:contain; display:block;"
                          >
                          <!-- Hidden input (optional) -->
                          
                          <input 
                            type="hidden" 
                            id="oldfactsbackgroundimage" 
                            name="oldfactsbackgroundimage" 
                            value="<?php echo isset($facts['factsbackgroundimage']) ? $facts['factsbackgroundimage'] : ''; ?>"
                          >
                         
                        </div>
                        <small class="d-block text-muted">Image dimension: 1920 x 1080</small>
                      </div>
                    </div>

                      <?php 
                          echo saveBtn(
                                        $btnClass, 
                                        $btnText, 
                                        "saveRecord('{$_SESSION['app_url']}websitefactsaction.php','FactsForm')"
                                      ); 
                      ?>            
                  </form>
                </div>
              </div>
            </div>

            <?php
              $featuresData = $AccessDB->getRecords('tblfeatures', "*", "1 LIMIT 1");
              $features = !empty($featuresData) ? $featuresData[0] : [];
            ?>
            <!-- Accordion 3 - Features Section -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingFeatures">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                      data-toggle="collapse" data-target="#collapseFeatures"
                      aria-expanded="false" aria-controls="collapseFeatures">
                    <strong>Features Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseFeatures" class="collapse" aria-labelledby="headingFeatures" data-parent="#accordion">
                <div class="card-body">
                  <div class="d-flex justify-content-end mb-2">
                        <small>
                            For the icon, 
                            <a href="https://fontawesome.com/v5/search?ic=free&o=r" target="_blank" rel="noopener">click here</a>. 
                            Example: <code>fa fa-users</code>
                        </small>
                    </div>
                  <form method="post" id="FeaturesForm" enctype="multipart/form-data" class="FeaturesForm">
                    <input type="hidden" name="id" value="<?php echo $features['pkfeaturesid'] ?? ''; ?>" />

                    <!-- Subtitle & Title -->
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="subtitle">Subtitle</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle" placeholder="Why Choosing Us!" 
                          value="<?php echo $features['subtitle'] ?? ''; ?>">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="title">Main Title</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Few Reasons Why People Choosing Us!" 
                          value="<?php echo $features['title'] ?? ''; ?>">
                      </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                      <label for="description">Description</label>
                      <textarea class="form-control" id="description" name="description" rows="3"><?php echo $features['description'] ?? ''; ?></textarea>
                    </div>

                    <!-- Button Text & Link -->
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="button_text">Button Text</label>
                        <input type="text" class="form-control" id="button_text" name="button_text" placeholder="Explore More"
                          value="<?php echo $features['button_text'] ?? ''; ?>">
                      </div>
                      <!-- <div class="form-group col-md-6">
                        <label for="button_link">Button Link</label>
                        <input type="url" class="form-control" id="button_link" name="button_link" placeholder="https://example.com"
                          value="<?php //echo $features['button_link'] ?? ''; ?>">
                      </div> -->
                    </div>

                    <!-- Dynamic Feature Boxes -->
                    <hr>
                    <h5>Feature Boxes</h5>
                    <div id="featureBoxes">
                      <?php 
                      $featureBoxes = isset($features['features_data']) ? json_decode($features['features_data'], true) : [];
                      if (!empty($featureBoxes)):
                        foreach ($featureBoxes as $index => $box): ?>
                          <div class="form-row mb-3 feature-box">
                            <div class="form-group col-md-5">
                              <label>Icon</label>
                              <input type="text" class="form-control" name="feature_icon[]" value="<?php echo $box['icon']; ?>" placeholder="fa fa-check">
                            </div>
                            <div class="form-group col-md-5">
                              <label>Title</label>
                              <input type="text" class="form-control" name="feature_title[]" value="<?php echo $box['title']; ?>" placeholder="Feature Title">
                            </div>
                            <div class="form-group col-md-2 d-flex align-items-end">
                              <button type="button" class="btn btn-danger remove-feature w-100">Remove</button>
                            </div>
                          </div>
                        <?php endforeach;
                      endif; ?>
                    </div>

                    <button type="button" class="btn btn-secondary btn-sm" onclick="addFeatureBox()">+ Add Feature</button>
                    
                    <?php 
                          echo saveBtn(
                                        $btnClass, 
                                        $btnText, 
                                        "saveRecord('{$_SESSION['app_url']}websitefeaturesaction.php','FeaturesForm')"
                                      ); 
                      ?>  
                  </form>
                </div>
              </div>
            </div>
               <!-- Accordion 3 - services Section -->

            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingServices">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                      data-toggle="collapse" data-target="#collapseServices"
                      aria-expanded="true" aria-controls="collapseServices">
                    <strong>Services Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseServices" class="collapse" aria-labelledby="headingServices" data-parent="#accordion">
                <div class="card-body">

                <div class="servicesformDiv">
                    <?php  require_once("servicesformload.php"); ?>
                </div>

                  <!-- 🔻 New accordion inside existing card-body -->
                   <?php
                    $servicesData = $AccessDB->getRecords('tblservices', "*"); // Get first 6 services
                  ?>
                  <div class="accordion mt-4" id="accordionServiceList">
                    <div class="card">
                      <div class="card-header bg-light" id="headingServiceList">
                        <h5 class="mb-0">
                          <button class="btn d-flex justify-content-between align-items-center w-100"
                                  data-toggle="collapse" data-target="#collapseServiceList"
                                  aria-expanded="true" aria-controls="collapseServiceList">
                            <strong>All Services (Preview)</strong>
                            <i class="fe fe-chevron-down fe-16"></i>
                          </button>
                        </h5>
                      </div>

                      <div id="collapseServiceList" class="collapse show" aria-labelledby="headingServiceList" data-parent="#accordionServiceList">
                        <div class="card-body">
                          <?php if (!empty($servicesData)): ?>
                            <div class="table-responsive">
                              <table class="table table-bordered table-hover mar-table">
                                <thead class="thead-light">
                                  <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Icon</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($servicesData as $index => $service): ?>
                                    <tr>
                                      <td><?php echo $index + 1; ?></td>
                                      <td><?php echo htmlspecialchars($service['title']); ?></td>
                                      <td style="max-width: 200px;"> <div style="width: 100%; max-height: 150px; overflow:auto; text-align:center;"><?php echo htmlspecialchars($service['description']); ?></div></td>
                                      <td>
                                        <?php if (!empty($service['icon'])): ?>
                                          <img src="<?php echo $_SESSION['websiteupload_url'].'/icon/'.$service['icon']; ?>" width="60">
                                        <?php else: ?>
                                          <span class="text-muted">No icon</span>
                                        <?php endif; ?>
                                      </td>
                                      <td>
                                        <?php if (!empty($service['serviceimage'])): ?>
                                          <img src="<?php echo $_SESSION['websiteupload_url'].'/services/'.$service['serviceimage']; ?>" width="60">
                                        <?php else: ?>
                                          <span class="text-muted">No Image</span>
                                        <?php endif; ?>
                                      </td>
                                        <td class="text-center">
                                          <a href="javascript:void(0)" onclick="editService('<?php echo $service['pkserviceid']; ?>')" class="btn btn-sm btn-outline-primary">
                                              <i class="fe fe-edit"></i>
                                          </a>
                                          <a href="javascript:void(0)" onclick="deleteService(<?php echo $service['pkserviceid']; ?>)" class="btn btn-sm btn-outline-danger">
                                              <i class="fe fe-trash"></i>
                                          </a>
                                      </td>

                                    </tr>
                                  <?php endforeach; ?>
                                </tbody>
                              </table>
                            </div>
                          <?php else: ?>
                            <p class="text-muted">No services found.</p>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <!-- Accordion - Contact Us Section -->
            <?php
              // Fetch contact us data (single record)
              $contactData = $AccessDB->getRecords('tblcontactus', "*", "1 LIMIT 1");
              $contact = !empty($contactData) ? $contactData[0] : [];
            ?>
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingContact">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                      data-toggle="collapse" data-target="#collapseContact"
                      aria-expanded="true" aria-controls="collapseContact">
                    <strong>Contact Us Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseContact" class="collapse" aria-labelledby="headingContact" data-parent="#accordion">
                <div class="card-body">
                  <form method="post" id="ContactForm" enctype="multipart/form-data" class="ContactForm">

                    <input type="hidden" name="id" value ="<?php echo $contact['pkcontactid'] ?? ''; ?>" />

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="contactheading">Heading<span class="redstar text-danger">*</span></label>
                        <input type="text" class="form-control" id="contactheading" name="contactheading"
                          placeholder="Enter Heading"
                          value="<?php echo $contact['contactheading'] ?? ''; ?>">
                      </div>

                      <div class="form-group col-md-6">
                        <label for="contactsubheading">Sub Heading<span class="redstar text-danger">*</span></label>
                        <input type="text" class="form-control" id="contactsubheading" name="contactsubheading"
                          placeholder="Enter Sub Heading"
                          value="<?php echo $contact['contactsubheading'] ?? ''; ?>">
                      </div>
                    </div>

                    <div class="form-row">
                      <!-- File Upload -->
                      <div class="form-group col-md-6">
                        <label for="contactbackgroundimg">Upload Background Image</label>
                        <div class="custom-file">
                          <input 
                            type="file" 
                            class="custom-file-input image-input" 
                            id="contactbackgroundimg" 
                            name="contactbackgroundimg" 
                            accept="image/*"
                            data-preview="contactImg"
                            data-label="labelContact"
                          >
                          <label class="custom-file-label" for="contactbackgroundimg" id="labelContact">Choose file</label>
                        </div>
                      </div>

                      <!-- Preview -->
                      <div class="form-group col-md-6">
                        <label for="imagePreview">Preview</label>
                        <div id="imagePreview" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                          <img 
                            id="contactImg"
                            src="<?php echo !empty($contact['contactbackgroundimg']) ? $_SESSION['websiteupload_url'].'/contact/'.$contact['contactbackgroundimg'] : $_SESSION['websiteupload_url'].'noimage.png'; ?>"
                            alt="Preview"
                            style="width:100%; height:100%; object-fit:contain; display:block;"
                          >
                          <input 
                            type="hidden" 
                            id="oldcontactbackgroundimg" 
                            name="oldcontactbackgroundimg" 
                            value="<?php echo isset($contact['contactbackgroundimg']) ? $contact['contactbackgroundimg'] : ''; ?>"
                          >
                        </div>
                        <small class="d-block text-muted">Image dimension: 1920 x 1080</small>
                      </div>
                    </div>

                    <?php 
                      echo saveBtn(
                                    $btnClass, 
                                    $btnText, 
                                    "saveRecord('{$_SESSION['app_url']}websitecontactaction.php','ContactForm')"
                                  ); 
                    ?>            

                  </form>
                </div>
              </div>
            </div>

                                  
            <!-- Accordion 4 - Projects Section -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingProjects">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                      data-toggle="collapse" data-target="#collapseProjects"
                      aria-expanded="true" aria-controls="collapseProjects">
                    <strong>Projects Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseProjects" class="collapse" aria-labelledby="headingProjects" data-parent="#accordion">
                <div class="card-body">

                  <div class="projectsformDiv">
                    <?php require_once("projectsformload.php"); ?>
                  </div>

                  <!-- 🔻 Project Preview Accordion -->
                  <?php
                    $projectsData = $AccessDB->getRecords('tblprojects', "*"); 
                  ?>
                  <div class="accordion mt-4" id="accordionProjectList">
                    <div class="card">
                      <div class="card-header bg-light" id="headingProjectList">
                        <h5 class="mb-0">
                          <button class="btn d-flex justify-content-between align-items-center w-100"
                                  data-toggle="collapse" data-target="#collapseProjectList"
                                  aria-expanded="true" aria-controls="collapseProjectList">
                            <strong>All Projects (Preview)</strong>
                            <i class="fe fe-chevron-down fe-16"></i>
                          </button>
                        </h5>
                      </div>

                      <div id="collapseProjectList" class="collapse show" aria-labelledby="headingProjectList" data-parent="#accordionProjectList">
                        <div class="card-body">
                          <?php if (!empty($projectsData)): ?>
                            <div class="table-responsive">
                              <table class="table table-bordered table-hover mar-table">
                                <thead class="thead-light">
                                  <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Project Description</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($projectsData as $index => $project): ?>
                                    <tr>
                                      <td><?php echo $index + 1; ?></td>
                                      <td><?php echo htmlspecialchars($project['projecttitle']); ?></td>
                                      <td style="max-width: 200px;">
                                        <div style="width: 100%; max-height: 150px; overflow:auto; text-align:center;">
                                          <?php echo htmlspecialchars($project['projectdescription']); ?>
                                        </div>
                                      </td>
                                      <td>
                                        <?php if (!empty($project['projectimage'])): ?>
                                          <img src="<?php echo $_SESSION['websiteupload_url'].'/projects/'.$project['projectimage']; ?>" width="60">
                                        <?php else: ?>
                                          <span class="text-muted">No Image</span>
                                        <?php endif; ?>
                                      </td>
                                      <td>
                                        <?php 
                                            if (isset($project['status'])) 
                                            {
                                                echo $project['status'] == 1 ? '<span class="text-success">Active</span>' : '<span class="text-danger">In-Active</span>';
                                            }
                                            else 
                                            {
                                                echo '<span class="text-muted">No Status</span>';
                                            }
                                        ?>
                                    </td>

                                      <td class="text-center">
                                        <a href="javascript:void(0)" onclick="editProject('<?php echo $project['pkprojectid']; ?>')" class="btn btn-sm btn-outline-primary">
                                            <i class="fe fe-edit"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="deleteProject(<?php echo $project['pkprojectid']; ?>)" class="btn btn-sm btn-outline-danger">
                                            <i class="fe fe-trash"></i>
                                        </a>
                                      </td>
                                    </tr>
                                  <?php endforeach; ?>
                                </tbody>
                              </table>
                            </div>
                          <?php else: ?>
                            <p class="text-muted">No projects found.</p>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <!-- Accordion 5 - Team Section -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingTeam">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                          data-toggle="collapse" data-target="#collapseTeam"
                          aria-expanded="true" aria-controls="collapseTeam">
                    <strong>Team Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseTeam" class="collapse" aria-labelledby="headingTeam" data-parent="#accordion">
                <div class="card-body">

                  <div class="teamformDiv">
                    <?php require_once("teamformload.php"); ?>
                  </div>

                  <!-- 🔻 Team Preview Accordion -->
                  <?php
                    $teamData = $AccessDB->getRecords('tblteam', "*"); 
                  ?>
                  <div class="accordion mt-4" id="accordionTeamList">
                    <div class="card">
                      <div class="card-header bg-light" id="headingTeamList">
                        <h5 class="mb-0">
                          <button class="btn d-flex justify-content-between align-items-center w-100"
                                  data-toggle="collapse" data-target="#collapseTeamList"
                                  aria-expanded="true" aria-controls="collapseTeamList">
                            <strong>All Team Members (Preview)</strong>
                            <i class="fe fe-chevron-down fe-16"></i>
                          </button>
                        </h5>
                      </div>

                      <div id="collapseTeamList" class="collapse show" aria-labelledby="headingTeamList" data-parent="#accordionTeamList">
                        <div class="card-body">
                          <?php if (!empty($teamData)): ?>
                            <div class="table-responsive">
                              <table class="table table-bordered table-hover mar-table">
                                <thead class="thead-light">
                                  <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($teamData as $index => $member): ?>
                                    <tr>
                                      <td><?php echo $index + 1; ?></td>
                                      <td><?php echo htmlspecialchars($member['name']); ?></td>
                                      <td><?php echo htmlspecialchars($member['designation']); ?></td>
                                      <td>
                                        <?php if (!empty($member['image'])): ?>
                                          <img src="<?php echo $_SESSION['websiteupload_url'].'/team/'.$member['image']; ?>" width="60">
                                        <?php else: ?>
                                          <span class="text-muted">No Image</span>
                                        <?php endif; ?>
                                      </td>
                                      <td>
                                        <?php 
                                            echo $member['status'] == 1 ? '<span class="text-success">Active</span>' : '<span class="text-danger">In-Active</span>';
                                        ?>
                                      </td>
                                      <td class="text-center">
                                        <a href="javascript:void(0)" onclick="editTeam('<?php echo $member['pkteamid']; ?>')" class="btn btn-sm btn-outline-primary">
                                            <i class="fe fe-edit"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="deleteTeam(<?php echo $member['pkteamid']; ?>)" class="btn btn-sm btn-outline-danger">
                                            <i class="fe fe-trash"></i>
                                        </a>
                                      </td>
                                    </tr>
                                  <?php endforeach; ?>
                                </tbody>
                              </table>
                            </div>
                          <?php else: ?>
                            <p class="text-muted">No team members found.</p>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <!-- Accordion 6 - Testimonial Section -->
            <div class="card mb-2">
              <div class="card-header systemheadercolor" id="headingTestimonial">
                <h5 class="mb-0">
                  <button class="btn d-flex justify-content-between align-items-center w-100"
                          data-toggle="collapse" data-target="#collapseTestimonial"
                          aria-expanded="true" aria-controls="collapseTestimonial">
                    <strong>Testimonial Section</strong>
                    <i class="fe fe-chevron-down fe-16"></i>
                  </button>
                </h5>
              </div>

              <div id="collapseTestimonial" class="collapse" aria-labelledby="headingTestimonial" data-parent="#accordion">
                <div class="card-body">

                  <?php
                    $testimonialSection = $AccessDB->getRecords('tbltestimonials', "*", "id=1");
                    $testimonialSection = !empty($testimonialSection) ? $testimonialSection[0] : null;
                    $testimonialItems = !empty($testimonialSection['testimonials']) ? json_decode($testimonialSection['testimonials'], true) : [];
                  ?>

                  <form method="post" id="TestimonialForm" class="TestimonialForm">
                    <input type="hidden" name="id" value="<?= $testimonialSection['id'] ?? 1 ?>">

                    <!-- Section Left Side -->
                    <div class="form-row mb-4">
                      <div class="form-group col-md-6">
                        <label>Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="<?= htmlspecialchars($testimonialSection['subtitle'] ?? '') ?>" required>
                      </div>
                      <div class="form-group col-md-6">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($testimonialSection['title'] ?? '') ?>" required>
                      </div>
                    </div>
                    <div class="form-group mb-4">
                      <label>Description</label>
                      <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($testimonialSection['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group mb-4">
                      <label>Button Text</label>
                      <input type="text" name="button_text" class="form-control" value="<?= htmlspecialchars($testimonialSection['button_text'] ?? '') ?>">
                    </div>

                    <!-- Section Right Side (Testimonials Repeater) -->
                    <div id="testimonialRepeater">
                      <?php 
                      if (!empty($testimonialItems))
                      {   
                      ?>
                        <?php 
                        foreach ($testimonialItems as $index => $item)
                        { 
                        ?>
                          <div class="testimonial-item border rounded p-3 mb-3">
                            <div class="form-row">
                             
                              <div class="col-md-6">
                                <div class="row">
                                  <div class="form-group col-md-12">
                                    <label>Client Name</label>
                                    <input type="text" name="testimonials[<?= $index ?>][name]" class="form-control" value="<?= htmlspecialchars($item['name']) ?>" required>
                                  </div>
                                  <div class="form-group col-md-12">
                                    <label>Profession</label>
                                    <input type="text" name="testimonials[<?= $index ?>][profession]" class="form-control" value="<?= htmlspecialchars($item['profession']) ?>" required>
                                  </div>
                                  <div class="form-group col-md-12">
                                    <label>Feedback</label>
                                    <textarea name="testimonials[<?= $index ?>][feedback]" class="form-control" rows="2"><?= htmlspecialchars($item['feedback']) ?></textarea>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="row">
                                  
                                  <div class="form-group col-md-12">
                                    <label>Image</label>
                                    <input type="file" name="testimonials[<?= $index ?>][image]" class="form-control image-input" data-preview="testimonialPreview<?= $index ?>">
                                    <input type="hidden" name="testimonials[<?= $index ?>][oldimage]" class="form-control image-input" value="<?php echo $item['image'] ?>">
                                    <?php 
                                    if (!empty($item['image']))
                                    { 
                                    ?>
                                      <img id="testimonialPreview<?= $index ?>" src="<?= $_SESSION['websiteupload_url'].'/testimonials/'.$item['image'] ?>" style="width:100px; margin-top:5px;">
                                    <?php
                                    } 
                                    else
                                    {
                                    ?>
                                      <img id="testimonialPreview<?= $index ?>" style="width:100px; display:none; margin-top:5px;">
                                    <?php 
                                    } 
                                    ?>
                                    <small class="d-block text-muted">Image dimension: 100 x 100</small>
                                  </div>
                                </div>
                              </div>
                            </div>
                           
                            <button type="button" class="btn btn-danger btn-sm removeTestimonial">Remove</button>
                          </div>
                        <?php 
                        } 
                        ?>
                      <?php 
                      } 
                      ?>
                    </div>
                    <span style="display: flex; align-items:center; gap: 10px;">
                      <button type="button" class="btn btn-success btn-sm" id="addTestimonial">Add Testimonial</button>
                      <span>
                        <?php 
                            echo saveBtn(
                                $btnClass, 
                                $btnText, 
                                "saveRecord('{$_SESSION['app_url']}testimonialaction.php','TestimonialForm')"
                            ); 
                        ?>   
                      </span>
                    </span>
                  </form>

                </div>
              </div>
            </div> 

          </div>
        </div>
      </div>
    </div> <!-- .col-12 -->

    
  </div> <!-- .row -->
</div>

<!-- JS -->
<script>
  $(document).ready(function()
  {
      initTestimonials();

    // Add Feature Button
    $("#addTopFeature").on("click", function () 
    {
      addTopFeatureBox();
    });

   // Bind add slide button
  $("#addCarouselSlide").click(addCarouselSlide);
       
  });

  function saveRecord(actionUrl,formID)
  {
      var loadOn      = "<?php echo $_SESSION['app_url'];?>websitecontent.php";
      var method      = "post";
      saveAjaxData(formID, actionUrl, loadOn, method, function(response) 
      {
         $('html, body').animate({
            scrollTop: $('#'+formID).offset().top - 20 
         }, 'slow');
      });
  }
  
  document.querySelectorAll('.image-input').forEach(function(input) 
  {
    input.addEventListener('change', function(e) {
      const file = e.target.files[0];

      const previewImgId = e.target.getAttribute('data-preview');
      const labelId = e.target.getAttribute('data-label');

      const previewImg = document.getElementById(previewImgId);
      const label = document.getElementById(labelId);

      if (file) {
        if (label) label.textContent = file.name;

        const reader = new FileReader();
        reader.onload = function(event) {
          if (previewImg) {
            previewImg.src = event.target.result;
            previewImg.style.display = "block";
          }
        };
        reader.readAsDataURL(file);
      } else {
        if (previewImg) {
          previewImg.src = "";
          previewImg.style.display = "none";
        }
        if (label) label.textContent = "Choose file";
      }
    });
  });

  function addFeatureBox() 
  {
    const container = document.getElementById('featureBoxes');
    const box = document.createElement('div');
    box.classList.add('form-row', 'mb-3', 'feature-box');
    box.innerHTML = `
      <div class="form-group col-md-5">
        <input type="text" class="form-control" name="feature_icon[]" placeholder="fa fa-check">
      </div>
      <div class="form-group col-md-5">
        <input type="text" class="form-control" name="feature_title[]" placeholder="Feature Title">
      </div>
      <div class="form-group col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-danger remove-feature w-100">Remove</button>
      </div>`;
    container.appendChild(box);
    box.querySelector('.remove-feature').addEventListener('click', function() 
    {
      box.remove();
    });
  }

  document.querySelectorAll('.remove-feature').forEach(btn => 
  {
    btn.addEventListener('click', function() 
    {
      this.closest('.feature-box').remove();
    });
  });
  
function editService(serviceId) 
{
  // alert(serviceId);

   // overlay("show");
    $(".servicesformDiv").load("<?php echo $_SESSION['app_url']."servicesformload.php?id=";?>"+serviceId,function()
    {
      $('html, body').animate({
        scrollTop: $('.servicesformDiv').offset().top - 10 
        }, 'slow');
      //overlay("hide");
    });
}


function deleteService(id) 
{
    var loadOn = "<?php echo $_SESSION['app_url'];?>websitecontent.php";
    $.ajax({
        url: "<?php echo $_SESSION['app_url']."deleteservice.php"; ?>",
        type: "DELETE", // Use DELETE method
        data: { id: id }, // data to send
        dataType: "json",
        success: function(response) 
        {
            msg(response);
            selectTab(loadOn); // reload content after delete
        }
    });
}

function editProject(projectId) 
{
    // Load project form dynamically into the projectsformDiv
    $(".projectsformDiv").load("<?php echo $_SESSION['app_url']."projectsformload.php?id="; ?>" + projectId, function() {
        $('html, body').animate({
            scrollTop: $('.projectsformDiv').offset().top - 10
        }, 'slow');
    });
}

function deleteProject(id) 
{
    var loadOn = "<?php echo $_SESSION['app_url'];?>websitecontent.php";
    var csrf_token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: "<?php echo $_SESSION['app_url']."deleteproject.php"; ?>",
        type: "post", // Use DELETE method
        data: { id: id, csrf_token: csrf_token }, // data to send
        dataType: "json",
        success: function(response) 
        {
            msg(response);
            selectTab(loadOn); // reload content after delete
        }
    });
}

function editTeam(teamId) 
{
    // Load team form dynamically into the teamformDiv
    $(".teamformDiv").load("<?php echo $_SESSION['app_url']."teamformload.php?id="; ?>" + teamId, function() {
        $('html, body').animate({
            scrollTop: $('.teamformDiv').offset().top - 10
        }, 'slow');
    });
}

function deleteTeam(id) 
{
    var loadOn = "<?php echo $_SESSION['app_url'];?>websitecontent.php";
    var csrf_token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: "<?php echo $_SESSION['app_url']."deleteteam.php"; ?>",
        type: "post", // Use DELETE method
        data: { id: id, csrf_token: csrf_token }, // data to send
        dataType: "json",
        success: function(response) 
        {
            msg(response);
            selectTab(loadOn); // reload content after delete
        }
    });
}

  // Add new testimonial
function initTestimonials() {
    let testimonialIndex = <?= count($testimonialItems) ?>;

    // Add testimonial
    $('#addTestimonial').off('click').on('click', function () {
        let html = `
          <div class="testimonial-item border rounded p-3 mb-3">
            <div class="form-row">
              <div class="col-md-6">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label>Client Name</label>
                    <input type="text" name="testimonials[${testimonialIndex}][name]" class="form-control" required>
                  </div>
                  <div class="form-group col-md-12">
                    <label>Profession</label>
                    <input type="text" name="testimonials[${testimonialIndex}][profession]" class="form-control" required>
                  </div>
                  <div class="form-group col-md-12">
                    <label>Feedback</label>
                    <textarea name="testimonials[${testimonialIndex}][feedback]" class="form-control" rows="2"></textarea>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label>Image</label>
                    <input type="file" name="testimonials[${testimonialIndex}][image]" class="form-control image-input" data-preview="testimonialPreviewNew${testimonialIndex}">
                    <img id="testimonialPreviewNew${testimonialIndex}" style="width:100px; display:none; margin-top:5px;">
                  </div>
                </div>
              </div>
            </div>
            <button type="button" class="btn btn-danger btn-sm removeTestimonial">Remove</button>
          </div>
        `;


        $('#testimonialRepeater').append(html);
        testimonialIndex++;
    });

    // Remove testimonial
    $(document).off('click', '.removeTestimonial').on('click', '.removeTestimonial', function () {
        $(this).closest('.testimonial-item').remove();
    });
}


  // Remove testimonial
  document.addEventListener('click', function(e) 
  {
    if(e.target && e.target.classList.contains('removeTestimonial')) {
      e.target.closest('.testimonial-item').remove();
    }
  });

  // Image preview for dynamically added inputs
  document.addEventListener('change', function(e) {
    if(e.target && e.target.classList.contains('image-input')) {
      const file = e.target.files[0];
      const previewId = e.target.getAttribute('data-preview');
      const previewImg = document.getElementById(previewId);
      if(file) 
      {
        const reader = new FileReader();
        reader.onload = function(event) 
        {
          previewImg.src = event.target.result;
          previewImg.style.display = 'block';
        }
        reader.readAsDataURL(file);
      } 
      else 
      {
        previewImg.src = '';
        previewImg.style.display = 'none';
      }
    }
  });

  function addTopFeatureBox(icon = '', title = '', description = '', order = '') 
  {
      // Check current number of feature boxes
      if ($("#featureRepeater .feature-item").length >= 3) 
      {
          //alert("You can only add up to 3 features.");
          customMsg(3,"You can only add up to 3 Top features.");
          return; // Stop adding
      }

      let newItem = `
        <div class="feature-item border rounded p-3 mb-3">
          <input type="hidden" name="id[]" value="">
          <div class="form-row">
            <div class="form-group col-md-5">
              <label>Icon</label>
              <input type="text" name="icon[]" class="form-control" value="${icon}" required>
            </div>
            <div class="form-group col-md-5">
              <label>Title</label>
              <input type="text" name="title[]" class="form-control" value="${title}" required>
            </div>
            <div class="form-group col-md-2">
              <label>Order</label>
              <input type="number" name="ordering[]" class="form-control" value="${order}">
            </div>
            <div class="form-group col-md-12">
              <label>Description</label>
              <textarea name="description[]" class="form-control" rows="2">${description}</textarea>
            </div>
          </div>
          <button type="button" class="btn btn-danger btn-sm removeTopFeature">Remove</button>
        </div>
      `;
      $("#featureRepeater").append(newItem);
  }


  // Remove Feature Button (works for dynamically added)
  // $(document).on("click", ".removeTopFeature", function () 
  // {
  //   $(this).closest(".feature-item").remove();
  // });

  $(document).on("click", ".removeTopFeature", function () 
  {
    //var loadOn = "<?php echo $_SESSION['app_url'];?>websitecontent.php";
    var csrf_token = $('meta[name="csrf-token"]').attr('content');
    let row = $(this).closest(".feature-item");
    let pktopfeatureid = row.find("input[name='id[]']").val(); // get the feature ID

    if (pktopfeatureid) 
      {
        $.ajax({
            url: "<?php echo $_SESSION['app_url'].'websitetopfeaturedelete.php'?>", // your action page
            type: 'POST',
            data: { pktopfeatureid: pktopfeatureid,csrf_token:csrf_token },
            success: function(response) 
            {
                msg(response);
                row.remove(); // remove from DOM
            }
        });
    } 
    else 
    {
        row.remove();
    }
});

// Add new slide
function addCarouselSlide() 
{
  if ($("#carouselRepeater .carousel-item-form").length >= 3) 
  {
    customMsg(3,"You can only add up to 3 Carousel slides.");
    return;
  }

  // Generate unique index for dynamic fields
  let index = $("#carouselRepeater .carousel-item-form").length;

  let newItem = `
    <div class="carousel-item-form border rounded p-3 mb-3">
      <input type="hidden" name="id[]" value="">
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Title</label>
          <input type="text" name="title[]" class="form-control" required>
        </div>
        <div class="form-group col-md-6">
          <label>Order</label>
          <input type="number" name="ordering[]" class="form-control">
        </div>
        <div class="form-group col-md-6">
          <label>Button Text</label>
          <input type="text" name="button_text[]" class="form-control" value="Explore More">
        </div>

        <!-- File Upload -->
        <div class="form-group col-md-6">
          <label for="carouselimage${index}">Upload Image <span class="redstar text-danger">*</span></label>
          <div class="custom-file">
            <input 
              type="file" 
              class="custom-file-input carouselimage" 
              id="carouselimage${index}" 
              name="carouselimage[]" 
              accept="image/*"
              data-preview="previewImg${index}" 
              data-label="labelCarousel${index}"
            >
            <label class="custom-file-label" for="carouselimage${index}" id="labelCarousel${index}">Choose file</label>
          </div>
        </div>

        <!-- Preview -->
        <div class="form-group col-md-6">
          <label for="imagePreview${index}">Preview</label>
          <div id="imagePreview${index}" style="border:1px solid #ddd; padding:5px; border-radius:4px; text-align:center; height:180px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <img 
              id="previewImg${index}" 
              src="<?= $_SESSION['websiteupload_url'].'noimage.png'; ?>" 
              alt="Preview" 
              style="width:100%; height:100%; object-fit:contain; display:block;"
            >
            <input type="hidden" name="old_image[]" value="">
          </div>
        </div>

      </div>
      <button type="button" class="btn btn-danger btn-sm removeCarouselSlide">Remove</button>
    </div>
  `;

  $("#carouselRepeater").append(newItem);
}

// Remove slide
$(document).on("click", ".removeCarouselSlide", function() 
{
  $(this).closest(".carousel-item-form").remove();
});

// File preview handler
$(document).on("change", ".carouselimage", function() 
{
  let input = this;
  let previewId = $(this).data("preview");
  let labelId = $(this).data("label");

  if (input.files && input.files[0]) {
      let reader = new FileReader();
      reader.onload = function(e) {
          $("#" + previewId).attr("src", e.target.result);
      }
      reader.readAsDataURL(input.files[0]);

      // Update file label
      $("#" + labelId).text(input.files[0].name);
  }
});





</script>