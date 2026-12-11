@php
    $flashes = collect([
        'success' => session('success'),
        'error'   => session('error'),
        'warning' => session('warning'),
        'info'    => session('status') ?? session('info'),
    ])->filter();
@endphp

@if($flashes->isNotEmpty())
  <style>
    .flash-stack { display:grid; gap:10px; margin-bottom:16px; }
    .flash {
      display:flex; align-items:flex-start; gap:12px;
      padding:12px 14px; border-radius:12px;
      font-size:.88rem; font-weight:600; line-height:1.4;
      border:1px solid transparent;
      animation: flash-in .25s ease-out;
      transition: opacity .3s ease, transform .3s ease;
    }
    .flash.hide { opacity:0; transform:translateY(-6px); }
    .flash .flash-icon {
      flex:none; width:22px; height:22px; border-radius:50%;
      display:grid; place-items:center;
      font-size:.8rem; font-weight:800; color:#fff;
    }
    .flash .flash-text { flex:1; padding-top:1px; }
    .flash .flash-close {
      flex:none; background:none; border:0; cursor:pointer;
      font-size:1.2rem; line-height:1; color:inherit; opacity:.55; padding:0 2px;
    }
    .flash .flash-close:hover { opacity:1; }

    .flash.success { background:#ecfdf5; border-color:#a7f3d0; color:#065f46; }
    .flash.success .flash-icon { background:#10b981; }
    .flash.error   { background:#fef2f2; border-color:#fecaca; color:#991b1b; }
    .flash.error .flash-icon { background:#ef4444; }
    .flash.warning { background:#fffbeb; border-color:#fde68a; color:#92400e; }
    .flash.warning .flash-icon { background:#f59e0b; }
    .flash.info    { background:#eff6ff; border-color:#bfdbfe; color:#1e40af; }
    .flash.info .flash-icon { background:#3b82f6; }

    @keyframes flash-in {
      from { opacity:0; transform:translateY(-8px); }
      to   { opacity:1; transform:translateY(0); }
    }
  </style>

  <div class="flash-stack" id="flash-stack">
    @foreach($flashes as $type => $message)
      <div class="flash {{ $type }}" role="{{ $type === 'error' ? 'alert' : 'status' }}"
           @if($type !== 'error') data-autohide="5000" @endif>
        <span class="flash-icon">
          @switch($type)
            @case('success') ✓ @break
            @case('error')   ! @break
            @case('warning') ! @break
            @default         i
          @endswitch
        </span>
        <span class="flash-text">{{ $message }}</span>
        <button type="button" class="flash-close" aria-label="Dismiss">&times;</button>
      </div>
    @endforeach
  </div>

  <script>
    (function () {
      function dismiss(el) {
        el.classList.add('hide');
        setTimeout(function () { el.remove(); }, 300);
      }
      document.querySelectorAll('#flash-stack .flash').forEach(function (el) {
        el.querySelector('.flash-close').addEventListener('click', function () { dismiss(el); });
        var ms = parseInt(el.dataset.autohide || '0', 10);
        if (ms) setTimeout(function () { dismiss(el); }, ms);
      });
    })();
  </script>
@endif