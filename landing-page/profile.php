<?php
session_start();
include '../admin-dashboard/dbcon.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user details
$stmt = $conn->prepare("
    SELECT 
        CONCAT(firstName, ' ', lastName) AS fullname,
        email_address,
        mobile_number
    FROM user_tbl 
    WHERE user_id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Get user bookings for feedback form
$stmt = $conn->prepare("
    SELECT b.booking_id, e.event_name, b.event_date, b.status 
    FROM booking_tbl b
    JOIN event_tbl e ON b.event_id = e.event_id
    WHERE b.user_id = ?
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user's submitted feedback
$stmt = $conn->prepare("
    SELECT f.feedback_id, e.event_name, f.rating, f.comments, f.date_submitted
    FROM feedback_tbl f
    JOIN booking_tbl b ON f.booking_id = b.booking_id
    JOIN event_tbl e ON b.event_id = e.event_id
    WHERE b.user_id = ?
    ORDER BY f.date_submitted DESC
");
$stmt->execute([$user_id]);
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile & Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER BAR -->
<div class="header-bar mb-4">
    <h1>Welcome, <?= htmlspecialchars($user['fullname'] ?? 'User') ?></h1>
    <div>
        <a href="../landing-page/index.php" class="btn btn-light btn-sm">🏠 Home</a>
        <a href="logout.php" class="btn btn-danger btn-sm">🚪 Logout</a>
    </div>
</div>

<div class="container">
    <h2 class="text-center mb-4">My Profile</h2>

    <!-- USER DETAILS -->
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Name:</strong> <?= htmlspecialchars($user['fullname'] ?? 'N/A') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email_address'] ?? 'N/A') ?></p>
            <p><strong>Contact:</strong> <?= htmlspecialchars($user['mobile_number'] ?? 'N/A') ?></p>
        </div>
    </div>

    <!-- BOOKINGS WITH FEEDBACK FORM -->
    <h4 class="mb-3">My Bookings</h4>
    <div class="table-responsive mb-5">
        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Give Feedback</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?= htmlspecialchars($b['event_name']) ?></td>
                    <td><?= htmlspecialchars($b['event_date']) ?></td>
                    <td><?= htmlspecialchars($b['status']) ?></td>
                    <td>
                        <form action="submit_feedback.php" method="POST" class="d-flex gap-1 justify-content-center">
                            <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                            <select name="rating" class="form-select form-select-sm w-auto" required>
                                <option value="">⭐</option>
                                <option value="1">1 ⭐</option>
                                <option value="2">2 ⭐⭐</option>
                                <option value="3">3 ⭐⭐⭐</option>
                                <option value="4">4 ⭐⭐⭐⭐</option>
                                <option value="5">5 ⭐⭐⭐⭐⭐</option>
                            </select>
                            <input type="text" name="comments" class="form-control form-control-sm" placeholder="Add comment" required>
                            <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- FEEDBACK HISTORY -->
    <h4 class="mb-3">My Feedback History</h4>
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($feedbacks)): ?>
                <?php foreach ($feedbacks as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['event_name']) ?></td>
                        <td><?= htmlspecialchars($f['rating']) ?> ⭐</td>
                        <td><?= htmlspecialchars($f['comments']) ?></td>
                        <td><?= htmlspecialchars($f['date_submitted']) ?></td>
                        <td>
                            <button 
                                class="btn btn-edit btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="<?= $f['feedback_id'] ?>"
                                data-rating="<?= $f['rating'] ?>"
                                data-comments="<?= htmlspecialchars($f['comments']) ?>"
                            >Edit</button>

                            <form action="delete_feedback.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this feedback?');">
                                <input type="hidden" name="feedback_id" value="<?= $f['feedback_id'] ?>">
                                <button type="submit" class="btn btn-delete btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-muted">No feedback submitted yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- EDIT FEEDBACK MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="update_feedback.php" method="POST">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Edit Feedback</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="feedback_id" id="edit_feedback_id">
          <div class="mb-3">
            <label class="form-label">Rating</label>
            <select name="rating" id="edit_rating" class="form-select" required>
              <option value="">Select</option>
              <option value="1">1 ⭐</option>
              <option value="2">2 ⭐⭐</option>
              <option value="3">3 ⭐⭐⭐</option>
              <option value="4">4 ⭐⭐⭐⭐</option>
              <option value="5">5 ⭐⭐⭐⭐⭐</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Comments</label>
            <textarea name="comments" id="edit_comments" class="form-control" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- TOAST NOTIFICATIONS -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
  <?php if (isset($_GET['success'])): ?>
    <div id="toastSuccess" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          <?php if ($_GET['success'] === 'added'): ?>
            ✅ Feedback added successfully!
          <?php elseif ($_GET['success'] === 'updated'): ?>
            ✏️ Feedback updated successfully!
          <?php elseif ($_GET['success'] === 'deleted'): ?>
            🗑️ Feedback deleted successfully!
          <?php endif; ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  <?php elseif (isset($_GET['error'])): ?>
    <div id="toastError" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          ⚠️ Please complete all required fields.
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Pass feedback data to modal
const editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', event => {
  const button = event.relatedTarget;
  document.getElementById('edit_feedback_id').value = button.getAttribute('data-id');
  document.getElementById('edit_rating').value = button.getAttribute('data-rating');
  document.getElementById('edit_comments').value = button.getAttribute('data-comments');
});

// Toast display logic
const successToast = document.getElementById('toastSuccess');
const errorToast = document.getElementById('toastError');
if (successToast) new bootstrap.Toast(successToast, { delay: 3000 }).show();
if (errorToast) new bootstrap.Toast(errorToast, { delay: 3000 }).show();
</script>

</body>
</html>
