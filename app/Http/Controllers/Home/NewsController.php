<?php

namespace App\Http\Controllers\Home;

use App\Models\Unit;
use App\Models\News\Article;

use Illuminate\Http\Request;
use App\Models\Network\Branch;
use App\Models\BioLink\MySocial;
use App\Http\Controllers\Controller;
use App\Models\News\ArticleCategory;


class NewsController extends Controller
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
    $this->active = 'Tech Update';
    $this->route = 'homes.news';
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $articles = Article::published()->active();
    $query = $activeCat = null;
    if ($request->q) {
      $query = $request->q;
      $articles = $articles->where('title', 'LIKE', '%' . $query . '%');
    }
    $category = 'latest';
    if (isset($request->cat) && $request->cat != 'latest') {
      $checkCategory = ArticleCategory::select('id', 'name')->where('slug', $request->cat)->active()->first();
      if ($checkCategory) {
        $activeCat = $checkCategory;
        $category = $request->cat;
        $articles = $articles->whereHas('categories', function ($q) use ($category) {
          $q->where('slug', $category);
        });
      }
    }
    $articles = $articles->orderBy('published_at', 'desc')->paginate(12);

    $categories = ArticleCategory::select('id', 'name', 'slug')->active()->withCount('articles as articles')->having('articles', '>', 0)->orderByRaw('articles desc');
    if ($query) {
      $categories = $categories->whereHas('articles', function ($q) use ($query) {
        $q->where('title', 'LIKE', '%' . $query . '%');
      });
    }
    $categories = $categories->get();
    // Footer
    // $cities = null;
    // $units = Unit::active()->get();
    // if($units && count($units) > 0){
    //     foreach($units as $u){
    //         $cities[$u->id] = Branch::select('name')->whereHas('units',function($q)use($u){
    //             $q->where('unit_id',$u->id);
    //         })->orderBy('name')->get();
    //     }
    // }
    $mysocial = MySocial::all();

    $active = $this->active;
    $route = $this->route;

    return view('home.news-index', compact('active', 'route', 'articles', 'categories', 'query', 'activeCat', 'category', 'mysocial'));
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
   * @param  string  $slug
   * @return \Illuminate\Http\Response
   */
  public function show($slug)
  {
    $explodedSlug = explode("-", $slug);
    if (count($explodedSlug) > 0) {
      array_shift($explodedSlug);
      $slug = implode("-", $explodedSlug);
    }
    $data = Article::published()->active()->where('title_slug', $slug)->first();
    $prev = $next = null;
    if ($data) {
      $prev = Article::published()->active()->where('published_at', '<', $data->published_at)->orderBy('published_at', 'desc')->first();
      $next = Article::published()->active()->where('published_at', '>', $data->published_at)->orderBy('published_at')->first();
    }

    $active = $this->active;
    $route = $this->route;
    // Footer
    // $cities = null;
    // $units = Unit::active()->get();
    // if ($units && count($units) > 0) {
    //   foreach ($units as $u) {
    //     $cities[$u->id] = Branch::select('name')->whereHas('units', function ($q) use ($u) {
    //       $q->where('unit_id', $u->id);
    //     })->orderBy('name')->get();
    //   }
    // }
    $mysocial = MySocial::all();


    return view('home.news-show', compact('active', 'route', 'data', 'prev', 'next', 'mysocial'));
  }

  /**
   * Preview draft article (only for authorized users)
   *
   * @param  string  $slug
   * @return \Illuminate\Http\Response
   */
  public function preview($slug)
  {
    // Check if user is authenticated and has permission
    if (!auth()->check()) {
      abort(403, 'Unauthorized access. Please login first.');
    }

    /** @var \App\Models\User $user */
    $user = auth()->user();
    $allowedRoles = ['superadmin', 'admin', 'marketing', 'super-admin', 'Super Admin', 'Superadmin'];

    // Check if user has one of the allowed roles using Spatie
    $hasPermission = false;

    // Method 1: Check using Spatie hasAnyRole
    if (method_exists($user, 'hasAnyRole')) {
      $hasPermission = $user->hasAnyRole($allowedRoles);
    }

    // Method 2: Check using getRoleNames (case insensitive)
    if (!$hasPermission && method_exists($user, 'getRoleNames')) {
      $userRoles = $user->getRoleNames()->map(function ($role) {
        return strtolower($role);
      })->toArray();

      $allowedRolesLower = array_map('strtolower', $allowedRoles);
      $hasPermission = count(array_intersect($userRoles, $allowedRolesLower)) > 0;
    }

    // Method 3: Allow all authenticated users temporarily for debugging
    // Uncomment line below if you want all logged in users to preview
    // $hasPermission = true;

    if (!$hasPermission) {
      // Show user's actual roles for debugging
      $userRolesList = method_exists($user, 'getRoleNames') ?
        implode(', ', $user->getRoleNames()->toArray()) : 'No roles found';

      abort(403, 'Unauthorized access. Only superadmin, admin, and marketing can preview draft articles. Your roles: ' . $userRolesList);
    }

    // Extract slug from format: id-slug
    $explodedSlug = explode("-", $slug);
    if (count($explodedSlug) > 0) {
      array_shift($explodedSlug);
      $slug = implode("-", $explodedSlug);
    }

    // Get article including drafts
    $data = Article::where('title_slug', $slug)->first();

    if (!$data) {
      abort(404, 'Article not found.');
    }

    // Don't show prev/next for draft preview
    $prev = $next = null;

    $active = $this->active;
    $route = $this->route;
    $mysocial = MySocial::all();

    // Add preview mode flag
    $isPreview = true;

    return view('home.news-show', compact('active', 'route', 'data', 'prev', 'next', 'mysocial', 'isPreview'));
  }

  /**
   * Preview temporary article from create form (before saving)
   *
   * @param  Request  $request
   * @return \Illuminate\Http\Response
   */
  public function previewTemp(Request $request)
  {
    // Create temporary article object from form data
    $data = new Article();
    $data->title = $request->input('title', 'Untitled Article');
    $data->text = $request->input('content', '');
    $data->author_id = $request->input('author_id');
    $data->keywords = $request->input('keywords', '');
    $data->focus_keyword = $request->input('focus_keyword', '');
    $data->meta_description = $request->input('meta_description', '');
    $data->is_draft = 1;
    $data->created_at = now();

    // Handle thumbnail
    if ($request->has('thumbnail_preview')) {
      $data->thumbnail = $request->input('thumbnail_preview');
    }

    // Load author relationship if exists
    if ($data->author_id) {
      $data->load('author');
    }

    $prev = $next = null;
    $active = $this->active;
    $route = $this->route;
    $mysocial = MySocial::all();
    $isPreview = true;
    $isTempPreview = true; // Flag untuk preview dari create

    return view('home.news-show', compact('active', 'route', 'data', 'prev', 'next', 'mysocial', 'isPreview', 'isTempPreview'));
  }

  /**
   * Display the specified resource.
   *
   * @param  string  $tag
   * @return \Illuminate\Http\Response
   */
  public function tag(Request $request, $tag = null)
  {
    if (!$tag) return redirect()->route($this->route . '.index');
    $tag = str_replace("-", " ", $tag);
    $articles = Article::published()->active()->where('keywords', 'LIKE', '%' . $tag . '%');
    if ($articles->count() < 1) return redirect()->route($this->route . '.index');
    else $articles = $articles->orderBy('published_at', 'desc')->paginate(12);

    // Footer
    // $cities = null;
    // $units = Unit::active()->get();
    // if ($units && count($units) > 0) {
    //   foreach ($units as $u) {
    //     $cities[$u->id] = Branch::select('name')->whereHas('units', function ($q) use ($u) {
    //       $q->where('unit_id', $u->id);
    //     })->orderBy('name')->get();
    //   }
    // }
    $mysocial = MySocial::all();

    $active = $this->active;
    $route = $this->route;

    return view('home.news-tag', compact('active', 'route', 'articles', 'tag', 'mysocial'));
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
