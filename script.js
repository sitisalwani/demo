(function () {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.getElementById('nav-links');

  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });
  nav.addEventListener('click', (e) => {
    if (e.target.tagName === 'A') {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });

  document.getElementById('year').textContent = new Date().getFullYear();

  // Scroll reveal
  const revealEls = document.querySelectorAll('.card, .feature, .quote, details, .about-grid > *, .section-head');
  revealEls.forEach((el) => el.classList.add('reveal'));
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach((el) => io.observe(el));

  // Animated counters
  const counters = document.querySelectorAll('[data-count]');
  const counterIO = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const target = +el.dataset.count;
      const suffix = el.dataset.suffix || '+';
      const start = performance.now();
      const duration = 1400;
      const tick = (now) => {
        const p = Math.min((now - start) / duration, 1);
        el.textContent = Math.round(target * p).toLocaleString() + (p === 1 ? suffix : '');
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
      counterIO.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach((c) => counterIO.observe(c));

  // Enquiry form (client-side validation only; connect to a backend or form service to receive submissions)
  const form = document.getElementById('enquiry-form');
  const status = form.querySelector('.form-status');
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    let valid = true;
    form.querySelectorAll('[required]').forEach((field) => {
      const bad = !field.value.trim();
      field.classList.toggle('invalid', bad);
      if (bad) valid = false;
    });
    const phone = form.elements.phone;
    if (phone.value && !/^[+\d][\d\s-]{7,}$/.test(phone.value.trim())) {
      phone.classList.add('invalid');
      valid = false;
    }
    status.className = 'form-status ' + (valid ? 'ok' : 'err');
    status.textContent = valid
      ? 'Thank you! We will contact you within 24 hours.'
      : 'Please complete the highlighted fields.';
    if (valid) form.reset();
  });
})();
