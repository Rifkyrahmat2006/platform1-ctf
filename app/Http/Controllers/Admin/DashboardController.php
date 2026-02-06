<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Services\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  private $active;
  private $route;

  public function __construct()
  {
    $this->active = 'Beranda';
    $this->route = 'dashboard.index';
  }

  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $active = $this->active;
    $route = $this->route;

    return view('admin.dasbor-index', compact('active', 'route'));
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
    //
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
    //
  }
}
