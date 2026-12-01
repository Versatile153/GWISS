{{-- SweetAlert2 flash + validation popups.
     Include once in layouts/app.blade.php, just before @stack('scripts') / </body> --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
(function () {
  if (typeof Swal === 'undefined') return;

  const base = {
    confirmButtonColor: '#0A1F44',
    iconColor: '#C9A227',
    customClass: { popup: 'gwiss-swal' }
  };
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  @if (session('success'))
    Swal.fire({ ...base, icon: 'success', title: 'Message Sent!', text: @json(session('success')), confirmButtonText: 'Great' });
  @endif

  @if (session('error'))
    Swal.fire({ ...base, icon: 'error', title: 'Oops!', text: @json(session('error')) });
  @endif

  @if ($errors->any())
    const errs = @json($errors->all());
    Swal.fire({
      ...base,
      icon: 'warning',
      title: 'Please check your details',
      html: '<ul style="text-align:left;margin:0;padding-left:1.1rem;line-height:1.7">' +
            errs.map(e => '<li>' + esc(e) + '</li>').join('') + '</ul>',
      confirmButtonText: 'Okay, let me fix it'
    });
  @endif
})();
</script>