<?php require_once 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-7">
                <span class="badge bg-success mb-3 p-2 px-3 rounded-pill fw-semibold"><i class="fa-solid fa-leaf"></i> Eco-Friendly Initiative</span>
                <h1>Reduce Food Waste, <span class="text-success">Help People</span></h1>
                <p class="hero-text">Connecting restaurants with surplus food directly to NGOs and communities in need.<br>Join the movement today and make a real difference in reducing global hunger.</p>
                <div class="mt-4">
                    <a href="register.php" class="btn btn-primary-custom btn-lg me-3 px-4 shadow-lg"><i class="fa-solid fa-hand-holding-heart"></i> Donate Food</a>
                    <a href="register.php" class="btn btn-outline-light btn-lg px-4"><i class="fa-solid fa-hand-sparkles"></i> Request Food</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="font-size: 2.5rem; letter-spacing: -0.5px;">Our Features</h2>
            <p class="text-muted fs-5">A complete ecosystem to manage food surplus effectively</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card feature-card p-4">
                    <div class="icon-box"><i class="fa-solid fa-utensils"></i></div>
                    <h4 class="fw-bold">Add Food</h4>
                    <p class="text-muted small">Restaurants can easily list surplus food specifying quantity, dietary category, and expiry timelines.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card feature-card p-4">
                    <div class="icon-box"><i class="fa-solid fa-hand-holding-heart"></i></div>
                    <h4 class="fw-bold">Request Food</h4>
                    <p class="text-muted small">NGOs can browse available food listings visually and make direct pickup requests to restaurants.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card feature-card p-4">
                    <div class="icon-box"><i class="fa-solid fa-truck-fast"></i></div>
                    <h4 class="fw-bold">Track Donations</h4>
                    <p class="text-muted small">Monitor real-time status updates seamlessly from request pending to successful delivery.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card feature-card p-4">
                    <div class="icon-box"><i class="fa-solid fa-earth-americas"></i></div>
                    <h4 class="fw-bold">Reduce Waste</h4>
                    <p class="text-muted small">Help build an eco-friendly community while providing highly nutritious meals to the needy.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How it Works section -->
<section class="py-5 bg-light mb-0">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-md-5 mb-4">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=1000" class="img-fluid rounded-4 shadow-lg" alt="Food Donation">
            </div>
            <div class="col-md-6 offset-md-1">
                <h2 class="fw-bold mb-5" style="font-size: 2.5rem; letter-spacing: -0.5px;">How It Works</h2>
                
                <div class="d-flex mb-4">
                    <div class="me-4">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow" style="width: 50px; height: 50px; font-size: 1.2rem;">1</div>
                    </div>
                    <div>
                        <h4 class="fw-bold">Register on the Hub</h4>
                        <p class="text-muted">Sign up seamlessly as a restaurant looking to donate, or an NGO wanting to receive food.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="me-4">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow" style="width: 50px; height: 50px; font-size: 1.2rem;">2</div>
                    </div>
                    <div>
                        <h4 class="fw-bold">Connect and Match</h4>
                        <p class="text-muted">Restaurants post available food batches. NGOs see it mapped out and lodge requests instantly.</p>
                    </div>
                </div>
                
                <div class="d-flex">
                    <div class="me-4">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow" style="width: 50px; height: 50px; font-size: 1.2rem;">3</div>
                    </div>
                    <div>
                        <h4 class="fw-bold">Pickup and Deliver</h4>
                        <p class="text-muted">Restaurants approve queries. NGOs coordinate pickup internally—zero food waste generated!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-hover)); color: white;">
    <div class="container py-4">
        <div class="row text-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="fs-1 mb-2"><i class="fa-solid fa-basket-shopping"></i></div>
                <h2 class="fw-bold display-4">500+</h2>
                <p class="fs-5 fw-medium text-white-50">Meals Saved</p>
            </div>
            <div class="col-md-4 mb-4 mb-md-0 border-start border-end border-light border-opacity-25">
                <div class="fs-1 mb-2"><i class="fa-solid fa-hand-holding-hand"></i></div>
                <h2 class="fw-bold display-4">50+</h2>
                <p class="fs-5 fw-medium text-white-50">NGOs Connected</p>
            </div>
            <div class="col-md-4">
                <div class="fs-1 mb-2"><i class="fa-solid fa-shop"></i></div>
                <h2 class="fw-bold display-4">120+</h2>
                <p class="fs-5 fw-medium text-white-50">Restaurants Registered</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
