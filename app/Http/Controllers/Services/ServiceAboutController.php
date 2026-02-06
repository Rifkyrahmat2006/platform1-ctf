<?php

namespace App\Http\Controllers\Services;

use Illuminate\Http\Request;
use App\Models\Services\Service;
use App\Http\Controllers\Controller;
use App\Models\Services\ServiceAbout;
use Illuminate\Support\Facades\Session;

class ServiceAboutController extends Controller
{
  public function __construct()
  {
    $this->active = 'Service About';
    $this->route = 'admin.services.about';
    $this->view = 'admin.services.service-about';
  }

  /**
   * Display a listing of the resource.
   */
  public function index(string $id)
  {
    $service = Service::where('id', $id)->get();
    $data = ServiceAbout::where('service_id', $id)->get();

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
      'desc.required' => 'Mohon tuliskan deskripsi dengan detail'
    ];

    $this->validate($request, [
      'desc' => 'required',
    ], $messages);

    $count = ServiceAbout::where('service_id', $request->service)->count();

    if ($count < 1) {
      $services = Service::where('id', $request->service)->get('name');

      $item = new ServiceAbout();
      foreach ($services as $s) {
        $item->name = $s->name;
      }
      $item->desc = $request->desc;
      $item->service_id = $request->service;
      $item->save();
      $item->fresh();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $item->title . ' berhasil ditambahkan');
    } else Session::flash('danger', 'Data ' . $request->name . ' sudah ada dan tidak boleh lebih dari 1');

    return redirect()->route($this->route . '.index', ['id' => $request->service]);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Request $request)
  {
    $data = $request->id ? ServiceAbout::find($request->id) : null;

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
      'editDesc.required' => 'Mohon tuliskan deskripsi dengan detail'
    ];

    $this->validate($request, [
      'editDesc' => 'required',
    ], $messages);

    $item = ServiceAbout::find($request->id);
    if ($item) {
      $item->desc = $request->editDesc;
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
    //
  }
}
