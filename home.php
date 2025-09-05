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
 
// Use prepared statements to prevent SQL injection
$stmt1 = $pdo->prepare("SELECT COUNT(*) as sum FROM customer");
$stmt1->execute();
$customer = $stmt1->fetch(PDO::FETCH_ASSOC); 

$stmt2 = $pdo->prepare("SELECT COUNT(*) as sum FROM `order`");
$stmt2->execute();
$order = $stmt2->fetch(PDO::FETCH_ASSOC);

$stmt3 = $pdo->prepare("SELECT sum(amount) as sum FROM `income` WHERE date > DATE_SUB(NOW(), INTERVAL 30 DAY)");
$stmt3->execute();
$income = $stmt3->fetch(PDO::FETCH_ASSOC);

$stmt4 = $pdo->prepare("SELECT sum(amount) as sum FROM `expense` WHERE date > DATE_SUB(NOW(), INTERVAL 30 DAY)");
$stmt4->execute();
$expense = $stmt4->fetch(PDO::FETCH_ASSOC);

include ('header.php');
?>


    

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Dashboard</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-user fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo $customer['sum'] ?></div>
                                    <div>Total Customers!</div>
                                </div>
                            </div>
                        </div>
                        <a href="customerview.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-shopping-cart fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo $order['sum'] ?></div>
                                    <div>Total Orders!</div>
                                </div>
                            </div>
                        </div>
                        <a href="orderlist.php">
                            <div class="panel-footer">
                            	<span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-money fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">N<?php echo $income['sum'] ?></div>
                                    <div>Last 30 Days Income!</div>
                                </div>
                            </div>
                        </div>
                        <a href="incview.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
				 <div class="col-lg-3 col-md-6">
                    <div class="panel panel-danger">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-credit-card fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">N<?php echo $expense['sum'] ?></div>
                                    <div>Last 30 Days Expenses!</div>
                                </div>
                            </div>
                        </div>
                        <a href="expview.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
               
            </div>

            <!-- /.row -->
            <div class="wrapper">
                <div class="panel-body" style="width: 100%; float: left;">
                        <table class="table" width="97%" border="0" cellspacing="0" cellpadding="0">
                          <tr>
                           <th scope="col">Income, Expenses and Profit for past 30 days</th>
                          </tr>
                          <tr class="inner">
                            <td ><canvas id="myChart" height="400px" width="800"></canvas></td>
                          </tr>  
                        </table>
                </div>  
			</div>
        </div>
        <!-- /#page-wrapper -->
<?php
function income($today,$pdo) {
	// Use prepared statements to prevent SQL injection
	$stmt = $pdo->prepare("SELECT sum(amount) as sum FROM `income` WHERE date LIKE ?");
	$stmt->execute(["%$today%"]);
	$sites = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt2 = $pdo->prepare("SELECT sum(amount) as sum FROM `order` WHERE date_received LIKE ?");
	$stmt2->execute(["%$today%"]);
	$sites2 = $stmt2->fetch(PDO::FETCH_ASSOC);
	$site = $sites['sum'] + $sites2['sum'];
	return $site;
}
function profit($today,$pdo) {
	// Use prepared statements to prevent SQL injection
	$stmt = $pdo->prepare("SELECT sum(amount) as sum FROM `income` WHERE date LIKE ?");
	$stmt->execute(["%$today%"]);
	$sites = $stmt->fetch(PDO::FETCH_ASSOC);
	$stmt2 = $pdo->prepare("SELECT sum(amount) as sum FROM `order` WHERE date_received LIKE ?");
	$stmt2->execute(["%$today%"]);
	$sites2 = $stmt2->fetch(PDO::FETCH_ASSOC);
	$site1 = $sites['sum'] + $sites2['sum'];
	$stmt3 = $pdo->prepare("SELECT sum(amount) as sum FROM expense WHERE date LIKE ?");
	$stmt3->execute(["%$today%"]);
	$site2 = $stmt3->fetch(PDO::FETCH_ASSOC);
	$site = $site1 - $site2['sum'];
	if($site<0) $site=0;
	return $site;
}
function expenses($today,$pdo) {
	// Use prepared statement to prevent SQL injection
	$stmt = $pdo->prepare("SELECT sum(amount) as sum FROM expense WHERE date LIKE ?");
	$stmt->execute(["%$today%"]);
	$sites = $stmt->fetch(PDO::FETCH_ASSOC);
	$site = $sites['sum'];
	return $site;	
}

