// ── Footer year ───────────────────────────────────────────
document.getElementById('yr').textContent = new Date().getFullYear();

// ── Registration form ─────────────────────────────────────
const form      = document.getElementById('registerForm');
const formMsg   = document.getElementById('formMsg');
const submitBtn = document.getElementById('submitBtn');
const modal     = document.getElementById('successModal');
const modalBody = document.getElementById('modalBody');
const modalPdf  = document.getElementById('modalPdfBtn');
const modalClose= document.getElementById('modalClose');

function showMsg(text, type) {
  formMsg.textContent = text;
  formMsg.className = 'form-msg ' + type;
}

function clearMsg() {
  formMsg.textContent = '';
  formMsg.className = 'form-msg';
}

function setLoading(loading) {
  if (loading) {
    submitBtn.classList.add('btn--loading');
    submitBtn.textContent = 'Sending\u2026';
  } else {
    submitBtn.classList.remove('btn--loading');
    submitBtn.textContent = 'Send Me the Free PDF \u2192';
  }
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  clearMsg();

  const name  = form.name.value.trim();
  const email = form.email.value.trim();

  // Basic client-side validation
  if (!name) {
    showMsg('Please enter your name.', 'error');
    form.name.classList.add('error');
    form.name.focus();
    return;
  }
  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showMsg('Please enter a valid email address.', 'error');
    form.email.classList.add('error');
    form.email.focus();
    return;
  }

  form.name.classList.remove('error');
  form.email.classList.remove('error');
  setLoading(true);

  try {
    // WordPress AJAX — seamaebook_ajax is localised in functions.php
    const body = new FormData();
    body.append('action', 'seamaebook_register');
    body.append('nonce',  seamaebook_ajax.nonce);
    body.append('name',   name);
    body.append('email',  email);

    const res  = await fetch(seamaebook_ajax.ajaxurl, { method: 'POST', body });
    const data = await res.json();

    if (!data.success) {
      showMsg(data.data?.message || 'Something went wrong. Please try again.', 'error');
      return;
    }

    // Success — show modal
    form.reset();
    const pdfUrl = data.data?.pdfUrl || seamaebook_ajax.pdfUrl || '';
    if (pdfUrl) {
      modalBody.textContent = 'Your free PDF is ready. Click below to download it!';
      modalPdf.innerHTML = `<a href="${pdfUrl}" target="_blank" rel="noopener noreferrer">\u2B07 Download Free PDF</a>`;
    } else {
      modalBody.textContent = 'You\'re registered! Check your inbox for the PDF link from Dr. Erfani.';
      modalPdf.innerHTML = '';
    }
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    modalClose.focus();

  } catch (err) {
    showMsg('Network error. Please check your connection and try again.', 'error');
  } finally {
    setLoading(false);
  }
});

// Close modal
modalClose.addEventListener('click', closeModal);
modal.addEventListener('click', (e) => {
  if (e.target === modal) closeModal();
});
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && !modal.hidden) closeModal();
});

function closeModal() {
  modal.hidden = true;
  document.body.style.overflow = '';
  submitBtn.focus();
}

// Clear individual field errors on input
['name', 'email'].forEach(field => {
  form[field].addEventListener('input', () => {
    form[field].classList.remove('error');
    clearMsg();
  });
});
