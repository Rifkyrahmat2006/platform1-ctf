<?php

namespace App\Http\Controllers\DigitalMarketing;

use Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DigitalMarketing\ContentPillar;

class ContentPillarController extends Controller
{
    private $route;
    private $active;
    private $module;

    public function __construct()
    {
        $this->active = 'Content Pillar';
        $this->module = 'Digital Marketing';
        $this->route = 'digital-marketing.content-pillar';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ContentPillar::orderBy('name')->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.content-pillar-index', compact('data', 'active', 'module', 'route'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'name.required' => 'Mohon tuliskan nama content pillar',
            'name.unique' => 'Nama content pillar sudah ada',
        ];

        $this->validate($request, [
            'name' => 'required|max:100|unique:tref_content_pillars,name',
        ], $messages);

        $item = new ContentPillar();
        $item->name = $request->name;
        $item->color = $request->color;
        $item->description = $request->description;
        $item->save();

        Session::flash('success', 'Content pillar "' . $item->name . '" berhasil ditambahkan');

        return redirect()->route($this->route . '.index');
    }

    /**
     * Show the form for editing the specified resource via AJAX.
     */
    public function edit(Request $request)
    {
        $data = ContentPillar::find($request->id);

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $messages = [
            'editName.required' => 'Mohon tuliskan nama content pillar',
        ];

        $this->validate($request, [
            'editName' => 'required|max:100',
        ], $messages);

        $item = ContentPillar::find($request->id);

        if (!$item) {
            Session::flash('danger', 'Data content pillar tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Check if name already exists (excluding current)
        $exists = ContentPillar::where('name', $request->editName)
            ->where('id', '!=', $request->id)
            ->exists();

        if ($exists) {
            Session::flash('danger', 'Nama content pillar sudah ada');
            return redirect()->route($this->route . '.index');
        }

        $old = $item->name;

        $item->name = $request->editName;
        $item->color = $request->editColor;
        $item->description = $request->editDescription;
        $item->save();

        Session::flash('success', 'Data "' . $old . '" berhasil diubah' . ($old != $item->name ? ' menjadi "' . $item->name . '"' : ''));

        return redirect()->route($this->route . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = ContentPillar::find($id);

        if (!$item) {
            Session::flash('danger', 'Data content pillar tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Check if content pillar is used in content plans
        if ($item->contentPlans()->count() > 0) {
            Session::flash('danger', 'Content pillar "' . $item->name . '" tidak dapat dihapus karena masih digunakan');
            return redirect()->route($this->route . '.index');
        }

        $name = $item->name;
        $item->delete();

        Session::flash('success', 'Data "' . $name . '" berhasil dihapus');

        return redirect()->route($this->route . '.index');
    }
}
