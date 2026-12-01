<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DedupeResultSheets extends Command
{
    protected $signature = 'results:dedupe {--dry-run : Show what would be deleted without changing data}';
    protected $description = 'Merge duplicate result_sheets rows (keeping the lowest id per student/class/term/session) and repoint entries.';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');

        $dupes = DB::table('result_sheets')
            ->select(
                'student_id', 'school_class_id', 'term', 'session',
                DB::raw('MIN(id) as keep_id'),
                DB::raw('COUNT(*) as c')
            )
            ->groupBy('student_id', 'school_class_id', 'term', 'session')
            ->having('c', '>', 1)
            ->get();

        if ($dupes->isEmpty()) {
            $this->info('No duplicate result_sheets found.');
            return self::SUCCESS;
        }

        $this->info("Found {$dupes->count()} duplicate groups.");

        DB::beginTransaction();
        try {
            $deletedSheets = 0;
            $deletedEntries = 0;
            $movedEntries   = 0;

            foreach ($dupes as $d) {
                $dropIds = DB::table('result_sheets')
                    ->where('student_id', $d->student_id)
                    ->where('school_class_id', $d->school_class_id)
                    ->where('term', $d->term)
                    ->where('session', $d->session)
                    ->where('id', '!=', $d->keep_id)
                    ->pluck('id')
                    ->all();

                if (empty($dropIds)) {
                    continue;
                }

                // For each entry under a doomed sheet: if an entry with the same
                // subject already exists under the keep sheet, delete the dup.
                // Otherwise repoint to keep_id.
                $entries = DB::table('result_entries')
                    ->whereIn('result_sheet_id', $dropIds)
                    ->get();

                foreach ($entries as $e) {
                    $existing = DB::table('result_entries')
                        ->where('result_sheet_id', $d->keep_id)
                        ->where('subject', $e->subject)
                        ->first();

                    if ($existing) {
                        if (! $dry) {
                            DB::table('result_entries')->where('id', $e->id)->delete();
                        }
                        $deletedEntries++;
                    } else {
                        if (! $dry) {
                            DB::table('result_entries')
                                ->where('id', $e->id)
                                ->update(['result_sheet_id' => $d->keep_id]);
                        }
                        $movedEntries++;
                    }
                }

                if (! $dry) {
                    DB::table('result_sheets')->whereIn('id', $dropIds)->delete();
                }
                $deletedSheets += count($dropIds);
            }

            if ($dry) {
                DB::rollBack();
                $this->warn("DRY RUN — would delete {$deletedSheets} sheets, {$deletedEntries} entries, move {$movedEntries} entries.");
            } else {
                DB::commit();
                $this->info("Deleted {$deletedSheets} sheets, {$deletedEntries} entries; moved {$movedEntries} entries.");
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Dedupe failed: ' . $e->getMessage());
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}