<?php
require_once '../../layout/header.php';
require_once '../../config/api.php';

$id = trim($_GET['id'] ?? '');

if ($id === '') {
	header('Location: HallList.php?error=Hall+ID+is+required');
	exit;
}

// Load the existing hall so the form can be pre-filled.
$hallResponse = Api::get('/production/hall/get/one/' . $id, true);
$hallData = [];

if (!empty($hallResponse['data']['data']) && is_array($hallResponse['data']['data'])) {
	$hallData = $hallResponse['data']['data'];
} elseif (!empty($hallResponse['data']['result']) && is_array($hallResponse['data']['result'])) {
	$hallData = $hallResponse['data']['result'];
} elseif (is_array($hallResponse['data'])) {
	$hallData = $hallResponse['data'];
}

$errorMessage = $_GET['error'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$location = trim($_POST['location'] ?? '');
	$capacity = (int) ($_POST['capacity'] ?? 0);
	$hasProjector = isset($_POST['hasProjector']);
	$hasAc = isset($_POST['hasAc']);
	$hasWhiteboard = isset($_POST['hasWhiteboard']);
	$status = isset($_POST['status']);

	$hasError = false;

	if ($name === '' || strlen($name) < 3) {
		$hasError = true;
	}

	if ($location === '') {
		$hasError = true;
	}

	if ($capacity <= 0) {
		$hasError = true;
	}

	if ($hasError) {
		header('Location: updateHall.php?id=' . urlencode($id) . '&error=Please+fill+all+required+fields');
		exit;
	}

	// Build the update payload exactly as requested.
	$description = $description === '' ? '-' : $description;
	$payload = [
		'id' => $id,
		'hallId' => $id,
		'bookingId' => $id,
		'name' => $name,
		'description' => $description,
		'location' => $location,
		'capacity' => (int) $_POST['capacity'],
		'hasProjector' => isset($_POST['hasProjector']),
		'hasAc' => isset($_POST['hasAc']),
		'hasWhiteboard' => isset($_POST['hasWhiteboard']),
		'status' => isset($_POST['status']),
	];

	$response = Api::post('/production/hall/update', $payload, true);

	if (!empty($response['success'])) {
		header('Location: HallList.php?success=Hall+updated+successfully');
		exit;
	}

	header('Location: HallList.php?error=Something+went+wrong');
	exit;
}

$name = $hallData['name'] ?? '';
$description = $hallData['description'] ?? '';
$location = $hallData['location'] ?? '';
$capacity = $hallData['capacity'] ?? '';
$hasProjector = !empty($hallData['hasProjector']);
$hasAc = !empty($hallData['hasAc']);
$hasWhiteboard = !empty($hallData['hasWhiteboard']);
$status = !empty($hallData['status']);
?>

<div class="container py-4">
	<div class="row justify-content-center">
		<div class="col-12 col-lg-8 col-xl-7">
			<div class="card shadow-sm">
				<div class="card-body p-4 p-md-5">
					<h1 class="h4 mb-4">Update Hall</h1>

					<?php if ($errorMessage !== ''): ?>
						<div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
					<?php endif; ?>

					<form method="POST" action="updateHall.php?id=<?php echo urlencode($id); ?>" id="updateHallForm" novalidate>
						<input type="hidden" name="id" value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">
						<div class="mb-3">
							<label class="form-label" for="name">Name</label>
							<input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Name is required and must be at least 3 characters.</div>
						</div>

						<div class="mb-3">
							<label class="form-label" for="description">Description</label>
							<textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>
						</div>

						<div class="mb-3">
							<label class="form-label" for="location">Location</label>
							<input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($location, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Location is required.</div>
						</div>

						<div class="mb-3">
							<label class="form-label" for="capacity">Capacity</label>
							<input type="number" class="form-control" id="capacity" name="capacity" value="<?php echo htmlspecialchars((string) $capacity, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Capacity must be greater than 0.</div>
						</div>

						<div class="form-check mb-2">
							<input class="form-check-input" type="checkbox" id="hasProjector" name="hasProjector" <?php echo $hasProjector ? 'checked' : ''; ?>>
							<label class="form-check-label" for="hasProjector">Has Projector</label>
						</div>

						<div class="form-check mb-2">
							<input class="form-check-input" type="checkbox" id="hasAc" name="hasAc" <?php echo $hasAc ? 'checked' : ''; ?>>
							<label class="form-check-label" for="hasAc">Has AC</label>
						</div>

						<div class="form-check mb-2">
							<input class="form-check-input" type="checkbox" id="hasWhiteboard" name="hasWhiteboard" <?php echo $hasWhiteboard ? 'checked' : ''; ?>>
							<label class="form-check-label" for="hasWhiteboard">Has Whiteboard</label>
						</div>

						<div class="form-check mb-4">
							<input class="form-check-input" type="checkbox" id="status" name="status" <?php echo $status ? 'checked' : ''; ?>>
							<label class="form-check-label" for="status">Active status</label>
						</div>

						<div class="d-flex gap-2">
							<button type="submit" class="btn btn-success">Update Hall</button>
							<a href="HallList.php" class="btn btn-secondary">Cancel</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="../../assets/js/bootstrap.bundle.min.js"></script>
<script>
// Simple client-side validation for empty required fields.
(function () {
	const form = document.getElementById('updateHallForm');
	const nameInput = document.getElementById('name');
	const locationInput = document.getElementById('location');
	const capacityInput = document.getElementById('capacity');

	function toggleInvalid(input, valid) {
		input.classList.toggle('is-invalid', !valid);
	}

	function validateForm() {
		const nameValid = nameInput.value.trim().length >= 3;
		const locationValid = locationInput.value.trim() !== '';
		const capacityValid = parseInt(capacityInput.value, 10) > 0;

		toggleInvalid(nameInput, nameValid);
		toggleInvalid(locationInput, locationValid);
		toggleInvalid(capacityInput, capacityValid);

		return nameValid && locationValid && capacityValid;
	}

	[nameInput, locationInput, capacityInput].forEach(function (input) {
		input.addEventListener('input', validateForm);
	});

	form.addEventListener('submit', function (event) {
		if (!validateForm()) {
			event.preventDefault();
		}
	});
})();
</script>

<?php require_once '../../layout/footer.php'; ?>
