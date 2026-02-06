<?php

namespace App\Http\Controllers\Admin\BioLink;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Session;

use App\Models\SocialMedia;
use App\Models\BioLink\MySocial;

class MySocialController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->active = 'Medsos Saya';
    $this->route = 'admin.my-socials';
    $maxCount = DB::table('tm_settings')->where(['name' => 'max_my_social_count'])->first();
    $this->limit = $maxCount ? $maxCount->value : 4;
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $data = MySocial::all();
    $socialMedias = SocialMedia::orderBy('name')->get();

    $active = $this->active;
    $route = $this->route;
    $limit = $this->limit;

    return view($route . '-index', compact('data', 'active', 'route', 'socialMedias', 'limit'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $total = MySocial::count();

    if ($total < $this->limit) {
      $messages = [
        'socialMedia.required' => 'Mohon pilih salah satu media sosial',
        'username.required' => 'Mohon tuliskan username ' . strtolower($this->active)
      ];

      $this->validate($request, [
        'socialMedia' => 'required',
        'username' => 'required',
      ], $messages);

      $count = MySocial::where(['social_media_id' => $request->socialMedia, 'username' => $request->username])->count();

      if ($count < 1) {
        $socialMedia = SocialMedia::where('id', $request->socialMedia)->first();
        if ($socialMedia) {
          $item = new MySocial();
          $item->social_media_id = $request->socialMedia;
          $item->username = $request->username;
          $item->save();
          $item->fresh();

          Session::flash('success', 'Data ' . strtolower($socialMedia->name) . ' ' . $item->username . ' berhasil ditambahkan');
        } else Session::flash('danger', 'Mohon pilih salah satu media sosial');
      } else Session::flash('danger', 'Data ' . $request->username . ' sudah pernah ditambahkan');
    } else Session::flash('danger', 'Jumlah data ' . strtolower($this->active) . ' sudah maksimal');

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
    $data = $request->id ? MySocial::find($request->id) : null;

    if ($data) {
      $socialMedias = SocialMedia::orderBy('name')->get();

      $active = $this->active;
      $route = $this->route;

      return view($route . '-edit', compact('data', 'active', 'route', 'socialMedias'));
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
      'editSocialMedia.required' => 'Mohon pilih salah satu media sosial',
      'editUsername.required' => 'Mohon tuliskan username ' . strtolower($this->active)
    ];

    $this->validate($request, [
      'editSocialMedia' => 'required',
      'editUsername' => 'required',
    ], $messages);

    $item = MySocial::find($request->id);
    $socmedAccount = MySocial::where(['social_media_id' => $request->editSocialMedia, 'username' => $request->editUsername])->where('id', '!=', $request->id);

    if ($item && $socmedAccount->count() < 1) {
      $socialMedia = SocialMedia::where('id', $request->editSocialMedia)->first();
      if ($socialMedia) {
        $oldSocialMedia = strtolower($item->socialMedia ? $item->socialMedia->name : $this->active);
        $oldUsername = $item->username;
        $item->social_media_id = $request->editSocialMedia;
        $item->username = $request->editUsername;
        $item->save();
        $item->refresh();

        $newSocialMedia = strtolower($item->socialMedia ? $item->socialMedia->name : $this->active);

        Session::flash('success', 'Data ' . $oldSocialMedia . ' ' . $oldUsername . ' berhasil diubah' . (($oldSocialMedia != $newSocialMedia || $oldUsername != $item->username) ? ' menjadi ' . $newSocialMedia . ' ' . $item->username : ''));
      } else Session::flash('danger', 'Mohon pilih salah satu media sosial');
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
    $item = MySocial::find($id);
    if ($item) {
      $socmed = strtolower($item->socialMedia ? $item->socialMedia->name : $this->active);
      $username = $item->username;
      $item->delete();

      Session::flash('success', 'Data ' . $socmed . ' ' . $username . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route($this->route . '.index');
  }
}
