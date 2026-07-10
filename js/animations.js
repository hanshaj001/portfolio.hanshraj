// js/animations.js — Scroll reveal and skill bar animations

document.addEventListener('DOMContentLoaded', () => {
  // 1. General scroll reveal observer
  const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.12
  };

  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  const observeElements = document.querySelectorAll('.observe');
  observeElements.forEach(el => revealObserver.observe(el));

  // 2. Skill bar animations observer
  const fills = document.querySelectorAll('.skill-fill');
  if (fills.length > 0) {
    const skillObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const fillElement = entry.target;
          // Set width from custom property variable --w
          fillElement.style.width = getComputedStyle(fillElement).getPropertyValue('--w');
          observer.unobserve(fillElement);
        }
      });
    }, { threshold: 0.2 });

    fills.forEach(fill => skillObserver.observe(fill));
  }
});
