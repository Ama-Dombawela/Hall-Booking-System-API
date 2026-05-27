<?php
require_once '../../layout/header.php';
require_once '../../config/api.php';

$errorMessage = $_GET['error'] ?? '';

// Keep the form values so the user does not retype everything after validation errors.
$name = '';
$location = '';
$capacity = '';
$hasProjector = false;
$hasAc = false;
$hasWhiteboard = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name'] ?? '');
	$location = trim($_POST['location'] ?? '');
	$capacity = (int) ($_POST['capacity'] ?? 0);
	$hasProjector = isset($_POST['hasProjector']);
	$hasAc = isset($_POST['hasAc']);
	$hasWhiteboard = isset($_POST['hasWhiteboard']);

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
		header('Location: saveHall.php?error=Please+fill+all+required+fields');
		exit;
	}

	// Build the payload exactly as the API expects.
	$payload = [
    'name'          => $name,
    'description'   => $description !== '' ? $description : 'General hall',
    'location'      => $location,
    'capacity'      => (int) $_POST['capacity'],
    'hasProjector'  => isset($_POST['hasProjector']),
    'hasAc'         => isset($_POST['hasAc']),
    'hasWhiteboard' => isset($_POST['hasWhiteboard']),
];

	$response = Api::post('/production/hall/save', $payload, true);

	if (!empty($response['success'])) {
		header('Location: HallList.php?success=Hall+created+successfully');
		exit;
	}

	header('Location: HallList.php?error=Something+went+wrong');
	exit;
}
?>

<div class="container py-4">
	<div class="row justify-content-center">
		<div class="col-12 col-lg-8 col-xl-7">
			<div class="card shadow-sm">
				<div class="card-body p-4 p-md-5">
					<h1 class="h4 mb-4">Create New Hall</h1>

					<?php if ($errorMessage !== ''): ?>
						<div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
					<?php endif; ?>

					<form method="POST" action="saveHall.php" id="saveHallForm" novalidate>
						<div class="mb-3">
							<label class="form-label" for="name">Name</label>
							<input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Name is required and must be at least 3 characters.</div>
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

						<div class="form-check mb-4">
							<input class="form-check-input" type="checkbox" id="hasWhiteboard" name="hasWhiteboard" <?php echo $hasWhiteboard ? 'checked' : ''; ?>>
							<label class="form-check-label" for="hasWhiteboard">Has Whiteboard</label>
						</div>

						<div class="d-flex gap-2">
							<button type="submit" class="btn btn-primary">Save Hall</button>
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
// Simple client-side validation for empty fields.
(function () {
	const form = document.getElementById('saveHallForm');
	const nameInput = document.getElementById('name');
	const locationInput = document.getElementById('location');
	const capacityInput = document.getElementById('capacity');

	function toggleInvalid(input, valid) {
		input.classList.toggle('is-invalid', !valid);
	}

	function validateForm() {
		let valid = true;

		const nameValid = nameInput.value.trim().length >= 3;
		const locationValid = locationInput.value.trim() !== '';
		const capacityValid = parseInt(capacityInput.value, 10) > 0;

		toggleInvalid(nameInput, nameValid);
		toggleInvalid(locationInput, locationValid);
		toggleInvalid(capacityInput, capacityValid);

		valid = valid && nameValid && locationValid && capacityValid;
		return valid;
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
