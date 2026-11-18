(() => {
  // Contact page and product pages share one submitter; each form keeps its own state.
  const selected = new URL(location.href).searchParams.get('product');
  document.querySelectorAll('form[data-cml-inquiry]').forEach((form) => {
    if (form.dataset.cmlInquiryBound) return;
    form.dataset.cmlInquiryBound = '1';
    const status = form.querySelector('[role="status"]');
    const submit = form.querySelector('button[type="submit"]');
    const product = form.elements.product;
    // A product page fixes its product server-side; only the open contact form takes ?product=.
    if (selected && product && !product.hasAttribute('data-cml-fixed')) product.value = selected.slice(0, 300);
    let requestId = crypto.randomUUID();
    let lastPayload = '';
    let measurementAttempted = false;
    let measurementReference = '';
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (submit.disabled || !form.reportValidity()) return;
      const values = Object.fromEntries(new FormData(form));
      const payload = { ...values, source: location.pathname, consent: form.elements.consent.checked };
      const serialized = JSON.stringify(payload);
      if (lastPayload && lastPayload !== serialized) { requestId = crypto.randomUUID(); measurementAttempted = false; measurementReference = ''; }
      lastPayload = serialized;
      submit.disabled = true;
      status.textContent = form.dataset.sending;
      try {
        if (!measurementAttempted) {
          measurementAttempted = true;
          // Only the anonymous request identifier and path reach measurement.
          try { measurementReference = await window.CMLFunnel?.recordIntent('email_prepare', requestId) || ''; } catch { measurementReference = ''; }
        }
        const tokenResponse = await fetch(form.dataset.token, { cache: 'no-store', credentials: 'same-origin' });
        if (!tokenResponse.ok) throw new Error('token');
        const { nonce } = await tokenResponse.json();
        const response = await fetch(form.dataset.endpoint, {
          method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ ...payload, nonce, request_id: requestId, tracking_reference: measurementReference }),
        });
        const result = await response.json();
        if (!response.ok || !result.saved) throw new Error('save');
        status.textContent = `${form.dataset.saved} ${result.receipt}`;
        form.reset(); requestId = crypto.randomUUID(); lastPayload = ''; measurementAttempted = false; measurementReference = '';
      } catch {
        status.textContent = form.dataset.error;
      } finally { submit.disabled = false; }
    });
  });
})();
