{{-- Public CBT practice list. Matches the exam page and does not use layouts.app. --}}
@php
    // Change this line if you want a different name in the header
    $school = config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'School CBT Centre';

    $sections = [
        ['title' => 'Multi-Subject Exams',  'items' => $exams->items(),    'grouped' => true],
        ['title' => 'Single-Subject Exams', 'items' => $standalone->all(), 'grouped' => false],
    ];

    $types = [];
    foreach ($sections as $section) {
        foreach ($section['items'] as $item) {
            if ($item->exam_type) {
                $types[$item->exam_type] = $item->exam_type;
            }
        }
    }

    $totalExams = $exams->total() + $standalone->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Practice Exams | {{ $school }}</title>
<style>
    :root { --green: #0b6b3a; --green-dark: #07492a; --green-soft: #e7f4ec; --gold: #e0a800; --ink: #17202a; --muted: #5f6b76; --line: #d5dce1; }
    * { box-sizing: border-box; }
    [hidden] { display: none !important; }
    body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; background: #eef1f3; color: var(--ink); font-family: Arial, Helvetica, sans-serif; line-height: 1.5; }
    .wrap { width: 100%; max-width: 1120px; margin: 0 auto; padding: 0 16px; }

    .top { background: var(--green); color: #fff; border-bottom: 4px solid var(--gold); }
    .top .wrap { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-top: 10px; padding-bottom: 10px; }
    .brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .crest { width: 42px; height: 42px; flex: none; border-radius: 50%; display: grid; place-items: center; background: #fff; color: var(--green); font-weight: bold; font-size: 13px; border: 2px solid var(--gold); }
    .brand b { display: block; font-size: 16px; text-transform: uppercase; }
    .brand small { display: block; font-size: 12px; opacity: .85; }
    .home { flex: none; padding: 7px 14px; border: 1px solid rgba(255,255,255,.6); border-radius: 5px; color: #fff; font-size: 13px; font-weight: bold; text-decoration: none; }
    .home:hover { background: rgba(255,255,255,.12); }

    .hero { background: var(--green-dark); color: #fff; padding: 32px 0; }
    .hero .wrap { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px; }
    .hero h1 { margin: 0 0 6px; font-size: 28px; line-height: 1.25; }
    .hero p { margin: 0; max-width: 540px; font-size: 15px; opacity: .9; }
    .count { min-width: 140px; padding: 14px 20px; border: 1px solid rgba(255,255,255,.25); border-radius: 8px; text-align: center; background: rgba(255,255,255,.08); }
    .count b { display: block; font-size: 32px; line-height: 1.15; color: #ffd45a; }
    .count span { font-size: 12px; text-transform: uppercase; letter-spacing: .06em; }

    .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 20px auto; padding: 0; list-style: none; }
    .steps li { display: flex; align-items: center; gap: 12px; padding: 14px; background: #fff; border: 1px solid var(--line); border-radius: 8px; font-size: 14px; }
    .steps i { width: 30px; height: 30px; flex: none; border-radius: 50%; display: grid; place-items: center; background: var(--green-soft); color: var(--green); font-style: normal; font-weight: bold; }

    .toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 14px; background: #fff; border: 1px solid var(--line); border-radius: 8px; }
    .toolbar input { flex: 1 1 260px; max-width: 420px; height: 42px; padding: 0 14px; border: 1px solid #aeb8c0; border-radius: 5px; font: 14px Arial, Helvetica, sans-serif; }
    .toolbar input:focus { outline: 3px solid var(--green-soft); border-color: var(--green); }
    .chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .chip { height: 36px; padding: 0 16px; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: var(--ink); font-size: 13px; font-weight: bold; cursor: pointer; }
    .chip.on { background: var(--green); border-color: var(--green); color: #fff; }

    main.wrap { flex: 1; padding-bottom: 32px; }
    h2 { margin: 28px 0 12px; font-size: 18px; }
    .cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr)); gap: 16px; }
    .card { display: flex; flex-direction: column; overflow: hidden; background: #fff; border: 1px solid var(--line); border-top: 5px solid var(--green); border-radius: 8px; color: inherit; text-decoration: none; transition: transform .15s, box-shadow .15s; }
    a.card:hover, a.card:focus-visible { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(0,0,0,.1); }
    .card.empty-exam { border-top-color: #aeb8c0; }
    .card-body { flex: 1; padding: 16px 18px; }
    .tags { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; }
    .tag { padding: 3px 9px; border-radius: 4px; background: var(--green-soft); color: var(--green-dark); font-size: 11px; font-weight: bold; text-transform: uppercase; }
    .progress { background: #fff1c7; color: #6d4c00; }
    .card h3 { margin: 0 0 14px; font-size: 17px; line-height: 1.35; overflow-wrap: anywhere; }
    .facts { display: grid; grid-template-columns: repeat(3, 1fr); margin: 0; border: 1px solid var(--line); border-radius: 6px; }
    .facts div { padding: 8px 4px; text-align: center; }
    .facts div + div { border-left: 1px solid var(--line); }
    .facts dt { font-size: 11px; color: var(--muted); }
    .facts dd { margin: 0; font-size: 17px; font-weight: bold; }
    .added { margin: 10px 0 0; font-size: 12px; color: var(--muted); }
    .go { display: block; padding: 12px; background: var(--green); color: #fff; font-size: 14px; font-weight: bold; text-align: center; }
    .empty-exam .go { background: #e4e8eb; color: var(--muted); }

    .notice { margin-top: 24px; padding: 40px 20px; background: #fff; border: 1px dashed #aeb8c0; border-radius: 8px; text-align: center; color: var(--muted); }
    .notice b { display: block; margin-bottom: 4px; font-size: 17px; color: var(--ink); }

    .pager { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 14px; margin-top: 20px; font-size: 14px; }
    .pager a, .pager .off { padding: 8px 16px; border: 1px solid #aeb8c0; border-radius: 5px; background: #fff; color: var(--ink); font-weight: bold; text-decoration: none; }
    .pager .off { opacity: .45; }

    footer { padding: 16px; border-top: 1px solid var(--line); background: #fff; text-align: center; font-size: 12px; color: var(--muted); }

    @media (max-width: 700px) {
        .hero { padding: 22px 0; }
        .hero h1 { font-size: 23px; }
        .count { width: 100%; }
        .steps { grid-template-columns: 1fr; gap: 8px; }
        .toolbar input { flex-basis: 100%; max-width: none; }
        .brand small { display: none; }
    }
</style>
</head>
<body>

<header class="top">
    <div class="wrap">
        <div class="brand">
            <div class="crest">CBT</div>
            <div>
                <b>{{ $school }}</b>
                <small>Computer Based Test · Practice Centre</small>
            </div>
        </div>
        <a class="home" href="{{ route('home') }}">Home</a>
    </div>
</header>

<div class="hero">
    <div class="wrap">
        <div>
            <h1>Practise before the real exam</h1>
            <p>Take timed computer based tests, see your score immediately and review the corrections. No login needed.</p>
        </div>
        <div class="count">
            <b>{{ $totalExams }}</b>
            <span>{{ $totalExams === 1 ? 'Practice exam' : 'Practice exams' }}</span>
        </div>
    </div>
</div>

<main class="wrap">

    @if($totalExams === 0)
        <div class="notice">
            <b>No practice exams yet</b>
            New exams will appear here. Please check back later.
        </div>
    @else
        <ol class="steps">
            <li><i>1</i> Choose an exam below</li>
            <li><i>2</i> Enter your name and press Start</li>
            <li><i>3</i> Submit to see your score</li>
        </ol>

        <div class="toolbar">
            <input type="search" id="search" placeholder="{{ $exams->hasPages() ? 'Search exams on this page…' : 'Search exams…' }}" aria-label="Search exams">
            @if(count($types) > 1)
                <div class="chips" role="group" aria-label="Filter by exam type">
                    <button type="button" class="chip on" data-type="" aria-pressed="true">All</button>
                    @foreach($types as $type)
                        <button type="button" class="chip" data-type="{{ $type }}" aria-pressed="false">{{ $type }}</button>
                    @endforeach
                </div>
            @endif
        </div>

        @foreach($sections as $section)
            @if(count($section['items']))
                <section data-section>
                    <h2>{{ $section['title'] }}</h2>
                    <div class="cards">
                        @foreach($section['items'] as $exam)
                            @php
                                $name  = $exam->title ?? $exam->subject ?? 'Untitled Exam';
                                $ready = $exam->questions_count > 0;
                                $tag   = $ready ? 'a' : 'div';
                            @endphp
                            <{{ $tag }} class="card {{ $ready ? '' : 'empty-exam' }}"
                                @if($ready) href="{{ route('exam-practice.show', $exam) }}" @endif
                                data-type="{{ $exam->exam_type }}"
                                data-search="{{ strtolower($name . ' ' . $exam->subject . ' ' . $exam->exam_type) }}"
                                data-key="cbt-practice-{{ $exam->group_code ?: $exam->id }}">
                                <div class="card-body">
                                    <div class="tags">
                                        <span class="tag">{{ $exam->exam_type ?: 'Practice' }}</span>
                                        <span class="tag progress" hidden>In progress</span>
                                    </div>
                                    <h3>{{ $name }}</h3>
                                    <dl class="facts">
                                        <div>
                                            <dt>{{ $section['grouped'] ? 'Subjects' : 'Subject' }}</dt>
                                            <dd>{{ $section['grouped'] ? $exam->expectedSubjectCount() : 1 }}</dd>
                                        </div>
                                        <div>
                                            <dt>Questions</dt>
                                            <dd>{{ $exam->questions_count }}</dd>
                                        </div>
                                        <div>
                                            <dt>Minutes</dt>
                                            <dd>{{ $exam->duration_minutes ?: '—' }}</dd>
                                        </div>
                                    </dl>
                                    @if($exam->created_at)
                                        <p class="added">Added {{ $exam->created_at->diffForHumans() }}</p>
                                    @endif
                                </div>
                                <span class="go">{{ $ready ? 'Start practice →' : 'No questions yet' }}</span>
                            </{{ $tag }}>
                        @endforeach
                    </div>

                    @if($section['grouped'] && $exams->hasPages())
                        <nav class="pager" aria-label="Pagination">
                            @if($exams->onFirstPage())
                                <span class="off">Previous</span>
                            @else
                                <a href="{{ $exams->previousPageUrl() }}">Previous</a>
                            @endif
                            <span>Page {{ $exams->currentPage() }} of {{ $exams->lastPage() }}</span>
                            @if($exams->hasMorePages())
                                <a href="{{ $exams->nextPageUrl() }}">Next</a>
                            @else
                                <span class="off">Next</span>
                            @endif
                        </nav>
                    @endif
                </section>
            @endif
        @endforeach

        <div class="notice" id="noMatch" hidden>
            <b>No matching exams</b>
            Try a different search or filter.
        </div>
    @endif

</main>

<footer>{{ $school }} · Practice tests only. Scores are not official results.</footer>

<script>
(() => {
    const search = document.getElementById('search');
    if (!search) return;

    const cards = Array.from(document.querySelectorAll('.card'));
    const sections = Array.from(document.querySelectorAll('[data-section]'));
    const chips = Array.from(document.querySelectorAll('.chip'));
    let type = '';

    function filter() {
        const term = search.value.toLowerCase().trim();

        cards.forEach(card => {
            card.hidden = !((!type || card.dataset.type === type) && card.dataset.search.includes(term));
        });
        sections.forEach(s => { s.hidden = !s.querySelector('.card:not([hidden])'); });
        document.getElementById('noMatch').hidden = cards.some(c => !c.hidden);
    }

    search.addEventListener('input', filter);

    chips.forEach(chip => chip.addEventListener('click', () => {
        type = chip.dataset.type;
        chips.forEach(c => {
            c.classList.toggle('on', c === chip);
            c.setAttribute('aria-pressed', c === chip);
        });
        filter();
    }));

    // Mark attempts that were started on this device but not submitted
    function markProgress() {
        cards.forEach(card => {
            let saved = null;
            try { saved = localStorage.getItem(card.dataset.key); } catch (e) {}
            const started = !!saved && card.tagName === 'A';

            card.querySelector('.progress').hidden = !started;
            if (card.tagName === 'A') card.querySelector('.go').textContent = started ? 'Resume practice →' : 'Start practice →';
        });
    }

    markProgress();
    window.addEventListener('pageshow', markProgress);
})();
</script>
</body>
</html>