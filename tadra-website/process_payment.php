<?php
// filepath: /Applications/MAMP/htdocs/tadra-website/process_payment.php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['process_payment'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

$bookingRef      = $_POST['booking_reference'] ?? null;
$paymentMethod   = $_POST['payment_method'] ?? null;
$amount          = $_POST['amount'] ?? null;
$currency        = $_POST['currency'] ?? 'USD';
$reservationRaw  = $_POST['reservation_data'] ?? null;
$reservationData = $reservationRaw ? json_decode($reservationRaw, true) : null;

if (!$bookingRef || !$paymentMethod || !$amount) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Missing required payment data']);
    exit;
}

try {
    $host = 'localhost';
    $port = 8889;      // MAMP default
    $dbname = 'schema';
    $username = 'root';
    $password = 'root';

    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->beginTransaction();

    // Find reservation by booking_reference
    $stmt = $pdo->prepare("SELECT id FROM reservations WHERE booking_reference = ? FOR UPDATE");
    $stmt->execute([$bookingRef]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);

    // If not exists, insert reservation (using posted reservation_data)
    if (!$res) {
        if (!$reservationData || !isset($reservationData['guest_name'], $reservationData['email'], $reservationData['phone'], $reservationData['check_in'], $reservationData['check_out'], $reservationData['room_type'])) {
            $pdo->rollBack();
            http_response_code(422);
            echo json_encode(['success' => false, 'error' => 'Missing reservation_data to insert']);
            exit;
        }

        $insRes = $pdo->prepare("
            INSERT INTO reservations (
                booking_reference, guest_name, email, phone,
                check_in, check_out, room_type, room_preference,
                num_adults, num_children, special_requests,
                total_price, status
            ) VALUES (
                :booking_reference, :guest_name, :email, :phone,
                :check_in, :check_out, :room_type, :room_preference,
                :num_adults, :num_children, :special_requests,
                :total_price, 'confirmed'
            )
        ");
        $insRes->execute([
            ':booking_reference' => $bookingRef,
            ':guest_name'        => $reservationData['guest_name'],
            ':email'             => $reservationData['email'],
            ':phone'             => $reservationData['phone'],
            ':check_in'          => $reservationData['check_in'],
            ':check_out'         => $reservationData['check_out'],
            ':room_type'         => $reservationData['room_type'],
            ':room_preference'   => $reservationData['room_preference'] ?? 'No Preference',
            ':num_adults'        => $reservationData['num_adults'] ?? 1,
            ':num_children'      => $reservationData['num_children'] ?? 0,
            ':special_requests'  => $reservationData['special_requests'] ?? null,
            ':total_price'       => $reservationData['total_price'] ?? $amount
        ]);
        $reservationId = (int)$pdo->lastInsertId();
    } else {
        $reservationId = (int)$res['id'];
        // Confirm reservation on successful payment
        $pdo->prepare("UPDATE reservations SET status = 'confirmed' WHERE id = ?")->execute([$reservationId]);
    }

    // Simulate gateway reference
    $gatewayRef = 'PAY-' . strtoupper(bin2hex(random_bytes(6)));

    // Insert payment record
    $insPay = $pdo->prepare("
        INSERT INTO payments (
            reservation_id, booking_reference, amount, currency,
            method, gateway_reference, status, paid_at
        ) VALUES (
            :reservation_id, :booking_reference, :amount, :currency,
            :method, :gateway_reference, 'paid', NOW()
        )
    ");
    $insPay->execute([
        ':reservation_id'   => $reservationId,
        ':booking_reference'=> $bookingRef,
        ':amount'           => $amount,
        ':currency'         => $currency,
        ':method'           => $paymentMethod,
        ':gateway_reference'=> $gatewayRef
    ]);

    $pdo->commit();
    echo json_encode(['success' => true, 'payment_reference' => $gatewayRef]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Payment processing error']);
}