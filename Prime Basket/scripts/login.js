// Simple login validation (plain, minimal JS)
(function(){
  'use strict';
  var form = document.getElementById('loginForm'); if(!form) return;
  var email = document.getElementById('email'); var password = document.getElementById('password');
  var emailErr = document.getElementById('emailError'); var pwErr = document.getElementById('passwordError');
  var success = document.getElementById('loginSuccess');

  function show(el,msg){ if(el) el.textContent = msg||''; }
  function validEmail(){ if(!email.checkValidity()){ show(emailErr,'Enter a valid email'); return false;} show(emailErr,''); return true; }
  function validPw(){ if(!password.value || password.value.trim().length<6){ show(pwErr,'Password must be 6+ chars'); return false;} show(pwErr,''); return true; }

  email.addEventListener('input', function(){ show(emailErr,''); });
  password.addEventListener('input', function(){ show(pwErr,''); });

  form.addEventListener('submit', function(e){
    e.preventDefault();
    var ok = validEmail() && validPw();
    if(!ok){ var first = emailErr.textContent ? email : pwErr.textContent ? password : null; if(first) first.focus(); return; }
    if(success) success.style.display = 'block';
    form.reset();
    setTimeout(function(){ if(success) success.style.display='none'; }, 2500);
  });
})();
