<?php

namespace App\Services;

use App\Models\CaseHearing;
use App\Models\ConflictLog;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ConflictDetectorService
{
    /**
     * Detect and log conflicts for a given hearing.
     */
    public function detectAndLogConflicts(CaseHearing $hearing): void
    {
        $case = $hearing->case;
        if (!$case || !$case->client) {
            return;
        }

        $companyId    = $case->company_id;
        $conflictTime = $this->combineDateAndTime($hearing->hearing_date, $hearing->hearing_time);

        // Load existing conflicts for this date to avoid duplicates
        $existingKeys = $this->loadExistingConflictKeys($companyId, $hearing->hearing_date);

        // Fetch other hearings on same date for this company
        $others = CaseHearing::whereHas('case', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->where('id', '!=', $hearing->id)
            ->whereDate('hearing_date', $hearing->hearing_date)
            ->with('case.client')
            ->get();

        foreach ($others as $other) {
            // Skip if no client or same case
            if (!$other->case || !$other->case->client || $other->case->id === $case->id) {
                continue;
            }

            // Skip self
            if ($hearing->id === $other->id) {
                continue;
            }

            // Determine if time conflict (<=60min)
            $otherTime = $this->combineDateAndTime($other->hearing_date, $other->hearing_time);
            $minutes   = abs($conflictTime->diffInMinutes($otherTime));

            // Determine if same lawyer conflict
            $sameLawyer = ($case->lawyer_id && $case->lawyer_id === $other->case->lawyer_id);

            if ($minutes <= 60 || $sameLawyer) {
                $this->logIfNew($hearing, $other, $companyId, $conflictTime, $existingKeys);
            }
        }
    }

    /**
     * Create a conflict log if not existing.
     */
    protected function logIfNew( CaseHearing $a,CaseHearing $b,int $companyId,Carbon $time, array &$existing): void 
    {
        // Normalize hearing IDs
        $id1 = min($a->id, $b->id);
        $id2 = max($a->id, $b->id);

        // Generate unique key
        $key = "$id1|$id2|" . $time->format('Y-m-d H:i');

        // Skip duplicates
        if (isset($existing[$key])) {
            return;
        }
        $existing[$key] = true;

        // Normalize case numbers
        $cn1 = $a->case->case_number;
        $cn2 = $b->case->case_number;
        if (strcmp($cn1, $cn2) > 0) {
            list($cn1, $cn2) = [$cn2, $cn1];
        }             

        ConflictLog::create([
            'company_id'             => $companyId,
            'recipient_name'         => $a->case->client->name,
            'recipient_case_number'  => $a->case->case_number,
            'conflict_case_number_1' => $cn1,
            'conflict_case_number_2' => $cn2,
            'case_hearing_id_1'      => $id1,
            'case_hearing_id_2'      => $id2,
            'conflict_date_time'     => $time,
            'record_generated_at'    => now(),
            'scheduled_send_date'    => now()->addHour(),
            'status'                 => $time->lt(Carbon::today()) ? 'history' : 'upcoming',
        ]);
    }

    /**
     * Load existing conflict keys from DB for given company and date.
     *
     * Key format: "id1|id2|YYYY-MM-DD HH:MM"
     */
    protected function loadExistingConflictKeys(int $companyId, string $date): array
    {
        $logs = ConflictLog::where('company_id', $companyId)
            ->whereDate('conflict_date_time', $date)
            ->get(['case_hearing_id_1', 'case_hearing_id_2', 'conflict_date_time']);

        $map = [];
        foreach ($logs as $log) {
            $id1 = min($log->case_hearing_id_1, $log->case_hearing_id_2);
            $id2 = max($log->case_hearing_id_1, $log->case_hearing_id_2);
            $time = Carbon::parse($log->conflict_date_time)->format('Y-m-d H:i');
            $map["$id1|$id2|$time"] = true;
        }
        return $map;
    }

    /**
     * Combine date and time into a Carbon instance at minute precision.
     */
    protected function combineDateAndTime(string $date, string $time): Carbon
    {
        return Carbon::parse("$date $time")->startOfMinute();
    }

    /**
     * Delete existing conflict logs for a hearing (optional cleanup).
     */
    public function deleteConflictsFor(CaseHearing $hearing): void
    {
        ConflictLog::where('case_hearing_id_1', $hearing->id)
            ->orWhere('case_hearing_id_2', $hearing->id)
            ->delete();
    }
}
