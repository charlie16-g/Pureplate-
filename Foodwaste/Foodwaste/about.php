<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/header.php';
?>
<!-- Page Header -->
<header class="py-5 text-center" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
    <div class="container py-4">
        <h1 class="fw-bold display-5 text-success"><i class="fa-solid fa-circle-info"></i> About PurePlate </h1>
        <p class="text-muted lead fw-medium">Learn more about our mission to eliminate food waste globally.</p>
    </div>
</header>
<!-- Content -->
<section class="py-5 my-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <div class="position-relative">
                    <img src="https://img.freepik.com/premium-photo/collection-food-scraps-leftovers-ready-be-ground-up-garbage-disposal-unit-promotin_1176614-13930.jpg"
                        class="img-fluid rounded-4 shadow-lg position-relative z-1" alt="About Us">
                    <div class="position-absolute bg-success rounded-4"
                        style="top: -20px; left: -20px; right: 20px; bottom: 20px; opacity: 0.2; z-index: 0;"></div>
                </div>
            </div>
            <div class="col-md-5 offset-md-1">
                <h2 class="fw-bold mb-4">Our Mission</h2>
                <p class="text-muted fs-5 mb-4">At EcoFood, our mission is simple: to bridge the gap between food
                    surplus and food scarcity. Millions of tons of perfectly good food are wasted every year while
                    millions of people go hungry. We provide a seamless technological bridge that connects restaurants
                    and businesses with local NGOs and shelters.</p>
                <div class="card border-0 shadow-sm rounded-4 bg-light p-4">
                    <h4 class="fw-bold mb-3 text-dark">What We Do</h4>
                    <ul class="list-unstyled text-muted mb-0">
                        <li class="mb-3 d-flex"><i class="fa-solid fa-check-circle text-success fs-5 me-3 mt-1"></i>
                            <span>Provide a platform for real-time surplus posting and listings.</span></li>
                        <li class="mb-3 d-flex"><i class="fa-solid fa-check-circle text-success fs-5 me-3 mt-1"></i>
                            <span>Facilitate instantaneous connections with nearby functioning NGOs.</span></li>
                        <li class="mb-0 d-flex"><i class="fa-solid fa-check-circle text-success fs-5 me-3 mt-1"></i>
                            <span>Track food recovery metrics to help build sustainable communities.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>