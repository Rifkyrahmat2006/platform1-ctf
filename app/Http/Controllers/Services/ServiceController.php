<?php

namespace App\Http\Controllers\Services;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Services\Service;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class ServiceController extends Controller
{
  private $active;
  private $route;

  public function __construct()
  {
    $this->active = 'Service';
    $this->route = 'admin.services';
  }


  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $data = Service::all();

    $active = $this->active;
    $route = $this->route;

    return view('admin.service-index', compact('active', 'route', 'data'));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $messages = [
      'name.required' => 'Mohon tuliskan nama ' . strtolower($this->active),
      'image.file' => 'Pastikan image adalah berkas yang valid',
      'image.max' => 'Ukuran image yang boleh diunggah maksimum 1 mb',
      'image.mimes' => 'Pastikan image yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'image.dimensions' => 'Pastikan image yang diunggah beresolusi minimum 600x400',
    ];

    $this->validate($request, [
      'name' => 'required',
      'image' => 'file|max:1000|mimes:jpg,jpeg,png,webp|dimensions:min_width=600,min_height=400',
    ], $messages);

    $count = Service::where(['name' => $request->name])->count();

    if ($count < 1) {
      $item = new Service();
      $item->name = $request->name;
      $item->slug = Str::slug($request->name);
      $item->image = $request->image;
      $item->desc = $request->desc;
      $item->desc = $request->desc;
      $item->is_active = $request->active == 'on' ? 1 : 0;
      $item->save();
      $item->fresh();

      if ($request->file('image') && $request->file('image')->isValid()) {
        // Move service image to public
        $file = $request->file('image');
        $image = $item->id . '_' . time() . '_image.' . $file->getClientOriginalExtension();
        $file->move('img/services/',  $image);
      }

      $item->image = isset($image) ? $image : null;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $item->name . ' berhasil ditambahkan');
    } else Session::flash('danger', 'Data ' . $request->name . ' sudah pernah ditambahkan');

    return redirect()->route($this->route . '.index');
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Request $request)
  {
    $data = $request->id ? Service::find($request->id) : null;

    if ($data) {
      $active = $this->active;
      $route = $this->route;

      return view('admin.service-edit', compact('data', 'active', 'route'));
    } else return "Ups, tidak dapat memuat data";
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request)
  {
    $messages = [
      'editName.required' => 'Mohon tuliskan nama ' . strtolower($this->active),
      'editImage.file' => 'Pastikan image adalah berkas yang valid',
      'editImage.max' => 'Ukuran image yang boleh diunggah maksimum 1 mb',
      'editImage.mimes' => 'Pastikan image yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'editImage.dimensions' => 'Pastikan image yang diunggah beresolusi minimum 600x400',
    ];

    $this->validate($request, [
      'editName' => 'required',
      'editImage' => 'file|max:1000|mimes:jpg,jpeg,png,webp|dimensions:min_width=600,min_height=400',
    ], $messages);

    $item = Service::find($request->id);
    $service = Service::where(['name' => $request->name])->where('id', '!=', $request->id);

    if ($item && $service->count() < 1) {

      // edit gambar
      if ($request->file('editImage') && $request->file('editImage')->isValid()) {
        // Delete service image from public
        if (File::exists($item->imagePath)) {
          File::delete($item->imagePath);
        }

        // Move service icon to public
        $file = $request->file('editImage');
        $image = $item->id . '_' . time() . '_image.' . $file->getClientOriginalExtension();
        $file->move('img/services/', $image);
      }

      $name         = $item->name;
      $item->name   = $request->editName;
      $item->slug   = Str::slug($request->editName);
      $item->image  = isset($image) ? $image : $item->image;
      $item->desc   = $request->editDesc;
      $item->is_active = $request->editActive == 'on' ? 1 : 0;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $name . ' berhasil diubah');
    } else Session::flash('danger', 'Perubahan data gagal disimpan');

    return redirect()->route($this->route . '.index');
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    $item = Service::find($id);
    if ($item) {
      // Delete service icon from public
      if (File::exists($item->imagePath)) File::delete($item->imagePath);

      $name = $item->name;
      $item->delete();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $name . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index');
  }
}
