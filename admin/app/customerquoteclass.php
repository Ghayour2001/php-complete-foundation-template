<?php
@session_start();
include_once("restricted.php");

class CustomerQuote extends AccessDB
{
    //Product CRUD

    public function index()
    {
        ?>
        <style>
        .table-responsive {
            overflow-x: auto;
            white-space: normal;
        }
        </style>

        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="row align-items-center mb-2">
                        <div class="col">
                            <h2 class="h3 mb-0 page-title">Customer Quote</h2>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-sm"
                                onclick="selectTab('<?php echo $_SESSION['app_url'];?>customerquote.php')">
                                <span class="fe fe-refresh-ccw fe-16"></span>
                            </button>
                        </div>
                    </div>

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
                                    <button class="btn btn-primary"
                                        onclick="selectTab('<?php echo $_SESSION['app_url'];?>customerquote.php?actionType=create')">
                                        <i class="fe fe-plus"></i> Add Quote
                                    </button>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="quoteTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Quote No</th>
                                            <th>Title</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th width="120">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $quotes = $this->getRecords("tblcustomerquotes", "*","1 AND is_draft != 1 ORDER BY pkcustomerquoteid DESC");

                                    if (!empty($quotes)) 
                                    {
                                        $i = 1;
                                        foreach ($quotes as $quote) 
                                        {

                                            $statusBadge = match($quote['customerquotestatus']) 
                                            {
                                                'approved'  => '<span class="badge badge-success">Approved</span>',
                                                'cancelled' => '<span class="badge badge-danger">Cancelled</span>',
                                                default     => '<span class="badge badge-warning">Pending</span>',
                                            };
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= htmlspecialchars($quote['customerquotenumber']); ?></td>
                                            <td><?= htmlspecialchars($quote['customerquotetitle']); ?></td>
                                            <td><?= date('d M Y', strtotime($quote['customerquotedate'])); ?></td>
                                            <td><?= number_format($quote['customerquotetotal'], 2); ?></td>
                                            <td><?= $statusBadge; ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">
                                                        Action
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a class="dropdown-item" href="javascript:;"
                                                        onclick="editQuote('<?= $quote['uid']; ?>')">Edit</a>
                                                        <a class="dropdown-item text-danger" href="javascript:;"
                                                        onclick="deleteQuote('<?= $quote['uid']; ?>')">Delete</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="7" class="text-center">No quotes found.</td></tr>';
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
        $(document).ready(function () {

            var table = $('#quoteTable').DataTable({
                paging: true,
                ordering: true,
                info: true,
                lengthChange: false,
                pageLength: 10,
                dom: 'lrtip'
            });

            $('#search').on('keyup', function () {
                table.search(this.value).draw();
            });
        });

        // Edit Quote
        function editQuote(uid)
        {
            selectTab("<?php echo $_SESSION['app_url']; ?>customerquote.php?actionType=create&quoteUID=" + uid);
        }

        // Delete Quote
        function deleteQuote(uid)
        {
            if (!confirm('Are you sure you want to delete this quote?')) return;

            $.post('<?php echo $_SESSION['app_url']; ?>customerquote.php?actionType=deleteQuote',
            {
                quoteUID: uid
            },
            function(response) {
                response = JSON.parse(response);
                customMsg(response.msgtype, response.messagetext);
                if (response.msgtype == 2) {
                    selectTab('<?php echo $_SESSION['app_url']; ?>customerquote.php');
                }
            });
        }
        </script>
        <?php
    }

    public function create($uid = '')
    {
        global $AccessDB;

        $btnText  = 'Save';
        $btnClass = 'btn-primary btn-sm';

        /* ===============================
            Draft Handling
        ================================*/
        if (empty($uid))
        {
            $quotedraft = $AccessDB->getRecords(
                'tblcustomerquotes',
                "*",
                "is_draft = 1 AND created_by='{$_SESSION['addressbookid']}' 
                ORDER BY pkcustomerquoteid DESC LIMIT 1"
            );

            if (empty($quotedraft))
            {
                $quoteUID = $AccessDB->generateuid('tblcustomerquotes', 20, 'uid');

                $AccessDB->insertRecord(
                    'tblcustomerquotes',
                    ['is_draft','uid','created_by','created_at'],
                    ['1', $quoteUID, $_SESSION['addressbookid'], date('Y-m-d H:i:s')]
                );
            }
            else
            {
                $quoteUID = $quotedraft[0]['uid'];
            }

            $uid = $quoteUID;
        }

        /* ===============================
            Fetch Quote
        ================================*/
        $quote = $AccessDB->getRecords('tblcustomerquotes', "*", "uid='$uid'");
        $quote = !empty($quote) ? $quote[0] : [];
        $pkquoteid = $quote['pkcustomerquoteid'] ?? 0;

        if ($pkquoteid > 0)
        {
            $_SESSION['pkquoteid'] = $pkquoteid;
        }

        /* ===============================
            Clients
        ================================*/
        $clients = $AccessDB->getRecords('tblclients', '*', 'status=1 ORDER BY clientname ASC') ?? [];
        ?>
        <div class="container-fluid">
        <div class="row justify-content-center">
        <div class="col-12">

        <div class="row align-items-center mb-2">
            <div class="col">
                <h2 class="h3 mb-0 page-title">
                    <?= ($pkquoteid > 0 &&  empty($quote['is_draft'])) ? 'Edit Customer Quote' : 'Add Customer Quote'; ?>
                    <?= (!empty($quote['is_draft'])) ? '<small class="text-muted">(Draft)</small>' : ''; ?>
                </h2>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm"
                    onclick="selectTab('<?php echo $_SESSION['app_url'];?>customerquote.php?actionType=create<?php echo $uid ? '&quoteUID='.$uid : ''; ?>')">
                    <span class="fe fe-refresh-ccw"></span>
                </button>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <form id="quoteForm" method="post">
                    <input type="hidden" name="uid" value="<?= $quote['uid'] ?? '' ?>">

                    <div class="form-row">

                    <!-- Client -->
                    <div class="form-group col-md-6">
                        <label>Client <span class="text-danger">*</span></label>
                        <select name="fkclientid" class="select2 form-control" style="width: 100%;">
                            <option value="">Select Client</option>
                            <?php foreach($clients as $client): ?>
                                <option value="<?= $client['pkclientid']; ?>"
                                    <?= (($quote['fkclientid'] ?? '') == $client['pkclientid']) ? 'selected' : '' ?>>
                                    <?= $client['clientname']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Quote Number -->
                    <div class="form-group col-md-6">
                        <label>Quote Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control"
                            name="customerquotenumber"
                            value="<?= $quote['customerquotenumber'] ?? ''; ?>"
                            placeholder="CQ-2025-0001">
                    </div>

                    <!-- Title -->
                    <div class="form-group col-md-6">
                        <label>Quote Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control"
                            name="customerquotetitle"
                            value="<?= $quote['customerquotetitle'] ?? ''; ?>">
                    </div>

                    <!-- Date -->
                    <div class="form-group col-md-6">
                        <label>Quote Date</label>
                        <input type="date" class="form-control"
                            name="customerquotedate"
                            value="<?= $quote['customerquotedate'] ?? date('Y-m-d'); ?>">
                    </div>

                    <!-- Note -->
                    <div class="form-group col-md-12">
                        <label>Quote Note</label>
                        <textarea class="form-control"
                            name="customerquotenote"
                            rows="3"><?= $quote['customerquotenote'] ?? ''; ?></textarea>
                    </div>

                    <!-- Quote Status -->
                    <div class="form-group col-md-6">
                        <label class="d-block">Quote Status</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                name="customerquotestatus" value="pending"
                                <?= (!isset($quote['customerquotestatus']) || $quote['customerquotestatus']=='pending')?'checked':'' ?>>
                            Pending
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                name="customerquotestatus" value="approved"
                                <?= (($quote['customerquotestatus'] ?? '')=='approved')?'checked':'' ?>>
                            Approved
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                name="customerquotestatus" value="cancelled"
                                <?= (($quote['customerquotestatus'] ?? '')=='cancelled')?'checked':'' ?>>
                            Cancelled
                        </div>
                    </div>

                    </div>
                    <?php
                        $this->getProducts();
                    ?>

                    <div class="text-center mt-3">
                        <?php
                        echo saveBtn(
                            $btnClass,
                            $btnText,
                            "saveRecord('{$_SESSION['app_url']}customerquote.php?actionType=quoteAction','quoteForm')"
                        );
                        ?>
                        <button class="btn btn-secondary btn-sm"
                            onclick="selectTab('<?php echo $_SESSION['app_url'];?>customerquote.php')">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>
        </div>

        </div>
        </div>
        </div>

        <script>
        $(function(){
            $('.select2').select2({ theme: 'bootstrap4' });
        });

        function saveRecord(url, formID)
        {
            saveAjaxData(formID, url, "<?php echo $_SESSION['app_url'];?>customerquote.php", "post");
        }
        </script>
        <?php
    }
    public function getProducts()
    {
        $quoteItems = [];
        $pkquoteid  = $_SESSION['pkquoteid'] ?? 0;

        if ($pkquoteid > 0)
        {
            $items = $this->getRecords("tblcustomerquoteproducts","*","fkcustomerquoteid = '$pkquoteid'");

            foreach ($items as $item)
            {
                $quoteItems[$item['fkproductid']] = $item;
            }
        }

        ?>

        <style>
            .table-responsive 
            {
                overflow-x: auto;
                white-space: normal;
            }

        </style>
        <div class="card shadow mt-4 mb-4" id="accordion">
            <div class="card-header systemheadercolor" id="headingProduct">
                <h5 class="mb-0">
                    <button 
                        class="btn d-flex justify-content-between align-items-center w-100" 
                        type="button" 
                        data-toggle="collapse" 
                        data-target="#collapseProducttable" 
                        aria-expanded="true" 
                        aria-controls="collapseProducttable">
                        <strong>Products</strong>
                        <i class="fe fe-chevron-down fe-16"></i>
                    </button>
                </h5>
            </div>
            <div id="collapseProducttable" class="collapse show" 
                aria-labelledby="headingProduct" 
                data-parent="#accordion">
                <div class="card-body">
                    <div class="col">
                        <form class="form-inline">
                            <div class="d-flex align-items-center justify-content-between">
                                <!-- Search -->
                                <div class="form-group mb-0">
                                    <input type="text" class="form-control" id="search" placeholder="Search">
                                </div>
                                <!-- Add Button -->
                                <button type="button"
                                    class="btn btn-primary d-flex align-items-center"
                                    style="height: 38px;"
                                    onclick="selectTab('<?php echo $_SESSION['app_url']; ?>product.php?actionType=productForm')">
                                    <i class="fe fe-plus mr-1"></i> Add
                                </button>
                            </div>
                        </form>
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
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th class="text-center">Subtotal</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $products = $this->getRecords("tblproducts", "*", " status = 'active' AND is_draft != 1 ORDER BY pkproductid DESC");
                                
                                $quoteGrandTotal = 0.00;
                                if (!empty($products)) 
                                {
                                    foreach ($products as $product) 
                                    {
                                        $isSelected = isset($quoteItems[$product['pkproductid']]);

                                        $price  = $isSelected ? $quoteItems[$product['pkproductid']]['price'] : ($product['price'] ?? 0);
                                        $qty    = $isSelected ? $quoteItems[$product['pkproductid']]['quantity'] : 1;
                                        $subTotal = $isSelected ? number_format($price * $qty, 2) : '0.00';
                                        $quoteGrandTotal += $subTotal;
                                        

                                        ?>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input product-check" name="quoteproducts[<?= $product['pkproductid']; ?>][selected]" id="check<?= $product['pkproductid']; ?>" value="<?= $product['pkproductid']; ?>" <?= $isSelected ? 'checked' : ''; ?>>
                                                    <label class="custom-control-label" for="check<?php echo $product['pkproductid']; ?>"></label>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                                            <td><?php echo htmlspecialchars($product['plant_code']); ?></td>
                                            <td><?php echo htmlspecialchars($product['mature_size']); ?></td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <?= htmlspecialchars($_SESSION['currency_symbol']); ?>
                                                        </span>
                                                    </div>
                                                    <input
                                                        type="text"
                                                        class="form-control price-input"
                                                        name="quoteproducts[<?= $product['pkproductid']; ?>][price]"
                                                        value="<?= number_format((float)$product['price'], 2, '.', ''); ?>">
                                                </div>
                                            </td>

                                            <td>
                                                <input
                                                    type="text"
                                                    class="form-control qty-input"
                                                    name="quoteproducts[<?= $product['pkproductid']; ?>][quantity]"
                                                    value="1">
                                            </td>

                                            <td>
                                                <span class="row-subtotal" data-id="<?= $product['pkproductid'] ?>">
                                                    <?= $subTotal ?>
                                                </span>
                                            </td>


                                        </tr>
                                        <?php
                                    }
                                } else 
                                {
                                    echo '<tr><td colspan="7" class="text-center">No records found.</td></tr>';
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-right">Total</th>
                                    <td><strong><?php echo $_SESSION['currency_symbol']?> <span id="QuoteGrandTotal"><?php echo $quoteGrandTotal?></span></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- JS -->
        <script>
        $(document).ready(function() 
        {
            // Initialize DataTable
            var table = $('#productTable').DataTable({
                paging: false,
                ordering: true,
                info: true,
                lengthChange: false,
                // pageLength: 10,
                dom: 'lrtip', // hide default search box
                // columnDefs: [
                //     { orderable: false, targets: [0, 6] } // disable sorting on checkbox & action
                // ]
            });

            // Custom Search Integration
            $('#search').on('keyup', function() {
                table.search(this.value).draw();
            });

            $('.product-check').each(function () {
                let row = $(this).closest('tr');
                row.find('input[type="text"]').prop('disabled', !this.checked);
            });

            // Check All
            $('#checkAll').on('change', function () {
                $('.product-check')
                    .prop('checked', this.checked)
                    .trigger('change');
            });
        });
        
        $(document).on('change', '.product-check', function () 
        {
            let row = $(this).closest('tr');
            row.find('input[type="text"]').prop('disabled', !this.checked);

            if (!this.checked) 
            {
                row.find('.row-subtotal').text('0.00');
            }
            calculateRowTotal();
        });

        // Recalculate on typing (ONLY when enabled)
        $(document).on('keyup', '.price-input, .qty-input', function () {

            let row = $(this).closest('tr');

            if (row.find('.product-check').is(':checked')) {
                calculateRowTotal();
            }
        });

        function calculateRowTotal() 
        {
            let grandTotal = 0;

            $('.product-check:checked').each(function () 
            {

                let row = $(this).closest('tr');
                let price = parseFloat(row.find('.price-input').val()) || 0;
                let qty   = parseFloat(row.find('.qty-input').val()) || 0;

                let subTotal = (price * qty).toFixed(2);

                row.find('.row-subtotal').text(subTotal);
                grandTotal += parseFloat(subTotal);
            });

            $('#QuoteGrandTotal').text(grandTotal.toFixed(2));
        }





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

    public function action($quoteData)
    {
        // ===================================================================
        // 1. BASIC VALIDATION
        // ===================================================================

        $quoteUID      = $quoteData['uid'] ?? '';
        $fkclientid    = intval($quoteData['fkclientid'] ?? 0);
        $title         = trim($quoteData['customerquotetitle'] ?? '');
        $note          = trim($quoteData['customerquotenote'] ?? '');
        $quoteDate     = $quoteData['customerquotedate'] ?? date('Y-m-d');
        $status        = $quoteData['customerquotestatus'] ?? 'pending';
        $quoteNumber   = $quoteData['customerquotenumber'] ?? 0;
        

        if ($fkclientid < 1) 
        {
            msg(4, "Client is required.");
            exit;
        }

        if (empty($quoteNumber)) 
        {
            msg(4, "Quote no is required.");
            exit;
        }
        else
        {
            $getQuoteNumber = $this->getRecords("tblcustomerquotes", "*", "customerquotenumber = '$quoteNumber' AND uid != '$quoteUID'")[0] ?? [];

            if (!empty($getQuoteNumber)) 
            {
                msg(4, "Quote no already exists with another quote.");
                exit;
            }
        }

        if (empty($title)) 
        {
            msg(4, "Quote title is required.");
            exit;
        }

        if (empty($quoteDate)) 
        {
            msg(4, "Quote date is required.");
            exit;
        }

        // ===================================================================
        // 2. QUOTE ITEMS VALIDATION
        // ===================================================================

        $quoteProducts = $quoteData['quoteproducts'] ?? [];

        if (empty($quoteProducts) || !is_array($quoteProducts)) 
        {
            msg(4, "You must add at least one product to the quote.");
            exit;
        }

        $validItems = [];
        foreach ($quoteProducts as $prodId => $item) 
        {
            $price    = floatval($item['price'] ?? 0);
            $quantity = intval($item['quantity'] ?? 0);

            if ($quantity < 1) 
            {
                msg(4, "Quantity must be at least 1 for all products.");
                exit;
            }

            $validItems[$prodId] = 
            [
                'price'    => $price,
                'quantity' => $quantity
            ];
        }

        if (empty($validItems)) 
        {
            msg(4, "No valid products found in quote.");
            exit;
        }

        // ===================================================================
        // 3. CLIENT CHECK
        // ===================================================================

        $client = $this->getRecords("tblclients", "*", "pkclientid = '$fkclientid'")[0] ?? [];

        if (!$client) 
        {
            msg(4, "Invalid client selected.");
            exit;
        }

        $clientInfoJson = json_encode([
            'pkclientid'  => $client['pkclientid'],
            'clientname'  => $client['clientname'] ?? '',
            'email'       => $client['email'] ?? '',
            'phone'       => $client['phone'] ?? '',
            'companyname' => $client['companyname'] ?? '',
            'address'     => $client['address'] ?? ''
        ], JSON_PRETTY_PRINT);

        // ===================================================================
        // 4. CALCULATE TOTAL
        // ===================================================================

        $quoteTotal = 0;
        foreach ($validItems as $item) 
        {
            $quoteTotal += $item['price'] * $item['quantity'];
        }

        // ===================================================================
        // 5. QUOTE: INSERT OR UPDATE
        // ===================================================================
        // New quote
        if (!empty($quoteUID)) 
        {
            // Edit quote
            $quote = $this->getRecords("tblcustomerquotes", "pkcustomerquoteid", "uid = '$quoteUID'")[0] ?? [];

            if (!$quote) 
            {
                msg(4, "Invalid quote ID.");
                exit;
            }

            $pkcustomerquoteid = $quote['pkcustomerquoteid'];

            $this->updateRecord("tblcustomerquotes", 
            [
                'fkclientid','customerquotenumber', 'customerquotetitle', 'customerquotedate',
                'customerquotenote', 'customerquotestatus',
                'customerquotetotal', 'clientcontactdetailjson','is_draft'
            ],
            [
                $fkclientid, $quoteNumber, $title, $quoteDate,
                $note, $status,
                $quoteTotal, $clientInfoJson,0
            ],
            "uid = '$quoteUID'");
        }
        else 
        {

            $pkcustomerquoteid = $this->insertRecord("tblcustomerquotes",
            [
                'fkclientid', 'customerquotenumber', 'customerquotetitle',
                'customerquotedate', 'customerquotenote',
                'customerquotestatus', 'customerquotetotal',
                'clientcontactdetailjson', 'uid','is_draft', 'created_at'
            ],
            [
                $fkclientid, $quoteNumber, $title,
                $quoteDate, $note,
                $status, $quoteTotal,
                $clientInfoJson, $newQuoteUID,0, date('Y-m-d H:i:s')
            ]);
        }

        // ===================================================================
        // 6. QUOTE ITEMS: DELETE & INSERT
        // ===================================================================

        $this->deleteRecords("tblcustomerquoteproducts", "fkcustomerquoteid = '$pkcustomerquoteid'");

        foreach ($validItems as $prodId => $item) 
        {
            $product     = $this->getRecords("tblproducts", "name", "pkproductid = '$prodId'");
            $productname = $product[0]['name'] ?? 'Product';

            $itemUID = $this->generateuid('tblcustomerquoteproducts', 20, 'uid');

            $this->insertRecord("tblcustomerquoteproducts",
            [
                'fkcustomerquoteid', 'fkproductid', 'productname',
                'quantity', 'price', 'status', 'uid', 'created_at'
            ],
            [
                $pkcustomerquoteid, $prodId, $productname,
                $item['quantity'], $item['price'], 'active', $itemUID, date('Y-m-d H:i:s')
            ]);
        }

        // ===================================================================
        // 7. GENERATE PDF (OPTIONAL)
        // ===================================================================

        // if (function_exists('generateCustomerQuotePDF')) 
        // {
        //     $pdf = generateCustomerQuotePDF($pkcustomerquoteid);

        //     $this->updateRecord("tblcustomerquotes",
        //         ['quotepdffilename', 'quotepdffileurl'],
        //         [$pdf['quotepdffilename'], $pdf['quotepdffileurl']],
        //         "pkcustomerquoteid = '$pkcustomerquoteid'"
        //     );
        // }

        // ===================================================================
        // SUCCESS
        // ===================================================================

        msg(2, "Customer quote saved successfully!");
    }
      
}

