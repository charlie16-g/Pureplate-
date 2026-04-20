<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'ngo') {
    header("Location: ../login.php");
    exit();
}
$ngo_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_food'])) {
    $food_id = $_POST['food_id'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("SELECT id FROM requests WHERE food_id = ? AND ngo_id = ?");
    $stmt->execute([$food_id, $ngo_id]);
    if ($stmt->rowCount() > 0) {
        $error = "You have already requested this item.";
    } else {
        $stmt = $conn->prepare("INSERT INTO requests (food_id, ngo_id, request_message) VALUES (?, ?, ?)");
        if ($stmt->execute([$food_id, $ngo_id, $message])) {
            $stmt = $conn->prepare("UPDATE food_donations SET status='requested' WHERE id=?");
            $stmt->execute([$food_id]);
            $success = "Request sent successfully!";
        } else {
            $error = "Failed to send request.";
        }
    }
}
?>
<?php require_once '../includes/header.php'; ?>

<!-- Google Maps Styles -->
<style>
    #map-container {
        height: 400px;
        width: 100%;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        background-color: #e5e7eb;
        overflow: hidden;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                <a href="available_food.php" class="nav-link active"><i class="fa-solid fa-map-location-dot me-2"></i>
                    Find Nearby Food</a>
                <a href="my_requests.php" class="nav-link"><i class="fa-solid fa-list-check me-2"></i> My Requests</a>
            </div>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0 fw-bold">Find Nearby Food</h2>
                <button class="btn btn-primary-custom shadow-sm" id="btn-sort-gps"><i
                        class="fa-solid fa-location-crosshairs me-2"></i> Sort by Nearest</button>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success d-flex align-items-center"><i class="fa-solid fa-check-circle me-2"></i>
                    <?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center"><i
                        class="fa-solid fa-exclamation-circle me-2"></i> <?php echo $error; ?></div><?php endif; ?>

            <!-- Map Container -->
            <div id="map-container">
                <div class="h-100 d-flex align-items-center justify-content-center flex-column">
                    <span class="text-muted"><i class="fa-solid fa-spinner fa-spin me-2 fs-4 mb-3"></i></span>
                    <span class="text-muted fw-bold">Loading Interactive Map...</span>
                </div>
            </div>

            <div class="row g-4" id="food-list-container">
                <?php
                $food_array = [];
                // Complex Query to pull food alongside average restaurant rating natively
                $stmt = $conn->query("
                    SELECT f.*, u.name as restaurant_name, u.phone, 
                    (SELECT AVG(rating) FROM reviews WHERE restaurant_id = f.restaurant_id) as avg_rating,
                    (SELECT COUNT(id) FROM reviews WHERE restaurant_id = f.restaurant_id) as total_reviews
                    FROM food_donations f 
                    JOIN users u ON f.restaurant_id = u.id 
                    WHERE f.status = 'available' 
                    ORDER BY f.created_at DESC
                ");
                while ($row = $stmt->fetch()) {
                    $food_array[] = $row;
                }
                ?>

                <?php foreach ($food_array as $row): ?>
                    <div class="col-md-4 food-card-wrapper" data-id="<?php echo $row['id']; ?>"
                        data-lat="<?php echo $row['lat']; ?>" data-lng="<?php echo $row['lng']; ?>">
                        <div class="card h-100 dashboard-card p-0" id="food-card-<?php echo $row['id']; ?>">
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="card-img-top rounded-top-4"
                                alt="Food Image" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-1"><?php echo htmlspecialchars($row['food_name']); ?></h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="card-text text-success fw-bold small m-0"><i class="fa-solid fa-store me-1"></i>
                                    <?php echo htmlspecialchars($row['restaurant_name']); ?></p>
                                <?php if($row['avg_rating']): ?>
                                    <span class="badge bg-light text-dark border"><i class="fa-solid fa-star text-warning"></i> <?php echo round($row['avg_rating'], 1); ?> <small class="text-muted">(<?php echo $row['total_reviews']; ?>)</small></span>
                                <?php endif; ?>
                            </div>

                                <ul class="list-unstyled mb-3">
                                    <li class="mb-2"><i class="fa-solid fa-tag text-muted me-2" style="width:16px;"></i>
                                        <?php echo htmlspecialchars($row['category']); ?></li>
                                    <li class="mb-2"><i class="fa-solid fa-scale-balanced text-muted me-2"
                                            style="width:16px;"></i> <span
                                            class="fw-semibold"><?php echo htmlspecialchars($row['quantity']); ?></span>
                                    </li>
                                    <li class="mb-2 text-danger"><i class="fa-solid fa-clock me-2" style="width:16px;"></i>
                                        Expires: <?php echo date('M d, h:i A', strtotime($row['expiry_time'])); ?></li>
                                    <li class="mb-2"><i class="fa-solid fa-location-dot text-muted me-2"
                                            style="width:16px;"></i> <span
                                            title="<?php echo htmlspecialchars($row['location']); ?>"><?php echo substr(htmlspecialchars($row['location']), 0, 35); ?>...</span>
                                    </li>
                                </ul>

                                <div class="distance-badge mt-2 mb-3 badge-soft-success p-2 text-center d-none">
                                    <i class="fa-solid fa-route me-1"></i> <span class="dist-val">Calculating</span> km away
                                </div>

                                <button type="button" class="btn btn-outline-success w-100 fw-bold border-2"
                                    data-bs-toggle="modal" data-bs-target="#requestModal<?php echo $row['id']; ?>">
                                    Request Pickup
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Request Modal -->
                    <div class="modal fade" id="requestModal<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <form method="POST" action="">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <div class="modal-header bg-success text-white border-0 rounded-top-4">
                                        <h5 class="modal-title fw-bold">Request
                                            <?php echo htmlspecialchars($row['food_name']); ?></h5>
                                        <button type="button" class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-muted">Pickup Message</label>
                                            <textarea name="message" class="form-control bg-light border-0" rows="4"
                                                required
                                                placeholder="Let the restaurant know approximately when your NGO can arrive for pickup..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="button" class="btn btn-light fw-bold"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="request_food" class="btn btn-success fw-bold px-4">Send
                                            Request</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (count($food_array) == 0): ?>
                    <div class="col-12 text-center py-5 mt-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                            style="width: 100px; height: 100px;">
                            <i class="fa-solid fa-box-open text-muted opacity-50 display-4"></i>
                        </div>
                        <h3 class="fw-bold text-dark">No food available right now</h3>
                        <p class="text-muted fs-5">Check back later or expand your search radius.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<!-- Google Maps Custom Implementation -->
<script src="https://maps.googleapis.com/maps/api/js?key= AIzaSyByzFIbIu3mYhrpvv1icbpD8pluZ75dLsc"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let map;
        let markers = [];
        let foodData = <?php echo json_encode($food_array); ?>;

        // Check if API is functional
        if (typeof google !== 'undefined') {
            const initMap = () => {
                // Setup generic point
                const centerPoint = { lat: 20.5937, lng: 78.9629 };
                map = new google.maps.Map(document.getElementById("map-container"), {
                    zoom: 4,
                    center: centerPoint,
                    mapTypeControl: false,
                    streetViewControl: false,
                    styles: [
                        {
                            "featureType": "poi.business",
                            "stylers": [{ "visibility": "off" }]
                        }
                    ]
                });

                const bounds = new google.maps.LatLngBounds();
                let hasValidMarkers = false;

                // Plot mapped points
                foodData.forEach(food => {
                    let lat = parseFloat(food.lat);
                    let lng = parseFloat(food.lng);

                    if (lat !== 0 && lng !== 0 && !isNaN(lat) && !isNaN(lng)) {
                        hasValidMarkers = true;
                        let position = { lat: lat, lng: lng };

                        let marker = new google.maps.Marker({
                            position: position,
                            map: map,
                            title: food.food_name,
                            animation: google.maps.Animation.DROP,
                            icon: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png'
                        });

                        let infoWindow = new google.maps.InfoWindow({
                            content: `<div style="padding: 10px; min-width: 200px;">
                                    <h6 style="font-weight:bold; margin-bottom: 2px;">${food.food_name}</h6>
                                    <p style="color: #10b981; font-weight: 500; font-size: 13px; margin-bottom: 8px;">${food.restaurant_name}</p>
                                    <p style="font-size: 13px; margin-bottom: 10px;">${food.quantity}</p>
                                    <a href="#food-card-${food.id}" style="display:block; text-align:center; padding: 6px; background: #10b981; color: white; text-decoration: none; border-radius: 4px;">View Details</a>
                                  </div>`
                        });

                        marker.addListener('click', () => {
                            infoWindow.open(map, marker);
                        });

                        bounds.extend(position);
                        markers.push({ id: food.id, marker: marker });
                    }
                });

                if (hasValidMarkers) {
                    map.fitBounds(bounds);
                    // Prevent over-zooming on single marker
                    let listener = google.maps.event.addListener(map, "idle", function () {
                        if (map.getZoom() > 14) map.setZoom(14);
                        google.maps.event.removeListener(listener);
                    });
                } else {
                    document.getElementById('map-container').innerHTML = '<div class="h-100 d-flex align-items-center justify-content-center flex-column"><i class="fa-solid fa-map-location-dot fs-1 text-muted opacity-25 mb-3"></i><p class="text-muted fw-bold">Map data unavailable for current listings.</p></div>';
                }
            };

            initMap();
        } else {
            document.getElementById('map-container').innerHTML = `
            <div class="h-100 d-flex align-items-center justify-content-center text-center p-5">
                <div>
                    <h4 class="text-danger fw-bold"><i class="fa-solid fa-triangle-exclamation mb-3 fs-1 text-danger"></i><br>Google Maps API Required</h4>
                    <p class="text-muted" style="max-width: 500px">Please insert your generated <code>YOUR_GOOGLE_MAPS_API_KEY</code> within the HTML source code to power the live map integrations.</p>
                </div>
            </div>`;
        }

        // Distance Calculation (Haversine Formula) via JS
        function calculateDistance(lat1, lon1, lat2, lon2) {
            let p = 0.017453292519943295;    // Math.PI / 180
            let c = Math.cos;
            let a = 0.5 - c((lat2 - lat1) * p) / 2 +
                c(lat1 * p) * c(lat2 * p) *
                (1 - c((lon2 - lon1) * p)) / 2;

            return 12742 * Math.asin(Math.sqrt(a)); // 2 * R; R = 6371 km
        }

        document.getElementById('btn-sort-gps').addEventListener('click', function () {
            let btn = this;
            let originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Locating you...';
            btn.classList.add('disabled');

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((position) => {
                    let userLat = position.coords.latitude;
                    let userLng = position.coords.longitude;

                    // Track User via blue dot on map
                    if (map && typeof google !== 'undefined') {
                        new google.maps.Marker({
                            position: { lat: userLat, lng: userLng },
                            map: map,
                            icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                            title: 'You are here'
                        });
                    }

                    let container = document.getElementById('food-list-container');
                    let cards = Array.from(container.getElementsByClassName('food-card-wrapper'));

                    cards.forEach(card => {
                        let cardLat = parseFloat(card.getAttribute('data-lat'));
                        let cardLng = parseFloat(card.getAttribute('data-lng'));

                        if (cardLat !== 0 && cardLng !== 0 && !isNaN(cardLat)) {
                            let distance = calculateDistance(userLat, userLng, cardLat, cardLng);
                            card.setAttribute('data-dist', distance);

                            // Render Distance UI
                            let badge = card.querySelector('.distance-badge');
                            badge.classList.remove('d-none');
                            badge.querySelector('.dist-val').innerText = distance.toFixed(1);
                        } else {
                            // Throw to bottom of list
                            card.setAttribute('data-dist', 999999);
                        }
                    });

                    // Perform visual DOM array sort based on data-dist attribute
                    cards.sort((a, b) => parseFloat(a.getAttribute('data-dist')) - parseFloat(b.getAttribute('data-dist')));

                    cards.forEach(card => container.appendChild(card));

                    btn.innerHTML = '<i class="fa-solid fa-check me-2"></i> Sorted by Nearest';
                    btn.classList.remove('disabled');

                }, (error) => {
                    alert("Geolocation failed or was denied by your browser. Please allow location permissions.");
                    btn.innerHTML = originalText;
                    btn.classList.remove('disabled');
                });
            } else {
                alert("Geolocation is not supported by your browser.");
            }
        });
    });
</script>

<?php require_once '../includes/footer.php'; ?>