<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    /**
     * Finance overview
     */
    public function index()
    {
        // These will gracefully return 0 if the tables don't exist yet.
        $stats = [
            'total_expected'  => $this->safeSum('invoices', 'amount'),
            'total_collected' => $this->safeSum('payments', 'amount'),
            'outstanding'     => max(0, $this->safeSum('invoices', 'amount') - $this->safeSum('payments', 'amount')),
            'this_month'      => $this->safeSum('payments', 'amount', ['month' => now()->month]),
        ];

        return view('admin.finance.index', compact('stats'));
    }

    /**
     * Fee schedule / fee types
     */
    public function fees()
    {
        $fees = collect();
        if ($this->tableExists('fees')) {
            $fees = DB::table('fees')->orderByDesc('created_at')->paginate(20);
        }

        return view('admin.finance.fees', compact('fees'));
    }

    /**
     * Payment records
     */
    public function payments(Request $request)
    {
        $payments = collect();
        if ($this->tableExists('payments')) {
            $query = DB::table('payments')
                ->join('users', 'payments.student_id', '=', 'users.id')
                ->select('payments.*', 'users.name as student_name')
                ->orderByDesc('payments.created_at');

            if ($request->filled('from')) {
                $query->whereDate('payments.created_at', '>=', $request->from);
            }
            if ($request->filled('to')) {
                $query->whereDate('payments.created_at', '<=', $request->to);
            }

            $payments = $query->paginate(30);
        }

        return view('admin.finance.payments', compact('payments'));
    }

    /**
     * Invoices
     */
    public function invoices()
    {
        $invoices = collect();
        if ($this->tableExists('invoices')) {
            $invoices = DB::table('invoices')
                ->join('users', 'invoices.student_id', '=', 'users.id')
                ->select('invoices.*', 'users.name as student_name')
                ->orderByDesc('invoices.created_at')
                ->paginate(30);
        }

        return view('admin.finance.invoices', compact('invoices'));
    }

    /* ---------------------------------------------------------
     | Helpers — keep the page safe if finance tables aren't ready
     | --------------------------------------------------------- */

    private function tableExists(string $table): bool
    {
        try {
            return \Schema::hasTable($table);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function safeSum(string $table, string $column, array $extra = []): float
    {
        if (!$this->tableExists($table)) {
            return 0;
        }

        try {
            $query = DB::table($table);
            foreach ($extra as $key => $value) {
                if ($key === 'month') {
                    $query->whereMonth('created_at', $value);
                } else {
                    $query->where($key, $value);
                }
            }
            return (float) $query->sum($column);
        } catch (\Throwable $e) {
            return 0;
        }
    }
}