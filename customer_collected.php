<?php
require_once('function.php');
dbconnect();
session_start();

if (!is_user()) {
    redirect('index.php');
}

$user = $_SESSION['username'];
// Use prepared statement to prevent SQL injection
$stmt = $pdo->prepare("SELECT id FROM users WHERE username=?");
$stmt->execute([$user]);
$usid = $stmt->fetch(PDO::FETCH_ASSOC);
$uid = $usid['id'];

include ('header.php');

// Fetch customers who have collected their orders with the most recent collection date
$stmt = $pdo->prepare("
    SELECT DISTINCT c.id, c.fullname, c.phonenumber, c.address, c.email, c.city, 
           MAX(o.date_collected) as latest_collection_date
    FROM customer c
    INNER JOIN `order` o ON c.id = o.customer
    WHERE o.date_collected IS NOT NULL AND o.date_collected != '0000-00-00' AND o.date_collected != '1111-11-11'
    GROUP BY c.id, c.fullname, c.phonenumber, c.address, c.email, c.city
    ORDER BY c.fullname
");
$stmt->execute();
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="page-header">Customers with Collected Orders</h1>

<div class="panel panel-default">
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered" id="customerTable">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Full Name</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Last Collected Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($customers) > 0): ?>
                        <?php $counter = 1; ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo htmlspecialchars($customer['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($customer['phonenumber']); ?></td>
                                <td><?php echo htmlspecialchars($customer['address']); ?></td>
                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                <td><?php echo htmlspecialchars($customer['city']); ?></td>
                                <td><?php 
                                    $date = $customer['latest_collection_date'];
                                    echo $date ? htmlspecialchars(date('M j, Y', strtotime($date))) : 'N/A'; 
                                ?></td>
                                <td>
                                    <a href="customerview.php?view=<?php echo $customer['id']; ?>" class="btn btn-info btn-sm">View Details</a>
                                    <a href="customeredit.php?edit=<?php echo $customer['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="orderlist.php?customer=<?php echo $customer['id']; ?>" class="btn btn-primary btn-sm">View Orders</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">No customers with collected orders found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Initialize DataTable if available
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#customerTable').DataTable({
                "pageLength": 25,
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]]
            });
        }
    });
</script>

<?php include ('footer.php'); ?>