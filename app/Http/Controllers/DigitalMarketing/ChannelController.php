<?php

namespace App\Http\Controllers\DigitalMarketing;

use Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DigitalMarketing\Channel;

class ChannelController extends Controller
{
    private $route;
    private $active;
    private $module;

    public function __construct()
    {
        $this->active = 'Channel';
        $this->module = 'Digital Marketing';
        $this->route = 'digital-marketing.channel';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Channel::orderBy('name')->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.channel-index', compact('data', 'active', 'module', 'route'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'name.required' => 'Mohon tuliskan nama channel',
            'name.unique' => 'Nama channel sudah ada',
        ];

        $this->validate($request, [
            'name' => 'required|max:100|unique:tref_channels,name',
        ], $messages);

        $item = new Channel();
        $item->name = $request->name;
        $item->icon = $request->icon;
        $item->color = $request->color;
        $item->save();

        Session::flash('success', 'Channel "' . $item->name . '" berhasil ditambahkan');

        return redirect()->route($this->route . '.index');
    }

    /**
     * Show the form for editing the specified resource via AJAX.
     */
    public function edit(Request $request)
    {
        $data = Channel::find($request->id);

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
            'editName.required' => 'Mohon tuliskan nama channel',
        ];

        $this->validate($request, [
            'editName' => 'required|max:100',
        ], $messages);

        $item = Channel::find($request->id);

        if (!$item) {
            Session::flash('danger', 'Data channel tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Check if name already exists (excluding current)
        $exists = Channel::where('name', $request->editName)
            ->where('id', '!=', $request->id)
            ->exists();

        if ($exists) {
            Session::flash('danger', 'Nama channel sudah ada');
            return redirect()->route($this->route . '.index');
        }

        $old = $item->name;

        $item->name = $request->editName;
        $item->icon = $request->editIcon;
        $item->color = $request->editColor;
        $item->save();

        Session::flash('success', 'Data "' . $old . '" berhasil diubah' . ($old != $item->name ? ' menjadi "' . $item->name . '"' : ''));

        return redirect()->route($this->route . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Channel::find($id);

        if (!$item) {
            Session::flash('danger', 'Data channel tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Check if channel is used in content plans
        if ($item->contentPlans()->count() > 0) {
            Session::flash('danger', 'Channel "' . $item->name . '" tidak dapat dihapus karena masih digunakan');
            return redirect()->route($this->route . '.index');
        }

        $name = $item->name;
        $item->delete();

        Session::flash('success', 'Data "' . $name . '" berhasil dihapus');

        return redirect()->route($this->route . '.index');
    }
}
