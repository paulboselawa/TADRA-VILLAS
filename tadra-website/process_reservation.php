<?php
session_start();

// Database connection - use schema.db
try {
    $host = 'localhost';
    $port = 8889;           // MAMP MySQL default
    $dbname = 'schema'; // use your DB name
    $username = 'root';
    $password = 'root';

    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['error'] = 'Database connection failed: ' . $e->getMessage();
    header('Location: reservations.php');
    exit;
}

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get reservation data
    $reservationData = null;
    
    if (isset($_POST['reservation_data'])) {
        // From payment form
        $reservationData = json_decode($_POST['reservation_data'], true);
        $paymentMethod = $_POST['payment_method'] ?? 'pending';
        
        if (!$reservationData) {
            echo json_encode(['error' => 'Invalid reservation data']);
            exit;
        }
        
        $data = $reservationData;
    } else {
        // From reservation form (direct or save_and_continue)
        $data = $_POST;
        $paymentMethod = 'pending';
    }
    
    if (!$data) {
        $_SESSION['error'] = 'No reservation data received';
        header('Location: reservations.php');
        exit;
    }
    
    // Validate required fields
    $required = ['guest_name', 'email', 'phone', 'check_in', 'check_out', 'room_type', 'total_price'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $error = "Missing required field: $field";
            $_SESSION['error'] = $error;
            header('Location: reservations.php');
            exit;
        }
    }

    try {
        // Check if this reservation already exists (for updates from payment)
        $existingReservation = null;
        if (isset($data['booking_reference'])) {
            $stmt = $pdo->prepare("SELECT id FROM reservations WHERE booking_reference = ?");
            $stmt->execute([$data['booking_reference']]);
            $existingReservation = $stmt->fetch();
        }

        if ($existingReservation) {
            // Update existing reservation
            $sql = "UPDATE reservations SET 
                guest_name = :guest_name,
                email = :email,
                phone = :phone,
                check_in = :check_in,
                check_out = :check_out,
                room_type = :room_type,
                room_preference = :room_preference,
                num_adults = :num_adults,
                num_children = :num_children,
                special_requests = :special_requests,
                total_price = :total_price,
                status = :status
                WHERE booking_reference = :booking_reference";
            $stmt = $pdo->prepare($sql);

            $status = isset($_POST['save_and_continue']) ? 'pending_payment'
                     : (isset($_POST['reservation_data']) ? 'confirmed' : 'confirmed');

            $stmt->execute([
                ':booking_reference' => $data['booking_reference'],
                ':guest_name' => $data['guest_name'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':check_in' => $data['check_in'],
                ':check_out' => $data['check_out'],
                ':room_type' => $data['room_type'],
                ':room_preference' => $data['room_preference'] ?? 'No Preference',
                ':num_adults' => $data['num_adults'] ?? 1,
                ':num_children' => $data['num_children'] ?? 0,
                ':special_requests' => $data['special_requests'] ?? null,
                ':total_price' => $data['total_price'],
                ':status' => $status
            ]);

            $reservationId = $existingReservation['id'];
        } else {
            // Insert new reservation
            $sql = "INSERT INTO reservations (
                booking_reference, guest_name, email, phone,
                check_in, check_out, room_type, room_preference,
                num_adults, num_children, special_requests,
                total_price, status
            ) VALUES (
                :booking_reference, :guest_name, :email, :phone,
                :check_in, :check_out, :room_type, :room_preference,
                :num_adults, :num_children, :special_requests,
                :total_price, :status
            )";
            $stmt = $pdo->prepare($sql);

            $bookingRef = $data['booking_reference'] ?? ('TDR' . time());
            $status = isset($_POST['save_and_continue']) ? 'pending_payment'
                     : (isset($_POST['reservation_data']) ? 'confirmed' : 'confirmed');

            $stmt->execute([
                ':booking_reference' => $bookingRef,
                ':guest_name' => $data['guest_name'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':check_in' => $data['check_in'],
                ':check_out' => $data['check_out'],
                ':room_type' => $data['room_type'],
                ':room_preference' => $data['room_preference'] ?? 'No Preference',
                ':num_adults' => $data['num_adults'] ?? 1,
                ':num_children' => $data['num_children'] ?? 0,
                ':special_requests' => $data['special_requests'] ?? null,
                ':total_price' => $data['total_price'],
                ':status' => $status
            ]);

            $reservationId = $pdo->lastInsertId();
        }
        
        // Store confirmation data in session
        $_SESSION['reservation_confirmed'] = [
            'reference' => $data['booking_reference'] ?? $bookingRef,
            'guest_name' => $data['guest_name'],
            'email' => $data['email'],
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'],
            'room_type' => $data['room_type'],
            'num_adults' => $data['num_adults'] ?? 1,
            'num_children' => $data['num_children'] ?? 0,
            'total_price' => $data['total_price']
        ];
        
        // Redirect for regular form submissions
        $_SESSION['success'] = 'Reservation confirmed successfully!';
        header('Location: reservations.php?status=success');
        
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Error saving reservation: ' . $e->getMessage();
        header('Location: reservations.php');
    }
    
} else {
    // GET request - redirect to reservations
    header('Location: reservations.php');
    exit;
}
?>