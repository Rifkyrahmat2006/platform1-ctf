<?php

namespace App\Http\Controllers\Services;

use Illuminate\Http\Request;
use App\Models\Services\Service;
use App\Http\Controllers\Controller;
use App\Models\Services\ServiceAboutDetail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use App\Models\Services\ServiceOurMission;

class ServiceAboutDetailController extends Controller
{

  public function __construct()
  {
    $this->active = 'Service About Detail';
    $this->route = 'admin.services.about-detail';
    $this->view = 'admin.services.service-aboutdetail';
  }

  /**
   * Display a listing of the resource.
   */
  public function index(string $id)
  {
    $service = Service::where('id', $id)->get();
    $data = ServiceAboutDetail::where('service_id', $id)->get();

    $active = $this->active;
    $route = $this->route;

    return view($this->view . '-index', compact('data', 'active', 'route', 'service'));
  }


  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $messages = [
      'title.required' => 'Mohon tuliskan judul  ' . strtolower($this->active),
      'desc.required' => 'Mohon tuliskan deskripsi  ' . strtolower($this->active),
      'image.file' => 'Pastikan image adalah berkas yang valid',
      'image.max' => 'Ukuran image yang boleh diunggah maksimum 1 mb',
      'image.mimes' => 'Pastikan image yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'image.dimensions' => 'Pastikan image yang diunggah beresolusi minimum 200x150',
    ];

    $this->validate($request, [
      'title' => 'required',
      'image' => 'file|max:1000|mimes:jpg,jpeg,png,webp|dimensions:min_width=200,min_height=150',
    ], $messages);

    $count = ServiceAboutDetail::where(['title' => $request->title])->count();

    if ($count < 1) {
      $item = new ServiceAboutDetail();
      $item->service_id = $request->service;
      $item->title = $request->title;
      $item->desc = $request->desc;
      $item->icon = $request->icon;
      $item->image = $request->image;
      $item->is_active = $request->active == 'on' ? 1 : 0;
      $item->save();
      $item->fresh();

      // file gambar
      if ($request->file('image') && $request->file('image')->isValid()) {
        // Move service icon to public
        $file = $request->file('image');
        $image = $item->id . '_' . time() . '_image.' . $file->getClientOriginalExtension();
        $file->move('img/service_aboutDetail/',  $image);
      }
      $item->image = isset($image) ? $image : null;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $item->title . ' berhasil ditambahkan');
    } else Session::flash('danger', 'Data ' . $request->name . ' sudah pernah ditambahkan');

    return redirect()->route($this->route . '.index', ['id' => $request->service]);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Request $request)
  {
    $data = $request->id ? ServiceAboutDetail::find($request->id) : null;

    if ($data) {
      $active = $this->active;
      $route = $this->route;

      return view($this->view . '-edit', compact('data', 'active', 'route'));
    } else return "Ups, tidak dapat memuat data";
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request)
  {
    $messages = [
      'editTitle.required' => 'Mohon tuliskan judul  ' . strtolower($this->active),
      'editDesc.required' => 'Mohon tuliskan deskripsi  ' . strtolower($this->active),
      'editImage.file' => 'Pastikan image adalah berkas yang valid',
      'editImage.max' => 'Ukuran image yang boleh diunggah maksimum 1 mb',
      'editImage.mimes' => 'Pastikan image yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'editImage.dimensions' => 'Pastikan image yang diunggah beresolusi minimum 200x150',
    ];

    $this->validate($request, [
      'editTitle' => 'required',
      'editDesc' => 'required',
      'editImage' => 'file|max:1000|mimes:jpg,jpeg,png,webp|dimensions:min_width=200,min_height=150',
    ], $messages);

    $item = ServiceAboutDetail::find($request->id);

    if ($item) {
      if ($request->file('editImage') && $request->file('editImage')->isValid()) {
        // Delete main carousel image from public
        if (File::exists($item->imagePath)) {
          File::delete($item->imagePath);
        }

        // Move our mission image to public
        $file = $request->file('editImage');
        $image = $item->id . '_' . time() . '_img.' . $file->getClientOriginalExtension();
        $file->move('img/service_aboutDetail/', $image);
      }

      $item->title   = $request->editTitle;
      $item->desc   = $request->editDesc;
      $item->icon   = $request->editIcon;
      $item->image  = isset($image) ? $image : $item->image;
      $item->is_active = $request->editActive == 'on' ? 1 : 0;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' berhasil diubah');
    } else Session::flash('danger', 'Perubahan data gagal disimpan');

    return redirect()->route($this->route . '.index', ['id' => $item->service_id]);
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    $item = ServiceAboutDetail::find($id);
    if ($item) {
      // Delete main carousel image from public
      if (File::exists($item->imagePath)) File::delete($item->imagePath);

      $item->delete();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index', ['id' => $item->service_id]);
  }
}
