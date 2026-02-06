<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\File;

use App\Models\Partners;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class PartnersController extends Controller
{

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->active = 'Partner';
    $this->route = 'admin.partners';
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $active = $this->active;
    $route = $this->route;

    $data = Partners::all();

    return view($this->route . '-index', compact('active', 'route', 'data'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    //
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
      'name.required' => 'Mohon tuliskan nama ' . strtolower($this->active),
      'photo.file' => 'Pastikan photo adalah berkas yang valid',
      'photo.max' => 'Ukuran photo yang boleh diunggah maksimum 500 KB',
      'photo.mimes' => 'Pastikan photo yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'photo.dimensions' => 'Pastikan photo yang diunggah beresolusi minimum 25x25 px',
    ];

    $this->validate($request, [
      'name' => 'required',
      'photo' => 'file|max:500|mimes:jpg,jpeg,png,webp|dimensions:min_width=25,min_height=25',
    ], $messages);

    $count = Partners::where(['name' => $request->name])->count();

    if ($count < 1) {
      $item = new Partners();
      $item->name = $request->name;
      $item->link = $request->link;
      $item->photo = $request->photo;
      $item->is_active = $request->active == 'on' ? 1 : 0;
      $item->save();
      $item->fresh();

      if ($request->file('photo') && $request->file('photo')->isValid()) {
        // Move service icon to public
        $file = $request->file('photo');
        $photo = $item->id . '_' . time() . '_photo.' . $file->getClientOriginalExtension();
        $file->move('img/partners/',  $photo);
      }

      $item->photo = isset($photo) ? $photo : null;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $item->name . ' berhasil ditambahkan');
    } else Session::flash('danger', 'Data ' . $request->name . ' sudah pernah ditambahkan');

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
    $data = $request->id ? Partners::find($request->id) : null;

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
      'editName.required' => 'Mohon tuliskan nama ' . strtolower($this->active),
      'editPhoto.file' => 'Pastikan icon adalah berkas yang valid',
      'editPhoto.max' => 'Ukuran icon yang boleh diunggah maksimum 500 KB',
      'editPhoto.mimes' => 'Pastikan icon yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'editPhoto.dimensions' => 'Pastikan icon yang diunggah beresolusi minimum 500x500 px',
    ];

    $this->validate($request, [
      'editName' => 'required',
      'editPhoto' => 'file|max:500|mimes:jpg,jpeg,png,webp|dimensions:min_width=64,min_height=64',
    ], $messages);

    $item = Partners::find($request->id);
    $partner = Partners::where(['name' => $request->name])->where('id', '!=', $request->id);

    if ($item && $partner->count() < 1) {

      if ($request->file('editPhoto') && $request->file('editPhoto')->isValid()) {
        // Delete partner photo from public
        if (File::exists($item->photoPath)) {
          File::delete($item->photoPath);
        }

        // Move partner photo to public
        $file = $request->file('editPhoto');
        $photo = $item->id . '_' . time() . '_photo.' . $file->getClientOriginalExtension();
        $file->move('img/partners/', $photo);
      }

      $name         = $item->name;
      $item->name   = $request->editName;
      $item->photo  = isset($photo) ? $photo : $item->photo;
      $item->link   = $request->editLink;
      $item->is_active = $request->editActive == 'on' ? 1 : 0;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $name . ' berhasil diubah');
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
    $item = Partners::find($id);
    if ($item) {
      // Delete partners icon from public
      if (File::exists($item->photoPath)) File::delete($item->photoPath);

      $name = $item->name;
      $item->delete();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $name . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index');
  }
}
