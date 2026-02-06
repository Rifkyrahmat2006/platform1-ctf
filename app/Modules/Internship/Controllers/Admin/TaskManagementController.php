<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternTask;
use Illuminate\Http\Request;

class TaskManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = InternTask::with(['placement.intern', 'intern', 'assigner']);

        // Filter by placement
        if ($request->filled('placement_id')) {
            $query->where('placement_id', $request->placement_id);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get placements for filter dropdown
        $placements = \App\Modules\Internship\Models\InternshipPlacement::with('intern')
            ->where('status', 'active')
            ->get();

        return view('modules.internship.admin.tasks.index', compact('tasks', 'placements'));
    }

    public function create()
    {
        $placements = \App\Modules\Internship\Models\InternshipPlacement::with('intern')
            ->where('status', 'active')
            ->get();

        return view('modules.internship.admin.tasks.create', compact('placements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placement_id' => 'required|exists:intern_placements,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'due_date' => 'required|date|after:today',
        ]);

        $placement = \App\Modules\Internship\Models\InternshipPlacement::findOrFail($validated['placement_id']);

        InternTask::create([
            'placement_id' => $validated['placement_id'],
            'intern_id' => $placement->intern_id,
            'assigned_by' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'],
            'assigned_date' => now()->toDateString(),
            'status' => 'assigned',
        ]);

        return redirect()->route('internship.admin.tasks.index')->with('success', 'Task created successfully');
    }

    public function show(InternTask $task)
    {
        $task->load(['placement.intern', 'intern', 'assigner', 'reviewer']);
        
        // Get other tasks from the same placement
        $relatedTasks = InternTask::where('placement_id', $task->placement_id)
            ->where('id', '!=', $task->id)
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();
        
        return view('modules.internship.admin.tasks.show', compact('task', 'relatedTasks'));
    }

    public function edit(InternTask $task)
    {
        return view('modules.internship.admin.tasks.edit', compact('task'));
    }

    public function update(Request $request, InternTask $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'due_date' => 'required|date',
        ]);

        $task->update($validated);

        return redirect()->route('internship.admin.tasks.show', $task)->with('success', 'Task updated successfully');
    }

    public function review(Request $request, InternTask $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:completed,revision',
            'score' => 'nullable|numeric|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $task->update([
            'status' => $validated['status'],
            'score' => $validated['score'] ?? null,
            'feedback' => $validated['feedback'] ?? null,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        return redirect()->back()->with('success', 'Task reviewed successfully');
    }

    public function destroy(InternTask $task)
    {
        $task->delete();
        return redirect()->route('internship.admin.tasks.index')->with('success', 'Task deleted successfully');
    }
}