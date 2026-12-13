const API_INIT = '/api/autopay/init';
const API_VERIFY = '/api/autopay/verify';
const API_REJECT = '/api/autopay/reject';

const QR_IMAGES = {
  esewa: '/assets/img/esewa-qr.jpg?v=20261213',
  khalti: '/assets/img/khalti-qr.jpg?v=20261213',
  binance: '/assets/img/binance-qr.jpg?v=20261213',
};

const NAME_LABELS = {
  binance: '<i class="fas fa-user"></i> Enter Your Binance / Wallet Name',
  khalti: '<i class="fas fa-user"></i> Enter Your Khalti / Bank Account Name',
  esewa: '<i class="fas fa-user"></i> Enter Your eSewa / Bank Account Name',
};

function fireConfetti() {
  try {
    if (window.srtFxConfetti) {
      window.srtFxConfetti();
      setTimeout(() => { try { window.srtFxConfetti && window.srtFxConfetti(); } catch (_) {} }, 350);
    }
  } catch (_) {}
}

export function _0x9e1a(ctx) {
  const $ = (id) => document.getElementById(id);
  const lockScroll = (on) => { document.documentElement.style.overflow = on ? 'hidden' : ''; };
  const openOv = (id) => $(id)?.classList.remove('hidden');
  const closeOv = (id) => $(id)?.classList.add('hidden');
  const setBusy = (btn, on) => {
    if (!btn) return;
    btn.classList.toggle('loading', on);
    btn.disabled = on;
  };

  let pendingAmount = 0;
  let selectedMethod = 'esewa';
  let selectedLabel = 'eSewa';
  let activeOrderRef = '';
  let activeCustomerName = '';
  let pollTimer = null;
  const MAX_CHECKS = 20;
  const SEC_PER_CHECK = 3;

  const stopTimer = () => {
    if (pollTimer) {
      clearInterval(pollTimer);
      pollTimer = null;
    }
  };

  const updateQrImage = (method) => {
    const img = $('qrPayImg') || document.querySelector('#qrFull .qr-img-wrap img');
    if (!img) return;
    img.src = QR_IMAGES[method] || QR_IMAGES.esewa;
    img.alt = `${selectedLabel} QR`;
  };

  document.querySelectorAll('#methodPresets .amt-chip').forEach((chip) => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('#methodPresets .amt-chip').forEach((c) => c.classList.remove('active'));
      chip.classList.add('active');
      selectedMethod = chip.dataset.method || 'esewa';
      selectedLabel = chip.dataset.label || 'eSewa';
      updateQrImage(selectedMethod);
    });
  });

  const setView = (view) => {
    $('apViewChecking')?.classList.toggle('hidden', view !== 1);
    $('apViewCongrats')?.classList.toggle('hidden', view !== 2);
    $('apViewRejected')?.classList.toggle('hidden', view !== 3);
  };

  const showCongrats = (creditNpr, newBalance, customerName) => {
    stopTimer();
    const displayName = String(customerName || activeCustomerName || ctx.getProfile?.()?.profileName || '').trim();
    if ($('apCongratsAmt')) $('apCongratsAmt').textContent = `+ NRP ${creditNpr}`;
    const nameEl = $('apCongratsName');
    if (nameEl) {
      if (displayName) {
        nameEl.innerHTML = `<i class="fas fa-user-check" style="color:var(--neon-green)"></i> <span></span>`;
        nameEl.querySelector('span').textContent = displayName;
        nameEl.classList.remove('hidden');
      } else {
        nameEl.classList.add('hidden');
      }
    }
    if ($('apCongratsBal')) $('apCongratsBal').textContent = `NRP ${newBalance}`;
    if ($('ownerBalance') && newBalance !== undefined) $('ownerBalance').textContent = newBalance;
    setView(2);
    ctx.toast(`Congratulations${displayName ? `, ${displayName}` : ''}! NRP ${creditNpr} added to wallet!`, 'success');
    fireConfetti();
  };

  const showWaitingAdmin = (msg, lockedOut, failStreak) => {
    stopTimer();
    let html = msg || 'Could not auto-verify in 60s. Waiting for Admin Approval.';
    if (lockedOut) {
      html += '<div style="margin-top:9px;padding:8px 10px;border-radius:9px;background:rgba(245,114,111,.14);border:1px solid rgba(245,114,111,.45);color:#fecaca;font-size:11.5px;line-height:1.45"><i class="fas fa-clock"></i> 3 continuous unmatched attempts &mdash; Auto-Verify is timed out for <strong>3 hours</strong>.</div>';
    } else if (failStreak && failStreak > 0) {
      html += `<div style="margin-top:6px;font-size:11px;color:var(--text-secondary)">Unmatched attempts: <strong style="color:var(--neon-amber)">${failStreak} / 3</strong> (3 continuous fails = 3h timeout)</div>`;
    }
    if ($('apRejectMsg')) $('apRejectMsg').innerHTML = html;
    setView(3);
    ctx.toast(
      lockedOut ? 'Waiting for admin approval. Auto-verify timed out for 3 hours.' : 'Payment not auto-matched — Waiting for Admin Approval.',
      lockedOut ? 'error' : 'info'
    );
  };

  const startAutoVerify = () => {
    stopTimer();
    let checkNum = 1;
    let secDigit = 1;
    let inFlight = false;
    let cancelled = false;
    const secEl = $('apSecDigit');
    const countEl = $('apCheckCount');
    const refEl = $('apCheckRef');
    const fillEl = $('apProgressFill');

    if (refEl) refEl.textContent = activeOrderRef || '-';
    if (countEl) countEl.textContent = String(checkNum);
    if (secEl) secEl.textContent = String(secDigit);
    if (fillEl) fillEl.style.width = '0%';
    setView(1);

    pollTimer = setInterval(async () => {
      if (cancelled || inFlight) return;
      secDigit++;
      if (secDigit <= SEC_PER_CHECK && secEl) {
        secEl.textContent = String(secDigit);
        secEl.classList.remove('ap-sec-pop');
        void secEl.offsetWidth;
        secEl.classList.add('ap-sec-pop');
      }
      if (secDigit < SEC_PER_CHECK) return;
      inFlight = true;
      if (fillEl) fillEl.style.width = `${Math.round((checkNum / MAX_CHECKS) * 100)}%`;

      try {
        const res = await ctx.backendFetch(API_VERIFY, {
          method: 'POST',
          body: JSON.stringify({ orderRef: activeOrderRef }),
        });
        if (cancelled) return;
        if (res.status === 'APPROVED') {
          showCongrats(res.creditNpr, res.newBalance, res.customerName || res.userName);
          return;
        }
        if (res.status === 'REJECTED') {
          showWaitingAdmin(`Ref: <code>${activeOrderRef}</code> was rejected by admin.`, false, 0);
          return;
        }
        if (checkNum >= MAX_CHECKS) {
          stopTimer();
          let rej = {};
          try {
            rej = await ctx.backendFetch(API_REJECT, {
              method: 'POST',
              body: JSON.stringify({ orderRef: activeOrderRef, reason: 'Unmatched after 20 checks' }),
            });
            if (rej.status === 'APPROVED') {
              showCongrats(rej.creditNpr, rej.newBalance, rej.customerName || rej.userName);
              return;
            }
          } catch (_) {}
          showWaitingAdmin(
            `Could not auto-verify Ref: <code>${activeOrderRef}</code> after 20 checks (60s).<br>Your request is now <strong>Waiting for Admin Approval</strong>.`,
            Boolean(rej.lockedOut),
            Number(rej.failStreak || 0)
          );
          return;
        }
        checkNum++;
        secDigit = 0;
        if (countEl) countEl.textContent = String(checkNum);
      } catch (_) {
        if (checkNum >= MAX_CHECKS) {
          stopTimer();
          let rej = {};
          try {
            rej = await ctx.backendFetch(API_REJECT, {
              method: 'POST',
              body: JSON.stringify({ orderRef: activeOrderRef, reason: 'Unmatched after 20 checks' }),
            });
          } catch (_) {}
          showWaitingAdmin(
            `Could not auto-verify Ref: <code>${activeOrderRef}</code> after 20 checks (60s).<br>Your request is now <strong>Waiting for Admin Approval</strong>.`,
            Boolean(rej.lockedOut),
            Number(rej.failStreak || 0)
          );
          return;
        }
        checkNum++;
        secDigit = 0;
        if (countEl) countEl.textContent = String(checkNum);
      } finally {
        inFlight = false;
      }
    }, 1000);

    const cancelBtn = $('apCancelCheckBtn');
    if (cancelBtn) {
      cancelBtn.onclick = () => {
        cancelled = true;
        stopTimer();
        closeOv('apStatusModal');
      };
    }
  };

  $('qrPayBtn')?.addEventListener('click', () => {
    const amtInput = $('customAmount');
    const amt = parseInt(amtInput ? amtInput.value : '0', 10);
    if (!amt || amt < ctx.minAmount) {
      ctx.toast(`Enter an amount of at least NRP ${ctx.minAmount}`, 'error');
      return;
    }
    pendingAmount = amt;
    ctx.setQrAmount(amt);
    if ($('apAmtLabel')) $('apAmtLabel').textContent = `NRP ${amt}`;
    if ($('apMethodLabel')) $('apMethodLabel').textContent = selectedLabel;
    const lbl = $('apNameFieldLabel');
    if (lbl) lbl.innerHTML = NAME_LABELS[selectedMethod] || NAME_LABELS.esewa;
    const prof = ctx.getProfile();
    const nameInput = $('apSenderName');
    if (prof?.profileName && nameInput && !nameInput.value.trim()) {
      nameInput.value = prof.profileName;
    }
    if ($('qrAmt')) $('qrAmt').textContent = `NRP ${amt}`;
    if ($('txAmt')) $('txAmt').textContent = `NRP ${amt}`;
    updateQrImage(selectedMethod);
    openOv('apNameModal');
    setTimeout(() => nameInput?.focus(), 50);
  });

  $('apCancelNameBtn')?.addEventListener('click', () => closeOv('apNameModal'));

  $('apConfirmPayBtn')?.addEventListener('click', async () => {
    const nameInput = $('apSenderName');
    const senderName = (nameInput ? nameInput.value : '').trim();
    if (senderName.length < 2) {
      ctx.toast('Enter your account name first', 'error');
      nameInput?.focus();
      return;
    }
    const btn = $('apConfirmPayBtn');
    setBusy(btn, true);
    try {
      const res = await ctx.backendFetch(API_INIT, {
        method: 'POST',
        body: JSON.stringify({
          amount: pendingAmount,
          currency: 'NPR',
          customerName: senderName,
          method: selectedMethod,
        }),
      });
      activeOrderRef = res.orderRef || '';
      activeCustomerName = senderName;
      if ($('qrRefTag')) $('qrRefTag').textContent = activeOrderRef ? `· Ref: ${activeOrderRef}` : '';
      updateQrImage(selectedMethod);
      closeOv('apNameModal');
      openOv('qrFull');
      lockScroll(true);
    } catch (e) {
      ctx.toast(e.message || 'Could not start payment. Try again.', 'error');
    } finally {
      setBusy(btn, false);
    }
  });

  $('qrClose')?.addEventListener('click', () => { closeOv('qrFull'); lockScroll(false); });
  $('qrCancelBtn')?.addEventListener('click', () => { closeOv('qrFull'); lockScroll(false); });
  $('qrPaidBtn')?.addEventListener('click', () => {
    if (!activeOrderRef) return;
    closeOv('qrFull');
    lockScroll(false);
    openOv('apStatusModal');
    startAutoVerify();
  });
  $('apCongratsOkBtn')?.addEventListener('click', () => { stopTimer(); closeOv('apStatusModal'); });
  $('apRejectCloseBtn')?.addEventListener('click', () => { stopTimer(); closeOv('apStatusModal'); });
}

