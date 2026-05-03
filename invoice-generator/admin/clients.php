<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ig-wrap">
  <div class="ig-header">
    <div>
      <h1 class="ig-title">Clients</h1>
      <p class="ig-subtitle">Manage your client directory.</p>
    </div>
    <button class="ig-btn ig-btn-primary" id="ig-add-client-btn">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add Client
    </button>
  </div>

  <div class="ig-card" id="ig-client-form-card" style="display:none;">
    <div class="ig-card-header">
      <h2 class="ig-card-title" id="ig-form-title">Add New Client</h2>
      <button class="ig-btn ig-btn-ghost" id="ig-cancel-btn">Cancel</button>
    </div>
    <div class="ig-form-grid">
      <input type="hidden" id="ig-client-id" value="">
      <div class="ig-field">
        <label for="ig-shop-name">Shop / Business Name <span class="required">*</span></label>
        <input type="text" id="ig-shop-name" placeholder="e.g. Acme Store" required>
      </div>
      <div class="ig-field">
        <label for="ig-name">Contact Name <span class="required">*</span></label>
        <input type="text" id="ig-name" placeholder="Full name" required>
      </div>
      <div class="ig-field">
        <label for="ig-email">Email Address <span class="required">*</span></label>
        <input type="email" id="ig-email" placeholder="contact@shop.com" required>
      </div>
      <div class="ig-field ig-field-full">
        <label for="ig-address">Complete Address <span class="required">*</span></label>
        <textarea id="ig-address" rows="3" placeholder="Street, City, ZIP, Country"></textarea>
      </div>
    </div>
    <div class="ig-form-actions">
      <button class="ig-btn ig-btn-primary" id="ig-save-client-btn">Save Client</button>
      <div id="ig-client-msg" class="ig-msg" style="display:none;"></div>
    </div>
  </div>

  <div class="ig-card">
    <div class="ig-card-header">
      <h2 class="ig-card-title">All Clients</h2>
      <input type="text" id="ig-client-search" class="ig-search" placeholder="Search clients…">
    </div>
    <div id="ig-clients-loading" class="ig-loading">Loading clients…</div>
    <table class="ig-table" id="ig-clients-table" style="display:none;">
      <thead>
        <tr>
          <th>Shop Name</th>
          <th>Contact</th>
          <th>Email</th>
          <th>Address</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="ig-clients-tbody"></tbody>
    </table>
    <div id="ig-no-clients" class="ig-empty" style="display:none;">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
      <p>No clients yet. Click "Add Client" to get started.</p>
    </div>
  </div>
</div>

<!-- Delete confirmation modal -->
<div id="ig-modal" class="ig-modal-backdrop" style="display:none;">
  <div class="ig-modal">
    <h3>Delete Client</h3>
    <p>Are you sure you want to delete this client? This action cannot be undone.</p>
    <div class="ig-modal-actions">
      <button class="ig-btn ig-btn-ghost" id="ig-modal-cancel">Cancel</button>
      <button class="ig-btn ig-btn-danger" id="ig-modal-confirm">Delete</button>
    </div>
  </div>
</div>
