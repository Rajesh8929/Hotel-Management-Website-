<?php

header('Content-Type: application/json; charset=utf-8');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}


$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}


$room_slug = trim($input['room_slug'] ?? '');
$room_name = trim($input['room_name'] ?? '');
$price = (int)($input['price'] ?? 0);
$guest_name = trim($input['guest_name'] ?? '');
$guest_email = trim($input['guest_email'] ?? '');
$checkin = trim($input['checkin'] ?? '');
$checkout = trim($input['checkout'] ?? '');
$adults = isset($input['adults']) ? (int)$input['adults'] : 1;
$children = isset($input['children']) ? (int)$input['children'] : 0;
$notes = trim($input['notes'] ?? '');

$errors = [];

if ($room_slug === '' || $room_name === '') $errors[] = 'Room information missing.';
if ($guest_name === '') $errors[] = 'Guest name is required.';
if ($guest_email === '' || !filter_var($guest_email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (!$checkin || !strtotime($checkin)) $errors[] = 'Valid check-in date required.';
if (!$checkout || !strtotime($checkout)) $errors[] = 'Valid check-out date required.';
if (strtotime($checkin) >= strtotime($checkout)) $errors[] = 'Check-out must be after check-in.';
if ($price <= 0) $errors[] = 'Invalid price.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Validation failed.', 'errors' => $errors]);
    exit;
}

require_once 'db_config.php';

try {
    $stmt = $pdo->prepare('
        INSERT INTO bookings (room_slug, room_name, price, guest_name, guest_email, checkin, checkout, adults, children, notes)
        VALUES (:room_slug, :room_name, :price, :guest_name, :guest_email, :checkin, :checkout, :adults, :children, :notes)
    ');

    $stmt->execute([
        ':room_slug' => $room_slug,
        ':room_name' => $room_name,
        ':price' => $price,
        ':guest_name' => $guest_name,
        ':guest_email' => $guest_email,
        ':checkin' => $checkin,
        ':checkout' => $checkout,
        ':adults' => $adults,
        ':children' => $children,
        ':notes' => $notes,
    ]);

    $bookingId = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Booking saved successfully.',
        'booking_id' => $bookingId
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error saving booking.']);
}