export function _0x7c3b(ctx) {
  const $ = (id) => document.getElementById(id);
  let activeOrderRef = '';
  let activeCustomerName = '';
  let pollTimer = null;
  const MAX_CHECKS = 20;
  const SEC_PER_CHECK = 3;

  const stopTimer = () => {
    if (pollTimer) {
      clearInterval(pollTimer);
      pollTimer = null;
    }
  };

  const renderChecking = (secDigit, checkNum) => {
    const box = $('storeTopupStatusBox');
    if (!box) return;
    const pct = Math.round((checkNum / MAX_CHECKS) * 100);
    box.style.display = 'block';
    box.style.borderColor = 'rgba(111,95,240,.45)';
    box.style.color = 'var(--text-primary)';
    box.innerHTML =
      `<div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:6px;font-weight:800">` +
      `<i class="fas fa-circle-notch fa-spin" style="color:var(--neon-purple)"></i>` +
      `<span>Checking Balance... <strong style="color:var(--neon-amber);font-family:var(--font-mono)">${secDigit}s</strong></span>` +
      `<span style="color:var(--text-secondary);font-size:11px;font-family:var(--font-mono)">(${checkNum}/20)</span>` +
      `</div><div style="width:100%;height:6px;border-radius:999px;background:rgba(255,255,255,.08);overflow:hidden;margin-bottom:5px">` +
      `<div style="height:100%;width:${pct}%;background:linear-gradient(90deg,var(--neon-purple),var(--neon-green));transition:width .35s ease"></div>` +
      `</div><div style="font-size:11px;color:var(--text-secondary)">Ref: <code>${activeOrderRef}</code> &middot; 1&ndash;3s per check</div>`;
  };

  const renderCongrats = (creditNpr, customerName) => {
    const box = $('storeTopupStatusBox');
    const displayName = String(customerName || activeCustomerName || '').trim();
    if (box) {
      box.style.display = 'block';
      box.style.borderColor = 'rgba(61,220,151,.55)';
      box.style.color = 'var(--neon-green)';
      box.innerHTML =
        `<div style="animation:apScaleIn .35s ease">` +
        `<div style="font-weight:900;font-size:14px;margin-bottom:4px"><i class="fas fa-circle-check"></i> CONGRATULATIONS!</div>` +
        `<div style="font-size:18px;font-weight:900;font-family:var(--font-mono);margin-bottom:3px">+ Rs ${creditNpr}</div>` +
        (displayName ? `<div class="store-congrats-name" style="font-size:12px;color:var(--text-primary);font-weight:700;margin-bottom:2px"></div>` : '') +
        `<div style="font-size:11.5px;color:var(--text-secondary)">Verified &amp; added to your wallet!</div>` +
        `</div>`;
      const nameNode = box.querySelector('.store-congrats-name');
      if (nameNode && displayName) nameNode.textContent = `Verified for ${displayName}`;
    }
    ctx.toast(`Congratulations${displayName ? `, ${displayName}` : ''}! Rs ${creditNpr} added to wallet!`, 'success');
    fireConfetti();
  };

  const renderWaitingAdmin = (lockedOut, failStreak) => {
    const box = $('storeTopupStatusBox');
    if (box) {
      box.style.display = 'block';
      box.style.borderColor = 'rgba(255,176,32,.55)';
      box.style.color = 'var(--neon-amber)';
      const extra = lockedOut
        ? '<div style="margin-top:6px;padding:6px 8px;border-radius:8px;background:rgba(245,114,111,.14);border:1px solid rgba(245,114,111,.45);color:#fecaca;font-size:11px"><i class="fas fa-clock"></i> 3 continuous unmatched attempts &mdash; Auto-Verify timed out for <strong>3 hours</strong>.</div>'
        : (failStreak > 0 ? `<div style="margin-top:4px;font-size:11px;color:var(--text-secondary)">Unmatched attempts: <strong>${failStreak} / 3</strong></div>` : '');
      box.innerHTML =
        `<div style="font-weight:900;font-size:13px;margin-bottom:4px"><i class="fas fa-hourglass-half"></i> WAITING FOR ADMIN APPROVAL</div>` +
        `<div style="color:var(--text-primary)">Not auto-verified after 20 checks (Ref: <code>${activeOrderRef}</code>). Sent for Admin Approval.</div>${extra}`;
    }
    ctx.toast(
      lockedOut ? 'Waiting for admin approval. Auto-verify timed out for 3 hours.' : 'Payment sent for Admin Approval.',
      lockedOut ? 'error' : 'info'
    );
  };

  const next1 = $('topupNext1');
  if (next1) {
    next1.onclick = () => {
      const name = ($('topupEsewa')?.value || '').trim();
      if (name.length < 2) return ctx.toast('Enter your eSewa / Bank account name', 'error');
      ctx.goToTopupStep(2);
    };
  }

  const next2 = $('topupNext2');
  if (next2) {
    next2.onclick = async () => {
      const amt = parseInt($('topupAmount')?.value || '0', 10);
      const name = ($('topupEsewa')?.value || '').trim();
      if (!amt || amt < 10) return ctx.toast('Enter a valid amount (min Rs 10)', 'error');
      ctx.setLoading(next2, true);
      try {
        const res = await ctx.backendFetch(API_INIT, {
          method: 'POST',
          body: JSON.stringify({ amount: amt, currency: 'NPR', customerName: name, method: 'esewa' }),
        });
        activeOrderRef = res.orderRef || '';
        activeCustomerName = name;
        const refLbl = $('storeTopupRefLabel');
        if (refLbl) refLbl.textContent = `Pay Rs ${amt} · Ref: ${activeOrderRef}`;
        const box = $('storeTopupStatusBox');
        if (box) { box.style.display = 'none'; box.textContent = ''; }
        ctx.goToTopupStep(3);
      } catch (e) {
        ctx.toast(e.message || 'Could not start deposit', 'error');
      } finally {
        ctx.setLoading(next2, false);
      }
    };
  }

  const back2 = $('topupBack2');
  if (back2) back2.onclick = () => ctx.goToTopupStep(1);

  const back3 = $('topupBack3');
  if (back3) {
    back3.onclick = () => {
      stopTimer();
      ctx.closeModal('topupModal');
      ctx.resetSteps();
    };
  }

  const submitBtn = $('submitTopup');
  if (submitBtn) {
    submitBtn.onclick = () => {
      if (!activeOrderRef) return ctx.toast('Start deposit first', 'error');
      stopTimer();
      ctx.setLoading(submitBtn, true);
      let checkNum = 1;
      let secDigit = 1;
      let inFlight = false;
      renderChecking(secDigit, checkNum);

      pollTimer = setInterval(async () => {
        if (inFlight) return;
        secDigit++;
        if (secDigit <= SEC_PER_CHECK) renderChecking(secDigit, checkNum);
        if (secDigit < SEC_PER_CHECK) return;
        inFlight = true;

        try {
          const res = await ctx.backendFetch(API_VERIFY, {
            method: 'POST',
            body: JSON.stringify({ orderRef: activeOrderRef }),
          });
          if (res.status === 'APPROVED') {
            stopTimer();
            ctx.setLoading(submitBtn, false);
            renderCongrats(res.creditNpr, res.customerName || res.userName);
            try { await ctx.refreshData('profile'); } catch (_) {}
            setTimeout(() => { ctx.closeModal('topupModal'); ctx.resetSteps(); }, 2200);
            return;
          }
          if (res.status === 'REJECTED') {
            stopTimer();
            ctx.setLoading(submitBtn, false);
            renderWaitingAdmin(false, 0);
            return;
          }
          if (checkNum >= MAX_CHECKS) {
            stopTimer();
            let rej = {};
            try {
              rej = await ctx.backendFetch(API_REJECT, {
                method: 'POST',
                body: JSON.stringify({ orderRef: activeOrderRef, reason: 'Unmatched after 20 checks' }),
              });
              if (rej.status === 'APPROVED') {
                ctx.setLoading(submitBtn, false);
                renderCongrats(rej.creditNpr, rej.customerName || rej.userName);
                try { await ctx.refreshData('profile'); } catch (_) {}
                setTimeout(() => { ctx.closeModal('topupModal'); ctx.resetSteps(); }, 2200);
                return;
              }
            } catch (_) {}
            ctx.setLoading(submitBtn, false);
            renderWaitingAdmin(Boolean(rej.lockedOut), Number(rej.failStreak || 0));
            return;
          }
          checkNum++;
          secDigit = 0;
          renderChecking(1, checkNum);
        } catch (_) {
          if (checkNum >= MAX_CHECKS) {
            stopTimer();
            let rej = {};
            try {
              rej = await ctx.backendFetch(API_REJECT, {
                method: 'POST',
                body: JSON.stringify({ orderRef: activeOrderRef, reason: 'Unmatched after 20 checks' }),
              });
            } catch (_) {}
            ctx.setLoading(submitBtn, false);
            renderWaitingAdmin(Boolean(rej.lockedOut), Number(rej.failStreak || 0));
            return;
          }
          checkNum++;
          secDigit = 0;
          renderChecking(1, checkNum);
        } finally {
          inFlight = false;
        }
      }, 1000);
    };
  }
}
