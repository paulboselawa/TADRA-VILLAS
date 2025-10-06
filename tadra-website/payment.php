<?php
session_start();

// Build a server-side fallback payload if the page is reached via POST
$serverReservation = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serverReservation = [
        'booking_reference' => $_POST['booking_reference'] ?? ('TDR' . time()),
        'guest_name'        => $_POST['guest_name'] ?? '',
        'email'             => $_POST['email'] ?? '',
        'phone'             => $_POST['phone'] ?? '',
        'check_in'          => $_POST['check_in'] ?? '',
        'check_out'         => $_POST['check_out'] ?? '',
        'room_type'         => $_POST['room_type'] ?? '',
        'room_preference'   => $_POST['room_preference'] ?? 'No Preference',
        'num_adults'        => $_POST['num_adults'] ?? 1,
        'num_children'      => $_POST['num_children'] ?? 0,
        'special_requests'  => $_POST['special_requests'] ?? null,
        'total_price'       => $_POST['total_price'] ?? null
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Payment | Tadra Holiday Villas</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 35%, #334155 100%);
            min-height: 100vh;
            color: #171717;
            padding: 2rem 0;
        }
        .container {
            max-width: 800px;
        }
        .payment-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 15px 30px -8px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .payment-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #0f172a;
            margin-bottom: 1rem;
            text-align: center;
        }
        .summary-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .btn-payment {
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
            border: none;
            color: #0f172a;
            padding: 1rem 2rem;
            font-weight: 700;
            border-radius: 8px;
            width: 100%;
            font-size: 1.1rem;
        }
        .btn-back {
            background: #e2e8f0;
            border: none;
            color: #475569;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
        }
        .form-control {
            margin-bottom: 1rem;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
        }
        .form-control:focus {
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        .payment-method {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-method:hover,
        .payment-method.selected {
            border-color: #d4af37;
            background: rgba(212, 175, 55, 0.05);
        }
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 2rem;
        }
        /* Shared navbar styling */
        .navbar { background: rgba(15,23,42,.95) !important; backdrop-filter: blur(20px); border-bottom: 1px solid rgba(255,255,255,.1); padding:.5rem 0; }
        .navbar-brand { font-family:'Playfair Display',serif; font-weight:600; font-size:1.1rem; color:#d4af37 !important; }
        .navbar-nav .nav-link { font-weight:500; color:rgba(255,255,255,.9) !important; }
        .navbar-nav .nav-li nk:hover { color:#d4af37 !important; }
        .navbar .navbar-toggler { border-color: rgba(255,255,255,.3); }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <div class="container">
        <div class="payment-card">
            <h1 class="payment-title">Secure Payment</h1>

            <!-- Success message -->
            <div id="paymentSuccess" class="alert alert-success d-none" role="alert" aria-live="polite">
                <i class="fas fa-check-circle me-2"></i>
                Your payment is completed. Reference: <strong><span id="paymentRef"></span></strong>
                <div class="mt-3">
                    <a href="index.html" class="btn btn-primary btn-sm" id="backHomeBtn"><i class="fas fa-home me-1"></i>Return to Home</a>
                </div>
            </div>
            
            <div class="summary-section">
                <h3>Reservation Summary</h3>
                <div id="reservation-details">
                    <p>Loading reservation details...</p>
                </div>
            </div>

            <form id="paymentForm">
                <h4>Payment Method</h4>
                
                <div class="payment-method selected" data-method="card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <strong>Credit/Debit Card</strong>
                            <p class="mb-0 text-muted">Secure payment with Visa, Mastercard, or American Express</p>
                        </div>
                        <i class="fas fa-credit-card fa-2x text-primary"></i>
                    </div>
                </div>

                <div class="payment-method" data-method="paypal">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <strong>PayPal</strong>
                            <p class="mb-0 text-muted">Pay securely with your PayPal account</p>
                        </div>
                        <i class="fab fa-paypal fa-2x text-primary"></i>
                    </div>
                </div>

                <div class="payment-method" data-method="bank">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <strong>Bank Transfer</strong>
                            <p class="mb-0 text-muted">Direct bank transfer - details will be provided</p>
                        </div>
                        <i class="fas fa-university fa-2x text-primary"></i>
                    </div>
                </div>

                <div id="card-details" style="margin-top: 2rem;">
                    <h5>Card Details</h5>
                    <input type="text" id="card_number" class="form-control" placeholder="Card Number" maxlength="19">
                    <div class="row">
                        <div class="col-6">
                            <input type="text" id="expiry_date" class="form-control" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="col-6">
                            <input type="text" id="cvv" class="form-control" placeholder="CVV" maxlength="4">
                        </div>
                    </div>
                    <input type="text" id="cardholder_name" class="form-control" placeholder="Cardholder Name">
                </div>

                <div class="loading-spinner" id="loadingSpinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Processing...</span>
                    </div>
                    <p class="mt-2">Processing your payment...</p>
                </div>
            </form>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <button class="btn btn-back w-100" onclick="goBack()">
                        <i class="fas fa-arrow-left me-2"></i>Back to Reservation
                    </button>
                </div>
                <div class="col-md-6">
                    <button class="btn-payment" id="completePaymentBtn">
                        <i class="fas fa-lock me-2"></i>Complete Payment
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (for navbar toggler) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
let reservationData = null;

// Injected server fallback (if POSTed)
window.__SERVER_RES__ = <?php echo json_encode($serverReservation, JSON_UNESCAPED_SLASHES); ?>;

function parseQuery(key) {
  const u = new URL(window.location.href);
  return u.searchParams.get(key);
}

function renderReservationDetails() {
  const el = document.getElementById('reservation-details');
  if (!reservationData) { el.innerHTML = '<p>No reservation found.</p>'; return; }
  el.innerHTML = `
    <ul class="mb-0">
      <li><strong>Reference:</strong> ${reservationData.booking_reference || '-'}</li>
      <li><strong>Name:</strong> ${reservationData.guest_name || '-'}</li>
      <li><strong>Email:</strong> ${reservationData.email || '-'}</li>
      <li><strong>Phone:</strong> ${reservationData.phone || '-'}</li>
      <li><strong>Dates:</strong> ${reservationData.check_in || '-'} → ${reservationData.check_out || '-'}</li>
      <li><strong>Room:</strong> ${reservationData.room_type || '-'} (${reservationData.room_preference || 'No Preference'})</li>
      <li><strong>Guests:</strong> ${reservationData.num_adults || 1} adults, ${reservationData.num_children || 0} children</li>
      <li><strong>Total:</strong> $${Number(reservationData.total_price || 0).toFixed(2)}</li>
    </ul>
  `;
}

async function loadReservationData() {
  // 1) Try localStorage
  try {
    reservationData = JSON.parse(localStorage.getItem('reservation_data') || 'null');
  } catch { reservationData = null; }

  // 2) Try server-injected POST payload
  if (!reservationData && window.__SERVER_RES__ && window.__SERVER_RES__.booking_reference) {
    reservationData = window.__SERVER_RES__;
    // Persist for the payment call
    localStorage.setItem('reservation_data', JSON.stringify(reservationData));
  }

  // 3) Try DB fetch by ?ref=
  if (!reservationData) {
    const ref = parseQuery('ref');
    if (ref) {
      try {
        const res = await fetch('get_reservation.php?ref=' + encodeURIComponent(ref));
        const json = await res.json();
        if (json && json.booking_reference) {
          reservationData = json;
          localStorage.setItem('reservation_data', JSON.stringify(reservationData));
        }
      } catch {}
    }
  }

  renderReservationDetails();
}

async function processPayment() {
  const btn = document.getElementById('completePaymentBtn');
  const methodEl = document.querySelector('.payment-method.selected');

  // 0) basic reservation fields must exist
  const requiredResFields = ['booking_reference','guest_name','email','phone','check_in','check_out','room_type','total_price'];
  const missingRes = requiredResFields.filter(f => !reservationData || !reservationData[f] || String(reservationData[f]).trim() === '');
  if (missingRes.length) {
    alert('Reservation incomplete. All reservation fields are required before payment. Please return to the reservation page.');
    return;
  }

  // 1) Validate visible form fields (all .form-control inside #paymentForm)
  const inputs = Array.from(document.querySelectorAll('#paymentForm .form-control'));
  let firstInvalid = null;
  inputs.forEach(inp => {
    // treat field as required only if visible and not disabled
    const visible = inp.offsetParent !== null;
    if (visible && !inp.disabled && String(inp.value).trim() === '') {
      inp.classList.add('is-invalid');
      if (!firstInvalid) firstInvalid = inp;
    } else {
      inp.classList.remove('is-invalid');
    }
  });

  if (firstInvalid) {
    firstInvalid.focus();
    alert('Please fill all required payment fields.');
    return;
  }

  // 2) existing checks (kept for safety)
  if (!reservationData || !reservationData.booking_reference || !reservationData.total_price || !methodEl) {
    alert('Missing payment or reservation details.');
    return;
  }

  btn?.classList.add('disabled'); btn && (btn.disabled = true);

  const fd = new FormData();
  fd.append('process_payment', '1');
  fd.append('booking_reference', reservationData.booking_reference);
  fd.append('payment_method', methodEl.dataset.method || 'card');
  fd.append('amount', reservationData.total_price);
  fd.append('currency', 'USD');
  fd.append('reservation_data', JSON.stringify(reservationData));

  try {
    const res = await fetch('process_payment.php', { method: 'POST', body: fd });
    const json = await res.json();
    if (!json.success) throw new Error(json.error || 'Payment failed');

    // Show success message (no redirect)
    document.getElementById('paymentRef').textContent = json.payment_reference || reservationData.booking_reference;
    document.getElementById('paymentSuccess').classList.remove('d-none');

    // focus the Return to Home button for accessibility
    document.getElementById('backHomeBtn')?.focus();

    // Hide form/actions and summary
    document.getElementById('paymentForm')?.classList.add('d-none');
    document.querySelector('.summary-section')?.classList.add('d-none');
    document.getElementById('completePaymentBtn')?.classList.add('d-none');
    document.querySelector('.btn-back')?.classList.add('d-none');

    // Clear draft and focus on message
    localStorage.removeItem('reservation_data');
    document.getElementById('paymentSuccess').scrollIntoView({ behavior: 'smooth', block: 'center' });
  } catch (e) {
    alert(e.message || 'Payment error.');
  } finally {
    btn?.classList.remove('disabled'); btn && (btn.disabled = false);
  }
}

document.addEventListener('click', (e) => {
  const btn = e.target.closest('.payment-method');
  if (!btn) return;
  document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('selected'));
  btn.classList.add('selected');
});

document.addEventListener('DOMContentLoaded', () => {
  loadReservationData();
  const payBtn = document.getElementById('completePaymentBtn');
  payBtn && payBtn.addEventListener('click', (e) => { e.preventDefault(); processPayment(); });
  const payForm = document.getElementById('paymentForm');
  payForm && payForm.addEventListener('submit', (e) => e.preventDefault());
});
</script>
</body>
</html>