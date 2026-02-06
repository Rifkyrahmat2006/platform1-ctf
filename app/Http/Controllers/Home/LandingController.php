<?php

namespace App\Http\Controllers\Home;

use App\Models\Partners;
use App\Models\News\Article;
use Illuminate\Http\Request;
use App\Models\Services\Service;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Landing\MainCarousel;
use App\Models\Services\ServiceAbout;
use App\Models\Services\ServiceAboutDetail;
use App\Models\Services\ServiceCarousel;
use App\Models\Services\ServiceOurMission;
use App\Models\Services\ServicePreviousWork;

use function PHPUnit\Framework\returnSelf;

class LandingController extends Controller
{

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  protected $route;
  protected $active;
  public function __construct()
  {
    $this->active = 'Home';
    $this->route = 'home.index';
  }


  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $carousels = MainCarousel::active()->get();
    $services = Service::active()->get();
    $articles = Article::published()->active()->orderBy('published_at', 'desc')->take(3)->get();
    $partners = Partners::active()->get();

    $route = $this->route;
    $active = $this->active;

    return view($route, compact('carousels', 'route', 'active', 'services', 'articles', 'partners'));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function service(string $slug)
  {
    $active = Service::where('slug', $slug)->get('name');

    $carousels = ServiceCarousel::with('service:slug')->whereHas('service', function ($query) use ($slug) {
      $query->where('slug', $slug);
    })->active()->get();

    $ourmission = ServiceOurMission::with('service:slug')->whereHas('service', function ($query) use ($slug) {
      $query->where('slug', $slug);
    })->active()->get();

    $about = ServiceAbout::with('service:slug')->whereHas('service', function ($query) use ($slug) {
      $query->where('slug', $slug);
    })->get();

    $aboutdetail = ServiceAboutDetail::with('service:slug')->whereHas('service', function ($query) use ($slug) {
      $query->where('slug', $slug);
    })->active()->get();

    $previousworks = ServicePreviousWork::with('service:slug')->whereHas('service', function ($query) use ($slug) {
      $query->where('slug', $slug);
    })->active()->get();


    if (count($carousels) < 1) {
      return redirect()->route('homes.index');
    } else
      return view('home.pages.service-index', compact('active', 'carousels', 'ourmission', 'about', 'aboutdetail', 'previousworks'));
  }
}
