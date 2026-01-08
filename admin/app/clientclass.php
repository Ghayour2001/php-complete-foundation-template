<?php
@session_start();
include_once("restricted.php");

class ClientClass extends AccessDB
{
    public function index()
    {
        ?>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="row align-items-center mb-2">
                            <div class="col">
                                <h2 class="h3 mb-0 page-title">Customers</h2>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>client.php')"><span class="fe fe-refresh-ccw fe-16" ></span></button>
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
                                        <button type="button" class="btn btn-primary" onclick="selectTab('<?php echo $_SESSION['app_url']; ?>client.php?actionType=create')">
                                            <i class="fe fe-plus"></i> Add
                                        </button>
                                    </div>
                                </div>

                                <!-- Table -->
                                <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="checkAll">
                                            <label class="custom-control-label" for="checkAll"></label>
                                        </div>
                                        </th>
                                        <th scope="col">Customer Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">Company</th>
                                        <th scope="col">Action</th>
                                        <!-- <th scope="col">Action</th> -->
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // $AccessDB->dq=1;
                                        $customers = $this->getRecords("tblclients","*","1  ORDER BY pkclientid,clientname ASC ");
                                        if(!empty($customers))
                                        {
                                            foreach($customers as $customer)
                                            {  
                                            ?>
                                                <tr>
                                                    <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="check<?php echo $customer['pkclientid']; ?>">
                                                        <label class="custom-control-label" for="check<?php echo $customer['pkclientid']; ?>"></label>
                                                    </div>
                                                    </td>
                                                    <td><?php echo $customer['clientname']; ?></td>
                                                    <td><?php echo $customer['email']; ?></td>
                                                    <td><?php echo $customer['phone']; ?></td>
                                                    <td><?php echo $customer['address']; ?></td>
                                                    <td><?php echo $customer['companyname']; ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <span class="text-muted">Action</span>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <a class="dropdown-item" href="javascript:;" onclick="updateClient('<?php echo $customer['pkclientid']; ?>')">Edit</a>
                                                                <a class="dropdown-item" href="javascript:;" onclick="deleteClient('<?php echo $customer['pkclientid']; ?>')">Remove</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <!-- <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <span class="text-muted">Action</span>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                            <a class="dropdown-item" href="javascript:;" onclick="addNew('<?php echo $customer['uid']; ?>')">Edit</a>
                                                            <a class="dropdown-item" href="javascript:;" onclick="deleteCategory('<?php echo $customer['uid']; ?>')">Remove</a>
                                                            </div>
                                                        </div>
                                                    </td> -->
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
            <!--JS---->
            <script>
            function updateClient(clientID) 
            {
                selectTab("<?php echo $_SESSION['app_url']; ?>client.php?actionType=create&id=" + clientID);
            }

            function deleteClient(clientID)
            {
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                $.post('<?php echo $_SESSION['app_url']; ?>client.php?actionType=delete', { csrf_token: csrfToken, id: clientID })
                .done(function(response) 
                {
                    response = JSON.parse(response);
                    if (response.msgtype == "2") 
                    {
                        selectTab('<?php echo $_SESSION['app_url']; ?>client.php');
                    }
                    customMsg(response.msgtype, response.messagetext);
                });
            }
            </script>
        <?php
    }

    public function create($id='')
    {
        $pkclientid =   '';
        if($id > 0)
        {
            $customer   =   $this->getRecords("tblclients","*","pkclientid = '$id' ");
            $customer   =   $customer[0];
            $pkclientid =   $customer['pkclientid'];
        }
        ?>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="row align-items-center mb-2">
                            <div class="col">
                            <h2 class="h3 mb-0 page-title">Add Customer</h2>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-sm btn-secondary" onclick="selectTab('<?php echo $_SESSION['app_url'];?>client.php')">
                                    <i class="fe fe-arrow-left fe-16"></i> Back
                                </button>

                                <button type="button" class="btn btn-sm" onclick="selectTab('<?php echo $_SESSION['app_url'];?>client.php?actionType=create&id=<?php echo $pkclientid; ?>')">
                                    <span class="fe fe-refresh-ccw fe-16" ></span>
                                </button>
                            </div>
                        </div>
                        <!-- table -->
                        <div class="card shadow">
                            <div class="card-body">
                                <form method="post" id="clientForm" class="clientForm" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value ="<?php echo $customer['pkclientid'] ?? ''; ?>" />
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="system_title"> Name <span class="redstar text-danger">*</span></label>
                                            <input type="text" class="form-control" id="clientname" name="clientname" placeholder="" value="<?php echo $customer['clientname'] ?? ''; ?>">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="system_description"> Email <span class="redstar text-danger">*</span></label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="" value="<?php echo $customer['email'] ?? ''; ?>">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="system_email">Phone <span class="redstar text-danger">*</span></label>
                                            <input type="text" class="form-control" id="phone" name="phone" placeholder="" value="<?php echo $customer['phone'] ?? ''; ?>">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="support_email">Company </label>
                                            <input type="text" class="form-control" id="companyname" name="companyname" placeholder="" value="<?php echo $customer['companyname'] ?? ''; ?>">
                                        </div>
                                        
                                        <div class="form-group col-md-6">
                                            <label for="support_email">Address <span class="redstar text-danger">*</span></label>
                                            <textarea type="text" class="form-control" id="address" name="address" placeholder=""><?php echo $customer['address'] ?? ''; ?></textarea>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="title">Status <span class="redstar text-danger">*</span></label>
                                            <div class="form-check form-check-inline">
                                                <input style="margin-left: 20px;margin-right: 15px;" class="form-check-input" type="radio" name="status" id="activestatus" value="active" <?php echo (isset($customer['status']) &&  $customer['status'] == 'active') ? 'checked' : ''; ?> checked>
                                                <label class="form-check-label" for="activestatus">Active</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input style="margin-left: 20px;margin-right: 15px;" class="form-check-input" type="radio" name="status" id="inactivestatus" value="inactive" <?php echo (isset($customer['status']) &&  $customer['status'] == 'inactive') ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="inactivestatus">In-Active</label>
                                            </div>
                                        </div>
                                    </div>

                                    <?php 
                                        echo saveBtn(
                                            'btn-primary btn-sm', 
                                            'Save', 
                                            "saveRecord('{$_SESSION['app_url']}client.php?actionType=action','clientForm')"
                                        ); 
                                    ?>
                                </form>

                            </div>
                        </div>
                    </div> <!-- .col-12 -->

                    
                </div> <!-- .row -->
            </div>
            <!-- JS -->
            <script>
            function saveRecord(actionUrl, formID) 
            {
                var loadOn = "<?php echo $_SESSION['app_url']; ?>client.php";
                // var loadOn = "";
                var method = "post";
                saveAjaxData(formID, actionUrl, loadOn, method);
            }
            </script>
        <?php
    }

    public function action($data)
    {
        global $addressbookid;
        //dump($data,1);
        $id             =   $data['id'];
        $clientname     =   $data['clientname'];
        $email          =   $data['email'];
        $phone          =   $data['phone'];
        $companyname    =   $data['companyname'];
        $address        =   $data['address'];
        $status        =   $data['status'];

        if(empty($clientname))
        {
            msg(4,'Name is required.');
        }

        if(empty($email))
        {
            msg(4,'Email is required.');
        }

        if(empty($phone))
        {
            msg(4,'Phone is required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
            msg(4, "Invalid email address.");
            exit;
        }

        if(empty($address))
        {
            msg(4,'Address is required.');
        }
        
        $fields =   array('clientname','email','phone','companyname','address','status');
        $values =   array($clientname,$email,$phone,$companyname,$address,$status);

        if($id > 0)
        {
            $this->updateRecord("tblclients",$fields,$values,"pkclientid = '$id'");
        }
        else
        {
            $uid    =   $this->generateuid("tblclients",16,"uid");
            array_push($fields,"uid",'created_by');
            array_push($values,$uid,$addressbookid);
            $this->insertRecord("tblclients",$fields,$values);
        }

        msg(2,"Data saved successfully.");
    }

    public function delete($data)
    {
        $id             =   $data['id'];
        $clientOrders   =   $this->getRecords("tblclients,tblclientorders",'*',"pkclientid = fkclientid AND pkclientid = '$id'");
        if(!empty($clientOrders))
        {
            msg(4,'Client is accossiated with orders.');
        }
        else
        {
            $this->deleteRecords("tblclients","pkclientid = '$id'");
            msg(2,'Data deleted successfully.');
        }
    }
}