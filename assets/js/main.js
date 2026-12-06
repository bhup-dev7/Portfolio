document.addEventListener('DOMContentLoaded', () => {
  const nav = document.querySelector('.nav');
  const menuButton = document.querySelector('.menu-toggle');
  const closeButton = document.querySelector('.sidebar-close');
  const backdrop = document.querySelector('.sidebar-backdrop');

  const closeMenu = () => {
    nav?.classList.remove('open');
    menuButton?.setAttribute('aria-expanded', 'false');
    backdrop?.classList.remove('is-open');
  };

  menuButton?.addEventListener('click', () => {
    const isOpen = nav?.classList.toggle('open') ?? false;
    menuButton.setAttribute('aria-expanded', String(isOpen));
    backdrop?.classList.toggle('is-open', isOpen);
  });
  closeButton?.addEventListener('click', closeMenu);
  backdrop?.addEventListener('click', closeMenu);
  nav?.querySelectorAll('.nav-links a').forEach((link) => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });

  const resumeButton = document.querySelector('.header-resume-link');
  const resumeMenu = document.querySelector('.resume-dropdown-menu');
  resumeButton?.addEventListener('click', () => {
    const isOpen = resumeButton.getAttribute('aria-expanded') !== 'true';
    resumeButton.setAttribute('aria-expanded', String(isOpen));
    if (resumeMenu) resumeMenu.hidden = !isOpen;
  });

  const interestTicker = document.querySelector('[data-interest-ticker]');
  if (interestTicker) {
    const interests = (interestTicker.dataset.interests || '').split('|').filter(Boolean);
    let interestIndex = 0;
    let characterIndex = 1;
    let deleting = false;
    const tickInterest = () => {
      const current = interests[interestIndex] || '';
      if (!deleting) {
        interestTicker.textContent = current.slice(0, characterIndex);
        characterIndex += 1;
        if (characterIndex > current.length) {
          deleting = true;
          setTimeout(tickInterest, 1500);
          return;
        }
      } else {
        characterIndex -= 1;
        interestTicker.textContent = current.slice(0, characterIndex);
        if (characterIndex <= 0) {
          deleting = false;
          interestIndex = (interestIndex + 1) % interests.length;
          characterIndex = 1;
        }
      }
      setTimeout(tickInterest, deleting ? 28 : 55);
    };
    setTimeout(tickInterest, 700);
  }

});
