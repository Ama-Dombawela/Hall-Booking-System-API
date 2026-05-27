<?php
require_once '../../layout/header.php';
require_once '../../config/api.php';

$bookingId = trim($_GET['id'] ?? '');
$statusParam = trim($_GET['status'] ?? '');

if ($bookingId === '' || ($statusParam !== 'true' && $statusParam !== 'false')) {
	header('Location: BookingList.php?error=Invalid+booking+status+request');
	exit;
}

$payload = [
	'id' => $bookingId,
	'status' => $statusParam === 'true',
	'updatedAt' => date('Y-m-d\TH:i:s'),
];

$response = Api::post('/production/booking/update/status', $payload, true);

if (!empty($response['success'])) {
	header('Location: BookingList.php?success=Booking+status+updated');
	exit;
}

$responseData = is_array($response['data']) ? $response['data'] : [];
$errorText = $responseData['message'] ?? $responseData['error'] ?? 'Something went wrong';
header('Location: BookingList.php?error=' . urlencode($errorText));
exit;
