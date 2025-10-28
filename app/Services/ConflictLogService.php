<?php

namespace App\Services;

use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ConflictLogService
{
    public function __construct(
        protected CompanyRepositoryInterface $companyRepository
    ) {}

    public function getFormattedConflictLogs(): array
    {
        $logs = $this->companyRepository
            ->getCompanyByAuthUser()
            ->conflictLogs()
            ->orderBy('conflict_date_time', 'desc')
            ->get();
    
        return [
            'upcomingLogs' => $this->filterAndFormatLogs($logs, fn($log) => $log->status === 'upcoming'),
            'historyLogs' => $this->filterAndFormatLogs($logs, fn($log) => $log->status === 'history'),
        ];
    }
    
    protected function filterAndFormatLogs(Collection $logs, callable $condition): Collection
    {       
        return $logs->filter($condition)->map(function ($log) {
            $log->formatted_conflict_date_time = Carbon::parse($log->conflict_date_time)->format('M d, Y - g:i A');
            $log->formatted_created_at = Carbon::parse($log->created_at)->format('M d, Y - g:i A');
            $log->formatted_scheduled_send_date = Carbon::parse($log->scheduled_send_date)->format('M d, Y - g:i A');
            $log->formatted_sent_date_time = Carbon::parse($log->sent_date_time)->format('M d, Y - g:i A');
            return $log;
        })->values();
    }
    
}