<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'NK STORE — BALANCE LOAD';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/nav.php';
?>
<style>
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.owner-wrap{max-width:620px;margin:0 auto;padding:22px 14px 90px}
.owner-card{padding:20px}
.owner-title{font-family:var(--font-display);font-size:18px;font-weight:900;letter-spacing:.5px;margin-bottom:6px}
.owner-sub{font-size:12px;color:var(--text-secondary);margin-bottom:14px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */

.owner-balance-line{font-size:13px;color:var(--text-secondary);margin-bottom:16px}
.owner-balance-line strong{color:var(--neon-amber);font-family:var(--font-mono);font-weight:800}

.warning-banner{display:flex;gap:10px;align-items:flex-start;padding:13px 14px;border-radius:12px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.35);margin-bottom:12px;font-size:12px;color:var(--neon-red);line-height:1.55}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.warning-banner strong{color:#fff}

.contact-limited-banner{display:flex;gap:10px;align-items:flex-start;padding:13px 14px;border-radius:12px;background:rgba(255,176,32,.08);border:1px solid rgba(255,176,32,.3);margin-bottom:18px;font-size:12px;color:#ffb020;line-height:1.55}

.amt-section-label{font-size:12px;font-weight:700;color:var(--text-secondary);margin:4px 0 8px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.amt-chip-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.amt-chip{padding:11px 8px;border-radius:10px;border:1px solid var(--glass-border);background:var(--glass-panel);color:var(--text-primary);font-weight:700;font-size:13px;font-family:var(--font-mono);cursor:pointer;transition:border-color .15s ease,background .15s ease,color .15s ease}
.amt-chip:hover{border-color:var(--neon-purple)}
.amt-chip.active{border-color:var(--neon-purple);background:rgba(168,85,247,.14);color:var(--neon-purple)}

/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.profile-missing-note{display:flex;gap:8px;align-items:flex-start;font-size:11.5px;color:var(--neon-amber);margin-top:10px;line-height:1.5}
.profile-missing-note a{color:var(--neon-amber);text-decoration:underline}

#depositBtn:disabled{opacity:.55;cursor:not-allowed}

/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.clear-cache-btn{flex:none;display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:10px;font-size:11px;font-weight:800;
  font-family:inherit;letter-spacing:.3px;cursor:pointer;color:#bfdbfe;background:#1e3a8a;border:1px solid #3b82f6}
.clear-cache-btn:active{transform:scale(.97)}
.clear-cache-btn:disabled{opacity:.6}
.pay-or{display:flex;align-items:center;gap:10px;margin:12px 0 2px;font-size:11px;color:var(--text-secondary)}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.pay-or:before,.pay-or:after{content:"";flex:1;height:1px;background:var(--glass-border)}
.qr-full{position:fixed;inset:0;z-index:1100;display:flex;flex-direction:column;background:#05060d;
  padding:max(10px,env(safe-area-inset-top)) 12px max(12px,env(safe-area-inset-bottom))}
.qr-full.hidden{display:none}
.qr-top{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:4px 2px 10px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.qr-top .amt{font-family:var(--font-mono);font-weight:800;font-size:15px;color:var(--neon-amber)}
.qr-top .hint{font-size:11px;color:var(--text-secondary)}
.qr-close{width:38px;height:38px;border-radius:50%;border:1px solid var(--glass-border);background:var(--glass-panel);color:var(--text-primary);font-size:16px;cursor:pointer}
.qr-img-wrap{flex:1;min-height:0;display:flex;align-items:center;justify-content:center}
.qr-img-wrap img{max-width:100%;max-height:100%;object-fit:contain;border-radius:14px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.qr-bottom{padding-top:10px}
.pending-note{background:rgba(156,163,175,.2);border:1px solid rgba(156,163,175,.4);border-radius:12px;padding:14px;
  font-size:13px;line-height:1.7;color:var(--text-primary);text-align:left}

/* Auto-Verify Animated Checking UI (NK Store theme) */
@keyframes apSpin{to{transform:rotate(360deg)}}
@keyframes apTickPop{0%{transform:scale(.75);opacity:.45}65%{transform:scale(1.12);opacity:1}100%{transform:scale(1);opacity:1}}
@keyframes apScaleIn{0%{transform:scale(.7);opacity:0}100%{transform:scale(1);opacity:1}}
.ap-ring-wrap{position:relative;width:88px;height:88px;margin:10px auto 14px;display:flex;align-items:center;justify-content:center}
.ap-ring-spin{position:absolute;inset:0;border-radius:50%;border:3px solid rgba(111,95,240,.18);border-top-color:var(--neon-purple);border-right-color:var(--neon-green);animation:apSpin 1s linear infinite}
.ap-sec-num{position:relative;font-family:var(--font-mono);font-size:28px;font-weight:900;color:var(--text-primary);display:flex;align-items:baseline;gap:2px}
.ap-sec-num small{font-size:13px;font-weight:700;color:var(--neon-amber)}
.ap-sec-pop{animation:apTickPop .32s ease}
.ap-meta-row{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;font-size:12px}
.ap-meta-pill{padding:5px 10px;border-radius:999px;background:var(--glass-panel);border:1px solid var(--glass-border);color:var(--text-secondary);font-family:var(--font-mono);font-weight:700}
.ap-meta-pill strong{color:var(--neon-amber)}
.ap-progress-track{width:100%;height:7px;border-radius:999px;background:rgba(255,255,255,.07);overflow:hidden;margin-bottom:10px;border:1px solid var(--glass-border)}
.ap-progress-fill{height:100%;width:0%;border-radius:999px;background:linear-gradient(90deg,var(--neon-purple),var(--neon-green));transition:width .35s ease}
.ap-badge-circle{width:64px;height:64px;margin:6px auto 12px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;animation:apScaleIn .35s ease}
.ap-badge-ok{background:rgba(61,220,151,.14);border:2px solid var(--neon-green);color:var(--neon-green);box-shadow:0 0 24px rgba(61,220,151,.25)}
.ap-badge-fail{background:rgba(255,176,32,.14);border:2px solid var(--neon-amber);color:var(--neon-amber);box-shadow:0 0 24px rgba(255,176,32,.22)}
.ap-congrats-amt{font-family:var(--font-mono);font-size:28px;font-weight:900;color:var(--neon-green);margin:4px 0 4px;animation:apTickPop .45s ease}
.ap-congrats-name{font-size:14px;font-weight:800;color:var(--text-primary);margin-bottom:10px;padding:5px 12px;display:inline-flex;align-items:center;gap:6px;border-radius:999px;background:rgba(61,220,151,.10);border:1px solid rgba(61,220,151,.3);animation:apScaleIn .4s ease}
</style>

<main class="page-shell">
<div class="owner-wrap">
  <?php require __DIR__ . '/../includes/topup-warning.php'; ?>
  <div class="panel owner-card">
    <div class="owner-title" style="display:flex;align-items:center;justify-content:space-between;gap:10px">
      <span><i class="fas fa-wallet" style="color:var(--neon-purple)"></i> BALANCE LOAD</span>
      <button type="button" id="clearCacheBtn" class="clear-cache-btn" data-no-busy><i class="fas fa-broom"></i> Clear cache</button>
    </div>
    <div class="owner-sub">Pay with QR, or deposit through our Telegram bot — your details are filled in for you.</div>

    <div class="owner-balance-line">Current balance: <strong id="ownerBalance">—</strong> NRP</div>

    <div class="warning-banner">
      <i class="fas fa-triangle-exclamation" style="margin-top:1px"></i>
      <span>Once a deposit is added to your balance it <strong>cannot be refunded</strong>. This is our policy — please confirm the amount before sending.</span>
    </div>


    <div class="amt-section-label">Choose an amount</div>
    <div class="amt-chip-grid" id="amountPresets"></div>

    <div class="field" style="margin-top:14px">
      <label><i class="fas fa-pen"></i> Or enter a custom amount</label>
      <input type="number" id="customAmount" placeholder="e.g. 750" min="10" step="1" inputmode="numeric">
    </div>

    <div class="amt-section-label" style="margin-top:14px">Payment method (Instant Auto-Verify)</div>
    <div class="amt-chip-grid" id="methodPresets">
      <button type="button" class="amt-chip active" data-method="esewa" data-cur="NPR" data-label="eSewa"><i class="fas fa-wallet" style="color:var(--neon-green)"></i> eSewa</button>
      <button type="button" class="amt-chip" data-method="khalti" data-cur="NPR" data-label="Khalti"><i class="fas fa-wallet" style="color:#ef4444"></i> Khalti</button>
      <button type="button" class="amt-chip" data-method="binance" data-cur="USD" data-label="Binance USDT"><i class="fas fa-coins" style="color:#f0b90b"></i> Binance</button>
    </div>

    <div class="profile-missing-note hidden" id="profileMissingNote">
      <i class="fas fa-circle-info"></i> Your name/number isn't set yet. <a href="/profile.php">Complete your profile</a> first so the owner can identify your deposit.
    </div>

    <button type="button" class="btn btn-solid" id="qrPayBtn" style="margin-top:16px;width:100%">
      <span class="btn-text"><i class="fas fa-bolt"></i> Deposit with Auto-Verify (min NRP 10)</span>
    </button>
    <div class="pay-or">or</div>
    <button type="button" class="btn btn-ghost" id="depositBtn" style="margin-top:8px;width:100%">
      <i class="fab fa-telegram" style="color:#29a9eb"></i> Deposit via Telegram
    </button>
    <div class="dim" style="font-size:11.5px;text-align:center;margin-top:8px;line-height:1.5">The bot shows the store QR, asks the amount and your eSewa transaction code.</div>
  </div>
</div>

<div id="apNameModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header"><i class="fas fa-bolt" style="color:var(--neon-purple)"></i> COMPLETE DEPOSIT</div>
    <div class="dim" style="font-size:12px;margin-bottom:12px">
      Amount: <strong id="apAmtLabel" style="color:var(--neon-amber)">NRP 0</strong> &middot; Method: <strong id="apMethodLabel" style="color:var(--neon-green)">eSewa</strong>
    </div>
    <div class="field">
      <label id="apNameFieldLabel"><i class="fas fa-user"></i> Enter Your eSewa / Bank Account Name</label>
      <input type="text" id="apSenderName" placeholder="e.g. Utshav Khadka" autocomplete="off">
    </div>
    <button type="button" class="btn btn-solid" id="apConfirmPayBtn" style="margin-bottom:8px;width:100%;position:relative">
      <span class="btn-text"><i class="fas fa-qrcode"></i> Pay</span>
      <span class="btn-spinner"><span class="spinner"></span></span>
    </button>
    <button type="button" class="btn btn-ghost" id="apCancelNameBtn" style="width:100%"><i class="fas fa-xmark"></i> Cancel</button>
  </div>
</div>

<div id="qrFull" class="qr-full hidden">
  <div class="qr-top">
    <div>
      <div class="amt" id="qrAmt">NRP 0</div>
      <div class="hint">Pay exact amount, then tap &ldquo;Payment Done&rdquo;. <span id="qrRefTag" style="color:var(--neon-amber);font-family:var(--font-mono)"></span></div>
    </div>
    <button type="button" class="qr-close" id="qrClose" aria-label="Close"><i class="fas fa-xmark"></i></button>
  </div>
  <div class="qr-img-wrap"><img id="qrPayImg" src="/assets/img/esewa-qr.jpg?v=20261213" alt="Scan and pay" onerror="if(!this.dataset.r){this.dataset.r=1;this.src='/assets/img/nk-pay-qr.jpg?t='+Date.now();}"></div>
  <div class="qr-bottom" style="display:flex;gap:8px">
    <button type="button" class="btn btn-ghost" id="qrCancelBtn" style="flex:0.7"><i class="fas fa-xmark"></i> Cancel</button>
    <button type="button" class="btn btn-solid" id="qrPaidBtn" style="flex:1.5;position:relative">
      <span class="btn-text"><i class="fas fa-check"></i> Payment Done</span>
      <span class="btn-spinner"><span class="spinner"></span></span>
    </button>
  </div>
</div>

<div id="apStatusModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%;text-align:center">
    <!-- VIEW 1: CHECKING BALANCE (1..3 sec = 1 count, 20 checks) -->
    <div id="apViewChecking">
      <div class="prompt-header" style="justify-content:center">
        <i class="fas fa-circle-notch fa-spin" style="color:var(--neon-purple)"></i> CHECKING BALANCE
      </div>
      <div class="ap-ring-wrap">
        <div class="ap-ring-spin"></div>
        <div class="ap-sec-num"><span id="apSecDigit">1</span><small>s</small></div>
      </div>
      <div class="ap-meta-row">
        <span class="ap-meta-pill">Check <strong id="apCheckCount">1</strong> / 20</span>
        <span class="ap-meta-pill">Ref: <code id="apCheckRef" style="color:var(--neon-blue)">-</code></span>
      </div>
      <div class="ap-progress-track">
        <div class="ap-progress-fill" id="apProgressFill"></div>
      </div>
      <div class="dim" style="font-size:12px;line-height:1.5;margin-bottom:14px">
        Counting 1 &middot; 2 &middot; 3 sec per check (max 20 checks).<br>Balance adds automatically once verified
      </div>
      <button type="button" class="btn btn-ghost" id="apCancelCheckBtn" style="width:100%">
        <i class="fas fa-xmark"></i> Cancel
      </button>
    </div>

    <!-- VIEW 2: CONGRATULATIONS (AUTO-VERIFIED & CREDITED) -->
    <div id="apViewCongrats" class="hidden">
      <div class="ap-badge-circle ap-badge-ok"><i class="fas fa-check"></i></div>
      <div class="prompt-header" style="justify-content:center;color:var(--neon-green)">CONGRATULATIONS!</div>
      <div class="ap-congrats-amt" id="apCongratsAmt">+ NRP 0</div>
      <div id="apCongratsName" class="ap-congrats-name hidden"></div>
      <div class="pending-note" style="text-align:center;margin-bottom:14px;border-color:rgba(61,220,151,.35);background:rgba(61,220,151,.08)">
        Amount automatically verified &amp; added to your wallet.<br>
        New Balance: <strong id="apCongratsBal" style="color:var(--neon-amber)">NRP 0</strong>
      </div>
      <button type="button" class="btn btn-solid" id="apCongratsOkBtn" style="width:100%">
        <i class="fas fa-check"></i> Done
      </button>
    </div>

    <!-- VIEW 3: WAITING FOR ADMIN APPROVAL (UNMATCHED AFTER 20 CHECKS) -->
    <div id="apViewRejected" class="hidden">
      <div class="ap-badge-circle ap-badge-fail"><i class="fas fa-hourglass-half"></i></div>
      <div class="prompt-header" style="justify-content:center;color:var(--neon-amber)">WAITING FOR ADMIN APPROVAL</div>
      <div class="pending-note" id="apRejectMsg" style="text-align:center;margin-bottom:14px;border-color:rgba(255,176,32,.4);background:rgba(255,176,32,.08)">
        Could not auto-verify after 20 checks (60s).<br>Your request is now <strong>Waiting for Admin Approval</strong>.
      </div>
      <button type="button" class="btn btn-ghost" id="apRejectCloseBtn" style="width:100%">
        <i class="fas fa-check"></i> OK
      </button>
    </div>
  </div>
</div>

<div id="txModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header"><i class="fas fa-hashtag"></i> SEND TRANSACTION ID</div>
    <div class="dim" style="font-size:12px;margin-bottom:12px">Amount: <strong id="txAmt" style="color:var(--neon-amber)"></strong>. We check your payment with this ID.</div>
    <div class="field"><label><i class="fas fa-receipt"></i> Transaction ID</label>
      <input type="text" id="txCode" placeholder="Enter transaction ID" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="20" inputmode="text" aria-describedby="txErr"></div>
    <div id="txErr" role="alert" style="display:none;margin:0 0 10px;padding:9px 11px;border-radius:10px;font-size:12.5px;line-height:1.45;color:#fecaca;background:rgba(239,68,68,.14);border:1px solid rgba(239,68,68,.55)"><i class="fas fa-triangle-exclamation"></i> <span id="txErrText"></span></div>
    <button class="btn btn-solid" id="txSendBtn" style="margin-bottom:8px;position:relative;width:100%">
      <span class="btn-text"><i class="fas fa-paper-plane"></i> Send</span>
      <span class="btn-spinner"><span class="spinner"></span></span>
    </button>
    <button class="btn btn-ghost" id="txBackBtn" style="width:100%"><i class="fas fa-arrow-left"></i> Back to QR</button>
  </div>
</div>

<div id="topupPendingModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%;text-align:center">
    <div class="prompt-header" style="justify-content:center"><i class="fas fa-hourglass-half" style="color:var(--neon-amber)"></i> ORDER PENDING</div>
    <div class="pending-note" id="pendingNote">
      Your order is pending (verifying order) ⏳<br>
      Please wait 10 min. After 10 min your order will be automatically completed ✅ if your payment is real! 🤣
    </div>
    <button class="btn btn-solid" id="pendingOk" style="margin-top:14px;width:100%"><i class="fas fa-check"></i> OK</button>
  </div>
</div>
</main>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, getData, toast, backendFetch, cacheClear } from '/assets/js/app.js?v=20261112-1';
import { _0x9e1a } from '/assets/js/nk-pay-core.js?v=20261213';

const AMOUNT_PRESETS = [100, 300, 500, 1000, 2000, 5000];
// src by SRT X CHEATS. Copy right SRT X CHEATS
const MIN_AMOUNT = 10;
const QR_MIN_AMOUNT = 10;

const amountInput = document.getElementById('customAmount');
const chipGrid = document.getElementById('amountPresets');
// src by SRT X CHEATS. Copy right SRT X CHEATS
const depositBtn = document.getElementById('depositBtn');
const missingNote = document.getElementById('profileMissingNote');

let profileCache = null;

// src by SRT X CHEATS. Copy right SRT X CHEATS
function renderPresets() {
    chipGrid.innerHTML = AMOUNT_PRESETS.map(v =>
        `<button type="button" class="amt-chip" data-amt="${v}">NRP ${v}</button>`
    ).join('');
    chipGrid.querySelectorAll('.amt-chip').forEach(btn => {
        // src by SRT X CHEATS. Copy right SRT X CHEATS
        btn.addEventListener('click', () => {
            amountInput.value = btn.dataset.amt;
            syncActiveChip();
        });
    });
// src by SRT X CHEATS. Copy right SRT X CHEATS
}

function syncActiveChip() {
    const val = amountInput.value;
    chipGrid.querySelectorAll('.amt-chip').forEach(b => b.classList.toggle('active', b.dataset.amt === val));
// src by SRT X CHEATS. Copy right SRT X CHEATS
}
amountInput.addEventListener('input', syncActiveChip);

document.getElementById('clearCacheBtn').addEventListener('click', async (e) => {
    const b = e.currentTarget; b.disabled = true;
    // src by SRT X CHEATS. Copy right SRT X CHEATS
    try { cacheClear(); } catch (_) {}
    try { if (window.caches) { const ks = await caches.keys(); await Promise.all(ks.map((k) => caches.delete(k))); } } catch (_) {}
    try { const regs = await (navigator.serviceWorker?.getRegistrations?.() || []); await Promise.all(regs.map((r) => r.unregister())); } catch (_) {}
    toast('Cache cleared ✅ reloading...', 'success');
    setTimeout(() => location.replace(location.pathname + '?c=' + Date.now()), 600);
// src by SRT X CHEATS. Copy right SRT X CHEATS
});
const $ = (id) => document.getElementById(id);
let qrAmount = 0;
const lockScroll = (on) => { document.documentElement.style.overflow = on ? 'hidden' : ''; };
const openOv = (id) => $(id).classList.remove('hidden');
// src by SRT X CHEATS. Copy right SRT X CHEATS
const closeOv = (id) => $(id).classList.add('hidden');
function setBusy(btn, on) { btn.classList.toggle('loading', on); btn.disabled = on; }

_0x9e1a({ backendFetch, toast, getProfile: () => profileCache, setQrAmount: (v) => { qrAmount = v; }, minAmount: QR_MIN_AMOUNT });
$('txBackBtn').addEventListener('click', () => { closeOv('txModal'); openOv('qrFull'); });
// The transaction-code rules are NOT checked or described here on purpose: the server validates and rejects a bad code at once
// (see /api/user/topup-qr). Showing the format in the browser would only teach fakers how to build a code that passes.
function showTxErr(msg) {
    const box = $('txErr');
    if (!msg) { box.style.display = 'none'; return; }
    $('txErrText').textContent = msg; box.style.display = 'block';
}
$('txCode').addEventListener('input', () => showTxErr(''));
// src by SRT X CHEATS. Copy right SRT X CHEATS

$('txSendBtn').addEventListener('click', async () => {
    const txCode = $('txCode').value.trim();
    if (!txCode) { const m = 'Enter your eSewa transaction ID.'; showTxErr(m); toast(m, 'error'); $('txCode').focus(); return; }
    showTxErr('');
    const btn = $('txSendBtn');
    // src by SRT X CHEATS. Copy right SRT X CHEATS
    setBusy(btn, true);
    try {
        await backendFetch('/api/user/topup-qr', { method: 'POST', body: JSON.stringify({ amount: qrAmount, txCode }) });
        closeOv('txModal'); lockScroll(false);
        $('txCode').value = ''; amountInput.value = ''; syncActiveChip();
        // src by SRT X CHEATS. Copy right SRT X CHEATS
        openOv('topupPendingModal');
        setTimeout(() => { try { window.srtFxConfetti && window.srtFxConfetti(); } catch (_) {} }, 250);
        // ~5 s after sending, re-read the account: if the payment was checked and found fake, the strike warning shows now
        // (same as when an admin presses Cancel). A real payment changes nothing here.
        setTimeout(async () => {
            const before = Number(profileCache?.fakePayment?.count || 0);
            try {
                profileCache = await getData('profile', { force: true, strict: true });
                if ($('ownerBalance')) $('ownerBalance').textContent = profileCache?.balance ?? 0;
                if (window.srtxRenderFakePay) window.srtxRenderFakePay(profileCache);
                const f = profileCache?.fakePayment;
                if (f && Number(f.count) > before) toast(f.text || 'Your payment was marked as fake.', 'error');
            } catch (_) {}
        }, 5000);
    } catch (e) {
        showTxErr(e.message || 'Could not send. Try again.');   // e.g. the server's "Payment rejected: ..." for a fake code
        toast(e.message || 'Could not send. Try again.', 'error');
        $('txCode').focus();
    } finally {
        // src by SRT X CHEATS. Copy right SRT X CHEATS
        setBusy(btn, false);
    }
});
$('pendingOk').addEventListener('click', () => closeOv('topupPendingModal'));

// src by SRT X CHEATS. Copy right SRT X CHEATS
requireAuth(async (user) => {
    renderPresets();

    try {
        profileCache = await getData('profile');
        // src by SRT X CHEATS. Copy right SRT X CHEATS
        document.getElementById('ownerBalance').textContent = profileCache?.balance ?? 0;
        if (window.srtxRenderFakePay) window.srtxRenderFakePay(profileCache);
    } catch (e) {
        console.error('[owner] profile load failed', e);
    }
// src by SRT X CHEATS. Copy right SRT X CHEATS

    depositBtn.addEventListener('click', async () => {
        if (!profileCache?.profileName || !profileCache?.profilePhone) {
            toast('Add your name and number in Profile first', 'error');
            missingNote.classList.remove('hidden');
            return;
        }
        missingNote.classList.add('hidden');
        // open the tab right now (inside the tap) so pop-up blockers allow it, then point it at the bot
        const tab = window.open('', '_blank');
        depositBtn.disabled = true;
        try {
            const r = await backendFetch('/api/user/telegram-deposit-link', { method: 'POST' });
            if (tab) tab.location.href = r.url; else window.location.href = r.url;
        } catch (e) {
            if (tab) tab.close();
            toast(e.message || 'Could not open Telegram. Please try again.', 'error');
        } finally { depositBtn.disabled = false; }
    });
});
</script>
