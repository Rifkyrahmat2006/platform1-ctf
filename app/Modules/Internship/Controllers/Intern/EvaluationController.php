<?php

namespace App\Modules\Internship\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternEvaluation;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where(function($query) {
                $query->where('status', 'active')
                      ->orWhere('status', 'completed');
            })
            ->first();

        if (!$placement) {
            $evaluations = collect();
            return view('modules.internship.intern.evaluations.index', compact('placement', 'evaluations'));
        }

        $evaluations = InternEvaluation::where('placement_id', $placement->id)
            ->with(['evaluator', 'approver'])
            ->orderBy('evaluation_period_start', 'desc')
            ->paginate(15);

        return view('modules.internship.intern.evaluations.index', compact('placement', 'evaluations'));
    }

    public function show(InternEvaluation $evaluation)
    {
        if ($evaluation->intern_id !== auth()->id()) {
            abort(403);
        }

        $evaluation->load('evaluator');

        return view('modules.internship.intern.evaluations.show', compact('evaluation'));
    }
}
