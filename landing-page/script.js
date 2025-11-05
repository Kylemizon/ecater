let currentStep = 1;
const totalSteps = 5;
const progBar = $('#progBar');

function showStep(n){
  $('.step').removeClass('active');
  $('#step'+n).addClass('active');
  $('#prevBtn').toggle(n>1);
  $('#nextBtn').toggle(n<totalSteps);
  progBar.css('width', (n/totalSteps*100)+'%').text('Step '+n+'/'+totalSteps);
  currentStep = n;
}

function nextStep(){
  if (currentStep === 1){
    if (!$('#event_id').val() || !$('#guests').val()) { alert('Please choose event and number of guests'); return; }
  }
  if (currentStep === 2){
    if (!$('#service_type').val()) { alert('Please choose a service type'); return; }
    const s = $('#service_type').val();
    $('#custom_menu_container').toggle(s==='catering_only'||s==='both');
  }
  if (currentStep === 3){
    if (!$('#location_id').val()) { alert('Please choose a location'); return; }
    loadUnavailableDates($('#location_id').val());
  }
  if (currentStep === 4){
    if (!$('#event_date').val() || !$('#contact_no').val() || !$('#email').val()) { alert('Please complete date & contact'); return; }
    generateReceipt();
  }
  showStep(currentStep+1);
}

function prevStep(){ showStep(currentStep-1); }

$('#nextBtn').on('click', nextStep);
$('#prevBtn').on('click', prevStep);

// initial loads
function loadEvents(){
  $.getJSON('ajax_booking.php?action=get_events', function(resp){
    let out = '<option value="">Select event</option>';
    resp.forEach(e => out += `<option value="${e.event_id}">${e.event_name} (max ${e.max_guests})</option>`);
    $('#event_id').html(out);
  });
}
function loadPackages(){
  $.getJSON('ajax_booking.php?action=get_packages', function(resp){
    let out = '<option value="0">-- No package --</option>';
    resp.forEach(p => out += `<option value="${p.package_id}">${p.package_name} - ₱${p.price}</option>`);
    $('#package_id').html(out);
  });
}
function loadLocations(){
  $.getJSON('ajax_booking.php?action=get_locations', function(resp){
    let out = '<option value="">Select location</option>';
    resp.forEach(l => out += `<option value="${l.location_id}">${l.location_name} — ${l.city}</option>`);
    $('#location_id').html(out);
  });
}
function loadMenus(){
  $.getJSON('ajax_booking.php?action=get_menus', function(resp){
    if (!resp.length) { $('#menu_list').html('<div class="text-muted">No menu items</div>'); return; }
    let out = '';
    resp.forEach(m => {
      out += `<div class="col-md-6"><div class="form-check">
        <input class="form-check-input" type="checkbox" value="${m.menu_id}" id="menu_${m.menu_id}" name="menu_ids[]">
        <label class="form-check-label pointer" for="menu_${m.menu_id}">${m.menu_name} — ₱${m.price}</label>
      </div></div>`;
    });
    $('#menu_list').html(out);
  });
}

// package modal
$('#viewPackageDetails').on('click', function(){
  const pkg = $('#package_id').val();
  if (!pkg || pkg === '0') { $('#packageModalBody').html('<div class="text-muted">No package selected.</div>'); $('#packageModal').modal('show'); return; }
  $('#packageModalBody').html('Loading...');
  $.get('ajax_booking.php', {action:'get_package_details', package_id: pkg}, function(html){
    $('#packageModalBody').html(html);
    $('#packageModal').modal('show');
  });
});

// unavailable dates
let unavailableDates = [];
function loadUnavailableDates(location_id){
  $('#dateFeedback').hide();
  $.getJSON('ajax_booking.php?action=get_unavailable_dates&location_id='+location_id, function(resp){
    unavailableDates = resp;
  });
}
$('#event_date').on('change', function(){
  const val = $(this).val();
  if (unavailableDates.includes(val)){
    $('#dateFeedback').text('Selected date is already booked for chosen location.').show();
    $(this).val('');
  } else {
    $('#dateFeedback').hide();
  }
});

// generate receipt for payment
function generateReceipt() {
  let receipt = '';
  let total = 0;

  const eventText = $('#event_id option:selected').text();
  const guests = $('#guests').val();
  receipt += `<li class="list-group-item">Event: ${eventText} — Guests: ${guests}</li>`;

  const serviceTypeText = $('#service_type option:selected').text();
  receipt += `<li class="list-group-item">Service Type: ${serviceTypeText}</li>`;

  const packageText = $('#package_id option:selected').text();
  const packagePrice = parseFloat(packageText.match(/₱([0-9]+)/)?.[1] || 0);
  if ($('#package_id').val() && $('#package_id').val() !== '0') {
    receipt += `<li class="list-group-item">Package: ${packageText}</li>`;
    total += packagePrice;
  }

  $('input[name="menu_ids[]"]:checked').each(function(){
    const label = $(this).next('label').text();
    const price = parseFloat(label.match(/₱([0-9]+)/)?.[1] || 0);
    receipt += `<li class="list-group-item">Menu: ${label}</li>`;
    total += price;
  });

  $('#receiptList').html(receipt);
  $('#totalAmount').text(total);
}
$('#payBtn').on('click', function(){
  const $btn = $(this);
  $btn.prop('disabled', true).text('Processing...'); // prevent double click
  const formData = $('#bookingForm').serializeArray();

  $.post('submit_booking.php', formData, function(resp){
    try {
      const r = JSON.parse(resp);
      if (r.success){
        alert('Payment successful!\nBooking ID: '+r.booking_id+'\nTotal Amount: ₱'+r.total_amount);
        // optionally, redirect to landing page:
        window.location.href = 'index.php'; 
      } else {
        alert('Error: '+r.message);
        $btn.prop('disabled', false).text('Pay & Confirm Booking');
      }
    } catch(err){
      alert('Unexpected server response');
      $btn.prop('disabled', false).text('Pay & Confirm Booking');
    }
  });
});


// initial loads
$(function(){
  loadEvents();
  loadPackages();
  loadLocations();
  loadMenus();
});