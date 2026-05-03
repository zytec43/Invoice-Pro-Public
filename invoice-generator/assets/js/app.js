/* Invoice Generator Pro — Frontend JS */
(function ($) {
  'use strict';

  const { ajaxUrl, nonce, settings } = igData;
  const currency = settings.currency_symbol || '€';

  /* ──────────────────────────────────────────────────────────────
     Helpers
  ────────────────────────────────────────────────────────────── */
  function ajax(action, data) {
    return $.post(ajaxUrl, { action, nonce, ...data });
  }

  function showMsg(el, msg, type = 'success') {
    $(el).text(msg).removeClass('success error').addClass(type).show();
    if (type === 'success') setTimeout(() => $(el).fadeOut(), 4000);
  }

  function fmt(n) {
    return currency + parseFloat(n || 0).toFixed(2);
  }

  function currentPage() {
    return new URLSearchParams(window.location.search).get('page');
  }

  /* ──────────────────────────────────────────────────────────────
     CLIENTS PAGE
  ────────────────────────────────────────────────────────────── */
  if (currentPage() === 'ig-clients') {

    let allClients = [];
    let deleteTargetId = null;

    function loadClients() {
      ajax('ig_get_clients').done(res => {
        if (!res.success) return;
        allClients = res.data || [];
        renderClients(allClients);
        $('#ig-clients-loading').hide();
        $('#ig-clients-table').toggle(allClients.length > 0);
        $('#ig-no-clients').toggle(allClients.length === 0);
      });
    }

    function renderClients(list) {
      const tbody = $('#ig-clients-tbody').empty();
      list.forEach(c => {
        tbody.append(`
          <tr data-id="${c.id}">
            <td><strong>${escHtml(c.shop_name)}</strong></td>
            <td>${escHtml(c.name)}</td>
            <td><a href="mailto:${escHtml(c.email)}">${escHtml(c.email)}</a></td>
            <td style="white-space:pre-line;font-size:13px;">${escHtml(c.address)}</td>
            <td style="white-space:nowrap;">
              <button class="ig-action-btn edit" data-id="${c.id}" title="Edit">✏️ Edit</button>
              <button class="ig-action-btn delete" data-id="${c.id}" title="Delete">🗑 Delete</button>
            </td>
          </tr>`);
      });
      $('#ig-clients-table').toggle(list.length > 0);
      $('#ig-no-clients').toggle(list.length === 0);
    }

    function resetForm() {
      $('#ig-client-id').val('');
      $('#ig-shop-name, #ig-name, #ig-email, #ig-address').val('');
      $('#ig-form-title').text('Add New Client');
      $('#ig-client-msg').hide();
    }

    function openForm() {
      resetForm();
      $('#ig-client-form-card').slideDown(200);
      $('html, body').animate({ scrollTop: 0 }, 300);
    }

    $('#ig-add-client-btn').on('click', openForm);

    $('#ig-cancel-btn').on('click', () => {
      $('#ig-client-form-card').slideUp(200);
      resetForm();
    });

    $('#ig-save-client-btn').on('click', function () {
      const data = {
        id:        $('#ig-client-id').val(),
        shop_name: $('#ig-shop-name').val().trim(),
        name:      $('#ig-name').val().trim(),
        email:     $('#ig-email').val().trim(),
        address:   $('#ig-address').val().trim(),
      };
      if (!data.shop_name || !data.name || !data.email) {
        showMsg('#ig-client-msg', 'Please fill in all required fields.', 'error');
        return;
      }
      const $btn = $(this).prop('disabled', true).text('Saving…');
      ajax('ig_save_client', data).done(res => {
        if (res.success) {
          showMsg('#ig-client-msg', 'Client saved successfully!');
          loadClients();
          setTimeout(() => $('#ig-client-form-card').slideUp(200), 1500);
        } else {
          showMsg('#ig-client-msg', 'Error saving client.', 'error');
        }
      }).always(() => $btn.prop('disabled', false).text('Save Client'));
    });

    // Edit
    $(document).on('click', '.ig-action-btn.edit', function () {
      const id = $(this).data('id');
      const c  = allClients.find(x => x.id == id);
      if (!c) return;
      $('#ig-client-id').val(c.id);
      $('#ig-shop-name').val(c.shop_name);
      $('#ig-name').val(c.name);
      $('#ig-email').val(c.email);
      $('#ig-address').val(c.address);
      $('#ig-form-title').text('Edit Client');
      $('#ig-client-form-card').slideDown(200);
      $('html, body').animate({ scrollTop: 0 }, 300);
    });

    // Delete
    $(document).on('click', '.ig-action-btn.delete', function () {
      deleteTargetId = $(this).data('id');
      $('#ig-modal').show();
    });
    $('#ig-modal-cancel').on('click', () => { $('#ig-modal').hide(); deleteTargetId = null; });
    $('#ig-modal-confirm').on('click', function () {
      if (!deleteTargetId) return;
      const $btn = $(this).prop('disabled', true).text('Deleting…');
      ajax('ig_delete_client', { id: deleteTargetId }).done(() => {
        loadClients();
        $('#ig-modal').hide();
        deleteTargetId = null;
      }).always(() => $btn.prop('disabled', false).text('Delete'));
    });

    // Search
    $('#ig-client-search').on('input', function () {
      const q = $(this).val().toLowerCase();
      renderClients(q ? allClients.filter(c =>
        c.shop_name.toLowerCase().includes(q) ||
        c.name.toLowerCase().includes(q) ||
        c.email.toLowerCase().includes(q)
      ) : allClients);
    });

    loadClients();
  }

  /* ──────────────────────────────────────────────────────────────
     INVOICE PAGE
  ────────────────────────────────────────────────────────────── */
  if (currentPage() === 'ig-new-invoice') {

    let clients      = [];
    let currentPDF   = null;   // jsPDF instance
    let savedInvoice = null;   // saved invoice data from server

    // Load clients
    ajax('ig_get_clients').done(res => {
      if (!res.success) return;
      clients = res.data || [];
      const sel = $('#ig-inv-client');
      clients.forEach(c => sel.append(`<option value="${c.id}">${escHtml(c.shop_name)} — ${escHtml(c.name)}</option>`));
    });

    // Client preview on select
    $('#ig-inv-client').on('change', function () {
      const c = clients.find(x => x.id == $(this).val());
      if (c) {
        $('#ig-preview-shop').text(c.shop_name);
        $('#ig-preview-name').text(c.name);
        $('#ig-preview-email').text(c.email);
        $('#ig-preview-addr').text(c.address);
        $('#ig-client-preview').show();
      } else {
        $('#ig-client-preview').hide();
      }
    });

    // Auto-compute total
    function updateTotal() {
      const qty  = parseFloat($('#ig-inv-qty').val())  || 0;
      const unit = parseFloat($('#ig-inv-unit').val()) || 0;
      $('#ig-inv-total').text(fmt(qty * unit));
    }
    $('#ig-inv-qty, #ig-inv-unit').on('input', updateTotal);

    // Set default month to current
    const now = new Date();
    $('#ig-inv-month').val(`${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`);

    // ── GENERATE INVOICE ─────────────────────────────────────
    $('#ig-generate-btn').on('click', async function () {
      const clientId    = $('#ig-inv-client').val();
      const month       = $('#ig-inv-month').val();
      const description = $('#ig-inv-description').val().trim();
      const qty         = parseFloat($('#ig-inv-qty').val());
      const unit        = parseFloat($('#ig-inv-unit').val());

      if (!clientId)          return showMsg('#ig-inv-msg', 'Please select a client.', 'error');
      if (!month)             return showMsg('#ig-inv-msg', 'Please select an invoice month.', 'error');
      if (!description)       return showMsg('#ig-inv-msg', 'Please enter a description.', 'error');
      if (!qty  || qty  <= 0) return showMsg('#ig-inv-msg', 'Please enter a valid quantity.', 'error');
      if (!unit || unit <= 0) return showMsg('#ig-inv-msg', 'Please enter a valid unit price.', 'error');

      const $btn = $(this).prop('disabled', true).text('Generating…');

      // Save invoice to DB
      const saveRes = await ajax('ig_save_invoice', {
        client_id:     clientId,
        quantity:      qty,
        unit_amount:   unit,
        invoice_month: formatMonth(month),
        notes:         $('#ig-inv-notes').val(),
      });

      if (!saveRes.success) {
        showMsg('#ig-inv-msg', 'Error saving invoice.', 'error');
        $btn.prop('disabled', false).text('Generate Invoice');
        return;
      }

      savedInvoice = saveRes.data;
      const client = clients.find(c => c.id == clientId);

      // Build PDF — guard against library load failure
      const pdf = buildPDF({
        invoice: savedInvoice,
        client,
        description,
        qty,
        unit,
        total: qty * unit,
        month: formatMonth(month),
        notes: $('#ig-inv-notes').val(),
      });

      if (!pdf) {
        showMsg('#ig-inv-msg', 'PDF library failed to load. Please refresh and try again.', 'error');
        $btn.prop('disabled', false).text('Generate Invoice');
        return;
      }

      currentPDF = pdf;

      // Populate email panel
      const monthStr = formatMonth(month);
      $('#ig-email-to').val(client.email);
      $('#ig-email-subject').val(`Invoice ${savedInvoice.invoice_number} — ${monthStr}`);
      $('#ig-email-body').val(
        `Dear ${client.name},\n\nPlease find attached your invoice for ${monthStr}.\n\n` +
        `Invoice #: ${savedInvoice.invoice_number}\n` +
        `Description: ${description}\n` +
        `Quantity: ${qty}\n` +
        `Unit Price: ${fmt(unit)}\n` +
        `Total: ${fmt(qty * unit)}\n\n` +
        (savedInvoice.notes ? `Notes: ${savedInvoice.notes}\n\n` : '') +
        `Kind regards,\n${settings.ceo_name || settings.company_name}`
      );

      $('#ig-actions-invnum').text(`Invoice #${savedInvoice.invoice_number} — ${monthStr}`);
      $('#ig-actions-panel').show();
      $('html, body').animate({ scrollTop: 0 }, 400);
      $btn.prop('disabled', false).html('<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg> Generate Invoice');
    });

    // ── DOWNLOAD ─────────────────────────────────────────────
    $('#ig-download-btn').on('click', function () {
      if (!currentPDF || !savedInvoice) return;
      currentPDF.save(`${savedInvoice.invoice_number}.pdf`);
    });

    // ── SEND EMAIL ───────────────────────────────────────────
    $('#ig-send-email-btn').on('click', async function () {
      if (!currentPDF || !savedInvoice) return;
      const toEmail = $('#ig-email-to').val().trim();
      if (!toEmail) return showMsg('#ig-email-msg', 'No email address found for this client.', 'error');

      const $btn    = $(this).prop('disabled', true).text('Sending…');
      const pdfB64  = currentPDF.output('datauristring');
      const filename= `${savedInvoice.invoice_number}.pdf`;

      const res = await ajax('ig_send_invoice', {
        invoice_id: savedInvoice.id,
        pdf_base64: pdfB64,
        to_email:   toEmail,
        subject:    $('#ig-email-subject').val(),
        body:       $('#ig-email-body').val(),
        filename,
      });

      if (res.success) {
        showMsg('#ig-email-msg', '✓ Invoice sent successfully!', 'success');
      } else {
        showMsg('#ig-email-msg', res.data || 'Failed to send email.', 'error');
      }
      $btn.prop('disabled', false).html('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Send Invoice by Email');
    });

    // ── NEW INVOICE ───────────────────────────────────────────
    $('#ig-new-invoice-btn').on('click', function () {
      $('#ig-actions-panel').hide();
      $('#ig-inv-client').val('').trigger('change');
      $('#ig-inv-description, #ig-inv-qty, #ig-inv-unit, #ig-inv-notes').val('');
      updateTotal();
      currentPDF   = null;
      savedInvoice = null;
    });
  }

  /* ──────────────────────────────────────────────────────────────
     SETTINGS PAGE
  ────────────────────────────────────────────────────────────── */
  if (currentPage() === 'ig-settings') {
    $('#ig-save-settings-btn').on('click', function () {
      const data = {
        company_name:    $('#s-company-name').val(),
        ceo_name:        $('#s-ceo-name').val(),
        company_email:   $('#s-company-email').val(),
        company_phone:   $('#s-company-phone').val(),
        company_address: $('#s-company-address').val(),
        currency_symbol: $('#s-currency').val(),
        invoice_prefix:  $('#s-prefix').val(),
      };
      const $btn = $(this).prop('disabled', true).text('Saving…');
      ajax('ig_save_settings', data).done(res => {
        if (res.success) showMsg('#ig-settings-msg', '✓ Settings saved!', 'success');
        else showMsg('#ig-settings-msg', 'Error saving settings.', 'error');
      }).always(() => $btn.prop('disabled', false).text('Save Settings'));
    });
  }

  /* ──────────────────────────────────────────────────────────────
     PDF BUILDER (jsPDF)
  ────────────────────────────────────────────────────────────── */
  function buildPDF({ invoice, client, description, qty, unit, total, month, notes }) {
    // FIX 1: Correctly resolve jsPDF constructor across all jsPDF bundle formats
    const jsPDF = (window.jspdf && window.jspdf.jsPDF)
               || (window.jsPDF && window.jsPDF.jsPDF)
               || window.jsPDF;

    if (typeof jsPDF !== 'function') {
      console.error('jsPDF not loaded or not a constructor. window.jspdf =', window.jspdf, 'window.jsPDF =', window.jsPDF);
      return null;
    }

    const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

    // FIX 2: autoTable is injected onto the jsPDF prototype by the plugin;
    //        check the instance (not the constructor) after instantiation.
    if (typeof doc.autoTable !== 'function') {
      console.error('jsPDF AutoTable plugin not loaded — ensure jspdf.plugin.autotable.min.js is enqueued after jspdf.');
      return null;
    }

    const W      = 210;
    const margin = 18;
    const navy   = [15, 30, 53];
    const gold   = [201, 168, 76];
    const white  = [255, 255, 255];
    const grey   = [100, 116, 139];
    const light  = [241, 245, 249];

    // ── Navy header bar ──────────────────────────────────────
    doc.setFillColor(...navy);
    doc.rect(0, 0, W, 42, 'F');

    // Company name
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(20);
    doc.setTextColor(...white);
    doc.text(settings.company_name || 'Your Company', margin, 20);

    // "INVOICE" label (right)
    doc.setFontSize(10);
    doc.setTextColor(...gold);
    doc.setFont('helvetica', 'bold');
    doc.text('INVOICE', W - margin, 14, { align: 'right' });

    // Invoice number / month / date
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.setTextColor(...white);
    doc.text(`#${invoice.invoice_number}`, W - margin, 20, { align: 'right' });
    doc.text(`Month: ${month}`,            W - margin, 26, { align: 'right' });
    doc.text(`Date: ${formatDate(new Date())}`, W - margin, 32, { align: 'right' });

    // Company contact line
    doc.setFontSize(8);
    doc.setTextColor(...gold);
    if (settings.company_address) {
      doc.text(settings.company_address.replace(/\n/g, ' · '), margin, 33);
    }
    if (settings.company_email || settings.company_phone) {
      doc.text([settings.company_email, settings.company_phone].filter(Boolean).join(' · '), margin, 38);
    }

    // ── Gold accent line ─────────────────────────────────────
    doc.setFillColor(...gold);
    doc.rect(0, 42, W, 1.5, 'F');

    // ── Billing section ──────────────────────────────────────
    let y = 56;
    doc.setFillColor(...light);
    doc.roundedRect(margin, y - 6, 86, 38, 3, 3, 'F');

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(8);
    doc.setTextColor(...grey);
    doc.text('BILL TO', margin + 4, y);

    y += 6;
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(11);
    doc.setTextColor(...navy);
    doc.text(client.shop_name, margin + 4, y);

    y += 6;
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.setTextColor(...grey);
    doc.text(client.name, margin + 4, y);
    y += 5;
    doc.text(client.email, margin + 4, y);
    y += 5;
    const addrLines = doc.splitTextToSize(client.address, 74);
    doc.text(addrLines, margin + 4, y);

    // ── Line items table ─────────────────────────────────────
    doc.autoTable({
      startY: 108,
      margin: { left: margin, right: margin },
      head: [['Description', 'Quantity', `Unit Price (${currency})`, `Total (${currency})`]],
      body: [[
        description,
        qty,
        parseFloat(unit).toFixed(2),
        parseFloat(total).toFixed(2),
      ]],
      styles: {
        font: 'helvetica',
        fontSize: 10,
        cellPadding: 6,
      },
      headStyles: {
        fillColor: navy,
        textColor: white,
        fontStyle: 'bold',
        fontSize: 9,
      },
      bodyStyles: {
        textColor: [30, 41, 59],
      },
      columnStyles: {
        0: { cellWidth: 'auto' },
        1: { halign: 'center' },
        2: { halign: 'right' },
        3: { halign: 'right', fontStyle: 'bold' },
      },
      alternateRowStyles: { fillColor: [248, 250, 252] },
    });

    // ── Total box ────────────────────────────────────────────
    const afterTable = doc.lastAutoTable.finalY + 8;
    const boxX       = W - margin - 70;

    doc.setFillColor(...navy);
    doc.roundedRect(boxX, afterTable, 70, 18, 3, 3, 'F');

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.setTextColor(...gold);
    doc.text('TOTAL DUE', boxX + 6, afterTable + 7);

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(13);
    doc.setTextColor(...white);
    doc.text(`${currency}${parseFloat(total).toFixed(2)}`, W - margin - 4, afterTable + 12, { align: 'right' });

    // ── Notes / terms ────────────────────────────────────────
    if (notes) {
      const noteY = afterTable + 30;
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(8);
      doc.setTextColor(...grey);
      doc.text('NOTES / PAYMENT TERMS', margin, noteY);

      doc.setFont('helvetica', 'normal');
      doc.setFontSize(9);
      doc.setTextColor([51, 65, 85]);
      const noteLines = doc.splitTextToSize(notes, W - margin * 2);
      doc.text(noteLines, margin, noteY + 6);
    }

    // ── Footer ───────────────────────────────────────────────
    const footerY = 280;
    doc.setFillColor(...navy);
    doc.rect(0, footerY, W, 0.5, 'F');

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8);
    doc.setTextColor(...grey);
    doc.text(
      `Generated by Invoice Generator Pro · ${settings.company_name}`,
      W / 2, footerY + 7, { align: 'center' }
    );
    if (settings.ceo_name) {
      doc.text(`Signed: ${settings.ceo_name}`, W / 2, footerY + 13, { align: 'center' });
    }

    return doc;
  }

  /* ──────────────────────────────────────────────────────────────
     Utils
  ────────────────────────────────────────────────────────────── */
  function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
  }

  function formatMonth(ym) {
    // "2025-04" → "April 2025"
    const [year, mo] = ym.split('-');
    const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    return `${months[parseInt(mo, 10) - 1]} ${year}`;
  }

  function formatDate(d) {
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }

})(jQuery);