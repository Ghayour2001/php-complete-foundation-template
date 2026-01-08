<?php
@session_start();
include_once("restricted.php");

class ProductClass extends AccessDB
{
    //Product CRUD
    public function getProducts()
    {
        ?>

        <style>
            .table-responsive 
            {
                overflow-x: auto;
                white-space: normal;
            }

        </style>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="row align-items-center mb-2">
                        <div class="col">
                            <h2 class="h3 mb-0 page-title">Products</h2>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>product.php')">
                                <span class="fe fe-refresh-ccw fe-16"></span>
                            </button>
                        </div>
                    </div>

                    <!-- table -->
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="toolbar row mb-3 align-items-center">
                                <!-- Search Bar -->
                                <div class="col">
                                    <form class="form-inline">
                                        <div class="form-row">
                                            <div class="form-group col-auto">
                                                <label for="search" class="sr-only">Search</label>
                                                <input type="text" class="form-control" id="search" placeholder="Search">
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <!-- Action Buttons -->
                                <div class="col-auto ml-auto">
                                    <button type="button" class="btn btn-primary" onclick="selectTab('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productForm')">
                                        <i class="fe fe-plus"></i> Add
                                    </button>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="productTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="checkAll">
                                                    <label class="custom-control-label" for="checkAll"></label>
                                                </div>
                                            </th>
                                            <th>Name</th>
                                            <th>Plant Code</th>
                                            <th>Size</th>
                                            <!-- <th>Slug</th> -->
                                            <th>Price</th>
                                            <th>Stock Qty</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $products = $this->getRecords("tblproducts", "*", "1 AND is_draft != 1 ORDER BY pkproductid DESC");

                                        if (!empty($products)) 
                                        {
                                            foreach ($products as $product) 
                                            {
                                                $statusBadge = ($product['status'] == 'active')
                                                    ? '<span class="badge badge-success" style="padding: 5px;">Active</span>'
                                                    : '<span class="badge badge-danger" style="padding: 5px;">In-Active</span>';
                                                ?>
                                                <tr>
                                                    <td>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="check<?php echo $product['pkproductid']; ?>">
                                                            <label class="custom-control-label" for="check<?php echo $product['pkproductid']; ?>"></label>
                                                        </div>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($product['plant_code']); ?></td>
                                                    <td><?php echo htmlspecialchars($product['mature_size']); ?></td>
                                                    <!-- <td><?php //echo htmlspecialchars($product['slug']); ?></td> -->
                                                    <td><?php echo number_format($product['price'], 2); ?></td>
                                                    <td><?php echo intval($product['stock_quantity']); ?></td>
                                                    <td><?php echo $statusBadge; ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <span class="text-muted">Action</span>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <a class="dropdown-item" href="javascript:;" onclick="updateProduct('<?php echo $product['uid']; ?>')">Edit</a>
                                                                <a class="dropdown-item" href="javascript:;" onclick="deleteProduct('<?php echo $product['uid']; ?>')">Remove</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="7" class="text-center">No records found.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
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
            // Initialize DataTable
            var table = $('#productTable').DataTable({
                paging: true,
                ordering: true,
                info: true,
                lengthChange: false,
                pageLength: 10,
                dom: 'lrtip', // hide default search box
                // columnDefs: [
                //     { orderable: false, targets: [0, 6] } // disable sorting on checkbox & action
                // ]
            });

            // Custom Search Integration
            $('#search').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Check All functionality
            $('#checkAll').on('change', function() {
                var isChecked = $(this).is(':checked');
                $('tbody input[type="checkbox"]').prop('checked', isChecked);
            });
        });

        // Add New Product
        function updateProduct(id = '') 
        {
            selectTab("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productForm&productUID=" + id);
        }


        // Delete Product
        function deleteProduct(uid) 
        {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $.post('<?php echo $_SESSION['app_url']; ?>product.php?actionType=deleteProduct', { csrf_token: csrfToken, productUID: uid })
            .done(function(response) 
            {
                response = JSON.parse(response);
                if (response.msgtype == "2") 
                {
                    selectTab('<?php echo $_SESSION['app_url']; ?>product.php');
                }
                customMsg(response.msgtype, response.messagetext);
            });
        }
        </script>

        <?php
    }

