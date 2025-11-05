<!-- Add Venue Modal -->
<div class="modal fade" id="addVenueModal" tabindex="-1" aria-labelledby="addVenueLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="addVenueLabel"><i class="fas fa-map-marker-alt"></i> Add New Event Venue</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="addVenueForm">
          <input type="text" id="location_name" name="location_name" placeholder="Location Name" class="form-control form-control-sm mb-3" required>
          <input type="text" id="address_line" name="address_line" placeholder="Address Line" class="form-control form-control-sm mb-3" required>
          <input type="text" id="barangay" name="barangay" placeholder="Barangay" class="form-control form-control-sm mb-3">
          <input type="text" id="city" name="city" placeholder="City" class="form-control form-control-sm mb-3">
          <input type="text" id="province" name="province" placeholder="Province" class="form-control form-control-sm mb-3">
          <input type="text" id="postal_code" name="postal_code" placeholder="Postal Code" class="form-control form-control-sm mb-3">
          <select name="status" id="status" class="form-control form-control-sm mb-3" required>
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
          </select>
        </form>
        <div id="venueMessage"></div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="saveVenueBtn" class="btn btn-success btn-sm">
          <i class="fas fa-save"></i> Save Venue
        </button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const locationSelect = document.getElementById('locationSelect');
    const addVenueModal = new bootstrap.Modal(document.getElementById('addVenueModal'));
    const saveVenueBtn = document.getElementById('saveVenueBtn');
    const messageBox = document.getElementById('venueMessage');

    // Show modal when selecting "Others"
    locationSelect.addEventListener('change', function () {
        if (this.value === 'others') {
            this.value = "";
            addVenueModal.show();
        }
    });

    // Save new venue
    saveVenueBtn.addEventListener('click', function () {
        const location_name = document.getElementById('location_name').value.trim();
        const address_line = document.getElementById('address_line').value.trim();
        const barangay = document.getElementById('barangay').value.trim();
        const city = document.getElementById('city').value.trim();
        const province = document.getElementById('province').value.trim();
        const postal_code = document.getElementById('postal_code').value.trim();
        const status = document.getElementById('status').value.trim();

        if (!location_name) {
            messageBox.innerHTML = "<div class='alert alert-warning'>Venue name is required.</div>";
            return;
        }

        fetch('add_event_location.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                location_name, address_line, barangay, city, province, postal_code, status
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const newOption = document.createElement('option');
                newOption.value = data.location_id;
                newOption.textContent = data.location_name;
                locationSelect.insertBefore(newOption, locationSelect.lastElementChild);
                locationSelect.value = data.location_id;
                addVenueModal.hide();
                document.getElementById('addVenueForm').reset();
                messageBox.innerHTML = "";
            } else {
                messageBox.innerHTML = "<div class='alert alert-danger'>" + data.message + "</div>";
            }
        })
        .catch(err => {
            messageBox.innerHTML = "<div class='alert alert-danger'>Error: " + err + "</div>";
        });
    });
});
</script>
