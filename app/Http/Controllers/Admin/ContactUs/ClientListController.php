<?php

namespace App\Http\Controllers\Admin\ContactUs;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ClientList;
use Illuminate\Support\Facades\Session;

class ClientListController extends Controller
{

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->active = 'Pesan Masuk';
    $this->route = 'home.contact-us';
    $this->adminRoute = 'admin.message';
  }

  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $data = ClientList::all();

    $active = $this->active;
    $adminRoute = $this->adminRoute;

    return view('admin.client-request-index', compact('data', 'active'));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $messages = [
      'name.required' => 'Mohon tuliskan nama anda',
      'subject.required' => 'Mohon tuliskan nama bisnis anda',
      'email.required' => 'Mohon tuliskan nama email anda',
    ];

    $this->validate($request, [
      'name' => 'required',
      'subject' => 'required',
      'email' => 'required',
      'phone' => 'required',
    ], $messages);


    $item = new ClientList();
    $item->name = $request->name;
    $item->companyName = $request->companyName;
    $item->email = $request->email;
    $item->phone = $request->phone;
    $item->subject = $request->subject;
    $item->message = $request->message;
    $item->save();

    Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . ' berhasil dikirim');

    return redirect()->route('homes.contact');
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
  public function edit(string $id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    $item = ClientList::find($id);
    if ($item) {
      $name = $item->name ? $item->name : '-';
      $item->delete();

      Session::flash('success', 'Data ' . strtolower($this->active) . ' ' . $name . ' berhasil dihapus');
    } else Session::flash('danger', 'Data gagal dihapus');

    return redirect()->route('admin.contact-us.visitor-message.index');
  }
}