    public function productForm($uid = '')
    {
        global $AccessDB;
        
        $btnText    = 'Save';
        $btnClass   = 'btn-primary btn-sm';
        $uid        = isset($uid) ? $uid : '';

        if(empty($uid))
        {
            // ✅ Check for existing draft product for the user
            $productdraft    = $AccessDB->getRecords('tblproducts', "*", "is_draft= 1 AND created_by='{$_SESSION['addressbookid']}' ORDER BY pkproductid DESC LIMIT 1");
            if(empty($productdraft))
            {
                $productUID     = $AccessDB->generateuid('tblproducts', 20, 'uid');
                $AccessDB->insertRecord('tblproducts', array('is_draft','uid','created_by','created_at'), array('1',$productUID,$_SESSION['addressbookid'],date('Y-m-d H:i:s')));
            }
            else
            {
                $productUID     = $productdraft[0]['uid'];
                // $pkproductid    = $productdraft[0]['pkproductid'];
            }
            $uid    =   $productUID;
        }
             
        // ✅ Fetch existing product if editing
        $product    = $AccessDB->getRecords('tblproducts', "*", "uid='$uid'");
        $product    = !empty($product) ? $product[0] : [];
        $pkproductid    =   $product['pkproductid'] ?? 0;

        if($pkproductid > 0)
        {
            $pkproductid	=	$pkproductid;
            unset($_SESSION['pkproductid']);
            $_SESSION['pkproductid']	=	$pkproductid;
        }
        

        $getProductCategories = $AccessDB->getRecords('tblcategories', '*', 'status=1 ORDER BY name ASC') ?? [];

        ?>
        
        <div class="container-fluid">
            <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="row align-items-center mb-2">
                            <div class="col">
                                <h2 class="h3 mb-0 page-title">
                                    <?php
                                    if (!empty($product)) {
                                        // Draft product (created but not saved as full record)
                                        if (isset($product['is_draft']) && $product['is_draft'] == 1) 
                                        {
                                            echo 'Add New Product <small class="text-muted">(Draft)</small>';
                                        }
                                        // Existing saved product
                                        elseif ($pkproductid > 0) 
                                        {
                                            echo 'Edit Product';
                                        }
                                        else 
                                        {
                                            echo 'Add New Product';
                                        }
                                    } 
                                    else 
                                    {
                                        echo 'Add New Product';
                                    }
                                    ?>
                                </h2>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productForm<?php echo $uid ? '&productUID='.$uid : ''; ?>')">
                                    <span class="fe fe-refresh-ccw fe-16"></span>
                                </button>
                            </div>
                        </div>

                    <div class="card shadow">
                        <div class="card-body">
                            <form method="post" id="productForm" class="productForm" enctype="multipart/form-data">
                                <input type="hidden" name="uid" value="<?php echo $product['uid'] ?? ''; ?>" />

                                <div class="form-row">
                                    <!-- Name -->
                                    <div class="form-group col-md-6">
                                        <label for="fkcategorieid">Category<span class="text-danger">*</span></label>
                                        <select id="fkcategorieid" name="fkcategorieid" class="select2 form-control">
                                            <option value="">Select Product Category</option>
                                            <?php
                                            foreach($getProductCategories as $category)
                                            {
                                                $selected = ($product['fkcategorieid'] ?? '') == $category['pkcategoryid'] ? 'selected' : '';
                                                ?>
                                                <option value="<?php echo $category['pkcategoryid']; ?>" <?php echo $selected; ?>><?php echo $category['name']; ?></option>
                                            
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="name">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="<?php echo $product['name'] ?? ''; ?>" placeholder="Enter product name">
                                    </div>
                                    <!-- Plant Code -->
                                    <div class="form-group col-md-6">
                                        <label for="plant_code">Plant Code <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="plant_code" name="plant_code"
                                            value="<?php echo $product['plant_code'] ?? ''; ?>" placeholder="Enter product name">
                                    </div>

                                    <!-- Slug -->
                                    <div class="form-group col-md-6">
                                        <label for="slug">Slug <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="slug" name="slug"
                                            value="<?php echo $product['slug'] ?? ''; ?>" placeholder="Enter slug" readonly>
                                    </div>

                                    <!-- Price -->
                                    <div class="form-group col-md-6">
                                        <label for="price">Price <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" id="price" name="price"
                                            value="<?php echo $product['price'] ?? ''; ?>" placeholder="Enter price">
                                    </div>

                                    <!-- Stock Quantity -->
                                    <div class="form-group col-md-6">
                                        <label for="stock_quantity">Stock Quantity</label>
                                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity"
                                            value="<?php echo $product['stock_quantity'] ?? ''; ?>" placeholder="Enter stock quantity">
                                    </div>

                                      <!-- Size -->
                                    <div class="form-group col-md-6">
                                        <label for="mature_size">Size</label>
                                        <input type="text" class="form-control" id="mature_size" name="mature_size"
                                            value="<?php echo $product['mature_size'] ?? ''; ?>" placeholder="Enter size">
                                    </div>
                                      <!-- Light Requirements -->
                                    <div class="form-group col-md-6">
                                        <label for="light_requirements">Light Requirements</label>
                                        <input type="text" class="form-control" id="light_requirements" name="light_requirements"
                                            value="<?php echo $product['light_requirements'] ?? ''; ?>" placeholder="Enter Light Requirements">
                                    </div>

                                    <!-- Short Description -->
                                    <div class="form-group col-md-12">
                                        <label for="short_description">Short Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="short_description" name="short_description" rows="2"
                                                placeholder="Enter short description"><?php echo $product['short_description'] ?? ''; ?></textarea>
                                    </div>

                                    <!-- Full Description -->
                                    <div class="form-group col-md-12">
                                        <label for="full_description">Full Description</label>
                                        <textarea class="form-control" id="full_description" name="full_description" rows="4"
                                                placeholder="Enter detailed description"><?php echo $product['full_description'] ?? ''; ?></textarea>
                                    </div>

                                    <!-- is featured -->
                                    <div class="form-group col-md-6">
                                        <label class="d-block">Is Featured <span class="text-danger">*</span></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="is_featured" id="is_featured" value="1"
                                                <?php echo (!isset($product['is_featured']) || $product['is_featured'] == 1) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="is_featured">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="is_featured" id="is_featured" value="0"
                                                <?php echo (isset($product['is_featured']) && $product['is_featured'] == 0) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="is_featured">No</label>
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="form-group col-md-6">
                                        <label class="d-block">Status <span class="text-danger">*</span></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="statusActive" value="active"
                                                <?php echo (!isset($product['status']) || $product['status'] == 'active') ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="statusActive">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="statusInactive" value="inactive"
                                                <?php echo (isset($product['status']) && $product['status'] == 'inactive') ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="statusInactive">Inactive</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="card shadow mb-4">
                                            <div class="card-header">
                                            <strong>Product Images</strong>
                                            </div>
                                            <div class="card-body">
                                            <div id="productattachmentupload"></div>
                                            </div> <!-- .card-body -->
                                        </div> <!-- .card -->
                                    </div> <!-- .col -->

                                    <!-- Accordion - Product Attachments -->
                                    <div class="col-md-12" id="productAttachmentLoadDiv">
                                        <?php $this->productAttachments(); ?>
                                    </div>

                                    <div class="col-md-12 text-center mt-3"> 
                                        <div class="row">
                                            <!-- isaddproductcare -->
                                            <div class="form-group col-md-3">
                                                <label class="d-block">Product Care ?</label>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="isaddproductcare" id="productcare_active" value="1"
                                                        <?php echo (!isset($product['isaddproductcare']) || $product['isaddproductcare'] == 1) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="productcare_active">Yes</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="isaddproductcare" id="productcare_inactive" value="0"
                                                        <?php echo (isset($product['isaddproductcare']) && $product['isaddproductcare'] == 2) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="productcare_inactive">No</label>
                                                </div>
                                            </div>
                                            
                                            <!-- isaddproductspecifications -->
                                            <div class="form-group col-md-3">
                                                <label class="d-block">Product Specifications ?</label>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="isaddproductspecifications" id="isaddproductspecifications_active" value="1"
                                                        <?php echo (!isset($product['isaddproductspecifications']) || $product['isaddproductspecifications'] == 1) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="isaddproductspecifications_active">Yes</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="isaddproductspecifications" id="isaddproductspecifications_inactive" value="0"
                                                        <?php echo (isset($product['isaddproductspecifications']) && $product['isaddproductspecifications'] == 2) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="isaddproductspecifications_inactive">No</label>
                                                </div>
                                            </div>
                                            <!-- isaddProductFeature -->
                                            <div class="form-group col-md-3">
                                                <label class="d-block">Product Feature ?</label>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="isaddproductfeature" id="isaddproductfeature_active" value="1"
                                                        <?php echo (!isset($product['isaddproductfeature']) || $product['isaddproductfeature'] == 1) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="isaddproductfeature_active">Yes</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="isaddproductfeature" id="isaddproductfeature_inactive" value="0"
                                                        <?php echo (isset($product['isaddproductfeature']) && $product['isaddproductfeature'] == 2) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="isaddproductfeatures_inactive">No</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="productcareLoadDiv">
                                    <?php $this->productCareList(); ?>
                                </div>

                                <div id="productspecsLoadDiv">
                                    <?php $this->productSpecificationsList(); ?>
                                </div>

                                <div id="productfeaturesLoadDiv">
                                    <?php $this->productFeatureList(); ?>
                                </div>
                                
                                <div class="buttonDiv  mt-2" >
                                    <?php
                                        echo saveBtn(
                                            $btnClass,
                                            $btnText,
                                            "saveRecord('{$_SESSION['app_url']}product.php?actionType=productAction','productForm')"
                                        );
                                    ?>
                                    <button type="button" class="btn btn-secondary btn-sm"onclick="selectTab('<?php echo $_SESSION['app_url']; ?>product.php')">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Make the error progress bar more visible */
            .uppy-StatusBar.is-error .uppy-StatusBar-progress 
            {
                background-color: #e74c3c !important; /* bright red */
            }

            /* Make the error text more visible */
            .uppy-StatusBar.is-error .uppy-StatusBar-statusPrimary 
            {
                color: #e74c3c !important; /* bright red */
                font-weight: bold;
            }

            /* Optional: change the error details tooltip text color */
            .uppy-StatusBar.is-error .uppy-StatusBar-details 
            {
                color: #c0392b !important; /* darker red */
            }

            /* Optional: change the informer popup color */
            .uppy-Informer p[role="alert"] 
            {
                color: #e74c3c !important;
                font-weight: bold;
                background-color: #ffe6e6; /* light red background */
                padding: 5px 10px;
                border-radius: 4px;
            }

        </style>
        <!-- JS -->
        <script>
            $(document).ready(function () 
            {
                $('.select2').select2({
                theme: 'bootstrap4',
                // width: '100%'
                });

                  var fkproductid  = '<?php echo $pkproductid;?>';
                  var uptarg = document.getElementById('productattachmentupload');
                if (uptarg) 
                {
                    var csrf_token = $('meta[name="csrf-token"]').attr('content');
                    
                    // var uppy = Uppy.Core()
                     var uppy = Uppy.Core({
                            restrictions: {
                                allowedFileTypes: ['image/*'], // only allow images
                                maxNumberOfFiles: 5,           // optional: limit number of files
                                maxFileSize: 5 * 1024 * 1024   // optional: 5MB per file
                            }
                        })
                        .use(Uppy.Dashboard, {
                            inline: true,
                            target: uptarg,
                            proudlyDisplayPoweredByUppy: false,
                            theme: 'light',
                            width: '100%',
                            height: 'auto'
                        })
                        .use(Uppy.XHRUpload, {
                            endpoint: '<?php echo $_SESSION['app_url']; ?>product.php?actionType=productAttachmentUpload',
                            fieldName: 'file',
                            formData: true,
                            bundle: false
                        })
                        .use(Uppy.Webcam, {
                            target: Uppy.Dashboard
                        });

                         // Attach CSRF token to each file before upload
                        uppy.on('file-added', (file) => {
                            uppy.setFileMeta(file.id, { csrf_token: csrf_token,fkproductid: fkproductid });
                        });


                    uppy.on('complete', (result) => {
                        console.log('Upload complete! Files:', result.successful);
                        // ✅ Reload Product Attachments section fresh
                        $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productAttachments", function (data) 
                        {
                            $('#productAttachmentLoadDiv').html(data);
                        });
                    });

                    uppy.on('error', (error) => {
                        console.error('Uppy error:', error);
                    });
                }


                function toggleProductCareDiv() 
                {
                    let val = $('input[name="isaddproductcare"]:checked').val();

                    if (val == "1") 
                    {
                        $("#productcareLoadDiv").show();
                    } 
                    else 
                    {
                        $("#productcareLoadDiv").hide();
                    }
                }

                function toggleProductSpecsDiv() 
                {
                    let val = $('input[name="isaddproductspecifications"]:checked').val();
                    if (val == "1") 
                    {
                        $("#productspecsLoadDiv").show();
                    } 
                    else 
                    {
                        $("#productspecsLoadDiv").hide();
                    }
                }
                function toggleProductFeatureDiv() 
                {
                    let val = $('input[name="isaddproductfeature"]:checked').val();
                    if (val == "1") 
                    {
                        $("#productfeaturesLoadDiv").show();
                    } 
                    else 
                    {
                        $("#productfeaturesLoadDiv").hide();
                    }
                }

                toggleProductCareDiv(); // For edit page load
                toggleProductSpecsDiv();
                toggleProductFeatureDiv();


                $('input[name="isaddproductcare"]').on('change', toggleProductCareDiv);
                $('input[name="isaddproductspecifications"]').on('change', toggleProductSpecsDiv);
                $('input[name="isaddproductfeature"]').on('change', toggleProductFeatureDiv);

            });
        // ✅ Save Record
        function saveRecord(actionUrl, formID) 
        {
            var loadOn = "<?php echo $_SESSION['app_url']; ?>product.php";
            // var loadOn = "";
            var method = "post";
            saveAjaxData(formID, actionUrl, loadOn, method);
        }

        // ✅ Auto-slug generation
        $('#name').on('keyup', function() 
        {
            let name = $(this).val();
            let slug = name
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            $('#slug').val(slug);
        });


        


        </script>
        <?php
    }

