<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPlacement;
use Illuminate\Http\Request;

class PlacementController extends Controller
{
    public function index()
    {
        $placements = InternshipPlacement::with(['application', 'intern', 'position', 'supervisor'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('modules.internship.admin.placements.index', compact('placements'));
    }

    public function show(InternshipPlacement $placement)
    {
        $placement->load(['application', 'intern', 'position', 'supervisor']);
        return view('modules.internship.admin.placements.show', compact('placement'));
    }

    public function edit(InternshipPlacement $placement)
    {
        return view('modules.internship.admin.placements.edit', compact('placement'));
    }

    public function update(Request $request, InternshipPlacement $placement)
    {
        $placement->update($request->validated());
        return redirect()->route('internship.admin.placements.show', $placement)->with('success', 'Placement updated successfully');
    }

    public function complete(InternshipPlacement $placement)
    {
        $placement->update(['status' => 'completed']);
        return redirect()->back()->with('success', 'Placement completed successfully');
    }

    public function terminate(InternshipPlacement $placement)
    {
        $placement->update(['status' => 'terminated']);
        return redirect()->back()->with('success', 'Placement terminated successfully');
    }
}