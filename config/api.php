<?php

class Api
{
	private const BASE_URL = 'http://203.94.72.18/trainee/api';

	private static function request(string $method, string $endpoint, ?array $data = null, bool $auth = false): array
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$url = rtrim(self::BASE_URL, '/') . '/' . ltrim($endpoint, '/');
		$ch = curl_init($url);

		$headers = ['Accept: application/json'];
		if ($data !== null) {
			$headers[] = 'Content-Type: application/json';
		}

		if ($auth && !empty($_SESSION['jwt'])) {
			$headers[] = 'Authorization: Bearer ' . trim($_SESSION['jwt']);
		}

		$options = [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_HTTPHEADER => $headers,
			CURLOPT_CUSTOMREQUEST => strtoupper($method),
		];

		if ($data !== null) {
			$options[CURLOPT_POSTFIELDS] = json_encode($data, JSON_UNESCAPED_SLASHES);
		}

		curl_setopt_array($ch, $options);

		$responseBody = curl_exec($ch);
		$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

		if ($responseBody === false) {
			$error = curl_error($ch);
			curl_close($ch);

			return [
				'success' => false,
				'status' => 0,
				'data' => ['message' => $error ?: 'cURL request failed'],
			];
		}

		curl_close($ch);

		$decoded = json_decode($responseBody, true);
		$responseData = json_last_error() === JSON_ERROR_NONE ? $decoded : $responseBody;

		return [
			'success' => $status >= 200 && $status < 300,
			'status' => $status,
			'data' => $responseData,
		];
	}

	public static function post(string $endpoint, array $data, bool $auth = false): array
	{
		return self::request('POST', $endpoint, $data, $auth);
	}

	public static function get(string $endpoint, bool $auth = false): array
	{
		return self::request('GET', $endpoint, null, $auth);
	}
}