    public function productAttachmentUpload($data = '')
    {
        global $addressbookid, $AccessDB;

        // 2. Check if file is uploaded
        if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) 
        {
            http_response_code(400);
            echo json_encode(['error' => 'No file uploaded or upload error']);
            exit;
        }

        $file = $_FILES['file'];

        // Optional: Validate file type
        $allowedTypes = ['image/jpeg','image/png','image/gif'];
        if (!in_array($file['type'], $allowedTypes)) 
        {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid file type']);
            exit;
        }

        // Optional: Validate file size (max 5MB)
        // $maxSize = 5 * 1024 * 1024;
        // if ($file['size'] > $maxSize) 
        // {
        //     http_response_code(400);
        //     echo json_encode(['error' => 'File too large']);
        //     exit;
        // }

        // 3. Set upload directory
        $uploadProductsURL = $_SESSION['upload_url'].'products/';
        $uploadProductPATH = $_SESSION['upload_path'].'products/';
        if (!is_dir($uploadProductPATH)) 
        {
            mkdir($uploadProductPATH, 0755, true);
        }

        // 4. Generate unique file name
        $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExt;
        $filePath = $uploadProductPATH . $fileName;

        // 5. Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filePath)) 
        {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to move uploaded file']);
            exit;
        }

        // 6. Prepare data for database
        $fkproductid = $data['fkproductid'] ?? 0;
        $imageUrl = $uploadProductsURL . $fileName;
        $fileName = $fileName;
        $fileType = $file['type'];
        $fileSize = $file['size'];

