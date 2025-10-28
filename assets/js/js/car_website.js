document.addEventListener('DOMContentLoaded', function() {
  let menu = document.querySelector('#menu-icon');
  let navbar = document.querySelector('.navbar');

  if (menu) {
    menu.onclick = () => {
      menu.classList.toggle('bx-x');
      navbar.classList.toggle('active');
    }
  }

  window.onscroll = () => {
    if (menu) {
      menu.classList.remove('bx-x');
      navbar.classList.remove('active');
    }

    // Update progress bar for pages that have it
    const progressBar = document.getElementById('progress');
    if (progressBar) {
      const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
      const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const scrollPercentage = (scrollTop / scrollHeight) * 100;
      progressBar.style.width = scrollPercentage + '%';
    }
  }

  // Initialize ScrollReveal if it exists
  if (typeof ScrollReveal !== 'undefined') {
    const sr = ScrollReveal({
      distance: '5px',
      duration: 2000,
      delay: 200,
      reset: true
    });

    sr.reveal('.text', { delay: 200, origin: 'top' });
    sr.reveal('.form-container form', { delay: 800, origin: 'left' });
    sr.reveal('.heading', { delay: 800, origin: 'top' });
    sr.reveal('.ride-container .box', { delay: 600, origin: 'top' });
    sr.reveal('.services-container .box', { delay: 600, origin: 'top' });
    sr.reveal('.about-container .box', { delay: 600, origin: 'top' });
    sr.reveal('.reviews-container .box', { delay: 600, origin: 'top' });
    sr.reveal('.newsletter .box', { delay: 400, origin: 'bottom' });
  }
});
