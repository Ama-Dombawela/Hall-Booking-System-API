<?php
require_once '../../layout/header.php';
require_once '../../config/api.php';

// Convert different API response shapes into a plain booking array.
function bookingRows(array $response): array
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

// Safely read booking fields from the API response.
function bookingValue(array $booking, string $key, $default = '')
{
	return $booking[$key] ?? $default;
}

function bookingStatusBadge($value): array
{
	if ($value === null || $value === '') {
		return ['class' => 'bg-warning text-dark', 'label' => 'Pending'];
	}

	if ($value === true || $value === 'true' || $value === 1 || $value === '1') {
		return ['class' => 'bg-success', 'label' => 'Confirmed'];
	}

	return ['class' => 'bg-danger', 'label' => 'Cancelled'];
}

$response = Api::get('/production/booking/get/all/bookings', true);
$bookings = bookingRows($response);

$successMessage = $_GET['success'] ?? '';
$errorMessage = $_GET['error'] ?? '';

if (!$response['success'] && $errorMessage === '') {
	$responseData = is_array($response['data']) ? $response['data'] : [];
	$errorMessage = $responseData['message'] ?? $responseData['error'] ?? 'Unable to load bookings.';
}
?>

<div class="container py-4">
	<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
		<div>
			<h1 class="h3 mb-1">Booking List</h1>
			<p class="text-muted mb-0">Manage bookings for halls.</p>
		</div>
		<a href="saveBooking.php" class="btn btn-primary mt-3 mt-md-0">Add New Booking</a>
	</div>

	<?php if(isset($_GET['success'])): ?>
		<div class="alert alert-success"><?php echo htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8'); ?></div>
	<?php endif; ?>
	<?php if($errorMessage !== ''): ?>
		<div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
	<?php endif; ?>

	<div class="card shadow-sm">
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-hover align-middle mb-0">
					<thead class="table-light">
						<tr>
							<th>Booking For</th>
							<th>Hall Name</th>
							<th>Reserved Date</th>
							<th>Start Time</th>
							<th>Expected Participants</th>
							<th>Special Requirements</th>
							<th>Status</th>
							<th class="text-end">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($bookings)): ?>
							<?php foreach ($bookings as $booking): ?>
								<?php
								$id = (string) bookingValue($booking, 'id', bookingValue($booking, 'bookingId', bookingValue($booking, 'uuid', '')));
								$statusValue = bookingValue($booking, 'status', null);
								$statusBadge = bookingStatusBadge($statusValue);
								$hallName = bookingValue($booking, 'hallName', bookingValue($booking, 'hall', []));
								if (is_array($hallName)) {
									$hallName = $hallName['name'] ?? $hallName['hallName'] ?? '';
								}
								?>
								<tr>
									<td><?php echo htmlspecialchars((string) bookingValue($booking, 'bookingFor'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars((string) $hallName, ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars((string) bookingValue($booking, 'reservedDate'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars((string) bookingValue($booking, 'startTime'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars((string) bookingValue($booking, 'expectedParticipants'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars((string) bookingValue($booking, 'specialRequirements'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><span class="badge <?php echo $statusBadge['class']; ?>"><?php echo $statusBadge['label']; ?></span></td>
									<td class="text-end">
										<a href="updateBooking.php?id=<?php echo urlencode($id); ?>" class="btn btn-sm btn-outline-primary">Update</a>
										<a href="updateStatus.php?id=<?php echo urlencode($id); ?>&status=true" class="btn btn-sm btn-outline-success ms-1">Confirm</a>
										<a href="updateStatus.php?id=<?php echo urlencode($id); ?>&status=false" class="btn btn-sm btn-outline-danger ms-1">Cancel</a>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr>
								<td colspan="8" class="text-center text-muted py-5">No bookings found.</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php require_once '../../layout/footer.php'; ?>