// JavaScript: prevent future dates using the user's local calendar date.
const today = new Date();
const localDate = [today.getFullYear(), String(today.getMonth() + 1).padStart(2, '0'), String(today.getDate()).padStart(2, '0')].join('-');
document.getElementById('dob').max = localDate;

// jQuery: live character counter and additional form validation.
$(function () {
  const $form = $('#registrationForm');
  const $address = $('#address');
  $address.on('input', function () {
    $('#count').text(this.value.length + ' / 300 characters');
  });
  $form.on('submit', function (event) {
    $('#formError').text('');
    if ($('#name').val().trim().length < 2 || !$address.val().trim()) {
      event.preventDefault();
      $('#formError').text('Enter a valid full name and address.');
    }
    // A valid form is submitted normally by POST to submit.php.
  });
  $form.on('reset', function () {
    $('#count').text('0 / 300 characters');
    $('#formError').text('');
  });
});
