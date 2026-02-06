<?php

namespace App\Http\Controllers\Admin\BioLink;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use File;
use Session;

use App\Models\BioLink\BioLink;

class BioLinkController extends Controller
{
  private $route;
  private $active;

  public function __construct()
  {
    $this->active = 'Tautan Bio';
    $this->route = 'admin.bio-link';
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $data = BioLink::all();

    $active = $this->active;
    $route = $this->route;

    return view('admin.BioLink.bio-link-index', compact('data', 'active', 'route'));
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
      'icon.file' => 'Pastikan icon adalah berkas yang valid',
      'icon.max' => 'Ukuran icon yang boleh diunggah maksimum 128 KB',
      'icon.mimes' => 'Pastikan icon yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'icon.dimensions' => 'Pastikan icon yang diunggah beresolusi minimum 25x25 px'
    ];

    $this->validate($request, [
      'name' => 'required',
      'icon' => 'file|max:128|mimes:jpg,jpeg,png,webp|dimensions:min_width=25,min_height=25'
    ], $messages);

    $count = BioLink::where(['name' => $request->name])->count();

    if ($count < 1) {
      $item = new BioLink();
      $item->name = $request->name;
      $item->link = $request->link;
      $item->is_active = $request->active == 'on' ? 1 : 0;
      $item->save();
      $item->fresh();

      if ($request->file('icon') && $request->file('icon')->isValid()) {
        // Move bio link icon to public
        $file = $request->file('icon');
        $icon = $item->id . '_' . time() . '_icon.' . $file->getClientOriginalExtension();
        $file->move('img/bio_icon/',  $icon);
      }

      $item->icon = isset($icon) ? $icon : null;
      $item->save();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $item->name . ' berhasil ditambahkan');
    } else Session::flash('danger', 'Data ' . $request->name . ' sudah pernah ditambahkan');

    return redirect()->route('admin.bio-link.index');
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
    $data = $request->id ? BioLink::find($request->id) : null;

    if ($data) {
      $active = $this->active;
      $route = $this->route;

      return view('admin.BioLink.bio-link-edit', compact('data', 'active', 'route'));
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
      'editIcon.file' => 'Pastikan icon adalah berkas yang valid',
      'editIcon.max' => 'Ukuran icon yang boleh diunggah maksimum 128 KB',
      'editIcon.mimes' => 'Pastikan icon yang diunggah berekstensi .jpg, .jpeg, .png, atau .webp',
      'editIcon.dimensions' => 'Pastikan icon yang diunggah beresolusi minimum 30x30 px'
    ];

    $this->validate($request, [
      'editName' => 'required',
      'editIcon' => 'file|max:128|mimes:jpg,jpeg,png,webp|dimensions:min_width=30,min_height=30'
    ], $messages);

    $item = BioLink::find($request->id);
    $bioLink = BioLink::where(['name' => $request->name])->where('id', '!=', $request->id);

    if ($item && $bioLink->count() < 1) {
      if ($request->file('editIcon') && $request->file('editIcon')->isValid()) {
        // Delete bio link icon from public
        if (File::exists($item->iconPath)) File::delete($item->iconPath);

        // Move bio link icon to public
        $file = $request->file('editIcon');
        $icon = $item->id . '_' . time() . '_icon.' . $file->getClientOriginalExtension();
        $file->move('img/bio_icon/', $icon);
      }

      $name = $item->name;
      $item->name = $request->editName;
      $item->icon = isset($icon) ? $icon : $item->icon;
      $item->link = $request->editLink;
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
    $item = BioLink::find($id);
    if ($item) {
      // Delete bio link icon from public
      if (File::exists($item->iconPath)) File::delete($item->iconPath);

      $name = $item->name;
      $item->delete();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $name . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index');
  }
}
