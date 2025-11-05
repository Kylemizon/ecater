<?php
// booking.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book Event</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    .step { display: none; }
    .step.active { display: block; }
    .pointer { cursor: pointer; }
  </style>
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title mb-4">Book Our Services</h3>

      <!-- Progress -->
      <div class="mb-4">
        <div class="progress" style="height:14px;">
          <div id="progBar" class="progress-bar" role="progressbar" style="width:20%">Step 1/5</div>
        </div>
      </div>

      <form id="bookingForm">
        <!-- Step 1: Select Event -->
        <div class="step active" id="step1">
          <h5>Step 1 — Choose Event</h5>
          <div class="mb-3">
            <label class="form-label">Event</label>
            <select id="event_id" name="event_id" class="form-select" required>
              <option value="">Loading events...</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">No. of Guests</label>
            <input type="number" name="guests" id="guests" class="form-control" min="1" required>
          </div>
        </div>

        <!-- Step 2: Service Type -->
        <div class="step" id="step2">
          <h5>Step 2 — Service Type</h5>
          <div class="mb-3">
            <label class="form-label">Service</label>
            <select id="service_type" name="service_type" class="form-select" required>
              <option value="">Select service</option>
              <option value="catering_only">Catering only (custom menu)</option>
              <option value="package_only">Package only</option>
              <option value="both">Both (package + extra)</option>
            </select>
          </div>
        </div>

        <!-- Step 3: Package / Menu / Venue -->
        <div class="step" id="step3">
          <h5>Step 3 — Package / Menu / Location</h5>

          <!-- Packages -->
          <div class="mb-3" id="packages_container">
            <label class="form-label">Package (optional)</label>
            <select id="package_id" name="package_id" class="form-select">
              <option value="0">-- No package --</option>
            </select>
            <div class="form-text">Click "View Details" to see included menu for a package.</div>
            <button type="button" id="viewPackageDetails" class="btn btn-sm btn-outline-primary mt-2">View Package Details</button>
          </div>

          <!-- Custom Menu -->
          <div class="mb-3" id="custom_menu_container" style="display:none;">
            <label class="form-label">Select Menu Items (custom)</label>
            <div id="menu_list" class="row gy-2">Loading menus...</div>
          </div>

          <!-- Venue -->
          <div class="mb-3">
            <label class="form-label">Event Venue</label>
            <select id="location_id" name="location_id" class="form-select" required>
              <option value="">Loading locations...</option>
            </select>
          </div>
        </div>

        <!-- Step 4: Date & Contact -->
        <div class="step" id="step4">
          <h5>Step 4 — Date & Contact</h5>
          <div class="mb-3">
            <label class="form-label">Event Date</label>
            <input type="date" id="event_date" name="event_date" class="form-control" required>
            <div id="dateFeedback" class="form-text text-danger" style="display:none;"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact_no" id="contact_no" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
          </div>
        </div>

        <!-- Step 5: Payment & Receipt -->
        <div class="step" id="step5">
          <h5>Step 5 — Payment & Receipt</h5>
          <div class="mb-3">
            <h6>Booking Summary:</h6>
            <ul id="receiptList" class="list-group mb-3"></ul>
            <p><strong>Total:</strong> ₱<span id="totalAmount">0</span></p>
          </div>
          <div class="mb-3">
            <button type="button" id="payBtn" class="btn btn-success">Pay & Confirm Booking</button>
          </div>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-between mt-4">
          <button type="button" id="prevBtn" class="btn btn-secondary" style="display:none;">Back</button>
          <div>
            <button type="button" id="nextBtn" class="btn btn-primary">Next</button>
          </div>
        </div>
      </form>

      <!-- Package modal -->
      <div class="modal fade" id="packageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Package Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="packageModalBody">Loading...</div>
            <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>
