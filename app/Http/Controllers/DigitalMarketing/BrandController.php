<?php

namespace App\Http\Controllers\DigitalMarketing;

use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\DigitalMarketing\Brand;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    private $route;
    private $active;
    private $module;

    public function __construct()
    {
        $this->active = 'Brand';
        $this->module = 'Digital Marketing';
        $this->route = 'digital-marketing.brand';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Brand::orderBy('name')->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.brand-index', compact('data', 'active', 'module', 'route'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'name.required' => 'Mohon tuliskan nama brand',
            'name.unique' => 'Nama brand sudah ada',
            'logo.image' => 'File harus berupa gambar',
            'logo.mimes' => 'Format gambar harus jpeg, png, jpg, gif, svg, atau webp',
            'logo.max' => 'Ukuran gambar maksimal 2MB',
        ];

        $this->validate($request, [
            'name' => 'required|max:100|unique:tref_brands,name',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], $messages);

        $item = new Brand();
        $item->name = $request->name;
        $item->color = $request->color;

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = Brand::generateLogoFilename($request->name, $extension);

            // Store file
            $file->storeAs('public/brands', $filename);
            $item->logo = $filename;
        }

        $item->save();

        Session::flash('success', 'Brand "' . $item->name . '" berhasil ditambahkan');

        return redirect()->route($this->route . '.index');
    }

    /**
     * Show the form for editing the specified resource via AJAX.
     */
    public function edit(Request $request)
    {
        $data = Brand::find($request->id);

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        $data->logo_url = $data->logoUrl;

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
            'editName.required' => 'Mohon tuliskan nama brand',
            'editLogo.image' => 'File harus berupa gambar',
            'editLogo.mimes' => 'Format gambar harus jpeg, png, jpg, gif, svg, atau webp',
            'editLogo.max' => 'Ukuran gambar maksimal 2MB',
        ];

        $this->validate($request, [
            'editName' => 'required|max:100',
            'editLogo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], $messages);

        $item = Brand::find($request->id);

        if (!$item) {
            Session::flash('danger', 'Data brand tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Check if name already exists (excluding current)
        $exists = Brand::where('name', $request->editName)
            ->where('id', '!=', $request->id)
            ->exists();

        if ($exists) {
            Session::flash('danger', 'Nama brand sudah ada');
            return redirect()->route($this->route . '.index');
        }

        $old = $item->name;
        $oldLogo = $item->logo;

        $item->name = $request->editName;
        $item->color = $request->editColor;

        // Handle logo upload
        if ($request->hasFile('editLogo')) {
            // Delete old logo if exists
            if ($oldLogo && Storage::exists('public/brands/' . $oldLogo)) {
                Storage::delete('public/brands/' . $oldLogo);
            }

            $file = $request->file('editLogo');
            $extension = $file->getClientOriginalExtension();
            $filename = Brand::generateLogoFilename($request->editName, $extension);

            // Store file
            $file->storeAs('public/brands', $filename);
            $item->logo = $filename;
        } elseif ($old != $request->editName && $oldLogo) {
            // If name changed but no new logo, rename the existing logo file
            $extension = pathinfo($oldLogo, PATHINFO_EXTENSION);
            $newFilename = Brand::generateLogoFilename($request->editName, $extension);

            if (Storage::exists('public/brands/' . $oldLogo)) {
                Storage::move('public/brands/' . $oldLogo, 'public/brands/' . $newFilename);
                $item->logo = $newFilename;
            }
        }

        $item->save();

        Session::flash('success', 'Data "' . $old . '" berhasil diubah' . ($old != $item->name ? ' menjadi "' . $item->name . '"' : ''));

        return redirect()->route($this->route . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Brand::find($id);

        if (!$item) {
            Session::flash('danger', 'Data brand tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Delete logo file if exists
        if ($item->logo && Storage::exists('public/brands/' . $item->logo)) {
            Storage::delete('public/brands/' . $item->logo);
        }

        $name = $item->name;
        $item->delete();

        Session::flash('success', 'Data "' . $name . '" berhasil dihapus');

        return redirect()->route($this->route . '.index');
    }
}
