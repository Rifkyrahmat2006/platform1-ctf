<?php

namespace App\Modules\Internship\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternTask;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return view('modules.internship.intern.tasks.index', [
                'placement' => null,
                'tasks' => collect()
            ]);
        }

        $tasks = InternTask::with(['assigner'])
            ->where('placement_id', $placement->id)
            ->orderByRaw("CASE 
                WHEN status = 'assigned' THEN 1
                WHEN status = 'in-progress' THEN 2
                WHEN status = 'revision' THEN 3
                WHEN status = 'submitted' THEN 4
                WHEN status = 'completed' THEN 5
                ELSE 6
            END")
            ->orderBy('due_date', 'asc')
            ->paginate(15);

        return view('modules.internship.intern.tasks.index', compact('placement', 'tasks'));
    }

    public function show(InternTask $task)
    {
        if ($task->intern_id !== auth()->id()) {
            abort(403);
        }

        $task->load(['assigner', 'reviewer']);

        return view('modules.internship.intern.tasks.show', compact('task'));
    }

    public function submit(Request $request, InternTask $task)
    {
        if ($task->intern_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($task->status, ['assigned', 'in-progress', 'revision'])) {
            return redirect()->back()->with('error', 'Task cannot be submitted in current status');
        }

        $validated = $request->validate([
            'submission_notes' => 'required|string',
            'submission_file' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,jpeg,png|max:5120',
        ]);

        $updateData = [
            'submission_notes' => $validated['submission_notes'],
            'status' => 'submitted',
            'submission_date' => now(),
        ];

        if ($request->hasFile('submission_file')) {
            $file = $request->file('submission_file');
            $path = $file->store('internship/task-submissions', 'public');
            $updateData['submission_file'] = $path;
        }

        $task->update($updateData);

        return redirect()->route('internship.intern.tasks.show', $task)
            ->with('success', 'Task submitted successfully!');
    }
}
