<?php
// app/Imports/ImportSummary.php

namespace App\Imports;

class ImportSummary
{
    public int $sheets  = 0;
    public int $entries = 0;
    public int $skipped = 0;
    /** @var string[] */
    public array $errors = [];

    public function toArray(): array
    {
        return [
            'sheets'  => $this->sheets,
            'entries' => $this->entries,
            'skipped' => $this->skipped,
            'errors'  => $this->errors,
        ];
    }
}