$income = '"'.income( date('m/d/Y', (strtotime(date('m/d/Y'))-((29*60*60*24)))),$pdo).'"';
$dates = '"'.date('Y-m-d', strtotime(date('Y-m-d')) - (29*60*60*24) ).'"';	
		
for ($i = 28; $i >= 1; $i--) {
	$income .= ',"'.income( date('m/d/Y', (strtotime(date('m/d/Y'))-($i*60*60*24)) ) ,$pdo).'"';
	$dates .= ',"'.( date('Y-m-d', (strtotime(date('Y-m-d'))-($i*60*60*24)) ) ).'"';	
}
$dates .= ',"'.date('Y-m-d').'"';
$income .= ',"'.income(date('m/d/Y'),$pdo).'"';

$expenses = '"'.expenses( date('Y-m-d', (strtotime(date('Y-m-d'))-((29*60*60*24)))) ,$pdo).'"';
for ($i = 28; $i >= 1; $i--) {
	$expenses .= ',"'.expenses( date('Y-m-d', (strtotime(date('Y-m-d'))-($i*60*60*24)) ) ,$pdo).'"';
}
$expenses .= ',"'.expenses(date('Y-m-d'),$pdo).'"';

$profit = '"'.profit( date('Y-m-d', (strtotime(date('Y-m-d'))-((29*60*60*24)))) ,$pdo).'"';
for ($i = 28; $i >= 1; $i--) {
	$profit .= ',"'.profit( date('Y-m-d', (strtotime(date('Y-m-d'))-($i*60*60*24)) ) ,$pdo).'"';
}
$profit .= ',"'.profit(date('Y-m-d'),$pdo).'"';
?>

<script>
//current year income / expense	
var barChartData3 = {
		labels : [<?php echo $dates; ?>],
		datasets : [
			{
				label: "Expenses",
				fillColor : "rgba(220,0,0,0.2)",
				strokeColor : "rgba(220,0,0,1)",
				pointColor : "rgba(220,0,0,1)",
				pointStrokeColor : "#fff",
				pointHighlightFill : "#fff",
				pointHighlightStroke : "rgba(220,220,220,1)",
				data : [<?php echo $expenses; ?>]
			} ,
			{
				label: "Income",
				fillColor : "rgba(0,120,0,0.2)",
				strokeColor : "rgba(0,120,0,1)",
				pointColor : "rgba(0,320,0,1)",
				pointStrokeColor : "#fff",
				pointHighlightFill : "#fff",
				pointHighlightStroke : "rgba(220,220,220,1)",
				data : [<?php echo $income; ?>]
			} ,
			{
				label: "Profit",
				fillColor : "rgba(13, 31, 162,0.2)",
				strokeColor : "rgba(13, 31, 162,1)",
				pointColor : "rgba(13, 31, 162,1)",
				pointStrokeColor : "#fff",
				pointHighlightFill : "#fff",
				pointHighlightStroke : "rgba(220,220,220,1)",
				data : [<?php echo $profit; ?>]
			} 
		]

	}
	window.onload = function(){
		var ctx = document.getElementById("myChart").getContext("2d");
		window.myBar = new Chart(ctx).Bar(barChartData3, {
			responsive : true
		});
	}	 

	
</script>
<?php
 include ('footer.php');
 ?>