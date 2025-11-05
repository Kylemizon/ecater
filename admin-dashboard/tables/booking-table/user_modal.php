<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="addCustomerLabel">
          <i class="fas fa-user-plus"></i> Add New Customer
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="addCustomerForm">
          <input type="text" id="first_name" placeholder="First Name" class="form-control form-control-sm mb-3" required>
          <input type="text" id="last_name" placeholder="Last Name" class="form-control form-control-sm mb-3" required>
          <input type="email" id="email_address" placeholder="Email Address" class="form-control form-control-sm mb-3" required>
          <input type="text" id="mobile_number" placeholder="Mobile Number" class="form-control form-control-sm mb-3" required>
        </form>
        <div id="customerMessage"></div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="saveCustomerBtn" class="btn btn-success btn-sm">
          <i class="fas fa-save"></i> Save Customer
        </button>
      </div>

    </div>
  </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const userSelect = document.getElementById('userSelect');
    const addCustomerModal = new bootstrap.Modal(document.getElementById('addCustomerModal'));
    const saveCustomerBtn = document.getElementById('saveCustomerBtn');
    const messageBox = document.getElementById('customerMessage');
    const form = document.getElementById('addCustomerForm');

    userSelect.addEventListener('change', () => {
        if (userSelect.value === 'others') {
            userSelect.value = "";
            addCustomerModal.show();
        }
    });

    async function saveCustomer() {
        const first_name = document.getElementById('first_name').value.trim();
        const last_name = document.getElementById('last_name').value.trim();
        const email_address = document.getElementById('email_address').value.trim();
        const mobile_number = document.getElementById('mobile_number').value.trim();

        if (!first_name || !last_name || !email_address || !mobile_number) {
            messageBox.innerHTML = `<div class="alert alert-warning py-2">All fields are required.</div>`;
            return;
        }

        try {
            const response = await fetch('add_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    first_name,
                    last_name,
                    email_address,
                    mobile_number
                })
            });

            const data = await response.json();

            if (data.success) {
           
                const newOption = document.createElement('option');
                newOption.value = data.user_id;
                newOption.textContent = data.user_name;

                const lastOption = userSelect.querySelector('option[value="others"]');
                userSelect.insertBefore(newOption, lastOption);
                userSelect.value = data.user_id;
     
                if (form) form.reset();

                addCustomerModal.hide();
                messageBox.innerHTML = "";
          
                Swal.fire({
                    icon: 'success',
                    title: 'Customer Added!',
                    html: `<b>${data.user_name}</b> has been added successfully.`,
                    showConfirmButton: false,
                    timer: 1500
                });

            } else {
                messageBox.innerHTML = `<div class="alert alert-danger py-2">${data.message}</div>`;
            }

        } catch (error) {
            messageBox.innerHTML = `<div class="alert alert-danger py-2">Error: ${error.message}</div>`;
        }
    }

    saveCustomerBtn.addEventListener('click', saveCustomer);
});
</script>
