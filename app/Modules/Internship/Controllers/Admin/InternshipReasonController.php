<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipReason;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InternshipReasonController extends Controller
{
    public function index()
    {
        $data = InternshipReason::all();
        return view('modules.internship.admin.reasons.index', [
            'active' => 'Alasan Magang',
            'data' => $data,
            'route' => 'internship.admin.reasons',
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:100',
            'description' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('danger', 'Gagal menambahkan data.');
        }

        InternshipReason::create([
            'title' => $request->title,
            'icon' => $request->icon,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Berhasil menambahkan data.');
    }

    public function edit(Request $request)
    {
        $data = InternshipReason::findOrFail($request->id);
        return view('modules.internship.admin.reasons.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'editTitle' => 'required|string|max:255',
            'editIcon' => 'required|string|max:100',
            'editDescription' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('danger', 'Gagal mengubah data.');
        }

        $reason = InternshipReason::findOrFail($id);
        $reason->update([
            'title' => $request->editTitle,
            'icon' => $request->editIcon,
            'description' => $request->editDescription,
        ]);

        return redirect()->back()->with('success', 'Berhasil mengubah data.');
    }

    public function destroy($id)
    {
        $reason = InternshipReason::findOrFail($id);
        $reason->delete();

        return redirect()->back()->with('success', 'Berhasil menghapus data.');
    }
}
