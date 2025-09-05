<?php
require_once('function.php');
dbconnect();
session_start();

if (!is_user()) {
	redirect('index.php');
}

?>
   
  

<?php
 $user = $_SESSION['username'];
// Use prepared statement to prevent SQL injection
$stmt = $pdo->prepare("SELECT id FROM users WHERE username=?");
$stmt->execute([$user]);
$usid = $stmt->fetch(PDO::FETCH_ASSOC);
$uid = $usid['id'];

// Display success message if redirected from orderadd.php
$success_message = '';
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success_message = "<div class='alert alert-success alert-dismissable'>
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>	
    
    Order Added Successfully!
    
    </div>";
}
include ('header.php');


if(isset($_GET["id"])){
$id = $_GET["id"];
// Use prepared statement to prevent SQL injection
$stmt = $pdo->prepare("DELETE FROM `order` WHERE id=?");
$stmt->execute([$id]);

echo "<div class='alert alert-success alert-dismissable'>
<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>	

Order Deleted Successfully!

</div>";
}


 ?>
    <link href="css/style.default.css" rel="stylesheet">
  	<link href="css/jquery.datatables.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="../bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">
    <!-- DataTables Responsive CSS -->
    <link href="../bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">


        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">View Orders</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
			
			<?php if (!empty($success_message)) echo $success_message; ?>
			
                 <div class="panel panel-default">
            
                    <div class="panel-body">
                    
                     <div class="clearfix mb30"></div>
            
                      <div class="table-responsive">
                      <table class="table table-striped" id="table2">

                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Customer</th>
                                            <th>Description</th>
                                            <th>Date Received</th>
                                            <th>Amount</th>
                                            <th>Balance</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                     <tbody>
<?php

$stmt = $pdo->prepare("SELECT id, customer, description, date_received, amount, paid FROM `order` ORDER BY id DESC");
$stmt->execute();
while ($data = $stmt->fetch(PDO::FETCH_ASSOC))
{
    // Use prepared statement to prevent SQL injection
    $rnameStmt = $pdo->prepare("SELECT fullname FROM customer WHERE id=?");
    $rnameStmt->execute([$data['customer']]);
    $rname = $rnameStmt->fetch(PDO::FETCH_ASSOC);
$balance = 	$data['amount'] - $data['paid'];
 echo "                                 <tr>
                                            <td>$data[id]</td>
                                            <td>$rname[fullname]</td>
											<td>$data[description]</td>
                                            <td>$data[date_received]</td>
											<td>$currency $data[amount]</td>
											<td>$currency $balance</td>
                                   
                                            
											<td>
<a href='addpayment.php?id=$data[id]' class='btn btn-success btn-xs'>Add Payment</a>
<a href='printinvoice.php?id=$data[id]' class='btn btn-warning btn-xs'>Receipt</a>
<a href='orderedit.php?id=$data[id]' class='btn btn-info btn-xs'>Update</a>
<a href='orderlist.php?id=$data[id]'><button type='button' class='btn btn-danger btn-xs'>DELETE</button></a>
";

echo "</td></tr>";

}
?>
										
                                    </tbody>
                                </table>
                            </div><!-- table-responsive -->
		  
        </div>
      </div>
                  
      

      
    </div><!-- contentpanel -->
    </div>
        <!-- /#page-wrapper --><?php
 include ('footer.php');
 ?>
 <script src="js/jquery.datatables.min.js"></script>
<script src="js/select2.min.js"></script>

<script>
  jQuery(document).ready(function() {
    
    "use strict";
    
    jQuery('#table1').dataTable();
    
    jQuery('#table2').dataTable({
      "sPaginationType": "full_numbers"
    });
    
    // Select2
    jQuery('select').select2({
        minimumResultsForSearch: -1
    });
    
    jQuery('select').removeClass('form-control');
    
    // Delete row in a table
    jQuery('.delete-row').click(function(){
      var c = confirm("Continue delete?");
      if(c)
        jQuery(this).closest('tr').fadeOut(function(){
          jQuery(this).remove();
        });
        
        return false;
    });
    
    // Show aciton upon row hover
    jQuery('.table-hidaction tbody tr').hover(function(){
      jQuery(this).find('.table-action-hide a').animate({opacity: 1});
    },function(){
      jQuery(this).find('.table-action-hide a').animate({opacity: 0});
    });
  
  
  });
</script>



</body>
</html>
