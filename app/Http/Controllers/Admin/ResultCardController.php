<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResultCard;
use App\Models\ResultSheet;
use App\Support\ResultPinGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResultCardController extends Controller
{
    public function index(Request $request)
    {
        $query = ResultCard::with(['student', 'sheet']);

        if ($request->filled('class')) {
            $query->whereHas('student.studentRecord', function($q) use ($request) {
                $q->where('class_level', $request->class);
            });
        }

        if ($request->filled('term')) {
            $query->whereHas('sheet', function($q) use ($request) {
                $q->where('term', $request->term);
            });
        }

        if ($request->filled('session')) {
            $query->whereHas('sheet', function($q) use ($request) {
                $q->where('session', $request->session);
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereColumn('used_count', '<', 'max_uses');
            } elseif ($request->status === 'exhausted') {
                $query->whereColumn('used_count', '>=', 'max_uses');
            }
        }

        $cards = $query->latest()->paginate(25)->withQueryString();

        $classes  = \App\Models\SchoolClass::orderBy('name')->pluck('name');
        $terms    = \App\Models\ResultSheet::distinct()->orderBy('term')->pluck('term');
        $sessions = \App\Models\ResultSheet::distinct()->orderByDesc('session')->pluck('session');

        return view('admin.results.cards.index', compact('cards', 'classes', 'terms', 'sessions'));
    }

    public function store(Request $request, ResultSheet $sheet)
    {
        $existing = ResultCard::where('result_sheet_id', $sheet->id)->first();

        $plain  = ResultPinGenerator::make();
        $serial = $existing?->serial ?? ResultPinGenerator::serial(now()->year, $sheet->id);

        $card = DB::transaction(function () use ($sheet, $plain, $serial, $existing) {
            $card = $existing ?? new ResultCard([
                'result_sheet_id' => $sheet->id,
                'student_id'      => $sheet->student_id,
            ]);
            $card->fill([
                'serial'       => $serial,
                'pin_hash'     => Hash::make($plain),
                'max_uses'     => 5,
                'used_count'   => 0,
                'expires_at'   => null,
                'generated_by' => auth()->id(),
            ])->save();
            return $card;
        });

        // Pass the PIN directly in the URL. It will only be visible on the immediate redirect.
        return redirect()
            ->route('portal.admin.results.sheets.card.print', [
                'card' => $card->id,
                'show_pin' => $plain
            ]);
    }

    public function print(Request $request, ResultCard $card)
    {
        $card->load(['student', 'sheet']);
        
        // Grab the PIN from the URL
        $plain = $request->query('show_pin');

        return view('admin.results.cards.print', compact('card', 'plain'));
    }
}