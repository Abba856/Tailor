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
include ('header.php');
?>



 
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Add Order</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                
                <div class="col-md-10 col-md-offset-1">
				
				
	

		<?php

if($_POST)
{

$customer = $_POST["customer"];
$desc = $_POST["desc"];
$date_received = $_POST["date_received"];
$completed = $_POST["completed"];
$date_collected = $_POST["date_collected"];
$amount = $_POST["amount"];
$paid = $_POST["paid"];
$received_by = $_POST["received_by"];

// Use prepared statement to prevent SQL injection
$stmt = $pdo->prepare("SELECT fullname FROM customer WHERE id=?");
$stmt->execute([$customer]);
$name = $stmt->fetch(PDO::FETCH_ASSOC);
$name = $name['fullname'].": ". substr($desc,0,100);

	if($completed == 'No'){
		$color = '#a00000';
	}
	else{
		$color = '#00a014';
	}



// Calculate balance
$balance = $amount - $paid;

// Use prepared statements to prevent SQL injection
$stmt = $pdo->prepare("INSERT INTO `order`(`customer`, `description`, `amount`, `paid`, `balance`, `received_by`, `date_received`, `completed`, `date_collected`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$res = $stmt->execute([$customer, $desc, $amount, $paid, $balance, $received_by, $date_received, $completed, $date_collected]);
$cid = $pdo->lastInsertId();
if($cid) {
    $stmt2 = $pdo->prepare("INSERT INTO `calendar`(`title`, `description`, `start`, `end`, `allDay`, `color`, `url`, `category`, `user_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $res2 = $stmt2->execute([$name, $desc, $date_received, $date_collected, 'true', $color, '../orderedit.php?id='.$cid, 'Orders', $uid]);
}
if($res){
    // Redirect immediately after successful insertion
    header('Location: orderlist.php?success=1');
    exit();
} else {
    echo "<div class='alert alert-danger alert-dismissable'>
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>	
    
    Error adding order. Please try again.
    
    </div>";
}



} 
	?>
		


	 <script>
  $(function() {
    $( "#datepicker" ).datepicker();
  });
  </script>		
				
				
				
				
				
				    <form action="orderadd.php" method="post">
		
                    <div class="form-group">
					
					<label>Select Customer</label>
					
					<select name="customer" class="form-control">
					<option value="0">Please Select a Customer</option>
					<?php

$ddaa = $pdo->query("SELECT id, fullname FROM customer ORDER BY id");
    while ($data = $ddaa->fetch(PDO::FETCH_ASSOC))
    {
		if(isset($_GET['id']) && $data['id'] == $_GET['id'])
		{
			echo "<option value='$data[id]' selected='selected'>$data[fullname]</option>";
		}
		else
		{
 			echo "<option value='$data[id]'>$data[fullname]</option>";
		}
	}
?>
					
					</select><br/>

</div>
                
                <div class="form-group">
					
					<label>Description</label><br/>
                 	<input type="text" name="desc" style="width:200px; height: 40px;" /><br/><br/>
				</div>  
                
                <div class="form-group">
					
					<label>Date Received</label><br/>
                 	<input type="date" name="date_received" style="width:200px; height: 40px;" /><br/><br/>
				</div>
                
                <div class="form-group">
					
					<label>Received By</label>
					
					<select name="received_by" class="form-control">
					<?php

					$ddaa = $pdo->query("SELECT id, fullname FROM staff ORDER BY id");
						
						while ($data = $ddaa->fetch(PDO::FETCH_ASSOC))
						{									
					 echo "<option value='$data[id]'>$data[fullname]</option>";
						}
					?>
					
					</select><br/>    
                
                <div class="form-group">
					
					<label>Amount</label><br/>
                 	<?php echo($currency);?> <input type="text" name="amount" style="width:200px; height: 40px;" /><br/><br/>
				</div>
                <div class="form-group">
					
					<label>Paid</label><br/>
                 	<?php echo($currency);?> <input type="text" name="paid" style="width:200px; height: 40px;" /><br/><br/>
				</div>
				 <div class="form-group">
					
					<label>Completed?</label><br/>
                 	<select name="completed" class="form-control">
					<option value='No'>No</option>
					<option value='Yes'>Yes</option>
					</select><br/><br/>
				</div>
				 <div class="form-group">
					
					<label>Date to Collect</label><br/>
                 	<input type="date" name="date_collected" style="width:200px; height: 40px;" /><br/><br/>
				</div>
					<input type="submit" class="btn btn-lg btn-success btn-block" value="ADD">
			    	</form>
                </div>
						
						
						
						
						
				
            </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
	    



<script src="js/bootstrap-timepicker.min.js"></script>


<script>
jQuery(document).ready(function(){
    
  
  jQuery("#ssn").mask("999-99-9999");
  
  // Time Picker
  jQuery('#timepicker').timepicker({defaultTIme: false});
  jQuery('#timepicker2').timepicker({showMeridian: false});
  jQuery('#timepicker3').timepicker({minuteStep: 15});

  
});
</script>







<?php
 include ('footer.php');
 ?>