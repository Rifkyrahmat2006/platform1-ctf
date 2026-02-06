<?php

namespace App\Http\Controllers\bio_link;

use DB;

use Illuminate\Http\Request;
use App\Models\BioLink\BioLink;
use App\Models\BioLink\MySocial;
use App\Http\Controllers\Controller;

class HomeBioLinkController extends Controller
{

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->active = 'Digiyok';
    $this->route = 'bio_link.bio_link';
  }


  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    // search data logo_default from table setting
    $setting['logo_default'] = DB::table('tm_settings')->where(['name' => 'logo_default'])->first();

    // tampilkan gambar dari data logo_default di table tm setting, save dengan nama data[defaultlogo]
    $data['defaultLogo'] = $setting['logo_default'] && $setting['logo_default']->value ? 'img/bio_link/' . $setting['logo_default']->value : null;

    // search data logo_default from table setting
    $setting['logo_bio_link'] = DB::table('tm_settings')->where(['name' => 'logo_bio_link'])->first();

    // tampilkan gambar dari data logo_bio_link di table tm setting, save dengan nama data[biologo]
    $data['bioLogo'] = $setting['logo_bio_link'] && $setting['logo_bio_link']->value && $setting['logo_bio_link']->value != 'default' ? 'img/bio_link/' . $setting['logo_bio_link']->value : null;

    // login untuk nama company di bio link
    $setting['bio_link_company_name'] = DB::table('tm_strings')->where(['name' => 'bio_link_company_name'])->first();

    $data['companyName'] = $setting['bio_link_company_name'] && $setting['bio_link_company_name']->value ? $setting['bio_link_company_name']->value : null;

    $links = BioLink::active()->get();
    $mysocial = MySocial::all();

    return view('bio_link.bio_link', compact('data', 'mysocial', 'links'));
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
    //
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
  public function edit($id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    //
  }
}
