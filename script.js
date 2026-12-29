(() => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const RIPPLE_TARGETS = '.btn, button, .btn-secondary, .btn-danger-outline, .groups a';

  document.addEventListener('pointerdown', (e) => {
    if (prefersReducedMotion || e.button !== 0) return;
    const el = e.target.closest(RIPPLE_TARGETS);
    if (!el || el.disabled || el.classList.contains('is-loading')) return;

    const rect = el.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const ripple = document.createElement('span');
    ripple.className = 'ripple';
    ripple.style.width = `${size}px`;
    ripple.style.height = `${size}px`;
    ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
    ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
    el.appendChild(ripple);
    ripple.addEventListener('animationend', () => ripple.remove());
  });

  document.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return;
    const form = e.target;
    if (form.dataset.skipLoading === 'true') return;
    const submitBtn = e.submitter || form.querySelector('button[type="submit"], button:not([type])');
    if (submitBtn && !submitBtn.disabled) {
      submitBtn.classList.add('is-loading');
      submitBtn.disabled = true;
      submitBtn.setAttribute('aria-busy', 'true');
    }
  });

  window.addEventListener('pageshow', () => {
    document.querySelectorAll('.is-loading').forEach((btn) => {
      btn.classList.remove('is-loading');
      btn.disabled = false;
      btn.removeAttribute('aria-busy');
    });
    document.querySelectorAll('.modal-backdrop.is-open').forEach((modal) => {
      modal.classList.remove('is-open');
    });
  });

  const deleteForms = document.querySelectorAll('form[data-confirm]');
  if (deleteForms.length > 0) {
    const backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop';
    backdrop.setAttribute('role', 'dialog');
    backdrop.setAttribute('aria-modal', 'true');
    backdrop.setAttribute('aria-labelledby', 'confirm-modal-title');
    backdrop.innerHTML = `
      <div class="modal-card">
        <h3 id="confirm-modal-title">নিশ্চিত করুন</h3>
        <p id="confirm-modal-message"></p>
        <div class="modal-actions">
          <button type="button" class="btn-secondary btn-sm" data-modal-cancel>বাতিল</button>
          <button type="button" class="btn btn-sm" data-modal-confirm>হ্যাঁ, মুছুন</button>
        </div>
      </div>
    `;
    document.body.appendChild(backdrop);

    const msgEl = backdrop.querySelector('#confirm-modal-message');
    const cancelBtn = backdrop.querySelector('[data-modal-cancel]');
    const confirmBtn = backdrop.querySelector('[data-modal-confirm]');
    let pendingForm = null;
    let lastTrigger = null;

    const closeModal = () => {
      backdrop.classList.remove('is-open');
      pendingForm = null;
      if (lastTrigger) lastTrigger.focus();
    };

    deleteForms.forEach((form) => {
      form.onsubmit = null;
      form.addEventListener('submit', (e) => {
        if (form.dataset.confirmed === 'true') return;
        e.preventDefault();
        pendingForm = form;
        lastTrigger = e.submitter || form.querySelector('button');
        msgEl.textContent = form.dataset.confirm;
        backdrop.classList.add('is-open');
        cancelBtn.focus();
      });
    });

    cancelBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && backdrop.classList.contains('is-open')) closeModal();
    });

    confirmBtn.addEventListener('click', () => {
      if (!pendingForm) return;
      const formToSubmit = pendingForm;
      formToSubmit.dataset.confirmed = 'true';
      confirmBtn.classList.add('is-loading');
      confirmBtn.disabled = true;
      backdrop.classList.remove('is-open');
      formToSubmit.submit();
    });
  }
})();
