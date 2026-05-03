<?php if ( ! defined( 'ABSPATH' ) ) exit;
$s = IG_DB::get_settings();
?>
<div class="ig-wrap">
  <div class="ig-header">
    <div>
      <h1 class="ig-title">Settings</h1>
      <p class="ig-subtitle">Configure your company information for invoices.</p>
    </div>
  </div>

  <div class="ig-card" style="max-width:720px;">
    <div class="ig-card-header">
      <h2 class="ig-card-title">Company Information</h2>
    </div>

    <div class="ig-form-grid">
      <div class="ig-field ig-field-full">
        <label for="s-company-name">Company Name <span class="required">*</span></label>
        <input type="text" id="s-company-name" value="<?php echo esc_attr( $s['company_name'] ?? '' ); ?>" placeholder="Your company name">
      </div>
      <div class="ig-field">
        <label for="s-ceo-name">Your Name (CEO)</label>
        <input type="text" id="s-ceo-name" value="<?php echo esc_attr( $s['ceo_name'] ?? '' ); ?>" placeholder="John Doe">
      </div>
      <div class="ig-field">
        <label for="s-company-email">Company Email</label>
        <input type="email" id="s-company-email" value="<?php echo esc_attr( $s['company_email'] ?? '' ); ?>" placeholder="billing@company.com">
      </div>
      <div class="ig-field">
        <label for="s-company-phone">Phone Number</label>
        <input type="text" id="s-company-phone" value="<?php echo esc_attr( $s['company_phone'] ?? '' ); ?>" placeholder="+1 555 000 0000">
      </div>
      <div class="ig-field ig-field-full">
        <label for="s-company-address">Company Address</label>
        <textarea id="s-company-address" rows="3" placeholder="Street, City, ZIP, Country"><?php echo esc_textarea( $s['company_address'] ?? '' ); ?></textarea>
      </div>
    </div>

    <div class="ig-card-header" style="margin-top:24px; border-top:1px solid #F1F5F9; padding-top:24px;">
      <h2 class="ig-card-title">Invoice Preferences</h2>
    </div>

    <div class="ig-form-grid">
      <div class="ig-field">
        <label for="s-currency">Currency Symbol</label>
        <input type="text" id="s-currency" value="<?php echo esc_attr( $s['currency_symbol'] ?? '€' ); ?>" placeholder="€" maxlength="5">
      </div>
      <div class="ig-field">
        <label for="s-prefix">Invoice Number Prefix</label>
        <input type="text" id="s-prefix" value="<?php echo esc_attr( $s['invoice_prefix'] ?? 'INV' ); ?>" placeholder="INV" maxlength="10">
        <span class="ig-field-hint">e.g. prefix INV → INV-2025-0001</span>
      </div>
    </div>

    <div class="ig-form-actions">
      <button class="ig-btn ig-btn-primary" id="ig-save-settings-btn">Save Settings</button>
      <div id="ig-settings-msg" class="ig-msg" style="display:none;"></div>
    </div>
  </div>
</div>
