<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Luxury Reservations | Tadra Holiday Villas</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="main.css">
</head>
<body>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="logo2.png" alt="Tadra Holiday Villas" class="navbar-logo">
            <span>Tadra Holiday Villas</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container-fluid">
    <div class="main-container">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Luxury Reservations</h1>
                <p class="hero-subtitle">Reserve your exclusive retreat at Tadra Holiday Villas, where unparalleled luxury meets exceptional hospitality in a paradise setting.</p>
            </div>
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <!-- Alerts -->
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert-custom alert-danger-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error:</strong> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert-custom alert-success-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success:</strong> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Reservation Form -->
                <div class="col-lg-8">
                    <form id="reservationForm" action="payment.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" id="total_price" name="total_price" value="0">
                        <input type="hidden" id="booking_reference" name="booking_reference" value="">

                        <!-- Stay Details -->
                        <div class="form-card">
                            <div class="card-header-custom">
                                <h3 class="card-title">
                                    <i class="fas fa-calendar-alt card-icon"></i>
                                    Stay Details
                                </h3>
                            </div>
                            <div class="card-body-custom">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom required-field" for="check_in">Check-In Date</label>
                                            <div class="input-wrapper">
                                                <input type="date" class="form-control-custom" id="check_in" name="check_in" required>
                                                <i class="fas fa-calendar-check input-icon"></i>
                                            </div>
                                            <div class="invalid-feedback">Please select your arrival date.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom required-field" for="check_out">Check-Out Date</label>
                                            <div class="input-wrapper">
                                                <input type="date" class="form-control-custom" id="check_out" name="check_out" required>
                                                <i class="fas fa-calendar-times input-icon"></i>
                                            </div>
                                            <div class="invalid-feedback">Please select your departure date.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom required-field" for="room_type">Accommodation Type</label>
                                            <div class="input-wrapper">
                                                <select id="room_type" name="room_type" class="form-control-custom select-custom" required>
                                                    <option value="">Select accommodation...</option>
                                                    <option value="standard" data-price="150">Deluxe Room ($150/night)</option>
                                                    <option value="deluxe" data-price="250">Superior Room ($250/night)</option>
                                                    <option value="suite" data-price="350">Family Room ($350/night)</option>
                                                </select>
                                                <i class="fas fa-home input-icon"></i>
                                            </div>
                                            <div class="invalid-feedback">Please select an accommodation type.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom" for="room_preference">Special Preferences</label>
                                            <div class="input-wrapper">
                                                <select id="room_preference" name="room_preference" class="form-control-custom select-custom">
                                                    <option value="No Preference">No Specific Preference</option>
                                                    <option value="Non-Smoking">Non-Smoking Environment</option>
                                                </select>
                                                <i class="fas fa-star input-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Guest Information -->
                        <div class="form-card">
                            <div class="card-header-custom">
                                <h3 class="card-title">
                                    <i class="fas fa-users card-icon"></i>
                                    Guest Information
                                </h3>
                            </div>
                            <div class="card-body-custom">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom required-field" for="num_adults">Number of Adults</label>
                                            <div class="input-wrapper">
                                                <input type="number" id="num_adults" name="num_adults" class="form-control-custom" min="1" max="8" value="1" required>
                                                <i class="fas fa-user input-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom" for="num_children">Number of Children</label>
                                            <div class="input-wrapper">
                                                <input type="number" id="num_children" name="num_children" class="form-control-custom" min="0" max="6" value="0">
                                                <i class="fas fa-child input-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Details -->
                        <div class="form-card">
                            <div class="card-header-custom">
                                <h3 class="card-title">
                                    <i class="fas fa-address-card card-icon"></i>
                                    Contact Information
                                </h3>
                            </div>
                            <div class="card-body-custom">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom required-field" for="guest_name">Full Name</label>
                                            <div class="input-wrapper">
                                                <input type="text" id="guest_name" name="guest_name" class="form-control-custom" required placeholder="Enter your full name">
                                                <i class="fas fa-user-circle input-icon"></i>
                                            </div>
                                            <div class="invalid-feedback">Please provide your full name.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom required-field" for="email">Email Address</label>
                                            <div class="input-wrapper">
                                                <input type="email" id="email" name="email" class="form-control-custom" required placeholder="your.email@example.com">
                                                <i class="fas fa-envelope input-icon"></i>
                                            </div>
                                            <div class="invalid-feedback">Please enter a valid email address.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group-custom">
                                    <label class="form-label-custom required-field" for="phone">Phone Number</label>
                                    <div class="input-wrapper">
                                        <input type="tel" id="phone" name="phone" class="form-control-custom" required placeholder=" (679) 123-4567">
                                        <i class="fas fa-phone input-icon"></i>
                                    </div>
                                    <div class="invalid-feedback">Please provide your contact number.</div>
                                </div>
                                <div class="form-group-custom">
                                    <label class="form-label-custom" for="special_requests">
                                        <i class="fas fa-concierge-bell me-2"></i>Special Requests
                                    </label>
                                    <textarea id="special_requests" name="special_requests" rows="4" class="form-control-custom" placeholder="Please share any special requirements, dietary preferences, celebration details, accessibility needs, or other requests to enhance your stay..." style="padding-left: 1.25rem;"></textarea>
                                    <small class="text-muted mt-2 d-block">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Our concierge team will review and accommodate requests based on availability.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center">
                            <button type="submit" class="btn-luxury">
                                Next <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Secure booking • Instant confirmation
                                </small>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Reservation Summary -->
                <div class="col-lg-4">
                    <div class="summary-card">
                        <div class="summary-body">
                            <div class="summary-header">
                                <h4 class="summary-title">
                                    <i class="fas fa-file-invoice me-2"></i>Reservation Summary
                                </h4>
                                <span id="summary_nights_badge" class="nights-badge">0 nights</span>
                            </div>
                            
                            <div class="summary-item">
                                <span class="summary-label">
                                    <i class="fas fa-home summary-icon"></i>Accommodation
                                </span>
                                <strong id="summary_room">—</strong>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">
                                    <i class="fas fa-calendar-check summary-icon"></i>Arrival
                                </span>
                                <span id="summary_checkin">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">
                                    <i class="fas fa-calendar-times summary-icon"></i>Departure
                                </span>
                                <span id="summary_checkout">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">
                                    <i class="fas fa-users summary-icon"></i>Guests
                                </span>
                                <span id="summary_guests">1 Adult</span>
                            </div>
                            
                            <div class="total-section">
                                <div class="mb-3">
                                    <small style="opacity: 0.8; font-weight: 500;">
                                        <i class="fas fa-calculator me-1"></i>Total Investment
                                    </small>
                                </div>
                                <div class="total-amount">$<span id="summary_total">0.00</span></div>
                                <small class="text-muted mt-2 d-block" style="opacity: 0.7;">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Inclusive of all taxes and luxury amenities
                                </small>
                            </div>
                            
                            <ul class="features-list">
                                <li><i class="fas fa-check check-icon"></i>Instant confirmation</li>
                                <li><i class="fas fa-envelope check-icon"></i>Email confirmation sent</li>
                                <li><i class="fas fa-undo check-icon"></i>Flexible cancellation policy</li>
                                <li><i class="fas fa-lock check-icon"></i>Reference: <span id="summary_ref">—</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const form = document.getElementById('reservationForm');
    const refInput = document.getElementById('booking_reference');
    const today = new Date().toISOString().split('T')[0];
    const checkInEl = document.getElementById('check_in');
    const checkOutEl = document.getElementById('check_out');
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    // Set minimum dates
    checkInEl.min = today;
    checkOutEl.min = today;

    // Generate booking reference
    function generateReference(){
        const ref = 'TDR' + Date.now().toString(36).toUpperCase();
        refInput.value = ref;
        document.getElementById('summary_ref').textContent = ref;
    }
    generateReference();

    // Format dates
    function formatDate(dateStr){
        if(!dateStr) return '—';
        const date = new Date(dateStr + 'T00:00:00');
        if(isNaN(date)) return '—';
        return date.toLocaleDateString('en-US', {
            weekday: 'short',
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
    }

    // Calculate nights
    function calculateNights(checkIn, checkOut){
        if(!checkIn || !checkOut) return 0;
        const d1 = new Date(checkIn);
        const d2 = new Date(checkOut);
        const diff = (d2 - d1) / (1000 * 60 * 60 * 24);
        return diff > 0 ? diff : 0;
    }

    // Update summary
    function updateSummary(){
        if(checkInEl.value){
            const minOut = new Date(checkInEl.value);
            minOut.setDate(minOut.getDate() + 1);
            checkOutEl.min = minOut.toISOString().split('T')[0];
            if(checkOutEl.value && new Date(checkOutEl.value) <= new Date(checkInEl.value)){
                checkOutEl.value = '';
            }
        }

        const roomSelect = document.getElementById('room_type');
        const selectedOption = roomSelect.options[roomSelect.selectedIndex];
        const price = parseFloat(selectedOption.dataset?.price || 0);
        const nights = calculateNights(checkInEl.value, checkOutEl.value);
        const adults = parseInt(document.getElementById('num_adults').value) || 1;
        const children = parseInt(document.getElementById('num_children').value) || 0;
        const total = nights * price;

        // Update summary display
        document.getElementById('summary_room').textContent = selectedOption.value ? selectedOption.text.replace(/\s*\([^)]*\)/, '') : '—';
        document.getElementById('summary_checkin').textContent = formatDate(checkInEl.value);
        document.getElementById('summary_checkout').textContent = formatDate(checkOutEl.value);
        document.getElementById('summary_nights_badge').textContent = nights + ' ' + (nights === 1 ? 'night' : 'nights');
        document.getElementById('summary_guests').textContent = 
            adults + ' Adult' + (adults > 1 ? 's' : '') + (children ? (', ' + children + ' Child' + (children > 1 ? 'ren' : '')) : '');
        
        document.getElementById('summary_total').textContent = total.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        
        document.getElementById('total_price').value = total.toFixed(2);
    }

    // Event listeners
    ['change', 'input'].forEach(eventType => {
        form.addEventListener(eventType, function(e) {
            if(e.target.matches('input, select, textarea')) {
                updateSummary();
            }
        });
    });

    // Form submission
    form.addEventListener('submit', function(e){
        if(!form.checkValidity()){
            e.preventDefault();
            e.stopPropagation();
        } else {
            const nights = calculateNights(checkInEl.value, checkOutEl.value);
            if(nights === 0){
                e.preventDefault();
                alert('Please select valid dates (departure must be after arrival).');
                return;
            }
            
            const total = parseFloat(document.getElementById('total_price').value);
            if(!total || total <= 0) {
                e.preventDefault();
                alert('Please select accommodation and dates to calculate total price.');
                return;
            }
            
            loadingOverlay.style.display = 'flex';
        }
        form.classList.add('was-validated');
    });

    // Initialize
    updateSummary();
})();
</script>

</body>
</html>