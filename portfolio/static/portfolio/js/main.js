function run(fn) {
  try { fn(); } catch (err) { console.error(err); }
}

document.addEventListener('DOMContentLoaded', () => {
  run(() => {
    const sidebarName = document.querySelector('.sidebar-heading > span');
    if (sidebarName) sidebarName.textContent = 'BHUPENDRA';
    document.querySelectorAll('a[href="/certificates/"]').forEach((link) => {
      link.textContent = 'Blog/News';
    });
    const navIcons = {
      '/': '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Z"/><path d="M9 21v-6h6v6"/>',
      '/about/': '<circle cx="12" cy="8" r="3"/><path d="M5 21a7 7 0 0 1 14 0"/>',
      '/skills/': '<path d="m9 6-6 6 6 6M15 6l6 6-6 6M14 3l-4 18"/>',
      '/projects/': '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18"/>',
      '/experience/': '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18"/>',
      '/research/': '<path d="M4 5.5A3.5 3.5 0 0 1 7.5 4H12v15H7.5A3.5 3.5 0 0 0 4 22.5ZM20 5.5A3.5 3.5 0 0 0 16.5 4H12v15h4.5a3.5 3.5 0 0 1 3.5 3.5Z"/>',
      '/contact/': '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
      '/certificates/': '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h5"/>'
    };
    document.querySelectorAll('.nav-links > a').forEach((link) => {
      const icon = navIcons[link.getAttribute('href')];
      if (!icon || link.querySelector('.nav-icon')) return;
      link.classList.add('has-nav-icon');
      link.insertAdjacentHTML('afterbegin', `<svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${icon}</svg>`);
    });
  });

  run(() => {
    const rotator = document.querySelector('.role-rotator');
    const items = rotator?.querySelectorAll('.role-item');
    if (!rotator || !items || items.length < 2) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let activeIndex = 0;
    window.setInterval(() => {
      items[activeIndex].classList.remove('is-active');
      activeIndex = (activeIndex + 1) % items.length;
      items[activeIndex].classList.add('is-active');
    }, 2600);
  });

  run(() => {
    const resumeMenu = document.querySelector('.resume-dropdown');
    const resumeButton = resumeMenu?.querySelector('.header-resume-link');
    const menu = resumeMenu?.querySelector('.resume-dropdown-menu');
    const header = resumeMenu?.closest('.site-header');
    if (!resumeMenu || !resumeButton || !menu || !header) return;

    const setOpen = (open) => {
      menu.hidden = !open;
      resumeButton.setAttribute('aria-expanded', String(open));
      resumeMenu.classList.toggle('is-open', open);
      header.classList.toggle('resume-menu-open', open);
    };

    resumeButton.addEventListener('click', (event) => {
      event.preventDefault();
      setOpen(menu.hidden);
    });
    document.addEventListener('click', (event) => {
      if (!resumeMenu.contains(event.target)) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        setOpen(false);
        resumeButton.focus();
      }
    });
    menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
  });

  // Scroll-reveal runs first and always gets a safety-net timeout, so a
  // failure anywhere else in this file can never leave content stuck hidden.
  run(() => {
    const revealTargets = document.querySelectorAll('.reveal');
    if (!revealTargets.length) return;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const reveal = (el) => el.classList.add('is-visible');
    if (reduceMotion || !('IntersectionObserver' in window)) {
      revealTargets.forEach(reveal);
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          reveal(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealTargets.forEach((el) => observer.observe(el));
    window.setTimeout(() => revealTargets.forEach(reveal), 1500);
  });

  run(() => {
    const nav = document.querySelector('.nav');
    const toggle = document.querySelector('.menu-toggle');
    const closeButton = document.querySelector('.sidebar-close');
    const backdrop = document.querySelector('.sidebar-backdrop');
    if (!toggle || !nav) return;
    const closeNav = () => {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    };
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
    });
    if (backdrop) backdrop.addEventListener('click', closeNav);
    if (closeButton) closeButton.addEventListener('click', closeNav);
    nav.querySelectorAll('.nav-links a').forEach((link) => {
      link.addEventListener('click', () => {
        closeNav();
      });
    });
  });

  run(() => {
    const themeToggle = document.querySelector('[data-theme-toggle]');
    if (!themeToggle) return;
    themeToggle.addEventListener('click', () => {
      const dark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('theme', dark ? 'dark' : 'light');
      themeToggle.setAttribute('aria-pressed', dark);
    });
  });

  run(() => {
    const header = document.querySelector('.site-header');
    if (!header) return;
    const onScroll = () => header.classList.toggle('compact', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  });

  run(() => {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;
    const setCount = (el) => { el.textContent = el.dataset.count; };
    const counterObserver = new IntersectionObserver((entries) => entries.forEach((entry) => {
      if (entry.isIntersecting) {
        setCount(entry.target);
        counterObserver.unobserve(entry.target);
      }
    }));
    counters.forEach((counter) => counterObserver.observe(counter));
    window.setTimeout(() => counters.forEach(setCount), 1500);
  });

  run(() => {
    const filterBar = document.querySelector('[data-filter-bar]');
    if (!filterBar) return;
    const buttons = filterBar.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('[data-filter-item]');
    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        buttons.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        const value = btn.dataset.filter;
        items.forEach((item) => {
          item.hidden = !(value === 'all' || item.dataset.filterItem === value);
        });
      });
    });
  });

  run(() => {
    const repoList = document.querySelector('[data-github-repos]');
    if (!repoList) return;
    const username = repoList.dataset.githubRepos;
    fetch(`https://api.github.com/users/${username}/repos?sort=updated&per_page=100`)
      .then((res) => (res.ok ? res.json() : Promise.reject(res.status)))
      .then((repos) => {
        const filtered = repos
          .filter((repo) => !repo.fork && repo.description)
          .sort((a, b) => (b.stargazers_count - a.stargazers_count) || (new Date(b.pushed_at) - new Date(a.pushed_at)))
          .slice(0, 6);
        if (!filtered.length) return;
        repoList.replaceChildren();
        filtered.forEach((repo) => {
          let repoUrl;
          try {
            repoUrl = new URL(repo.html_url);
          } catch {
            return;
          }
          if (repoUrl.origin !== 'https://github.com') return;

          const card = document.createElement('article');
          card.className = 'card reveal is-visible';

          const heading = document.createElement('h3');
          const titleLink = document.createElement('a');
          titleLink.href = repoUrl.href;
          titleLink.target = '_blank';
          titleLink.rel = 'noopener noreferrer';
          titleLink.textContent = repo.name || 'Repository';
          heading.appendChild(titleLink);

          const description = document.createElement('p');
          description.textContent = repo.description || '';

          const tags = document.createElement('div');
          tags.className = 'tag-row';
          const addTag = (value) => {
            if (!value) return;
            const tag = document.createElement('span');
            tag.className = 'tag';
            tag.textContent = value;
            tags.appendChild(tag);
          };
          addTag(repo.language);
          if (repo.stargazers_count) addTag(`★ ${repo.stargazers_count}`);
          if (repo.forks_count) addTag(`⑂ ${repo.forks_count}`);

          const viewLink = document.createElement('a');
          viewLink.className = 'button small ghost';
          viewLink.href = repoUrl.href;
          viewLink.target = '_blank';
          viewLink.rel = 'noopener noreferrer';
          viewLink.textContent = 'View on GitHub';

          card.append(heading, description, tags, viewLink);
          repoList.appendChild(card);
        });
      })
      .catch(() => {
        const message = document.createElement('p');
        message.className = 'muted';
        message.textContent = 'Live repository data is unavailable right now. ';
        const link = document.createElement('a');
        link.href = 'https://github.com/bhup-dev7';
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.textContent = 'Browse GitHub directly';
        message.appendChild(link);
        message.appendChild(document.createTextNode('.'));
        repoList.replaceChildren(message);
      });
  });
});
