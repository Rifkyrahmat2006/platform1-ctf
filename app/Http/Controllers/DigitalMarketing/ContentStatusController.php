<?php

namespace App\Http\Controllers\DigitalMarketing;

use Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DigitalMarketing\ContentStatus;

class ContentStatusController extends Controller
{
    private $route;
    private $active;
    private $module;

    public function __construct()
    {
        $this->active = 'Status Content';
        $this->module = 'Digital Marketing';
        $this->route = 'digital-marketing.content-status';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ContentStatus::ordered()->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.content-status-index', compact('data', 'active', 'module', 'route'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'name.required' => 'Mohon tuliskan nama status',
            'name.unique' => 'Nama status sudah ada',
        ];

        $this->validate($request, [
            'name' => 'required|max:100|unique:tref_content_statuses,name',
        ], $messages);

        $maxOrder = ContentStatus::max('order') ?? 0;

        $item = new ContentStatus();
        $item->name = $request->name;
        $item->color = $request->color;
        $item->order = $maxOrder + 1;
        $item->save();

        Session::flash('success', 'Status "' . $item->name . '" berhasil ditambahkan');

        return redirect()->route($this->route . '.index');
    }

    /**
     * Show the form for editing the specified resource via AJAX.
     */
    public function edit(Request $request)
    {
        $data = ContentStatus::find($request->id);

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
            'editName.required' => 'Mohon tuliskan nama status',
        ];

        $this->validate($request, [
            'editName' => 'required|max:100',
        ], $messages);

        $item = ContentStatus::find($request->id);

        if (!$item) {
            Session::flash('danger', 'Data status tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Check if name already exists (excluding current)
        $exists = ContentStatus::where('name', $request->editName)
            ->where('id', '!=', $request->id)
            ->exists();

        if ($exists) {
            Session::flash('danger', 'Nama status sudah ada');
            return redirect()->route($this->route . '.index');
        }

        $old = $item->name;

        $item->name = $request->editName;
        $item->color = $request->editColor;
        $item->order = $request->editOrder ?? $item->order;
        $item->save();

        Session::flash('success', 'Data "' . $old . '" berhasil diubah' . ($old != $item->name ? ' menjadi "' . $item->name . '"' : ''));

        return redirect()->route($this->route . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = ContentStatus::find($id);

        if (!$item) {
            Session::flash('danger', 'Data status tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Check if status is used in content plans
        if ($item->contentPlans()->count() > 0) {
            Session::flash('danger', 'Status "' . $item->name . '" tidak dapat dihapus karena masih digunakan');
            return redirect()->route($this->route . '.index');
        }

        $name = $item->name;
        $item->delete();

        Session::flash('success', 'Data "' . $name . '" berhasil dihapus');

        return redirect()->route($this->route . '.index');
    }

    /**
     * Update order via AJAX
     */
    public function updateOrder(Request $request)
    {
        if ($request->has('orders') && is_array($request->orders)) {
            foreach ($request->orders as $id => $order) {
                ContentStatus::where('id', $id)->update(['order' => $order]);
            }
            return response()->json(['success' => true, 'message' => 'Urutan berhasil diperbarui']);
        }

        return response()->json(['success' => false, 'message' => 'Data tidak valid']);
    }
}
