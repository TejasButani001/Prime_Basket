(function(){
  'use strict';

  const form = document.getElementById('createAccountForm');
  if(!form) return;

  const username = document.getElementById('username');
  const email = document.getElementById('email');
  const password = document.getElementById('password');
  const confirmPassword = document.getElementById('confirmPassword');
  const successMessage = document.getElementById('successMessage');

  const usernameError = document.getElementById('usernameError');
  const emailError = document.getElementById('emailError');
  const passwordError = document.getElementById('passwordError');
  const confirmError = document.getElementById('confirmPasswordError');

  function show(el, msg){ if(el) el.textContent = msg || ''; }
  function clearAll(){ show(usernameError,''); show(emailError,''); show(passwordError,''); show(confirmError,''); }

  function validUsername(){
    const v = (username.value||'').trim();
    if(v.length < 3){ show(usernameError,'Username must be at least 3 characters'); return false; }
    if(!/^[A-Za-z0-9_\-]+$/.test(v)){ show(usernameError,'Only letters, numbers, _ and - allowed'); return false; }
    return true;
  }

  function validEmail(){ if(!email.checkValidity()){ show(emailError,'Enter a valid email'); return false; } return true; }

  function strength(pw){
    let s = 0; if(pw.length>=8) s++; if(/[a-z]/.test(pw)) s++; if(/[A-Z]/.test(pw)) s++; if(/[0-9]/.test(pw)) s++; return s;
  }

  function validPassword(){
    const pw = password.value || '';
    if(pw.length < 8){ show(passwordError,'Password must be at least 8 characters'); return false; }
    if(strength(pw) < 3){ show(passwordError,'Choose a stronger password'); return false; }
    return true;
  }

  function validConfirm(){ if(confirmPassword.value !== password.value){ show(confirmError,'Passwords do not match'); return false; } return true; }

  username && username.addEventListener('input', function(){ show(usernameError,''); });
  email && email.addEventListener('input', function(){ show(emailError,''); });
  password && password.addEventListener('input', function(){
    
    const s = strength(password.value||'');
    password.style.borderColor = s<=1 ? '#ef4444' : s===2 ? '#f59e0b' : '#10b981';
    show(passwordError,'');
  });
  confirmPassword && confirmPassword.addEventListener('input', function(){ show(confirmError,''); });

  form.addEventListener('submit', function(e){
    e.preventDefault();
    clearAll();
    const ok = validUsername() && validEmail() && validPassword() && validConfirm();
    if(!ok){
        
      const firstErr = usernameError.textContent ? username : emailError.textContent ? email : passwordError.textContent ? password : confirmError.textContent ? confirmPassword : null;
      if(firstErr) firstErr.focus();
      return;
    }

    if(successMessage) successMessage.style.display = 'flex';
    form.reset(); password.style.borderColor = ''; setTimeout(function(){ if(successMessage) successMessage.style.display='none'; }, 3500);
  });
})();
