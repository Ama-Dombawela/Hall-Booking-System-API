<?php
require_once '../../layout/header.php';
require_once '../../config/api.php';


// Helper: convert different API shapes into a plain hall array.
function hallRows(array $response): array
{
	$data = $response['data'] ?? [];

	if (!empty($response['success']) === false) {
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

// Helper: safely read booleans and text values from hall records.
function hallValue(array $hall, string $key, $default = '')
{
	return $hall[$key] ?? $default;
}

function boolBadgeValue($value): bool
{
	if (is_bool($value)) {
		return $value;
	}

	return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'active'], true);
}

$response = Api::get('/production/hall/get/all/active', true);
$halls = hallRows($response);

$successMessage = $_GET['success'] ?? '';
$errorMessage = $_GET['error'] ?? '';

if (!$response['success'] && $errorMessage === '') {
	$responseData = is_array($response['data']) ? $response['data'] : [];
	$errorMessage = $responseData['message'] ?? $responseData['error'] ?? 'Unable to load halls.';
}
?>

<div class="container py-4">
	<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
		<div>
			<h1 class="h3 mb-1">Hall List</h1>
			<p class="text-muted mb-0">Manage halls for the booking system.</p>
		</div>
		<a href="saveHall.php" class="btn btn-primary mt-3 mt-md-0">Add New Hall</a>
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
							<th>Name</th>
							<th>Location</th>
							<th>Capacity</th>
							<th>Projector</th>
							<th>AC</th>
							<th>Whiteboard</th>
							<th>Status</th>
							<th class="text-end">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($halls)): ?>
							<?php foreach ($halls as $hall): ?>
								<?php
								$id = (string) hallValue($hall, 'id', hallValue($hall, 'hallId', hallValue($hall, 'uuid', hallValue($hall, 'hall_id', ''))));
								$statusValue = hallValue($hall, 'status', hallValue($hall, 'isActive', false));
								$isActive = boolBadgeValue($statusValue);
								?>
								<tr>
									<td><?php echo htmlspecialchars((string) hallValue($hall, 'name'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars((string) hallValue($hall, 'location'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars((string) hallValue($hall, 'capacity'), ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo boolBadgeValue(hallValue($hall, 'hasProjector')) ? '&#9989;' : '&#10060;'; ?></td>
									<td><?php echo boolBadgeValue(hallValue($hall, 'hasAc')) ? '&#9989;' : '&#10060;'; ?></td>
									<td><?php echo boolBadgeValue(hallValue($hall, 'hasWhiteboard')) ? '&#9989;' : '&#10060;'; ?></td>
									<td>
										<?php if ($isActive): ?>
											<span class="badge bg-success">Active</span>
										<?php else: ?>
											<span class="badge bg-danger">Inactive</span>
										<?php endif; ?>
									</td>
									<td class="text-end">
										<a href="updateHall.php?id=<?php echo urlencode($id); ?>" class="btn btn-sm btn-outline-primary">Update</a>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr>
								<td colspan="8" class="text-center text-muted py-5">No halls found.</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php require_once '../../layout/footer.php'; ?>
