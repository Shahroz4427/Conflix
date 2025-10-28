<?php

namespace App\Http\Controllers;

use App\Mail\ConflictLetterMail;
use App\Models\CaseManagement;
use App\Models\Company;
use App\Models\CompanyConflictLetterTemplate;
use App\Models\ConflictLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SendConflictLetter extends Controller
{
    public function sendConflictLetter(Request $request)
    {
        $request->validate([
            'log_id' => 'required|exists:conflict_logs,id',
            'case_number' => 'required|string|exists:case_management,case_number',
        ]);

        $logId = $request->input('log_id');

        $caseNumber = $request->input('case_number');

        ConflictLog::where('id', $logId)->update([
            'status' => 'history',
            'sent_date_time' => now()
        ]);

        $case = CaseManagement::where('case_number', $caseNumber)->firstOrFail();

        $template = CompanyConflictLetterTemplate::where('status', 'active')
            ->latest()
            ->firstOrFail();


        $filePath = public_path('uploads/company_conflict_letter_templates/' . $template->upload_template);

        if (!file_exists($filePath)) {
            return redirect()->back()->withErrors(['Template file not found.']);
        }

        $recipients = [
            $case->client->email => $case->client->name ?? 'Client',
            $case->opposing_counsel_email => $case->opposing_counsel_name ?? 'Opposing Counsel',
            $case->clerk_of_court_email => $case->clerk_of_court_name ?? 'Clerk of Court',
            $case->calendar_clerk_email => $case->calendar_clerk_name ?? 'Calendar Clerk'
        ];

        foreach ($recipients as $email => $name) {
            if ($email) {
                Mail::to($email)->send(new ConflictLetterMail($template, $filePath, $name));
            }
        }

        Company::where('user_id', auth()->id())->firstOrFail()->increment('total_conflict_sent');

        return redirect()->back()->with('success', 'Conflict Letter has been sent.');
    }
}
