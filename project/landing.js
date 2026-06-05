// landing.js - small interactions: mobile menu toggle and simple entrance animation
document.addEventListener('DOMContentLoaded', ()=>{
  // simple hero entrance animation
  const heroText = document.querySelector('.hero-text');
  if (heroText) {
    heroText.style.opacity = 0;
    heroText.style.transform = 'translateY(8px)';
    requestAnimationFrame(()=>{
      heroText.style.transition = 'opacity 520ms ease, transform 520ms ease';
      heroText.style.opacity = 1;
      heroText.style.transform = 'translateY(0)';
    });
  }

  // mobile nav (progressive enhancement)
  const navActions = document.querySelector('.nav-actions');
  if (!navActions) return;
  const mq = window.matchMedia('(max-width:720px)');
  function ensureMobileMenu(){
    if (mq.matches && !document.querySelector('.menu-toggle')){
      const btn = document.createElement('button');
      btn.className = 'menu-toggle';
      btn.innerHTML = '<i class="fa-solid fa-bars"></i>';
      btn.style.background = 'transparent';
      btn.style.border = '0';
      btn.style.color = '#fff';
      btn.style.fontSize = '20px';
      btn.style.marginRight = '8px';
      btn.addEventListener('click', ()=>{
        navActions.classList.toggle('open');
      });
      document.querySelector('.navbar').insertBefore(btn, navActions);
      // mobile open style
      const style = document.createElement('style');
      style.innerHTML = `.nav-actions{transition:transform 320ms ease,opacity 220ms ease}.nav-actions.open{transform:translateY(6px);opacity:1;background:linear-gradient(180deg, rgba(0,0,0,0.35), rgba(0,0,0,0.25));padding:8px;border-radius:10px}`;
      document.head.appendChild(style);
    }
  }
  ensureMobileMenu();
  mq.addEventListener('change', ensureMobileMenu);
});
