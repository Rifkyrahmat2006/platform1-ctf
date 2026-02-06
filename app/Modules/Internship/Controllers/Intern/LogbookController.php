<?php

namespace App\Modules\Internship\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternLogbook;
use App\Modules\Internship\Models\InternAttendance;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index()
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return view('modules.internship.intern.logbooks.index', [
                'placement' => null,
                'logbooks' => collect(),
                'eligibleDates' => collect()
            ]);
        }

        $logbooks = InternLogbook::where('placement_id', $placement->id)
            ->orderBy('log_date', 'desc')
            ->paginate(15);

        // Get approved attendance dates that don't have logbook yet
        $existingLogbookDates = InternLogbook::where('placement_id', $placement->id)
            ->pluck('log_date')
            ->map(fn($date) => $date->format('Y-m-d'))
            ->toArray();

        $eligibleDates = InternAttendance::where('placement_id', $placement->id)
            ->where('is_approved', true)
            ->whereIn('status', ['present', 'late'])
            ->whereNotIn('attendance_date', $existingLogbookDates)
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('modules.internship.intern.logbooks.index', compact('placement', 'logbooks', 'eligibleDates'));
    }

    public function create(Request $request)
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return redirect()->route('internship.intern.dashboard')
                ->with('error', 'No active internship placement');
        }

        // Get the selected attendance date
        $attendanceDate = $request->get('date');
        $attendance = null;

        if ($attendanceDate) {
            $attendance = InternAttendance::where('placement_id', $placement->id)
                ->where('is_approved', true)
                ->whereIn('status', ['present', 'late'])
                ->whereDate('attendance_date', $attendanceDate)
                ->first();

            if (!$attendance) {
                return redirect()->route('internship.intern.logbooks.index')
                    ->with('error', 'Invalid attendance date or attendance not approved yet.');
            }

            // Check if logbook already exists for this date
            $existingLogbook = InternLogbook::where('placement_id', $placement->id)
                ->whereDate('log_date', $attendanceDate)
                ->first();

            if ($existingLogbook) {
                return redirect()->route('internship.intern.logbooks.show', $existingLogbook)
                    ->with('info', 'A logbook entry already exists for this date.');
            }
        }

        return view('modules.internship.intern.logbooks.create', compact('placement', 'attendance'));
    }

    public function store(Request $request)
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return redirect()->back()->with('error', 'No active internship placement');
        }

        $validated = $request->validate([
            'log_date' => 'required|date|before_or_equal:today',
            'activity_description' => 'required|string',
            'learning_outcome' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'status' => 'required|in:draft,submitted',
        ]);

        // Verify attendance is approved for this date
        $attendance = InternAttendance::where('placement_id', $placement->id)
            ->where('is_approved', true)
            ->whereIn('status', ['present', 'late'])
            ->whereDate('attendance_date', $validated['log_date'])
            ->first();

        if (!$attendance) {
            return redirect()->back()
                ->with('error', 'You can only create logbook for dates with approved attendance.')
                ->withInput();
        }

        // Check if logbook already exists
        $existingLogbook = InternLogbook::where('placement_id', $placement->id)
            ->whereDate('log_date', $validated['log_date'])
            ->first();

        if ($existingLogbook) {
            return redirect()->route('internship.intern.logbooks.show', $existingLogbook)
                ->with('error', 'A logbook entry already exists for this date.');
        }

        $data = [
            'placement_id' => $placement->id,
            'intern_id' => auth()->id(),
            'log_date' => $validated['log_date'],
            'activity_description' => $validated['activity_description'],
            'learning_outcome' => $validated['learning_outcome'],
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'submitted') {
            $data['submitted_at'] = now();
        }

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('internship/logbook-attachments', 'public');
            $data['attachment_file'] = $path;
        }

        InternLogbook::create($data);

        return redirect()->route('internship.intern.logbooks.index')
            ->with('success', 'Logbook entry created successfully!');
    }

    public function show(InternLogbook $logbook)
    {
        if ($logbook->intern_id !== auth()->id()) {
            abort(403);
        }

        return view('modules.internship.intern.logbooks.show', compact('logbook'));
    }

    public function edit(InternLogbook $logbook)
    {
        if ($logbook->intern_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($logbook->status, ['draft', 'revision'])) {
            return redirect()->back()->with('error', 'Cannot edit this logbook entry');
        }

        return view('modules.internship.intern.logbooks.edit', compact('logbook'));
    }

    public function update(Request $request, InternLogbook $logbook)
    {
        if ($logbook->intern_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($logbook->status, ['draft', 'revision'])) {
            return redirect()->back()->with('error', 'Cannot edit this logbook entry');
        }

        $validated = $request->validate([
            'log_date' => 'required|date|before_or_equal:today',
            'activity_description' => 'required|string',
            'learning_outcome' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'status' => 'required|in:draft,submitted',
        ]);

        $data = [
            'log_date' => $validated['log_date'],
            'activity_description' => $validated['activity_description'],
            'learning_outcome' => $validated['learning_outcome'],
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'submitted') {
            $data['submitted_at'] = now();
        }

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('internship/logbook-attachments', 'public');
            $data['attachment_file'] = $path;
        }

        $logbook->update($data);

        return redirect()->route('internship.intern.logbooks.show', $logbook)
            ->with('success', 'Logbook entry updated successfully!');
    }

    public function submit(InternLogbook $logbook)
    {
        if ($logbook->intern_id !== auth()->id()) {
            abort(403);
        }

        if ($logbook->status !== 'draft') {
            return redirect()->back()->with('error', 'Only draft entries can be submitted for review');
        }

        $logbook->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()->route('internship.intern.logbooks.show', $logbook)
            ->with('success', 'Logbook entry submitted for review successfully!');
    }
}