        // 7. Determine is_main
        // If no images exist for this product, set is_main = 1
         $existingMain = $this->getRecords("tblproductimages", "COUNT(*)", "fkproductid = '$fkproductid' AND is_main = 1");
         $isMain = ($existingMain == 0) ? 1 : 0;

        // 8. Insert into database
        $newUid = $AccessDB->generateuid('tblproductimages', 20, 'uid');

        $fields = [
            'uid',
            'fkproductid',
            'image_url',
            'file_type',
            'size',
            'is_main',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];

        $values = [
            $newUid,
            $fkproductid,
            $fileName,
            $fileType,
            $fileSize,
            $isMain,
            $addressbookid,
            $addressbookid,
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s')
        ];

        $insertId = $AccessDB->insertRecord('tblproductimages', $fields, $values);

        if ($insertId) 
        {
            echo json_encode([
                'success' => true,
                'file_id' => $insertId,
                'file_url' => $imageUrl,
                'is_main' => $isMain
            ]);
        } 
        else 
        {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to save file info in database']);
        }
    }

    public function productAction($data)
    {
        global $AccessDB, $addressbookid;

        // Extract data safely
        $uid                        = trim($data['uid'] ?? '');
        $fkcategorieid              = trim($data['fkcategorieid'] ?? null);
        $plant_code                 = trim($data['plant_code'] ?? '');
        $name                       = trim($data['name'] ?? '');
        $slug                       = trim($data['slug'] ?? '');
        $price                      = trim($data['price'] ?? '');
        $stock_quantity             = trim($data['stock_quantity'] ?? '');
        $mature_size                = trim($data['mature_size'] ?? '');
        $light_requirements         = trim($data['light_requirements'] ?? '');
        $shipping_info              = trim($data['shipping_info'] ?? '');
        $short_description          = trim($data['short_description'] ?? '');
        $full_description           = trim($data['full_description'] ?? '');
        $is_featured                = isset($data['is_featured']) ? (int)$data['is_featured'] : 0;
        // Use enum values 'active'/'inactive' in DB; default to 'active'
        
        $status = '';
        if (isset($data['status'])) 
        {
            $s = strtolower(trim($data['status']));
            $status = in_array($s, ['active','inactive']) ? $s : 'active';
        } 
        else 
        {
            $status = 'active';
        }
       
        $isaddproductfeature        = isset($data['isaddproductfeature']) ? (int)$data['isaddproductfeature'] : 1;
        $isaddproductcare           = isset($data['isaddproductcare']) ? (int)$data['isaddproductcare'] : 1;
        $isaddproductspecifications = isset($data['isaddproductspecifications']) ? (int)$data['isaddproductspecifications'] : 1;
        $is_draft                   = 0;

        // ===== Validation =====
        if (empty($fkcategorieid)) 
        {
            msg(4, "Product Category is required.");
        }
        if (empty($name)) 
        {
            msg(4, "Product name is required.");
        }
        if (empty($slug)) {
            msg(4, "Slug is required.");
        }
        if (empty($short_description)) {
            msg(4, "Short description is required.");
        }
        if (empty($price)) {
            msg(4, "Price is required.");
        }

        // ===== Prepare fields and values =====
        $fields = [ 'fkcategorieid', 'plant_code', 'name', 'slug', 'price',
            'stock_quantity', 'mature_size', 'light_requirements', 'shipping_info',
            'short_description', 'full_description', 'is_featured', 'status',
            'isaddproductfeature', 'isaddproductcare', 'isaddproductspecifications', 'is_draft'
        ];

        $values = [ $fkcategorieid, $plant_code, $name, $slug, $price,
            $stock_quantity, $mature_size, $light_requirements, $shipping_info,
            $short_description, $full_description, $is_featured, $status,
            $isaddproductfeature, $isaddproductcare, $isaddproductspecifications, $is_draft
        ];

        // ===== Update or Insert =====
        if (!empty($uid)) 
        {
            // ===== UPDATE =====
            array_push($fields, 'updated_by', 'updated_at');
            array_push($values, $addressbookid, date('Y-m-d H:i:s'));

            $AccessDB->updateRecord('tblproducts', $fields, $values, "uid='$uid'");
            msg(2, "Product updated successfully.");
        } 
        else 
        {
            // ===== INSERT =====
            $newUid = $AccessDB->generateuid('tblproducts', 20, 'uid');

            array_push($fields, 'uid', 'created_by', 'created_at');
            array_push($values, $newUid, $addressbookid, date('Y-m-d H:i:s'));

            $AccessDB->insertRecord('tblproducts', $fields, $values);
            msg(2, "Product added successfully.");

            // Also set session product ID for further actions (attachments, etc.)
            $_SESSION['pkproductid'] = $AccessDB->getRecords("tblproducts", "pkproductid", "uid='$newUid'")['pkproductid'] ?? null;
        }
    }

    public function deleteProduct($uid)
    {
        global $AccessDB;

        if (empty($uid)) 
        {
            msg(4, "Invalid product UID.");
        }

        // Delete product
        $AccessDB->deleteRecords('tblproducts', "uid='$uid'");
        msg(2, "Product deleted successfully.");
    }

    public function productAttachments()
    {
        // Get product ID from session
        $pkproductid = $_SESSION['pkproductid'] ?? '';

        // Build WHERE condition
        $where = $pkproductid 
            ? "fkproductid = '$pkproductid' ORDER BY pkproductimageid DESC" 
            : "1 ORDER BY pkproductimageid DESC";

        // Fetch product images
        $productAttachments = $this->getRecords("tblproductimages", "*", $where);

        $uploadProductsURL = $_SESSION['upload_url'] . 'products/';
        ?>

        <div class="card shadow mt-4 mb-4" id="accordion">
            <div class="card-header systemheadercolor" id="headingProductAttachment">
                <h5 class="mb-0">
                    <button 
                        class="btn d-flex justify-content-between align-items-center w-100" 
                        type="button" 
                        data-toggle="collapse" 
                        data-target="#collapseProductAttachment" 
                        aria-expanded="true" 
                        aria-controls="collapseProductAttachment">
                        <strong>Product Attachments</strong>
                        <i class="fe fe-chevron-down fe-16"></i>
                    </button>
                </h5>
            </div>

            <div id="collapseProductAttachment" class="collapse show" 
                aria-labelledby="headingProductAttachment" 
                data-parent="#accordion">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0" id="productAttachmentTable">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th width="10%">#</th>
                                    <th width="30%">Image</th>
                                    <th width="30%">Type</th>
                                    <th width="30%">Action</th>
                                </tr>
                            </thead>
                            <tbody id="productAttachmentTableBody">
                                <?php
                                if (!empty($productAttachments)) 
                                {
                                    $counter = 1;
                                    foreach ($productAttachments as $attachment) 
                                    {
                                        $imageURL       = $uploadProductsURL . $attachment['image_url'];
                                        $fileType       = $attachment['file_type'] ?? '';
                                        $AttachmentUID  = $attachment['uid'];
                                        ?>
                                        <tr class="text-center">
                                            <td><?php echo $counter++; ?></td>
                                            <td>
                                                <img src="<?php echo $imageURL; ?>" 
                                                    alt="Product Image" 
                                                    width="80" 
                                                    height="80" 
                                                    class="img-thumbnail pointer" 
                                                    onclick="openImagePreview('<?php echo $AttachmentUID; ?>')">
                                            </td>
                                            <td><?php echo htmlspecialchars($fileType); ?></td>
                                            <td>
                                                <button 
                                                    type="button"
                                                    class="btn btn-sm btn-danger" 
                                                    title="Delete" 
                                                    onclick="deleteProductImage('<?php echo $AttachmentUID; ?>')">
                                                    <i class="fe fe-trash"></i>
                                                </button>
                                                <a href="<?php echo $imageURL; ?>" 
                                                download 
                                                class="btn btn-sm btn-primary" 
                                                title="Download">
                                                    <i class="fe fe-download"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            No product attachments found.
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 🖼️ Image Preview Modal -->
        <div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body text-center position-relative bg-dark">
                        <button type="button" class="close text-white position-absolute" style="right: 10px; top: 10px;" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <img id="previewImage" src="" class="img-fluid rounded shadow" alt="Preview">
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary" id="prevImage"><i class="fe fe-chevron-left"></i> Previous</button>
                        <button type="button" class="btn btn-secondary" id="nextImage">Next <i class="fe fe-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <script>
        // Store image list for navigation
        var imageList = <?php echo json_encode(array_map(function($a) use ($uploadProductsURL) {
            return [
                'uid' => $a['uid'],
                'url' => $uploadProductsURL . $a['image_url']
            ];
        }, $productAttachments)); ?>;
        var currentImageIndex = 0;

        // --- Open Preview Modal ---
        function openImagePreview(uid) {
            currentImageIndex = imageList.findIndex(i => i.uid === uid);
            if (currentImageIndex === -1) return;

            $('#previewImage').attr('src', imageList[currentImageIndex].url);
            $('#imagePreviewModal').modal('show');
        }

        // --- Previous/Next Logic ---
        $('#prevImage').click(function() {
            if (currentImageIndex > 0) {
                currentImageIndex--;
                $('#previewImage').attr('src', imageList[currentImageIndex].url);
            }
        });

        $('#nextImage').click(function() {
            if (currentImageIndex < imageList.length - 1) {
                currentImageIndex++;
                $('#previewImage').attr('src', imageList[currentImageIndex].url);
            }
        });

        // --- Delete Image ---
        function deleteProductImage(productAttachmentUID) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $.post('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productAttachmentDelete', 
            { csrf_token: csrfToken, productAttachmentUID: productAttachmentUID })
            .done(function(response) {
                response = JSON.parse(response);
                if (response.msgtype == "2") {
                    // ✅ Reload product Attachments section fresh
                    $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productAttachments", function (data) {
                        $('#productAttachmentLoadDiv').html(data);
                    });
                }
                customMsg(response.msgtype, response.messagetext);
            });
        }
        </script>
        <?php
    }


    public function productAttachmentDelete($productAttachmentUID = '')
    {
        global $AccessDB;
        
        if (empty($productAttachmentUID)) 
        {
            msg(4, "Invalid product attachment UID.");
        }

        // Delete product care
        $AccessDB->deleteRecords('tblproductimages', "uid='$productAttachmentUID'");
        msg(2, "Product attachment deleted successfully.");
    }


    //product Care CRUD
    public function productCareList()
    {
        // Get product ID from GET if not passed directly
        $pkproductid = '';
        if (isset($_SESSION['pkproductid'])) 
        {        
            $pkproductid = $_SESSION['pkproductid'];
        }
        // dump($productid);

        // Build WHERE condition
        $where = $pkproductid 
            ? "fkproductid = '$pkproductid' ORDER BY sort_order ASC, pkproductcareid DESC" 
            : "1 ORDER BY sort_order ASC, pkproductcareid DESC";

        // Fetch product care records
        $productCares = $this->getRecords("tblproductcare", "*", $where);
        //dump($productCares);
        ?>
        
        <div class="card shadow mt-4 mb-4">
            <div class="card-body">
                
                <!-- Header Row -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Product Care Instructions</h4>
                    <button 
                        type="button" 
                        class="btn btn-primary" 
                        onclick="ProductCareLoadModal('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productCareForm<?php echo $pkproductid ? '&productid='.$pkproductid : ''; ?>')">
                        <i class="fe fe-plus"></i> Add New
                    </button>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="productCareTable">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="checkAllProductCare">
                                        <label class="custom-control-label" for="checkAllProductCare"></label>
                                    </div>
                                </th>
                                <th width="20%">Title</th>
                                <th width="15%">Icon</th>
                                <th>Content</th>
                                <th width="10%">Sort Order</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($productCares)) {
                                foreach ($productCares as $care) 
                                {
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="check<?php echo $care['pkproductcareid']; ?>">
                                                <label class="custom-control-label" for="check<?php echo $care['pkproductcareid']; ?>"></label>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($care['title']); ?></td>
                                        <td class="text-center">
                                            <?php if (!empty($care['icon_class'])): ?>
                                                <i class="<?php echo $care['icon_class']; ?>" style="font-size: 18px;"></i>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="max-height: 60px; overflow-y: auto; white-space: normal;">
                                                <?php echo nl2br(htmlspecialchars($care['content'])); ?>
                                            </div>
                                        </td>
                                        <td class="text-center"><?php echo (int)$care['sort_order']; ?></td>
                                        <td class="text-center">
                                            <a href="javascript:void(0)"
                                                onclick="ProductCareLoadModal('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productCareForm&productCareUID=<?php echo $care['uid']; ?><?php echo $pkproductid ? '&productid='.$pkproductid : ''; ?>')"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fe fe-edit"></i>
                                            </a>

                                            <a href="javascript:void(0)"
                                                onclick="deleteProductCare('<?php echo $care['uid']; ?>', '<?php echo $pkproductid; ?>')"
                                                class="btn btn-sm btn-outline-danger ms-2">
                                                <i class="fe fe-trash"></i>
                                            </a>
                                        </td>


                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No product care instructions found.</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Loader + Delete Function -->
        <script>
            function ProductCareLoadModal(url) 
            {
                $.get(url, function(data) 
                {
                    $('#simpleModalToLoadFileContent').html(data);
                    $('#simpleModalToLoadFile').modal('show');
                });
            }

            function deleteProductCare(productCareUID) 
            {
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                $.post('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productCareDelete', { csrf_token: csrfToken, productCareUID: productCareUID })
                .done(function(response) 
                {
                    response = JSON.parse(response);
                    if (response.msgtype == "2") 
                    {
                       // ✅ Reload product care section fresh
                        $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productCareList", function (data) 
                        {
                            $('#productcareLoadDiv').html(data);
                        });
                    }
                    customMsg(response.msgtype, response.messagetext);
                });
            }

             // check-all for product care table
            $(document).on('change', '#checkAllProductCare', function() 
            {
                var isChecked = $(this).is(':checked');
                $('#productCareTable tbody input[type="checkbox"]').prop('checked', isChecked);
            });

        </script>

        <?php
    }

    public function productCareForm($uid = '')
    {
        global $AccessDB;

        $btnText    = 'Save';
        $btnClass   = 'btn-primary btn-sm';
        $uid        = isset($uid) ? $uid : '';

        // ✅ Fetch existing product if editing
        $productcare        = $AccessDB->getRecords('tblproductcare', "*", "uid='$uid'");
        //dump($productcare);
        $productcare        = !empty($productcare) ? $productcare[0] : [];
        $pkproductid	=	$_SESSION['pkproductid'];
        

        ?>
            <div class="modal-header">
                <h5 class="modal-title">Create Product Care</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form method="post" id="productCareForm" class="productCareForm" enctype="multipart/form-data">
                    <input type="hidden" name="uid" value="<?php echo $uid; ?>" />
                    <input type="hidden" name="fkproductid" value="<?php echo $pkproductid; ?>" />
                    <div class="form-row">
                        <!-- Instruction Title -->
                        <div class="form-group col-md-12">
                            <label for="title">Product Care <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="<?php echo $productcare['title'] ?? ''; ?>" placeholder="Enter product care">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="icon_class">Icon Class <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="icon_class" name="icon_class" value="<?php echo $productcare['icon_class'] ?? ''; ?>" placeholder="Enter icon class">
                            
                            <small>
                            For the icon, 
                            <a href="https://fontawesome.com" target="_blank" rel="noopener">🔗Click here</a>. 
                            Example: <code>fas fa-sun</code>
                        </small>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="sort_order">Sort Order </label>
                            <input type="text" class="form-control" id="sort_order" name="sort_order" value="<?php echo $productcare['sort_order'] ?? ''; ?>" placeholder="Enter sort order">
                        </div>
                        <!-- Instruction Description -->
                        <div class="form-group col-md-12">
                            <label for="content">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="4" placeholder=""><?php echo $productcare['content'] ?? ''; ?></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                 <?php
                         
                    echo saveBtn(
                                    $btnClass,
                                    $btnText,
                                    "saveRecord('{$_SESSION['app_url']}product.php?actionType=productCareAction','productCareForm')"
                                ); 
                    ?>
                <!-- Optional: Add actions like mark as read, reply, etc. -->
            </div>
            <script>
                // ✅ Save Record
                function saveRecord(actionUrl, formID) 
                {
                    // var loadOn = "<?php // echo $_SESSION['app_url']; ?>product.php";
                     var loadOn = "";
                    var method = "post";
                    // saveAjaxData(formID, actionUrl, loadOn, method);
                    saveAjaxData(formID, actionUrl, loadOn, method, function(response) 
                    {
                       var msgType = response.msgtype;
                        console.log(msgType);
                       if(msgType == "2")
                       {
                            $('#simpleModalToLoadFile').modal('hide');

                            $('#productcareLoadDiv').html('<div class="text-center py-3">Loading...</div>');


                            

                            // ✅ Reload product care section fresh
                            $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productCareList", function (data) 
                            {
                                $('#productcareLoadDiv').html(data);
                            });
                       }
                        //$('#simpleModalToLoadFile').modal('hide');
                        // $('#productcare').html(response);
                    });
                }
            </script>
        <?php
    }
    
    public function productCareAction($data)
    {   

        //dump($data,1);
        if(!empty($data))   
        {
            global $AccessDB,$addressbookid;

            //dump($data);
            // Extract data from array
            $uid          = $data['uid'] ?? '';
            $fkproductid  = $data['fkproductid'] ?? '0';
            $title        = trim($data['title'] ?? '');
            $icon_class   = trim($data['icon_class'] ?? '');
            $sort_order   = trim($data['sort_order'] ?? '');
            $content      = trim($data['content'] ?? '');
            $content      = trim($data['content'] ?? '');

            // ===== Validation =====
            if (empty($title)) 
            {
                msg(4, "Product Care is required.");
            }
            if (empty($icon_class)) 
            {
                msg(4, "Icon Class is required.");
                return;
            }
            if (empty($content)) 
            {
                msg(4, "Description is required.");
                return;
            }
            $fields = ['fkproductid','title', 'icon_class', 'content', 'sort_order'];
            $values = [$fkproductid, $title, $icon_class, $content, $sort_order];
            // ===== Check if record exists =====
            if (!empty($uid))
            {
                // ===== Update existing record =====
                array_push($fields, 'updated_by', 'updated_at');
                array_push($values, $addressbookid, date('Y-m-d H:i:s'));

                $AccessDB->updateRecord('tblproductcare', $fields, $values, "uid='$uid'");
                msg(2, "Product Care updated successfully.");
            } 
            else 
            {
                // ===== Insert new record =====
                $newUid = $AccessDB->generateuid('tblproductcare', 20, 'uid');
                array_push($fields, 'uid', 'created_by', 'created_at');
                array_push($values, $newUid, $addressbookid, date('Y-m-d H:i:s'));

                $AccessDB->insertRecord('tblproductcare', $fields, $values);
                msg(2, "Product Care added successfully.");
            }
        }
        else
        {
            msg(4, "No data provided.");
        }
    }

    public function productCareDelete($uid)
    {
       global $AccessDB;

        if (empty($uid)) 
        {
            msg(4, "Invalid product care UID.");
        }

        // Delete product care
        $AccessDB->deleteRecords('tblproductcare', "uid='$uid'");
        msg(2, "Product care deleted successfully.");
    }

    /* Product Specifications */
    public function productSpecificationsList()
    {
        $pkproductid = $_SESSION['pkproductid'] ?? '';

        $where = $pkproductid
            ? "fkproductid = '$pkproductid' ORDER BY pkproductspecificationid DESC"
            : "1 ORDER BY pkproductspecificationid DESC";

        $specs = $this->getRecords("tblproductspecifications", "*", $where);
        ?>

        <div class="card shadow mt-4 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Product Specifications</h4>
                    <button 
                        type="button" 
                        class="btn btn-primary" 
                        onclick="ProductSpecificationLoadModal('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productSpecificationForm')">
                        <i class="fe fe-plus"></i> Add New
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="productSpecificationsTable">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="checkAllProductSpecifications">
                                        <label class="custom-control-label" for="checkAllProductSpecifications"></label>
                                    </div>
                                </th>
                                <th width="30%">Label</th>
                                <th>Value</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($specs)): ?>
                                <?php foreach ($specs as $spec): ?>
                                    <tr>
                                        <td>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="checkSpec<?php echo $spec['pkproductspecificationid']; ?>">
                                                <label class="custom-control-label" for="checkSpec<?php echo $spec['pkproductspecificationid']; ?>"></label>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($spec['label']); ?></td>
                                        <td><?php echo htmlspecialchars($spec['value']); ?></td>
                                        <td class="text-center">
                                            <a href="javascript:void(0)"
                                               onclick="ProductSpecificationLoadModal('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productSpecificationForm&productSpecificationUID=<?php echo $spec['uid']; ?><?php echo $pkproductid ? '&productid='.$pkproductid : ''; ?>')"ionType=productSpecificationForm&productSpecificationUID=<?php echo $spec['uid']; ?><?php echo $pkproductid ? '&productid='.$pkproductid : ''; ?>')"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fe fe-edit"></i>
                                            </a>

                                            <a href="javascript:void(0)"
                                                onclick="deleteProductSpecification('<?php echo $spec['uid']; ?>')"
                                                class="btn btn-sm btn-outline-danger ms-2">
                                                <i class="fe fe-trash"></i>
                                            </a>

                                    </td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">No product specifications found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
        function ProductSpecificationLoadModal(url) {
            $.get(url, function(data) {
                $('#simpleModalToLoadFileContent').html(data);
                $('#simpleModalToLoadFile').modal('show');
            });
        }

        function deleteProductSpecification(productSpecificationUID) 
        {
            // alert(productSpecificationUID);
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $.post('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productSpecificationDelete', { csrf_token: csrfToken, productSpecificationUID: productSpecificationUID })
            .done(function(response) 
            {
                response = JSON.parse(response);
                if (response.msgtype == "2") 
                {
                    // ✅ Reload product care section fresh
                    $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productSpecificationList", function (data) 
                    {
                        $('#productspecsLoadDiv').html(data);
                    });
                }
                customMsg(response.msgtype, response.messagetext);
            });
        }

        // check-all for specs
        $(document).on('change', '#checkAllProductSpecifications', function() 
        {
            var isChecked = $(this).is(':checked');
            $('#productSpecificationsTable tbody input[type="checkbox"]').prop('checked', isChecked);
        });
        </script>

        <?php
    }

    public function productSpecificationForm($uid = '')
    {
        //dump($uid);
        global $AccessDB;
        $btnText = 'Save';
        $btnClass = 'btn-primary btn-sm';
        $uid = isset($uid) ? $uid : '';
        $spec =[];

        if(!empty($uid))
        {
            $spec = $AccessDB->getRecords('tblproductspecifications', "*", "uid='$uid'");
        }
        //dump($spec);
        $spec = !empty($spec) ? $spec[0] : [];
        $pkproductid = $_SESSION['pkproductid'] ?? '';

        ?>
        <div class="modal-header">
            <h5 class="modal-title"><?php echo !empty($spec) ? 'Edit Specification' : 'Create Specification'; ?></h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
            <form method="post" id="productSpecificationForm" class="productSpecificationForm">
                <input type="hidden" name="uid" value="<?php echo $uid; ?>">
                <input type="hidden" name="fkproductid" value="<?php echo $pkproductid; ?>">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="label">Label <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="label" name="label" value="<?php echo $spec['label'] ?? ''; ?>" placeholder="e.g. Weight">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="value">Value <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="value" name="value" value="<?php echo $spec['value'] ?? ''; ?>" placeholder="e.g. 2 kg">
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
            <?php
            echo saveBtn(
                $btnClass,
                $btnText,
                "saveRecord('{$_SESSION['app_url']}product.php?actionType=productSpecificationAction','productSpecificationForm')"
            );
            ?>
        </div>

        <script>
        function saveRecord(actionUrl, formID) {
            var loadOn = "";
            var method = "post";
            saveAjaxData(formID, actionUrl, loadOn, method, function(response) {
                if (response.msgtype == "2") {
                    $('#simpleModalToLoadFile').modal('hide');
                    $('#productspecsLoadDiv').html('<div class="text-center py-3">Loading...</div>');
                    $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productSpecificationList", function (data) {
                        $('#productspecsLoadDiv').html(data);
                    });
                }
            });
        }
        </script>
        <?php
    }

    public function productSpecificationAction($data)
    {
        global $AccessDB, $addressbookid;

        if (empty($data)) {
            msg(4, "No data provided.");
        }

        $uid = $data['uid'] ?? '';
        $fkproductid = $data['fkproductid'] ?? 0;
        $label = trim($data['label'] ?? '');
        $value = trim($data['value'] ?? '');

        if (empty($label)) msg(4, "Label is required.");
        if (empty($value)) msg(4, "Value is required.");

        $fields = ['fkproductid', 'label', 'value'];
        $values = [$fkproductid, $label, $value];

        if (!empty($uid)) 
        {
            array_push($fields, 'updated_by', 'updated_at');
            array_push($values, $addressbookid, date('Y-m-d H:i:s'));
            $AccessDB->updateRecord('tblproductspecifications', $fields, $values, "uid='$uid'");
            msg(2, "Specification updated successfully.");
        } 
        else 
        {
            $newUid = $AccessDB->generateuid('tblproductspecifications', 20, 'uid');
            array_push($fields, 'uid', 'created_by', 'created_at');
            array_push($values, $newUid, $addressbookid, date('Y-m-d H:i:s'));
            $AccessDB->insertRecord('tblproductspecifications', $fields, $values);
            msg(2, "Specification added successfully.");
        }
    }

    public function productSpecificationDelete($productSpecificationUID)
    {
        global $AccessDB;

         global $AccessDB;

        if (empty($productSpecificationUID)) 
        {
            msg(4, "Invalid product specification UID.");
        }

        // Delete product specification
        $AccessDB->deleteRecords('tblproductspecifications', "uid ='$productSpecificationUID'");
        msg(2, "Product specification deleted successfully.");
    }

    /* Product Features */
    public function productFeatureList()
    {
        // Get product ID from session
        $pkproductid = $_SESSION['pkproductid'] ?? '';

        // Build WHERE condition
        $where = $pkproductid
            ? "fkproductid = '$pkproductid' ORDER BY pkproductfeatureid DESC"
            : "1 ORDER BY pkproductfeatureid DESC";

        // Fetch product features records
        $features = $this->getRecords("tblproductfeatures", "*", $where);
        ?>

        <div class="card shadow mt-4 mb-4">
            <div class="card-body">

                <!-- Header Row -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Product Features</h4>
                    <button 
                        type="button" 
                        class="btn btn-primary" 
                        onclick="ProductFeatureLoadModal('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productFeatureForm<?php echo $pkproductid ? '&productid='.$pkproductid : ''; ?>')">
                        <i class="fe fe-plus"></i> Add New
                    </button>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="productFeaturesTable">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="checkAllProductFeatures">
                                        <label class="custom-control-label" for="checkAllProductFeatures"></label>
                                    </div>
                                </th>
                                <th width="30%">Title</th>
                                <!-- <th>Description</th> -->
                                <th width="10%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php
                        if (!empty($features)) 
                        {
                            foreach ($features as $feature) 
                            {
                                ?>
                                <tr>
                                    <td>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="checkFeature<?php echo $feature['pkproductfeatureid']; ?>">
                                            <label class="custom-control-label" for="checkFeature<?php echo $feature['pkproductfeatureid']; ?>"></label>
                                        </div>
                                    </td>

                                    <td><?php echo htmlspecialchars($feature['feature_name']); ?></td>

                                    <!-- <td>
                                        <div style="max-height: 60px; overflow-y: auto; white-space: normal;">
                                            <?php //echo nl2br(htmlspecialchars($feature['description'] ?? '')); ?>
                                        </div>
                                    </td> -->

                                    <td class="text-center">
                                        <a href="javascript:void(0)"
                                            onclick="ProductFeatureLoadModal('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productFeatureForm&productFeatureUID=<?php echo $feature['uid']; ?><?php echo $pkproductid ? '&productid='.$pkproductid : ''; ?>')"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fe fe-edit"></i>
                                        </a>

                                        <a href="javascript:void(0)"
                                            onclick="deleteProductFeature('<?php echo $feature['uid']; ?>')"
                                            class="btn btn-sm btn-outline-danger ms-2">
                                            <i class="fe fe-trash"></i>
                                        </a>
                                    </td>

                                </tr>
                                <?php
                            }
                        }
                        else 
                        {
                            ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No product features found.</td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        <!-- Modal Loader + Delete Function -->
        <script>
            function ProductFeatureLoadModal(url) 
            {
                $.get(url, function(data) 
                {
                    $('#simpleModalToLoadFileContent').html(data);
                    $('#simpleModalToLoadFile').modal('show');
                });
            }

            function deleteProductFeature(productFeatureUID) 
            {
                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                $.post('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productFeatureDelete', 
                { 
                    csrf_token: csrfToken, 
                    productFeatureUID: productFeatureUID 
                })
                .done(function(response) 
                {
                    response = JSON.parse(response);

                    if (response.msgtype == "2") 
                    {
                        // Reload features section
                        $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productFeatureList", function(data) 
                        {
                            $('#productfeaturesLoadDiv').html(data);
                        });
                    }

                    customMsg(response.msgtype, response.messagetext);
                });
            }

            // Check-all for Product Features table
            $(document).on('change', '#checkAllProductFeatures', function() 
            {
                var isChecked = $(this).is(':checked');
                $('#productFeaturesTable tbody input[type="checkbox"]').prop('checked', isChecked);
            });
        </script>

        <?php
    }

    public function productFeatureForm($uid = '')
    {
        global $AccessDB;
        $btnText = 'Save';
        $btnClass = 'btn-primary btn-sm';
        $uid = isset($uid) ? $uid : '';
        $feature = [];

        if (!empty($uid)) {
            $feature = $AccessDB->getRecords('tblproductfeatures', "*", "uid='$uid'");
        }

        $feature = !empty($feature) ? $feature[0] : [];
        $pkproductid = $_SESSION['pkproductid'] ?? '';
        ?>

        <div class="modal-header">
            <h5 class="modal-title"><?php echo !empty($feature) ? 'Edit Feature' : 'Create Feature'; ?></h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>

        <div class="modal-body">
            <form method="post" id="productFeatureForm" class="productFeatureForm">
                <input type="hidden" name="uid" value="<?php echo $uid; ?>">
                <input type="hidden" name="fkproductid" value="<?php echo $pkproductid; ?>">

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="feature_name">Feature Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="feature_name" name="feature_name"
                            value="<?php echo $feature['feature_name'] ?? ''; ?>" placeholder="e.g. Waterproof">
                    </div>
                </div>
            </form>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
            <?php
            echo saveBtn(
                $btnClass,
                $btnText,
                "saveRecord('{$_SESSION['app_url']}product.php?actionType=productFeatureAction','productFeatureForm')"
            );
            ?>
        </div>

        <script>
            function saveRecord(actionUrl, formID) 
            {
                var loadOn = "";
                var method = "post";
                saveAjaxData(formID, actionUrl, loadOn, method, function(response) 
                {
                    if (response.msgtype == "2") 
                    {
                        $('#simpleModalToLoadFile').modal('hide');
                        $('#productfeaturesLoadDiv').html('<div class="text-center py-3">Loading...</div>');
                        $.get("<?php echo $_SESSION['app_url']; ?>product.php?actionType=productFeatureList", function (data) 
                        {
                            $('#productfeaturesLoadDiv').html(data);
                        });
                    }
                });
            }
        </script>
        <?php
    }

    public function productFeatureAction($data)
    {
        global $AccessDB, $addressbookid;

        if (empty($data)) 
        {
            msg(4, "No data provided.");
        }

        $uid = $data['uid'] ?? '';
        $fkproductid = $data['fkproductid'] ?? 0;
        $feature_name = trim($data['feature_name'] ?? '');

        if (empty($feature_name)) msg(4, "Feature name is required.");

        $fields = ['fkproductid', 'feature_name'];
        $values = [$fkproductid, $feature_name];

        if (!empty($uid)) 
        {

            array_push($fields, 'updated_by', 'updated_at');
            array_push($values, $addressbookid, date('Y-m-d H:i:s'));

            $AccessDB->updateRecord('tblproductfeatures', $fields, $values, "uid='$uid'");
            msg(2, "Feature updated successfully.");
        } 
        else 
        {

            $newUid = $AccessDB->generateuid('tblproductfeatures', 20, 'uid');
            array_push($fields, 'uid', 'created_by', 'created_at');
            array_push($values, $newUid, $addressbookid, date('Y-m-d H:i:s'));

            $AccessDB->insertRecord('tblproductfeatures', $fields, $values);
            msg(2, "Feature added successfully.");
        }
    }

    public function productFeatureDelete($productFeatureUID)
    {
        global $AccessDB;

        if (empty($productFeatureUID)) 
        {
            msg(4, "Invalid product feature UID.");
        }

        $AccessDB->deleteRecords('tblproductfeatures', "uid ='$productFeatureUID'");
        msg(2, "Product feature deleted successfully.");
    }






                
}

