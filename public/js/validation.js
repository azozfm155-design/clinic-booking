document.addEventListener('DOMContentLoaded', function () {
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function showErrors(form, errors) {
    var box = form.querySelector('.js-errors');
    if (!errors.length) { box.style.display = 'none'; box.innerHTML = ''; return; }
    box.innerHTML = '<ul>' + errors.map(function (e) { return '<li>' + e + '</li>'; }).join('') + '</ul>';
    box.style.display = 'block';
  }

  var reg = document.getElementById('registerForm');
  if (reg) {
    reg.addEventListener('submit', function (e) {
      var f = reg.elements, errors = [];
      if (f.name.value.trim().length < 2) errors.push('Name must be at least 2 characters.');
      if (!emailRe.test(f.email.value.trim())) errors.push('Please enter a valid email.');
      if (f.password.value.length < 6) errors.push('Password must be at least 6 characters.');
      if (f.password.value !== f.confirm.value) errors.push('Passwords do not match.');
      showErrors(reg, errors);
      if (errors.length) e.preventDefault();
    });
  }

  var login = document.getElementById('loginForm');
  if (login) {
    login.addEventListener('submit', function (e) {
      var f = login.elements, errors = [];
      if (!emailRe.test(f.email.value.trim())) errors.push('Please enter a valid email.');
      if (!f.password.value) errors.push('Password is required.');
      showErrors(login, errors);
      if (errors.length) e.preventDefault();
    });
  }
});

document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('bookingForm');
  if (!form) return;
  form.addEventListener('submit', function (e) {
    var f = form.elements, errors = [];
    var today = new Date().toISOString().slice(0, 10);
    if (!f.doctor_id.value) errors.push('Please choose a doctor.');
    if (!f.date.value) errors.push('Please choose a date.');
    else if (f.date.value < today) errors.push('Date cannot be in the past.');
    if (!f.time.value) errors.push('Please choose a time.');
    if (f.notes.value.length > 255) errors.push('Notes must be 255 characters or fewer.');
    var box = form.querySelector('.js-errors');
    if (errors.length) {
      box.innerHTML = '<ul>' + errors.map(function (m) { return '<li>' + m + '</li>'; }).join('') + '</ul>';
      box.style.display = 'block';
      e.preventDefault();
    } else {
      box.style.display = 'none';
    }
  });
});
