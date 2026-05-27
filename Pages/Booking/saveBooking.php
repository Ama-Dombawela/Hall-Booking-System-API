<?php
require_once '../../layout/header.php';
require_once '../../config/api.php';

// Load active halls for the dropdown.
function hallRows(array $response): array
{
	$data = $response['data'] ?? [];

	if (!$response['success']) {
		return [];
	}

	if (is_string($data)) {
		$decoded = json_decode($data, true);
		if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
			$data = $decoded;
		}
	}

	if (isset($data['data']) && is_array($data['data'])) {
		return $data['data'];
	}

	if (isset($data['result']) && is_array($data['result'])) {
		return $data['result'];
	}

	if (is_array($data) && array_is_list($data)) {
		return $data;
	}

	return [];
}

function hallValue(array $hall, string $key, $default = '')
{
	return $hall[$key] ?? $default;
}

$hallResponse = Api::get('/production/hall/get/all/active', true);
$halls = hallRows($hallResponse);

$errorMessage = $_GET['error'] ?? '';

$bookingFor = '';
$reservedDate = '';
$startTime = '';
$expectedParticipants = '';
$specialRequirements = '';
$hallId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$bookingFor = trim($_POST['bookingFor'] ?? '');
	$reservedDate = trim($_POST['reservedDate'] ?? '');
	$startTime = trim($_POST['startTime'] ?? '');
	$expectedParticipants = (int) ($_POST['expectedParticipants'] ?? 0);
	$specialRequirements = trim($_POST['specialRequirements'] ?? '');
	$hallId = trim($_POST['hallId'] ?? '');

	$hasError = false;
	$today = date('Y-m-d');

	if ($bookingFor === '') {
		$hasError = true;
	}

	if ($reservedDate === '' || $reservedDate < $today) {
		$hasError = true;
	}

	if ($startTime === '') {
		$hasError = true;
	}

	if ($expectedParticipants <= 0) {
		$hasError = true;
	}

	if ($hallId === '') {
		$hasError = true;
	}

	if ($hasError) {
		header('Location: saveBooking.php?error=Please+fill+all+required+fields');
		exit;
	}

	$payload = [
		'bookingFor' => $bookingFor,
		'reservedDate' => $reservedDate,
		'startTime' => $startTime,
		'expectedParticipants' => (int) $_POST['expectedParticipants'],
		'specialRequirements' => $specialRequirements,
		'hall' => ['id' => $hallId],
		'requestedBy' => ['userId' => $_SESSION['userId'] ?? ''],
		'createdAt' => date('Y-m-d\TH:i:s'),
	];

	$response = Api::post('/production/booking/save', $payload, true);

	if (!empty($response['success'])) {
		header('Location: BookingList.php?success=Booking+created+successfully');
		exit;
	}

	$responseData = is_array($response['data']) ? $response['data'] : [];
	$errorText = $responseData['message'] ?? $responseData['error'] ?? 'Something went wrong';
	header('Location: BookingList.php?error=' . urlencode($errorText));
	exit;
}
?>

<div class="container py-4">
	<div class="row justify-content-center">
		<div class="col-12 col-lg-8 col-xl-7">
			<div class="card shadow-sm">
				<div class="card-body p-4 p-md-5">
					<h1 class="h4 mb-4">Create New Booking</h1>

					<?php if ($errorMessage !== ''): ?>
						<div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
					<?php endif; ?>

					<?php if (!$hallResponse['success'] && empty($halls)): ?>
						<div class="alert alert-warning">Unable to load active halls.</div>
					<?php endif; ?>

					<form method="POST" action="saveBooking.php" id="saveBookingForm" novalidate>
						<div class="mb-3">
							<label class="form-label" for="bookingFor">Booking For</label>
							<input type="text" class="form-control" id="bookingFor" name="bookingFor" value="<?php echo htmlspecialchars($bookingFor, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Booking for is required.</div>
						</div>

						<div class="mb-3">
							<label class="form-label" for="reservedDate">Reserved Date</label>
							<input type="date" class="form-control" id="reservedDate" name="reservedDate" value="<?php echo htmlspecialchars($reservedDate, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Reserved date is required and cannot be past date.</div>
						</div>

						<div class="mb-3">
							<label class="form-label" for="startTime">Start Time</label>
							<input type="time" class="form-control" id="startTime" name="startTime" value="<?php echo htmlspecialchars($startTime, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Start time is required.</div>
						</div>

						<div class="mb-3">
							<label class="form-label" for="expectedParticipants">Expected Participants</label>
							<input type="number" class="form-control" id="expectedParticipants" name="expectedParticipants" value="<?php echo htmlspecialchars((string) $expectedParticipants, ENT_QUOTES, 'UTF-8'); ?>" required>
							<div class="invalid-feedback">Expected participants must be greater than 0.</div>
						</div>

						<div class="mb-3">
							<label class="form-label" for="hallId">Hall</label>
							<select class="form-select" id="hallId" name="hallId" required>
								<option value="">Select hall</option>
								<?php foreach ($halls as $hall): ?>
									<?php $value = (string) hallValue($hall, 'id', hallValue($hall, 'hallId', '')); ?>
									<option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $hallId === $value ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars((string) hallValue($hall, 'name'), ENT_QUOTES, 'UTF-8'); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<div class="invalid-feedback">Hall is required.</div>
						</div>

						<div class="mb-4">
							<label class="form-label" for="specialRequirements">Special Requirements</label>
							<textarea class="form-control" id="specialRequirements" name="specialRequirements" rows="3"><?php echo htmlspecialchars($specialRequirements, ENT_QUOTES, 'UTF-8'); ?></textarea>
						</div>

						<div class="d-flex gap-2">
							<button type="submit" class="btn btn-primary">Save Booking</button>
							<a href="BookingList.php" class="btn btn-secondary">Cancel</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="../../assets/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
	const form = document.getElementById('saveBookingForm');
	const bookingFor = document.getElementById('bookingFor');
	const reservedDate = document.getElementById('reservedDate');
	const startTime = document.getElementById('startTime');
	const expectedParticipants = document.getElementById('expectedParticipants');
	const hallId = document.getElementById('hallId');

	function setInvalid(input, valid) {
		input.classList.toggle('is-invalid', !valid);
	}

	function validate() {
		const today = new Date();
		today.setHours(0, 0, 0, 0);
		const chosenDate = reservedDate.value ? new Date(reservedDate.value) : null;
		const bookingForValid = bookingFor.value.trim() !== '';
		const dateValid = chosenDate && chosenDate >= today;
		const timeValid = startTime.value.trim() !== '';
		const participantsValid = parseInt(expectedParticipants.value, 10) > 0;
		const hallValid = hallId.value.trim() !== '';

		setInvalid(bookingFor, bookingForValid);
		setInvalid(reservedDate, dateValid);
		setInvalid(startTime, timeValid);
		setInvalid(expectedParticipants, participantsValid);
		setInvalid(hallId, hallValid);

		return bookingForValid && dateValid && timeValid && participantsValid && hallValid;
	}

	[bookingFor, reservedDate, startTime, expectedParticipants, hallId].forEach(function (input) {
		input.addEventListener('input', validate);
		input.addEventListener('change', validate);
	});

	form.addEventListener('submit', function (event) {
		if (!validate()) {
			event.preventDefault();
		}
	});
})();
</script>

<?php require_once '../../layout/footer.php'; ?>