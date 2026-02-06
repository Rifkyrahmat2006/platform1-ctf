<?php

namespace App\Http\Controllers\Services;

use App\Http\Controllers\Controller;
use App\Models\Services\Service;
use Illuminate\Http\Request;

class ViewServiceController extends Controller
{

  protected $active;
  public function __construct()
  {
  }

  public function index($slug)
  {
    $service = Service::where('slug', $slug)->get();

    $active = $slug;
    return view('admin.service-detail', compact('active', 'service'));
  }
}
