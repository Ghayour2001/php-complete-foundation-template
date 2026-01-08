<?php
session_start();
include_once("restricted.php");

$url        =   '';
$btnText    =   'Save';
$btnClass   =   'btn-primary btn-sm';
?>
<!-- Include DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h3 mb-0 page-title">Product Category</h2>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>productcategories.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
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
                            <button type="button" class="btn btn-primary" onclick="addNew()"><i class="fe fe-plus"></i> Add</button>
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="actionMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="actionMenuButton">
                                <a class="dropdown-item" href="javascript:;" onclick="exportProductCategories()">Export</a>
                                <a class="dropdown-item" href="javascript:;" onclick="importProductCategories()">Import</a>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="categoryTable">
                        <thead class="thead-light">
                        <tr>
                            <th scope="col">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="checkAll">
                                <label class="custom-control-label" for="checkAll"></label>
                            </div>
                            </th>
                            <th scope="col">Name</th>
                            <th scope="col">Slug</th>
                            <th scope="col">Description</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                            // $AccessDB->dq=1;
                            $productCategories = $AccessDB->getRecords("tblcategories","*","1 ORDER BY pkcategoryid DESC ");
                            if(!empty($productCategories))
                            {
                                foreach($productCategories as $category)
                                {
                                    if($category['status'] == 1)
                                    {
                                        $statusBadge = '<span class="badge badge-success" style="padding: 5px;">Active</span>';
                                    }
                                    else
                                    {
                                        $statusBadge = '<span class="badge badge-danger" style="padding: 5px;">In-Active</span>';
                                    }   
                                ?>
                                    <tr>
                                        <td>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="check<?php echo $category['pkcategoryid']; ?>">
                                            <label class="custom-control-label" for="check<?php echo $category['pkcategoryid']; ?>"></label>
                                        </div>
                                        </td>
                                        <td><?php echo $category['name']; ?></td>
                                        <td><?php echo $category['slug']; ?></td>
                                        <td>
                                            <div  style="max-height: 60px; overflow-y: auto; white-space: normal;">
                                                <?php echo $category['description']; ?>
                                            </div>
                                        </td>
                                        <td><?php echo $statusBadge; ?></td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <span class="text-muted">Action</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="javascript:;" onclick="addNew('<?php echo $category['uid']; ?>')">Edit</a>
                                                <a class="dropdown-item" href="javascript:;" onclick="deleteCategory('<?php echo $category['uid']; ?>')">Remove</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                                }
                            }
                            else
                            {
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center">No records found.</td>
                                </tr>
                                <?php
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

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<!-- JS -->
<script>

 $(document).ready(function() 
 {
    // Initialize DataTable
    var table = $('#categoryTable').DataTable({
    paging: true,
    ordering: true,
    info: true,
    lengthChange: false,
    pageLength: 10,
    dom: 'lrtip',
    columnDefs: [
        { orderable: false, targets: [0, 5] }
    ]
});


  // Custom Search Integration
  $('#search').on('keyup', function() 
  {
    table.search(this.value).draw();
  });

  // Check All functionality
  $('#checkAll').on('change', function() 
  {
    var isChecked = $(this).is(':checked');
    $('tbody input[type="checkbox"]').prop('checked', isChecked);
  });
});   
function addNew(id='')
{
    selectTab('<?php echo $_SESSION['app_url'];?>productcategory.php?uid='+id);
}
function deleteCategory(uid)
{
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.post('<?php echo $_SESSION['app_url']; ?>deleteproductcategory.php', { csrf_token:csrfToken,uid:uid})
    .done(function(response) {
        response = JSON.parse(response);
        if (response.msgtype == "2") 
        {
            selectTab('<?php echo $_SESSION['app_url'];?>productcategories.php');
        } 
        customMsg(response.msgtype, response.messagetext);
    });
}
function exportProductCategories() 
{
    // Find the selected checkboxes
    // $.post('<?php //echo $_SESSION['app_url']; ?>exportorders.php',function(response) {
    //     //
    // })
    window.location.href = '<?php echo $_SESSION["app_url"]; ?>exportproductcategories.php';
}
function importProductCategories()
{
    selectTab('<?php echo $_SESSION['app_url'];?>importproductcategories.php');
}
</script>