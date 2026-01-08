<?php
session_start();
include_once("restricted.php");
// dump($_FILES);
$csvMimes 	= 	array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
if(!empty($_FILES['csvfiles']['name']) && in_array($_FILES['csvfiles']['type'],$csvMimes))
{
    $filename   =   $_FILES["csvfiles"]["tmp_name"];        
    if($_FILES["csvfiles"]["size"] > 0)
    {
        $row                    =   0;
        $file                   =   fopen($filename, "r");
        $message                =   array();
        $potential_categories   =   array();
        $seen_names             =   array();
        while(($productCategory =   fgetcsv($file, 10000, ",")) !== FALSE)
        {
            // Skip header row
            $row++;
            if ($row == 1)
            {
                continue;
            }
            // Skip empty rows
            if (empty(array_filter($productCategory)))
            {
                continue;
            }
            // Extract fields
            $categoryName   =   trim($productCategory[0]) ?? null;
            $description    =   trim($productCategory[1]) ?? null;
            $status         =   trim(strtolower($productCategory[2])) ?? null;
            $categoryStatus =   0 ;
            if($status == 'active')
            {
                $categoryStatus =   1 ;
            }

            $valid  =   true;

            if(empty($categoryName))
            {
                $message['error'][] =   "Row ".($row - 1) .") is missing Category name.";
                $valid              =   false;
            }

            if($valid)
            {
                // Check for duplicate in CSV
                if(in_array($categoryName, $seen_names))
                {
                    $message['error'][] =   "Row ".($row - 1) .")  Duplicate category name in CSV.";
                    $valid              =   false;
                }

                // Check if exists in DB
                $categoryExists =   $AccessDB->getRecords("tblcategories","*","name = '$categoryName'");
                if(!empty($categoryExists))
                {
                    $message['error'][] =   "Row ".($row - 1) .") " . $categoryName . " already exists.";
                    $valid              =   false;
                }
            }

            if($valid)
            {
                $seen_names[]       =   $categoryName;
                $insertionArray[]   =   array(
                                                'name'          =>  $categoryName,
                                                'slug'          =>  slugify($categoryName),
                                                'description'   =>  $description,
                                                'status'        =>  $categoryStatus
                                            );
            }
        }
        fclose($file);

        $has_errors =   !empty($message['error']);

        if(!$has_errors)
        {
            foreach($insertionArray as $category)
            {
                $uid            =   $AccessDB->generateuid("tblcategories",20,"uid");
                $fields         =   array('name','slug','description','status','uid','created_by');
                $values         =   array($category['name'],$category['slug'],$category['description'],$category['status'],$uid,$addressbookid);
                $pkcategoryid   =   $AccessDB->insertRecord("tblcategories",$fields,$values);
                if(!empty($pkcategoryid))
                {
                    $message['success'][]  = $category['name']." inserted.";
                }
            }
        }

    }
    ob_start();
    if(!empty($message['error']) || !empty($message['success']))
    {
        ?>
            <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Message</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $index  =   0;
                    if(!empty($message['error']))
                    {
                        foreach($message['error'] as $error)
                        {
                            $index++;
                            ?>
                                <tr>
                                    <td><?php echo $index; ?></td>
                                    <td><?php echo $error; ?></td>
                                    <td><span class="text-danger">❌ Error</span></td>
                                </tr>
                            <?php
                        }
                    }
                    if(!empty($message['success']))
                    {
                        foreach($message['success'] as $successMsg)
                        {
                            $index++;
                            ?>
                                <tr>
                                    <td><?php echo $index; ?></td>
                                    <td><?php echo $successMsg; ?></td>
                                    <td><span class="text-success">✅ Imported</span></td>
                                </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
            </div>
        <?php
        $extra_html = ob_get_clean();
       
        $msgtype = "2";
        if(!empty($message['error']))
        {
            $msgtype = "4";
            $messagetext = "Errors found. No categories imported.";
        }
        else
        {
            $messagetext = "Imported Successfully.";
        }

        echo json_encode(array(
        "extra_html"    =>  $extra_html,
        "msgtype"       =>  $msgtype,
        "messagetext"   =>  $messagetext
        ));
    }    
}
else
{
    msg(4,'Please select a file.');
}

function slugify($text) 
{
    $text   =   strtolower(trim($text));
    $text   =   preg_replace('/[\s_]+/', '-', $text);
    $text   =   preg_replace('/[^a-z0-9\-]/', '', $text);
    return $text;
}
?>