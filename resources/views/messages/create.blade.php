@extends($layout)

@section('title', 'New message')
@section('page_title', 'New message')
@section('page_sub', 'Choose who you want to write to')

@section('page_actions')
  <a href="{{ route('messages.index') }}" class="btn btn-ghost">Back to inbox</a>
@endsection

@push('styles') @include('messages._styles') @endpush

@section('content')
<div class="card">
  <form class="card-b" id="msgForm" method="POST" action="{{ route('messages.store') }}" enctype="multipart/form-data">
    @csrf

    @if ($errors->any())
      <div class="empty" style="color:#b91c1c;margin-bottom:10px">{{ $errors->first() }}</div>
    @endif

    {{-- Audience --}}
    <div class="f-row">
      <label for="audience">Send to</label>
      <select id="audience" name="audience" class="f-input">
        <option value="selected" {{ old('audience', 'selected') === 'selected' ? 'selected' : '' }}>Specific people (pick one or more)</option>
        @foreach ($groups as $key => $g)
          <option value="{{ $key }}" {{ old('audience') === $key ? 'selected' : '' }}>{{ $g['label'] }}</option>
        @endforeach
      </select>
    </div>

    {{-- Specific people --}}
    <div class="f-row" id="peopleRow">
      <label>Recipients</label>

      <div class="chip-row" id="chosenList" style="margin-bottom:10px"></div>
      <div id="chosenInputs"></div>

      <div style="display:flex;gap:8px">
        <input type="text" id="recipientSearch" class="f-input" placeholder="Click to browse, or type a name…" autocomplete="off" style="flex:1">
        <button type="button" class="btn btn-ghost" id="browseBtn" aria-label="Show all people">&#9662; Browse</button>
      </div>
      <div class="pick-list" id="results" style="display:none;max-height:240px;overflow:auto"></div>
    </div>

    <div class="f-row">
      <label for="subject">Subject (optional)</label>
      <input type="text" id="subject" name="subject" class="f-input" maxlength="150" value="{{ old('subject') }}">
    </div>

    <div class="f-row">
      <label for="body">Message</label>
      <textarea id="body" name="body" class="f-input" rows="6" maxlength="5000" required>{{ old('body') }}</textarea>
    </div>

    <div class="f-row">
      <label for="attachment">Attachment (optional, max 5 MB)</label>
      <input type="file" id="attachment" name="attachment" class="file">
    </div>

    <button type="submit" class="btn btn-navy"><svg class="i"><use href="#i-arrow"/></svg>Send message</button>
  </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var form = document.getElementById('msgForm'),
      audience = document.getElementById('audience'),
      peopleRow = document.getElementById('peopleRow'),
      input = document.getElementById('recipientSearch'),
      results = document.getElementById('results'),
      chosenList = document.getElementById('chosenList'),
      chosenInputs = document.getElementById('chosenInputs'),
      url = @json(route('messages.recipients')),
      picked = {},   // id -> {name,label}
      timer;

  // Preselect when arriving with ?to=ID
  @if ($selected)
    picked[@json($selected->id)] = { name: @json($selected->name), label: @json($selected->messagingLabel()) };
  @endif

  function render() {
    chosenList.innerHTML = '';
    chosenInputs.innerHTML = '';
    Object.keys(picked).forEach(function (id) {
      var p = picked[id];

      var chip = document.createElement('button');
      chip.type = 'button'; chip.className = 'pick'; chip.style.width = 'auto';
      chip.textContent = p.name + ' · ' + p.label + '  ✕';
      chip.title = 'Remove';
      chip.addEventListener('click', function () { delete picked[id]; render(); });
      chosenList.appendChild(chip);

      var h = document.createElement('input');
      h.type = 'hidden'; h.name = 'recipient_ids[]'; h.value = id;
      chosenInputs.appendChild(h);
    });
  }

  function load(q) {
    results.style.display = 'block';
    results.innerHTML = '<div class="empty">Loading…</div>';
    fetch(url + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
      .then(function (r) {
        if (!r.ok) { throw new Error('Server returned ' + r.status); }
        return r.json();
      })
      .catch(function (err) {
        results.innerHTML = '<div class="empty">Could not load users (' + err.message + '). Check storage/logs/laravel.log</div>';
        results.style.display = 'block';
        return null;
      })
      .then(function (list) {
        if (!Array.isArray(list)) { return; }
        results.innerHTML = '';
        results.style.display = 'block';
        list = list.filter(function (u) { return !picked[u.id]; });
        if (!list.length) { results.innerHTML = '<div class="empty">No match</div>'; return; }
        list.forEach(function (u) {
          var b = document.createElement('button');
          b.type = 'button'; b.className = 'pick';
          b.textContent = u.name + ' · ' + u.label;
          b.addEventListener('click', function () {
            picked[u.id] = { name: u.name, label: u.label };
            render();
            load(input.value.trim());   // refresh list, hides the one just picked
            input.focus();
          });
          results.appendChild(b);
        });
      });
  }

  input.addEventListener('focus', function () { load(input.value.trim()); });
  input.addEventListener('click', function () {
    if (results.style.display === 'none') { load(input.value.trim()); }
  });
  document.getElementById('browseBtn').addEventListener('click', function () {
    if (results.style.display === 'block') { results.style.display = 'none'; }
    else { load(input.value.trim()); }
  });
  input.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(function () { load(input.value.trim()); }, 250);
  });

  // Close dropdown when clicking elsewhere
  document.addEventListener('click', function (e) {
    if (!peopleRow.contains(e.target)) results.style.display = 'none';
  });

  function toggleAudience() {
    var specific = audience.value === 'selected';
    peopleRow.hidden = !specific;
    if (!specific) { results.style.display = 'none'; }
  }
  audience.addEventListener('change', toggleAudience);

  form.addEventListener('submit', function (e) {
    if (audience.value === 'selected' && !Object.keys(picked).length) {
      e.preventDefault(); input.focus();
    }
  });

  toggleAudience();
  render();
})();
</script>
@endpush