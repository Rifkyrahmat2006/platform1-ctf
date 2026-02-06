<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternEvaluation;
use App\Modules\Internship\Models\InternshipPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function index()
    {
        // Group evaluations by placement with statistics
        $placements = InternshipPlacement::with(['intern', 'application.position.department'])
            ->withCount('evaluations')
            ->has('evaluations')
            ->get()
            ->map(function ($placement) {
                $evaluations = $placement->evaluations;
                
                return [
                    'placement' => $placement,
                    'total_evaluations' => $evaluations->count(),
                    'avg_score' => $evaluations->avg('total_score'),
                    'latest_evaluation' => $evaluations->sortByDesc('created_at')->first(),
                    'evaluation_types' => $evaluations->pluck('evaluation_type')->unique()->values(),
                ];
            });

        return view('modules.internship.admin.evaluations.index', compact('placements'));
    }

    public function placementEvaluations(InternshipPlacement $placement)
    {
        $placement->load(['intern', 'application.position.department']);
        $evaluations = InternEvaluation::with(['evaluator', 'approver'])
            ->where('placement_id', $placement->id)
            ->orderBy('evaluation_period_start', 'desc')
            ->get();

        return view('modules.internship.admin.evaluations.placement', compact('placement', 'evaluations'));
    }

    public function create()
    {
        return view('modules.internship.admin.evaluations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placement_id' => 'required|exists:intern_placements,id',
            'evaluation_type' => 'required|in:weekly,monthly,midterm,final',
            'evaluation_period_start' => 'required|date',
            'evaluation_period_end' => 'required|date|after_or_equal:evaluation_period_start',
            'technical_skills_score' => 'nullable|numeric|min:0|max:100',
            'soft_skills_score' => 'nullable|numeric|min:0|max:100',
            'work_ethic_score' => 'nullable|numeric|min:0|max:100',
            'communication_score' => 'nullable|numeric|min:0|max:100',
            'teamwork_score' => 'nullable|numeric|min:0|max:100',
            'initiative_score' => 'nullable|numeric|min:0|max:100',
            'problem_solving_score' => 'nullable|numeric|min:0|max:100',
            'attendance_score' => 'nullable|numeric|min:0|max:100',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'comments' => 'nullable|string',
        ]);

        $placement = InternshipPlacement::findOrFail($validated['placement_id']);
        $validated['intern_id'] = $placement->intern_id;
        $validated['evaluator_id'] = auth()->id();

        InternEvaluation::create($validated);
        return redirect()->route('internship.admin.evaluations.placement', $placement)->with('success', 'Evaluation created successfully');
    }

    public function show(InternEvaluation $evaluation)
    {
        return view('modules.internship.admin.evaluations.show', compact('evaluation'));
    }

    public function edit(InternEvaluation $evaluation)
    {
        return view('modules.internship.admin.evaluations.edit', compact('evaluation'));
    }

    public function update(Request $request, InternEvaluation $evaluation)
    {
        $validated = $request->validate([
            'evaluation_type' => 'required|in:weekly,monthly,midterm,final',
            'evaluation_period_start' => 'required|date',
            'evaluation_period_end' => 'required|date|after_or_equal:evaluation_period_start',
            'technical_skills_score' => 'nullable|numeric|min:0|max:100',
            'soft_skills_score' => 'nullable|numeric|min:0|max:100',
            'work_ethic_score' => 'nullable|numeric|min:0|max:100',
            'communication_score' => 'nullable|numeric|min:0|max:100',
            'teamwork_score' => 'nullable|numeric|min:0|max:100',
            'initiative_score' => 'nullable|numeric|min:0|max:100',
            'problem_solving_score' => 'nullable|numeric|min:0|max:100',
            'attendance_score' => 'nullable|numeric|min:0|max:100',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'comments' => 'nullable|string',
        ]);

        $evaluation->update($validated);
        return redirect()->route('internship.admin.evaluations.show', $evaluation)->with('success', 'Evaluation updated successfully');
    }

    public function submit(InternEvaluation $evaluation)
    {
        $evaluation->update(['status' => 'submitted']);
        return redirect()->back()->with('success', 'Evaluation submitted successfully');
    }

    // public function downloadPdf(InternEvaluation $evaluation)
    // {
    //     // Implementation for PDF download
    //     return response()->download(/* file */);
    // }
}