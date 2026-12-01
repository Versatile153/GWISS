@extends('layouts.hybrid-exam')

@section('title', 'Exam Papers')
@section('page_title', 'Exam Papers')
@section('page_sub', 'Create, publish and close your hybrid exams.')

@section('page_actions')
  <a href="{{ route('staff.hybrid.papers.create') }}" class="btn btn-gold">
    <svg class="i"><use href="#i-plus"/></svg> New paper
  </a>
  <a href="{{ route('staff.hybrid.papers.template') }}" class="btn btn-ghost">
    <svg class="i"><use href="#i-file"/></svg> Excel template
  </a>
  <a href="{{ route('staff.hybrid.dashboard') }}" class="btn btn-ghost">Dashboard</a>
  <a href="{{ route('staff.hybrid.attempts.index') }}" class="btn btn-ghost">Grading queue</a>
@endsection

@section('content')
  @if (session('ok'))<div class="alert alert-ok" role="status">{{ session('ok') }}</div>@endif

  <section class="panel">
    @if ($papers->count())
      <div class="tbl-wrap">
        <table class="tbl">
          <thead>
            <tr><th>Paper</th><th>Class</th><th>Questions</th><th>Status</th><th></th></tr>
          </thead>
          <tbody>
            @foreach ($papers as $p)
              <tr>
                <td>
                  <a href="{{ route('staff.hybrid.papers.edit', $p) }}" class="t-title" style="text-decoration:none">{{ $p->title }}</a>
                  <span class="t-sub">{{ $p->subject }}, {{ $p->duration_minutes }} min</span>
                </td>
                <td>{{ $p->class_level }}</td>
                <td>{{ $p->questions_count }}</td>
                <td><span class="pill st-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                <td class="t-end">
                  <a href="{{ route('staff.hybrid.papers.edit', $p) }}" class="btn btn-ghost btn-sm">Edit</a>
                  @if ($p->status === 'draft')
                    <form method="POST" action="{{ route('staff.hybrid.papers.publish', $p) }}" class="inline-form">@csrf
                      <button class="btn btn-gold btn-sm" @disabled(! $p->questions_count)>Publish</button>
                    </form>
                  @elseif ($p->status === 'published')
                    <form method="POST" action="{{ route('staff.hybrid.papers.close', $p) }}" class="inline-form"
                          onsubmit="return confirm('Close this exam? Students will no longer be able to start it.')">@csrf
                      <button class="btn btn-ghost btn-sm">Close</button>
                    </form>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="empty">
        <b>No papers yet</b>
        Start with the exam details, then add your questions.
        <div><a href="{{ route('staff.hybrid.papers.create') }}" class="btn btn-navy btn-sm"><svg class="i"><use href="#i-plus"/></svg> Create your first paper</a></div>
      </div>
    @endif
  </section>

  @if (method_exists($papers, 'links'))
    <div style="margin-top:20px">{{ $papers->links() }}</div>
  @endif
@endsection