<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use File;
use Session;

use App\Models\Landing\MainCarousel;

class MainCarouselController extends Controller
{
  public $active;
  public $route;
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->active = 'Korsel';
    $this->route = 'admin.carousel';
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $data = MainCarousel::all();

    $active = $this->active;
    $route = $this->route;

    return view('admin.carousel-index', compact('data', 'active', 'route'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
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

    $item = new MainCarousel();
    $item->image = '#';
    $item->is_active = $request->active == 'on' ? 1 : 0;
    $item->save();
    $item->fresh();

    if ($request->file('image') && $request->file('image')->isValid()) {
      // Move main carousel image to public
      $file = $request->file('image');
      $image = $item->id . '_' . time() . '_img.' . $file->getClientOriginalExtension();
      $file->move('img/carousel/',  $image);
    }

    $item->image = isset($image) ? $image : null;
    $item->save();

    Session::flash('success', 'Data ' . strtolower($this->active) . ' berhasil ditambahkan');

    return redirect()->route($this->route . '.index');
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(Request $request)
  {
    $data = $request->id ? MainCarousel::find($request->id) : null;

    if ($data) {
      $active = $this->active;
      $route = $this->route;

      return view($route . '-edit', compact('data', 'active', 'route'));
    } else return "Ups, tidak dapat memuat data";
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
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

    $item = MainCarousel::find($request->id);

    if ($item) {
      if ($request->file('editImage') && $request->file('editImage')->isValid()) {
        // Delete main carousel image from public
        if (File::exists($item->imagePath)) {
          File::delete($item->imagePath);
        }

        // Move main carousel image to public
        $file = $request->file('editImage');
        $image = $item->id . '_' . time() . '_img.' . $file->getClientOriginalExtension();
        $file->move('img/carousel/', $image);
      }

      $item->image = isset($image) ? $image : $item->image;
      $item->is_active = $request->editActive == 'on' ? 1 : 0;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' berhasil diubah');
    } else Session::flash('danger', 'Perubahan data gagal disimpan');

    return redirect()->route($this->route . '.index');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    $item = MainCarousel::find($id);
    if ($item) {
      // Delete main carousel image from public
      if (File::exists($item->imagePath)) File::delete($item->imagePath);

      $item->delete();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index');
  }
}
