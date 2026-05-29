(function(){
  'use strict';
  
  // Header and Navigation Logic
  var header = document.getElementById('pppHeader');
  var hamburger = document.getElementById('pppHamburger');
  var drawer = document.getElementById('pppMobileDrawer');
  var drawerClose = document.getElementById('pppDrawerClose');
  var drawerOverlay = document.getElementById('pppDrawerOverlay');

  window.addEventListener('scroll', function() {
    if (window.scrollY > 10) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  });

  function openDrawer() {
    drawer.style.right = '0';
    drawerOverlay.style.display = 'block';
    document.body.style.overflow = 'hidden';
  }

  function closeDrawer() {
    drawer.style.right = '-300px';
    drawerOverlay.style.display = 'none';
    document.body.style.overflow = '';
  }

  if (hamburger) hamburger.addEventListener('click', openDrawer);
  if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
  if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);

  // General Form Submission (Contact Page / Section)
  var form = document.getElementById('pppContactForm');
  if (form) {
    var card = document.getElementById('pppFormCard');
    var thanks = document.getElementById('pppThankYou');
    var btnText = document.getElementById('pppBtnText');
    var btnLoad = document.getElementById('pppBtnLoader');
    var btn = document.getElementById('pppSubmitBtn');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      if(btnText) btnText.style.display = 'none';
      if(btnLoad) btnLoad.style.display = 'inline';
      if(btn) { btn.disabled = true; btn.style.opacity = '.75'; }

      var data = new FormData(form);
      fetch('https://formspree.io/f/xgorbaba', {
        method: 'POST',
        body: data,
        headers: { 'Accept': 'application/json' }
      }).then(function(res) {
        if (res.ok) {
          if (card && thanks) {
            card.style.transition = 'opacity .35s ease';
            card.style.opacity = '0';
            setTimeout(function() {
              card.style.display = 'none';
              thanks.style.display = 'block';
              thanks.style.opacity = '0';
              thanks.style.transition = 'opacity .4s ease';
              setTimeout(function() { thanks.style.opacity = '1'; }, 20);
              thanks.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 350);
          }
        } else {
          if(btnText) { btnText.textContent = 'Something went wrong. Please try again.'; btnText.style.display = 'inline'; }
          if(btnLoad) btnLoad.style.display = 'none';
          if(btn) { btn.disabled = false; btn.style.opacity = '1'; btn.style.background = '#c0392b'; }
        }
      }).catch(function() {
        if(btnText) { btnText.textContent = 'Connection error. Please try again.'; btnText.style.display = 'inline'; }
        if(btnLoad) btnLoad.style.display = 'none';
        if(btn) { btn.disabled = false; btn.style.opacity = '1'; btn.style.background = '#c0392b'; }
      });
    });
  }

  // Home Page Section Form Submission
  var homeForm = document.getElementById('pppHomeInspectionForm');
  if (homeForm) {
    var homeCard = document.getElementById('pppHomeFormCard');
    var homeThanks = document.getElementById('pppHomeThankYou');
    var homeBtnText = document.getElementById('pppHomeBtnText');
    var homeBtnLoad = document.getElementById('pppHomeBtnLoad');
    var homeBtn = document.getElementById('pppHomeSubmitBtn');

    homeForm.addEventListener('submit', function(e) {
      e.preventDefault();
      if(homeBtnText) homeBtnText.style.display = 'none';
      if(homeBtnLoad) homeBtnLoad.style.display = 'inline';
      if(homeBtn) { homeBtn.disabled = true; homeBtn.style.opacity = '.75'; }

      var data = new FormData(homeForm);
      fetch('https://formspree.io/f/xgorbaba', {
        method: 'POST',
        body: data,
        headers: { 'Accept': 'application/json' }
      }).then(function(res) {
        if (res.ok) {
          if (homeForm && homeThanks) {
            homeForm.style.transition = 'opacity .35s ease';
            homeForm.style.opacity = '0';
            setTimeout(function() {
              homeForm.style.display = 'none';
              homeThanks.style.display = 'block';
              homeThanks.style.opacity = '0';
              homeThanks.style.transition = 'opacity .4s ease';
              setTimeout(function() { homeThanks.style.opacity = '1'; }, 20);
            }, 350);
          }
        } else {
          if(homeBtnText) { homeBtnText.textContent = 'Something went wrong. Please try again.'; homeBtnText.style.display = 'inline'; }
          if(homeBtnLoad) homeBtnLoad.style.display = 'none';
          if(homeBtn) { homeBtn.disabled = false; homeBtn.style.opacity = '1'; }
        }
      }).catch(function() {
        if(homeBtnText) { homeBtnText.textContent = 'Connection error. Please try again.'; homeBtnText.style.display = 'inline'; }
        if(homeBtnLoad) homeBtnLoad.style.display = 'none';
        if(homeBtn) { homeBtn.disabled = false; homeBtn.style.opacity = '1'; }
      });
    });
  }

  // Popup Logic
  var overlay = document.getElementById('pppPopupOverlay');
  var popupCard = document.getElementById('pppPopupCard');
  var popupCloseBtn = document.getElementById('pppPopupClose');
  var popupForm = document.getElementById('pppPopupForm');
  var popupFormWrap = document.getElementById('pppPopupFormWrap');
  var popupThanks = document.getElementById('pppPopupThanks');
  var popupBtnText = document.getElementById('pppPopupBtnText');
  var popupBtnLoad = document.getElementById('pppPopupBtnLoad');
  var popupBtn = document.getElementById('pppPopupSubmitBtn');

  if (overlay && popupCard) {
    window.addEventListener('load', function() {
      setTimeout(function() {
        overlay.style.display = 'flex';
        requestAnimationFrame(function() {
          requestAnimationFrame(function() {
            overlay.style.opacity = '1';
            popupCard.style.transform = 'translateY(0)';
          });
        });
        document.body.style.overflow = 'hidden';
      }, 800);
    });

    window.pppClosePopup = function() {
      overlay.style.opacity = '0';
      popupCard.style.transform = 'translateY(-20px)';
      setTimeout(function() {
        overlay.style.display = 'none';
        document.body.style.overflow = '';
      }, 400);
    };

    if (popupCloseBtn) popupCloseBtn.addEventListener('click', window.pppClosePopup);
    overlay.addEventListener('click', function(e) { if (e.target === overlay) window.pppClosePopup(); });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') window.pppClosePopup(); });
  }

  if (popupForm) {
    popupForm.addEventListener('submit', function(e) {
      e.preventDefault();
      if(popupBtnText) popupBtnText.style.display = 'none';
      if(popupBtnLoad) popupBtnLoad.style.display = 'inline';
      if(popupBtn) { popupBtn.disabled = true; popupBtn.style.opacity = '.7'; }

      fetch('https://formspree.io/f/xgorbaba', {
        method: 'POST',
        body: new FormData(popupForm),
        headers: { 'Accept': 'application/json' }
      }).then(function(res) {
        if (res.ok) {
          if(popupFormWrap && popupThanks) {
            popupFormWrap.style.transition = 'opacity .3s ease';
            popupFormWrap.style.opacity = '0';
            setTimeout(function() {
              popupFormWrap.style.display = 'none';
              popupThanks.style.display = 'block';
              popupThanks.style.opacity = '0';
              popupThanks.style.transition = 'opacity .35s ease';
              setTimeout(function() { popupThanks.style.opacity = '1'; }, 20);
            }, 300);
          }
        } else {
          if(popupBtnText) { popupBtnText.textContent = 'Something went wrong. Try again.'; popupBtnText.style.display = 'inline'; }
          if(popupBtnLoad) popupBtnLoad.style.display = 'none';
          if(popupBtn) { popupBtn.disabled = false; popupBtn.style.opacity = '1'; popupBtn.style.background = '#c0392b'; }
        }
      }).catch(function() {
        if(popupBtnText) { popupBtnText.textContent = 'Connection error. Try again.'; popupBtnText.style.display = 'inline'; }
        if(popupBtnLoad) popupBtnLoad.style.display = 'none';
        if(popupBtn) { popupBtn.disabled = false; popupBtn.style.opacity = '1'; popupBtn.style.background = '#c0392b'; }
      });
    });
  }

  // Highlight active menu item based on current URL path
  var currentPath = window.location.pathname;
  var navLinks = document.querySelectorAll('.ppp-header__nav-list a');
  navLinks.forEach(function(link) {
    var href = link.getAttribute('href');
    if (href && href !== '#' && href !== '') {
      var isHome = (currentPath === '/' || currentPath === '/index.php' || currentPath === '/index.html' || currentPath.endsWith('index.php') || currentPath.endsWith('index.html')) && (href === 'index.php' || href === 'index.html');
      var isMatch = currentPath.indexOf(href) !== -1;
      if (isHome || isMatch) {
        link.classList.add('is-active');
      }
    }
  });

})();
