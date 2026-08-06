import 'bootstrap';
import $ from 'jquery';
window.$ = window.jQuery = $;

// ✅ UX small helpers
$(function () {
  // Auto close alerts after 4 seconds
  setTimeout(() => {
    $('.alert.auto-dismiss').fadeOut(300);
  }, 4000);

  // Confirm delete buttons
  $(document).on('submit', 'form[data-confirm]', function (e) {
    const msg = $(this).data('confirm') || 'Are you sure?';
    if (!confirm(msg)) e.preventDefault();
  });

  // Image preview for file inputs with data-preview="#imgId"
  $(document).on('change', 'input[type=file][data-preview]', function () {
    const target = $(this).data('preview');
    const file = this.files?.[0];
    if (!file || !target) return;
    const url = URL.createObjectURL(file);
    $(target).attr('src', url).removeClass('d-none');
  });
});