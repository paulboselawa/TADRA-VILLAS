<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Luxury Accommodations | Tadra Holiday Villas</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="main.css">
</head>
<body>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay" aria-hidden="true">
    <div class="loading-spinner" role="status" aria-label="Loading"></div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top" role="navigation" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.html">
            <img src="logo2.png" alt="Tadra Villas" style="height:48px;width:auto;object-fit:contain;margin-right:12px;">
            Tadra Holiday Villas
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="accomodation.php">Accommodation</a></li>
                <li class="nav-item"><a class="nav-link" href="things-to-do.php">Experiences</a></li>
                <li class="nav-item"><a class="nav-link" href="about-us.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact-us.php">Contact</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="accountMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">Account</a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountMenu">
                        <li><a class="dropdown-item" href="login.html"><i class="fas fa-sign-in-alt me-2"></i>Login</a></li>
                        <li><a class="dropdown-item" href="admin.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="register.php"><i class="fas fa-user-plus me-2"></i>Register</a></li>
                    </ul>
            </ul>
        </div>
    </div>
</nav>

<main class="pt-5" role="main">
<div class="container-fluid">
    <div class="main-container animate-entrance">
        <!-- Hero Section -->
        <div class="hero-section position-relative">
            <img class="hero-img w-100" src="THV2/deluxe.jpg" alt="Luxury Villa" />
            <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                <div class="hero-text text-white px-4 text-center mx-auto" style="max-width:920px;">
                    <p class="kicker">Stay with us</p>
                    <h1 class="hero-title" id="roomTitle">Deluxe Room</h1>
                    <p class="hero-subtitle">Experience unparalleled luxury in our signature villa featuring premium amenities and breathtaking views.</p>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        <div class="content-section my-4">
            <!-- Overview -->
            <div class="detail-head d-flex justify-content-between align-items-start">
                <div class="overview-info">
                    <h2>Villa Overview</h2>
                    <div class="room-details d-flex gap-3 flex-wrap">
                        <div class="detail-item d-flex align-items-center gap-2">
                            <i class="fas fa-users"></i>
                            <span>Sleeps 2</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-2">
                            <i class="fas fa-eye"></i>
                            <span>Ocean View</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-2">
                            <i class="fas fa-wifi"></i>
                            <span>Free Wi-Fi</span>
                        </div>
                    </div>
                </div>
                <button id="wishBtn" class="heart-btn d-flex align-items-center" aria-pressed="false" aria-label="Save to wishlist">
                    <svg class="heart-icon" viewBox="0 0 24 24" aria-hidden="true" width="20" height="20" fill="currentColor">
                        <path d="M20.8 4.6c-1.5-1.5-4-1.5-5.5 0L12 7.8 8.7 4.6C7.2 3.1 4.7 3.1 3.2 4.6s-1.5 4 0 5.5l3.3 3.3L12 19l5.5-5.5 3.3-3.3c1.5-1.5 1.5-4 0-5.6z"/>
                    </svg>
                    <span class="ms-2">Save</span>
                </button>
            </div>

            <!-- Gallery -->
            <div class="gallery d-flex gap-2 flex-wrap" aria-label="Villa Gallery">
                <img src="THV2/deluxe/deluxe1.jpg" alt="Deluxe Villa exterior" class="gallery-item" onclick="openModal(this.src)" style="cursor:pointer;">
                <img src="THV2/deluxe/deluxe2.jpg" alt="Deluxe Villa interior" class="gallery-item" onclick="openModal(this.src)" style="cursor:pointer;">
                <img src="THV2/deluxe/deluxe3.jpg" alt="Deluxe Villa bedroom" class="gallery-item" onclick="openModal(this.src)" style="cursor:pointer;">
            </div>

            <!-- Amenities -->
            <div class="professional-card mt-4">
                <div class="card-header-professional">
                    <h3 class="card-title-professional">
                        <i class="fas fa-star card-icon"></i>
                        Premium Amenities
                    </h3>
                </div>
                <div class="card-body-professional">
                    <ul class="amenities-list list-unstyled">
                        <li class="amenity-item"><i class="fas fa-bed amenity-icon me-2"></i>King bed or two singles</li>
                        <li class="amenity-item"><i class="fas fa-snowflake amenity-icon me-2"></i>Air conditioning</li>
                        <li class="amenity-item"><i class="fas fa-shield-alt amenity-icon me-2"></i>In-room safe</li>
                        <li class="amenity-item"><i class="fas fa-mug-hot amenity-icon me-2"></i>Tea/coffee station</li>
                        <li class="amenity-item"><i class="fas fa-laptop amenity-icon me-2"></i>Work desk</li>
                        <li class="amenity-item"><i class="fas fa-wifi amenity-icon me-2"></i>Free Wi-Fi</li>
                        <li class="amenity-item"><i class="fas fa-bath amenity-icon me-2"></i>Ensuite bathroom</li>
                        <li class="amenity-item"><i class="fas fa-spa amenity-icon me-2"></i>Premium toiletries</li>
                    </ul>
                    <div class="mt-3">
                        <a class="btn btn-warning btn-lg" href="reservations.php">
                            <i class="fas fa-calendar-check me-2"></i>Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reviews removed per request -->

        </div>
    </div> <!-- .main-container -->
</div> <!-- .container-fluid -->
</main>

<!-- Image Modal -->
<div id="imageModal" class="image-modal" role="dialog" aria-hidden="true" onclick="closeModal()">
    <button class="modal-close btn-close" aria-label="Close" onclick="closeModal()"></button>
    <img id="modalImage" src="" alt="Gallery image" class="img-fluid">
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    // Image modal functionality
    window.openModal = function(src) {
        const modal = document.getElementById('imageModal');
        document.getElementById('modalImage').src = src;
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
    }

    window.closeModal = function() {
        const modal = document.getElementById('imageModal');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        document.getElementById('modalImage').src = '';
    }

    // Close modal with escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    // Room/page identification
    const slug = (document.querySelector('#roomTitle')?.textContent || location.pathname.split('/').pop().replace('.php','')).toLowerCase().replace(/\s+/g,'-');
    const WISHLIST_KEY = 'tadra_wishlist';

    // Wishlist functionality
    const wishBtn = document.getElementById('wishBtn');
    function getWishlist(){ return JSON.parse(localStorage.getItem(WISHLIST_KEY) || '[]'); }
    function setWishlist(arr){ localStorage.setItem(WISHLIST_KEY, JSON.stringify(arr)); }
    function syncWishlistUI(){
        const list = getWishlist();
        const saved = list.includes(slug);
        if(wishBtn){
            wishBtn.setAttribute('aria-pressed', saved ? 'true' : 'false');
            const txt = wishBtn.querySelector('span');
            if(txt) txt.textContent = saved ? 'Saved' : 'Save';
        }
    }

    wishBtn?.addEventListener('click', ()=>{
        const list = getWishlist();
        const i = list.indexOf(slug);
        if(i >= 0) list.splice(i, 1); else list.push(slug);
        setWishlist(list);
        syncWishlistUI();
    });
    syncWishlistUI();

    // Loading animation for navigation
    const navLinks = document.querySelectorAll('.nav-link, .btn');
    const loadingOverlay = document.getElementById('loadingOverlay');

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Only show overlay for internal navigation
            try {
                if (this.href && (this.href.includes('.php') || this.href.includes('.html'))) {
                    loadingOverlay.style.display = 'flex';
                }
            } catch (err) { /* ignore */ }
        });
    });
})();
</script>
</body>
</html>