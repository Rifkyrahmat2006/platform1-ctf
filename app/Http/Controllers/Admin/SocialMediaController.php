<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Session;

use App\Models\SocialMedia;

class SocialMediaController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->active = 'Media Sosial';
    $this->route = 'admin.social-media';
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $data = SocialMedia::orderBy('name')->get();

    $active = $this->active;
    $route = $this->route;

    return view($route . '-index', compact('data', 'active', 'route'));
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
      'icon.required' => 'Mohon tentukan ikon ' . strtolower($this->active),
      'link.required' => 'Mohon tuliskan tautan ' . strtolower($this->active)
    ];

    $this->validate($request, [
      'name' => 'required',
      'icon' => 'required',
      'link' => 'required',
    ], $messages);

    $count = SocialMedia::where(['name' => $request->name, 'link' => $request->link])->count();

    if ($count < 1) {
      $item = new SocialMedia();
      $item->name = $request->name;
      $item->icon = $request->icon;
      $item->link = $request->link;
      $item->save();
      $item->fresh();

      Session::flash('success', 'Data ' . $item->name . ' berhasil ditambahkan');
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
    $data = $request->id ? SocialMedia::find($request->id) : null;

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
      'editIcon.required' => 'Mohon tentukan ikon ' . strtolower($this->active),
      'editLink.required' => 'Mohon tuliskan tautan ' . strtolower($this->active)
    ];

    $this->validate($request, [
      'editName' => 'required',
      'editIcon' => 'required',
      'editLink' => 'required',
    ], $messages);

    $item = SocialMedia::find($request->id);
    $count = SocialMedia::where(['name' => $request->editName, 'link' => $request->editLink])->where('id', '!=', $request->id)->count();

    if ($item && $count < 1) {
      $old = $item->name;
      $item->name = $request->editName;
      $item->icon = $request->editIcon;
      $item->link = $request->editLink;
      $item->save();

      Session::flash('success', 'Data ' . $old . ' berhasil diubah menjadi ' . $item->name);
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
    $item = SocialMedia::find($id);
    // $used_count = $item ? $item->units()->count() : 0;
    if ($item) {
      $name = $item->name;
      $item->delete();

      Session::flash('success', 'Data ' . $name . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index');
  }
}
