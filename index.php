<?php

require_once 'layout/header.php';
require_once 'config/Api.php';



$username = htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hall Booking System | Dashboard</title>
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
	<div class="container py-5">
		<div class="d-flex justify-content-between align-items-center mb-4">
			<div>
				<h1 class="h3 mb-1">Dashboard</h1>
				<p class="text-muted mb-0">Welcome, <?php echo $username; ?></p>
			</div>
		</div>

		<div class="row g-4 justify-content-center">
			<div class="col-12 col-md-6 col-lg-5">
				<div class="card shadow h-100">
					<div class="card-body p-4">
						<h2 class="h4 mb-3">Halls</h2>
						<p class="text-muted mb-4">Manage hall records, availability, and hall details.</p>
						<a href="Pages/hall/HallList.php" class="btn btn-primary w-100">Open</a>
					</div>
				</div>
			</div>

			<div class="col-12 col-md-6 col-lg-5">
				<div class="card shadow h-100">
					<div class="card-body p-4">
						<h2 class="h4 mb-3">Bookings</h2>
						<p class="text-muted mb-4">View and manage bookings from the dashboard.</p>
						<a href="Pages/Booking/BookingList.php" class="btn btn-primary w-100">Open</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php

require_once "./layout/footer.php";

?>