<?php

namespace App\Http\Controllers\Services;

use Illuminate\Http\Request;
use App\Models\Services\Service;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use App\Models\Services\ServiceCarousel;

class ServiceCarouselController extends Controller
{

  public function __construct()
  {
    $this->active = 'Service Korsel';
    $this->route = 'admin.services.carousel';
    $this->view = 'admin.services.service-carousel';
  }

  /**
   * Display a listing of the resource.
   */
  public function index(string $id)
  {
    $service = Service::where('id', $id)->get();
    $data = ServiceCarousel::where('service_id', $id)->get();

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
      'image.required' => 'Mohon pilih gambar ' . strtolower($this->active),
      'image.file' => 'Pastikan gambar adalah berkas yang valid',
      'image.max' => 'Ukuran gambar yang boleh diunggah maksimum 5120 MB',
      'image.mimes' => 'Pastikan gambar yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'image.dimensions' => 'Pastikan gambar yang diunggah beresolusi minimum 1280x720 px'
    ];

    $this->validate($request, [
      'image' => 'required|file|max:5120|mimes:jpg,jpeg,png,webp|dimensions:min_width=1280,min_height=720'
    ], $messages);

    $count = ServiceCarousel::where(['image' => $request->image, 'service_id' => $request->service])->count();

    if ($count < 1) {
      $item = new ServiceCarousel();
      $item->image = '#';
      $item->is_active = $request->active == 'on' ? 1 : 0;
      $item->service_id = $request->service;
      $item->save();
      $item->fresh();

      if ($request->file('image') && $request->file('image')->isValid()) {
        // Move main carousel image to public
        $file = $request->file('image');
        $image = $item->id . '_' . time() . '_img.' . $file->getClientOriginalExtension();
        $file->move('img/service_carousel/',  $image);
      }

      $item->image = isset($image) ? $image : null;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' berhasil ditambahkan');
    } else Session::flash('error', 'Data ' . strtolower($this->active) . 'sudah pernah ditambahkan');

    return redirect()->route($this->route . '.index', ['id' => $request->service]);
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
    $data = $request->id ? ServiceCarousel::find($request->id) : null;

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
      'editImage.file' => 'Pastikan gambar adalah berkas yang valid',
      'editImage.max' => 'Ukuran gambar yang boleh diunggah maksimum 5 MB',
      'editImage.mimes' => 'Pastikan gambar yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'editImage.dimensions' => 'Pastikan gambar yang diunggah beresolusi minimum 1280x720 px'
    ];

    $this->validate($request, [
      'editImage' => 'file|max:5124|mimes:jpg,jpeg,png,webp|dimensions:min_width=1280,min_height=720'
    ], $messages);

    $item = ServiceCarousel::find($request->id);

    if ($item) {
      if ($request->file('editImage') && $request->file('editImage')->isValid()) {
        // Delete main carousel image from public
        if (File::exists($item->imagePath)) {
          File::delete($item->imagePath);
        }

        // Move main carousel image to public
        $file = $request->file('editImage');
        $image = $item->id . '_' . time() . '_img.' . $file->getClientOriginalExtension();
        $file->move('img/service_carousel/', $image);
      }

      $item->image = isset($image) ? $image : $item->image;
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
    $item = ServiceCarousel::find($id);
    if ($item) {
      // Delete main carousel image from public
      if (File::exists($item->imagePath)) File::delete($item->imagePath);

      $item->delete();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index', ['id' => $item->service_id]);
  }
}
