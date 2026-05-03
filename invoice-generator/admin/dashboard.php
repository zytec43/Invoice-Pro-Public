<?php if ( ! defined( 'ABSPATH' ) ) exit;
$stats    = IG_DB::get_stats();
$invoices = IG_DB::get_invoices( 10 );
$settings = IG_DB::get_settings();
$currency = $settings['currency_symbol'] ?? '€';
?>
<div class="ig-wrap">
  <div class="ig-header">
    <div>
      <h1 class="ig-title">Invoice Generator <span>Pro</span></h1>
      <p class="ig-subtitle">Welcome back<?php echo $settings['ceo_name'] ? ', ' . esc_html( $settings['ceo_name'] ) : ''; ?>.</p>
    </div>
    <a href="<?php echo admin_url('admin.php?page=ig-new-invoice'); ?>" class="ig-btn ig-btn-primary">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New Invoice
    </a>
  </div>

  <div class="ig-stats-grid">
    <div class="ig-stat-card">
      <div class="ig-stat-icon" style="background:#E8F4FD;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      <div class="ig-stat-body">
        <p class="ig-stat-label">Total Clients</p>
        <p class="ig-stat-value"><?php echo esc_html( $stats['total_clients'] ); ?></p>
      </div>
    </div>
    <div class="ig-stat-card">
      <div class="ig-stat-icon" style="background:#F0FDF4;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      <div class="ig-stat-body">
        <p class="ig-stat-label">Total Invoices</p>
        <p class="ig-stat-value"><?php echo esc_html( $stats['total_invoices'] ); ?></p>
      </div>
    </div>
    <div class="ig-stat-card">
      <div class="ig-stat-icon" style="background:#FFFBEB;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
      </div>
      <div class="ig-stat-body">
        <p class="ig-stat-label">Total Revenue</p>
        <p class="ig-stat-value"><?php echo esc_html( $currency . number_format( $stats['total_revenue'], 2 ) ); ?></p>
      </div>
    </div>
    <div class="ig-stat-card">
      <div class="ig-stat-icon" style="background:#FDF4FF;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#9333EA" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      </div>
      <div class="ig-stat-body">
        <p class="ig-stat-label">This Month</p>
        <p class="ig-stat-value"><?php echo esc_html( $currency . number_format( $stats['this_month'], 2 ) ); ?></p>
      </div>
    </div>
  </div>

  <div class="ig-card">
    <div class="ig-card-header">
      <h2 class="ig-card-title">Recent Invoices</h2>
      <a href="<?php echo admin_url('admin.php?page=ig-new-invoice'); ?>" class="ig-btn ig-btn-secondary">Create New</a>
    </div>
    <?php if ( empty( $invoices ) ) : ?>
      <div class="ig-empty">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <p>No invoices yet. <a href="<?php echo admin_url('admin.php?page=ig-new-invoice'); ?>">Create your first invoice →</a></p>
      </div>
    <?php else : ?>
    <table class="ig-table">
      <thead><tr><th>#</th><th>Client</th><th>Month</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ( $invoices as $inv ) : ?>
        <tr>
          <td><strong><?php echo esc_html( $inv->invoice_number ); ?></strong></td>
          <td>
            <span class="ig-client-name"><?php echo esc_html( $inv->shop_name ); ?></span>
            <span class="ig-client-sub"><?php echo esc_html( $inv->client_name ); ?></span>
          </td>
          <td><?php echo esc_html( $inv->invoice_month ); ?></td>
          <td class="ig-amount"><?php echo esc_html( $currency . number_format( $inv->total, 2 ) ); ?></td>
          <td>
            <?php if ( $inv->sent_at ) : ?>
              <span class="ig-badge ig-badge-sent">Sent</span>
            <?php else : ?>
              <span class="ig-badge ig-badge-draft">Draft</span>
            <?php endif; ?>
          </td>
          <td class="ig-muted"><?php echo esc_html( date( 'd M Y', strtotime( $inv->created_at ) ) ); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>
