<?php 
	session_start();
    if (!isset($_SESSION['mylogin_userid'])) {
        header('Location: login.php');
        exit;
    }
    $iditem = (int) ($_GET['iditem'] ?? 0);
    $idoffer = $_SESSION['mylogin_userid'];
    $mysqli = require __DIR__ . '/database/connect.php';
    $msg = '';
    if (isset($_POST['submit'])) {
        $offer = filter_input(INPUT_POST, 'bid', FILTER_VALIDATE_INT);
        $mysqli->begin_transaction();
        $stmt = $mysqli->prepare("SELECT price_initial FROM items
            WHERE iditem=? AND status='OPEN' AND iduser_owner<>? FOR UPDATE");
        $stmt->execute([$iditem, $idoffer]);
        $item = $stmt->get_result()->fetch_assoc();
        $stmt = $mysqli->prepare('SELECT MAX(price_offer) FROM biddings WHERE iditem=?');
        $stmt->execute([$iditem]);
        $highest = $stmt->get_result()->fetch_row()[0] ?? 0;
        if (!$item || $offer < $item['price_initial'] || $offer <= $highest || $offer > 1000000000) {
            $msg = 'Tawaran ditolak. Periksa status dan harga tertinggi.';
        } else {
            $stmt = $mysqli->prepare('INSERT INTO biddings (iduser,iditem,price_offer,is_winner)
                VALUES(?,?,?,0) ON DUPLICATE KEY UPDATE price_offer=VALUES(price_offer)');
            $stmt->execute([$idoffer, $iditem, $offer]);
        }
        $mysqli->commit();
    }
	date_default_timezone_set("Asia/Jakarta");
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<!-- BEGIN HEAD -->
<head>
<meta charset="utf-8"/>
<title>AuksienOnline | Detail</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="" name="description"/>
<meta content="" name="author"/>
<meta name="MobileOptimized" content="320">
<!-- BEGIN GLOBAL MANDATORY STYLES -->
<link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/uniform/css/uniform.default.css" rel="stylesheet" type="text/css"/>
<!-- END GLOBAL MANDATORY STYLES -->
<!-- BEGIN PAGE LEVEL PLUGIN STYLES -->
<link href="assets/plugins/bootstrap-daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/fullcalendar/fullcalendar/fullcalendar.css" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/jqvmap/jqvmap/jqvmap.css" rel="stylesheet" type="text/css"/>
<!-- END PAGE LEVEL PLUGIN STYLES -->
<!-- BEGIN THEME STYLES -->
<link href="assets/css/style-conquer.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/style.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/style-responsive.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/plugins.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/pages/tasks.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/themes/default.css" rel="stylesheet" type="text/css" id="style_color"/>
<link href="assets/css/custom.css" rel="stylesheet" type="text/css"/>
<style type="text/css">
	.hide {display: none;}
</style>
<!-- END THEME STYLES -->
<link rel="shortcut icon" href=""/>
<style>
.page-content {min-width:0;overflow-x:auto;overflow-wrap:anywhere}
.page-content img {max-width:100%;object-fit:contain}
.page-content a:focus-visible, .page-sidebar a:focus-visible {outline:3px solid #de8427}
@media(max-width:700px){.page-content h1{font-size:1.5em}.page-content img{max-height:250px}.page-content .input-large{max-width:100%}}
</style>
</head>
<!-- END HEAD -->
<!-- BEGIN BODY -->
<body class="page-header-fixed">
<!-- BEGIN HEADER -->
<div class="header navbar navbar-fixed-top">
	<!-- BEGIN TOP NAVIGATION BAR -->
	<div class="header-inner">
		<a href="home.php" style="color:white;font-size:20px;line-height:42px;padding-left:16px">Auksien Online</a>
		<!-- END LOGO -->
		<!-- BEGIN RESPONSIVE MENU TOGGLER -->
		<a href="javascript:;" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
		<img src="assets/img/menu-toggler.png" alt=""/>
		</a>
		<!-- END RESPONSIVE MENU TOGGLER -->
		<!-- BEGIN TOP NAVIGATION MENU -->

		<!-- END TOP NAVIGATION MENU -->
	</div>
	<!-- END TOP NAVIGATION BAR -->
</div>
<!-- END HEADER -->
<div class="clearfix">
</div>
<!-- BEGIN CONTAINER -->
<div class="page-container">
	<!-- BEGIN SIDEBAR -->
	<div class="page-sidebar-wrapper">
		<div class="page-sidebar navbar-collapse collapse">
			<!-- BEGIN SIDEBAR MENU -->
			<!-- DOC: for circle icon style menu apply page-sidebar-menu-circle-icons class right after sidebar-toggler-wrapper -->
			<ul class="page-sidebar-menu">
				<li class="sidebar-toggler-wrapper">
					<!-- BEGIN SIDEBAR TOGGLER BUTTON -->
					<div class="sidebar-toggler">
					</div>
					<div class="clearfix">
					</div>
					<!-- BEGIN SIDEBAR TOGGLER BUTTON -->
				</li>
				
				<li class="start active ">
					<a href="home.php">
					<i class="icon-home"></i>
					<span class="title">Dashboard</span>
					<span class="selected"></span>
					</a>
				</li>
				<li >
					<a href="add.php">
					<i class="fa fa-plus"></i>
					<span class="title">Add Item</span>
					</a>
				</li>
				<li>
					<a href="process/login_process.php?action=logout">
					<i class="fa fa-level-down"></i>
					<span class="title">Log Out</span>
					</a>
				</li>
			</ul>
			<!-- END SIDEBAR MENU -->
		</div>
	</div>
	<!-- END SIDEBAR -->
	<!-- BEGIN CONTENT -->
	<div class="page-content-wrapper">
		<div class="page-content">
			<?php
				$sql = "select items.iditem, items.iduser_owner, users.name as owner, items.name, items.date_posting, items.price_initial, items.status, items.image_extension from items INNER JOIN users on items.iduser_owner = users.iduser where iditem=?";
						$stmt = $mysqli->prepare($sql);
						$stmt->bind_param("s", $iditem);
						$stmt->execute();
						$result = $stmt->get_result();
						
						if($row = $result->fetch_assoc()) 
						{
							echo "<h3>".htmlspecialchars($row['name'])."</h3>";
							echo "Pemilik : <b>".htmlspecialchars($row['owner'])."</b>";
							echo "<br>";
							echo "Nilai Awal Bid : Rp. ".number_format($row['price_initial']);
							echo "<br>";
							echo "Tanggal Postingan : ".$row['date_posting'];
							echo "<br>";
							echo "Status : ".$row['status'];
							echo "<p><img style='height:400px; width:400px; border:3px solid black;' src='folder_item/".htmlspecialchars($row['name']).".".htmlspecialchars($row['image_extension'])."'' alt='".htmlspecialchars($row['name'])."'></p>";

							$sql2 = "select * from biddings where iditem=? ORDER BY price_offer DESC";
							$stmt = $mysqli->prepare($sql2);
							$stmt->bind_param("i", $iditem);
							$stmt->execute();
							$result2 = $stmt->get_result();
							
							echo "<br><br>";
							echo "<h1>List Bidding</h1>";
							echo "<table class='table'>";
							echo "<thead><tr><th>Nama</th><th>Bid</th><th>Winner</th></tr></thead>";
							$firstBid = true;
                            while ($row2 = $result2->fetch_assoc())
							{
								echo "<tbody><tr>";
								echo "<td>".htmlspecialchars($row2['iduser'])."</td>";
								echo "<td>".number_format($row2['price_offer'])."</td>";
								if($row['iduser_owner'] === $_SESSION['mylogin_userid']) {
									if($row['status'] == "SOLD") {
										if($row2['is_winner'] == 1) {
											echo "<td><b>Winner</b></td>";
										} else {
											echo "<td></td>";
										}
									 } elseif ($firstBid && $row['status'] === 'OPEN') {
                                        $firstBid = false;
                                        echo "<td><form id='frmWin' method='POST' action='process/detail_process.php?iditem=".$row['iditem']."&iduser_owner=".rawurlencode($row2['iduser'])."&price_initial=".$row['price_initial']."'><input class='btn btn-info btn-xs' type='submit' name='btnWin' value='Win'></form></td>";
									}
								} else {
									if($row['status'] == "SOLD") {
										if($row2['is_winner'] == 1) {
											echo "<td><b>Winner</b></td>";
										}
										else {
											echo "<td>Lost</td>";
										}
									} else {
										echo "<td>Waiting for result</td>";
									}
								}
								echo "</tr>";
							}
							echo "</tbody></table>";
						}
						else { exit('Item not found.'); }
                        $mysqli->close();
            ?>
        <?php if ($row['status'] === 'OPEN' && $row['iduser_owner'] !== $idoffer): ?>
        <form class="form-group" id="frmBid" method="POST" action="detail.php?iditem=<?=$iditem?>">

		<div>
			<label>Penawaran :</label>
			<div class="input-icon left input-large margin-top-10">
				<i class="fa fa-money"></i>
				<input class="form-control input-large" type="number" name="bid" min="1" max="1000000000" placeholder="Place your bid"><br>
			</div>
		</div>
		<?php echo "<p style='color:red; font-weight: bold;'>".$msg."</p>"; ?>
		<input class="btn btn-info" type="submit" name="submit" value="Bid">
		</form>
        <?php endif; ?>
		<a class="btn btn-default" href="home.php">Back To Home</a>

	
		</div>
	</div>
	<!-- END CONTENT -->
</div>
<!-- END CONTAINER -->
<!-- BEGIN FOOTER -->
<div class="footer">
	<div class="footer-inner">
		 2020 &copy; Template By MRYY.
	</div>
	<div class="footer-tools">
		<span class="go-top">
		<i class="fa fa-angle-up"></i>
		</span>
	</div>
</div>
<!-- END FOOTER -->
<!-- BEGIN JAVASCRIPTS(Load javascripts at bottom, this will reduce page load time) -->
<!-- BEGIN CORE PLUGINS -->
<script src="assets/plugins/jquery-1.11.0.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery-migrate-1.2.1.min.js" type="text/javascript"></script>
<!-- IMPORTANT! Load jquery-ui-1.10.3.custom.min.js before bootstrap.min.js to fix bootstrap tooltip conflict with jquery ui tooltip -->
<script src="assets/plugins/jquery-ui/jquery-ui-1.10.3.custom.min.js" type="text/javascript"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/plugins/bootstrap-hover-dropdown/bootstrap-hover-dropdown.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery.blockui.min.js" type="text/javascript"></script>
<script src="assets/plugins/uniform/jquery.uniform.min.js" type="text/javascript"></script>
<!-- END CORE PLUGINS -->
<!-- END PAGE LEVEL PLUGINS -->
<!-- BEGIN PAGE LEVEL SCRIPTS -->
<script src="assets/scripts/app.js" type="text/javascript"></script>
<!-- END PAGE LEVEL SCRIPTS -->
<script>
jQuery(document).ready(function() {    
   App.init(); // initlayout and core plugins
});
</script>
<!-- END JAVASCRIPTS -->
</body>
<!-- END BODY -->
</html>
