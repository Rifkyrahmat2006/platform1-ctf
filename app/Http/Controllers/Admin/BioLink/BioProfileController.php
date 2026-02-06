<?php

namespace App\Http\Controllers\Admin\BioLink;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use DB;
use File;
use Session;

class BioProfileController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->active = 'Profil Bio';
    $this->route = 'admin.bio-profile';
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

    // search data logo_bio_link from table setting
    $setting['logo_bio_link'] = DB::table('tm_settings')->where(['name' => 'logo_bio_link'])->first();

    $data['bioLogo'] = $setting['logo_bio_link'] && $setting['logo_bio_link']->value && $setting['logo_bio_link']->value != 'default' ? 'img/bio_link/' . $setting['logo_bio_link']->value : null;

    $data['defaultLogoOpt'] = $setting['logo_bio_link'] && ($setting['logo_bio_link']->value != 'default' && File::exists('img/bio_link/' . $setting['logo_bio_link']->value)) ? 'custom' : 'default';

    $setting['bio_link_company_name'] = DB::table('tm_strings')->where(['name' => 'bio_link_company_name'])->first();

    $data['companyName'] = $setting['bio_link_company_name'] && $setting['bio_link_company_name']->value ? $setting['bio_link_company_name']->value : null;

    $active = $this->active;
    $route = $this->route;

    return view('admin.BioLink.bio-profile-index', compact('data', 'active', 'route', 'setting'));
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
  public function update(Request $request)
  {
    $messages = [
      'defaultLogoOpt.required' => 'Mohon pilih salah satu opsi logo bio',
      'editBioLogo.required_if' => 'Mohon tentukan gambar untuk logo bio',
      'editBioLogo.file' => 'Pastikan gambar adalah berkas yang valid',
      'editBioLogo.max' => 'Ukuran gambar yang boleh diunggah maksimum 256 KB',
      'editBioLogo.mimes' => 'Pastikan gambar yang diunggah berekstensi .jpg, .jpeg, .png, .svg, atau .webp',
      'editBioLogo.dimensions' => 'Pastikan gambar yang diunggah beresolusi minimum 80x80 px',
      'editName.required' => 'Mohon tuliskan nama perusahaan',
      'editName.string' => 'Pastikan nama perusahaan menggunakan karakter yang valid',
      'editName.max' => 'Nama perusahaan maksimum 35 karakter',
    ];

    $this->validate($request, [
      'defaultLogoOpt' => 'required',
      'editBioLogo' => 'file|max:256|mimes:jpg,jpeg,png,svg,webp|dimensions:min_width=80,min_height=80',
      'editName' => 'required|string|max:35'
    ], $messages);

    $successCount = 0;

    $setting['logo_bio_link'] = DB::table('tm_settings')->where(['name' => 'logo_bio_link'])->first();
    $isNew = false;

    if (!$setting['logo_bio_link']) {
      $isNew = true;
    }

    if ($isNew) {
      $validator = Validator::make($request->all(), [
        'editBioLogo' => 'required_if:defaultLogoOpt,custom',
      ], $messages);

      if (isset($validator) && $validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
    }

    if ($isNew || $setting['logo_bio_link']) {
      if ($request->file('editBioLogo') && $request->file('editBioLogo')->isValid()) {
        // Delete bio logo image from public
        if (!$isNew && $setting['logo_bio_link'] && $setting['logo_bio_link']->value && File::exists('img/bio_link/' . $setting['logo_bio_link']->value)) {
          File::delete('img/bio_link/' . $setting['logo_bio_link']->value);
        }

        // Move bio logo image to public
        $file = $request->file('editBioLogo');
        $image = time() . '-bio-logo.' . $file->getClientOriginalExtension();
        $file->move('img/bio_link/', $image);
      }

      if ($isNew) {
        DB::table('tm_settings')->insert([
          'name' => 'logo_bio_link',
          'value' => isset($image) ? $image : 'default'
        ]);
        $isNew = false;
      } else {
        if ($request->defaultLogoOpt == 'default' && $setting['logo_bio_link']->value && File::exists('img/bio_link/' . $setting['logo_bio_link']->value)) {
          File::delete('img/bio_link/' . $setting['logo_bio_link']->value);
        }

        if (($request->defaultLogoOpt == 'default' && $setting['logo_bio_link']->value != 'default') || isset($image)) {
          DB::table('tm_settings')->where(['name' => 'logo_bio_link'])->update([
            'value' => isset($image) ? $image : 'default'
          ]);
        }
      }
      $successCount++;
    }

    $setting['bio_link_company_name'] = DB::table('tm_strings')->where(['name' => 'bio_link_company_name'])->first();

    if ($setting['bio_link_company_name']) {
      DB::table('tm_strings')->where(['name' => 'bio_link_company_name'])->update([
        'value' => $request->editName
      ]);
    } else {
      DB::table('tm_strings')->insert([
        'name' => 'bio_link_company_name',
        'value' => $request->editName
      ]);
    }

    if ($successCount == 1) {
      Session::flash('success', 'Semua data ' . strtolower($this->active) . ' berhasil diubah');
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
    //
  }
}
