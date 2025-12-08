// Mobile-only login modal behavior
(function(){
  function isMobile(){
    return window.innerWidth <= 768;
  }

  function openMobileModal(){
    const modal = document.getElementById('mobileLoginModal');
    if(!modal) return;
    modal.classList.add('show');
  }

  function closeMobileModal(){
    const modal = document.getElementById('mobileLoginModal');
    if(!modal) return;
    modal.classList.remove('show');
  }

  document.addEventListener('click', function(e){
    const target = e.target.closest('.login-menu-trigger');
    if(!target) return;
    if(!isMobile()) return; // only on mobile
    e.preventDefault();
    openMobileModal();
  });

  // Close buttons & backdrop
  document.addEventListener('click', function(e){
    if(e.target.matches('#mobileLoginModal .mobile-login-close') || e.target.matches('#mobileLoginModalBackdrop')){
      closeMobileModal();
    }
  });

  // password toggle inside mobile modal
  document.addEventListener('click', function(e){
    if(!e.target.closest('#mobileLoginModal')) return;
    const toggle = e.target.closest('.mobile-password-toggle');
    if(!toggle) return;
    const input = document.querySelector('#mobileLoginModal input[type="password"]');
    if(!input) return;
    const isPwd = input.getAttribute('type') === 'password';
    input.setAttribute('type', isPwd ? 'text' : 'password');
    toggle.setAttribute('aria-pressed', isPwd ? 'true' : 'false');
  });

  // ensure responsive close on resize if moving to desktop
  window.addEventListener('resize', function(){
    if(!isMobile()) closeMobileModal();
  });

})();
