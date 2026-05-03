<?php if ( ! defined( 'ABSPATH' ) ) exit;
$settings = IG_DB::get_settings();
$currency = $settings['currency_symbol'] ?? '€';
?>
<div class="ig-wrap">
  <div class="ig-header">
    <div>
      <h1 class="ig-title">New Invoice</h1>
      <p class="ig-subtitle">Create and dispatch a professional invoice in seconds.</p>
    </div>
  </div>

  <div class="ig-invoice-layout">
    <!-- LEFT: Form -->
    <div class="ig-form-col">
      <div class="ig-card">
        <div class="ig-card-header">
          <h2 class="ig-card-title">Invoice Details</h2>
        </div>

        <div class="ig-field">
          <label for="ig-inv-client">Client <span class="required">*</span></label>
          <select id="ig-inv-client">
            <option value="">— Select a client —</option>
          </select>
          <a href="<?php echo admin_url('admin.php?page=ig-clients'); ?>" class="ig-hint-link">+ Add new client</a>
        </div>

        <!-- Client preview -->
        <div id="ig-client-preview" class="ig-client-preview" style="display:none;">
          <div class="ig-preview-label">Billing to</div>
          <div class="ig-preview-shop" id="ig-preview-shop"></div>
          <div class="ig-preview-name" id="ig-preview-name"></div>
          <div class="ig-preview-email" id="ig-preview-email"></div>
          <div class="ig-preview-addr" id="ig-preview-addr"></div>
        </div>

        <div class="ig-field">
          <label for="ig-inv-month">Invoice Month <span class="required">*</span></label>
          <input type="month" id="ig-inv-month">
        </div>

        <div class="ig-field">
          <label for="ig-inv-description">Product / Service Description <span class="required">*</span></label>
          <input type="text" id="ig-inv-description" placeholder="e.g. Monthly subscription, Consulting…">
        </div>

        <div class="ig-row-fields">
          <div class="ig-field">
            <label for="ig-inv-qty">Quantity <span class="required">*</span></label>
            <input type="number" id="ig-inv-qty" placeholder="0" min="0" step="0.01">
          </div>
          <div class="ig-field">
            <label for="ig-inv-unit">Unit Price (<?php echo esc_html( $currency ); ?>) <span class="required">*</span></label>
            <input type="number" id="ig-inv-unit" placeholder="0.00" min="0" step="0.01">
          </div>
        </div>

        <div class="ig-total-display">
          <span class="ig-total-label">Total</span>
          <span class="ig-total-amount" id="ig-inv-total"><?php echo esc_html( $currency ); ?>0.00</span>
        </div>

          <div class="ig-field">
            <label for="ig-inv-notes">Notes / Payment Terms <small>(optional)</small></label>
            <textarea id="ig-inv-notes" rows="3"e.g. Paiement sous 30 jours à la réception de la facture. Nous vous remercions pour votre confiance."></textarea>
          </div>

        <div class="ig-form-actions">
          <button class="ig-btn ig-btn-primary ig-btn-lg" id="ig-generate-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Generate Invoice
          </button>
          <div id="ig-inv-msg" class="ig-msg" style="display:none;"></div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Actions panel (shown after generation) -->
    <div class="ig-actions-col" id="ig-actions-panel" style="display:none;">
      <div class="ig-card ig-actions-card">
        <div class="ig-success-badge">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h3 class="ig-actions-title">Invoice Generated!</h3>
        <p class="ig-actions-sub" id="ig-actions-invnum"></p>

        <div class="ig-action-buttons">
          <button class="ig-btn ig-btn-secondary ig-btn-full" id="ig-download-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Download PDF
          </button>

          <div class="ig-divider"><span>then send</span></div>

          <div class="ig-email-form">
            <div class="ig-field">
              <label>To</label>
              <input type="email" id="ig-email-to" readonly>
            </div>
            <div class="ig-field">
              <label>Subject</label>
              <input type="text" id="ig-email-subject">
            </div>
            <div class="ig-field">
              <label>Message</label>
              <textarea id="ig-email-body" rows="6"></textarea>
            </div>
            <button class="ig-btn ig-btn-primary ig-btn-full" id="ig-send-email-btn">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
              Send Invoice by Email
            </button>
            <div id="ig-email-msg" class="ig-msg" style="display:none;"></div>
          </div>
        </div>

        <button class="ig-btn ig-btn-ghost ig-btn-full" id="ig-new-invoice-btn" style="margin-top:12px;">
          Create Another Invoice
        </button>
      </div>
    </div>
  </div>
</div>
