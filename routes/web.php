<?php

// landing
use App\Models\Services\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// admin
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Home\LandingController;
use App\Http\Controllers\Admin\PartnersController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Admin\AiChatbotController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Services\ServiceController;
use App\Http\Controllers\Admin\News\AuthorController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\MainCarouselController;
use App\Http\Controllers\Admin\News\ArticleController;
use App\Http\Controllers\bio_link\HomeBioLinkController;
use App\Http\Controllers\Services\ViewServiceController;
use App\Http\Controllers\Admin\BioLink\BioLinkController;
use App\Http\Controllers\Services\ServiceAboutController;
use App\Http\Controllers\Account\ChangePasswordController;
use App\Http\Controllers\Admin\BioLink\MySocialController;
use App\Http\Controllers\Admin\BioLink\BioProfileController;
// admin/services
use App\Http\Controllers\Services\ServiceCarouselController;
use App\Http\Controllers\Admin\ContactUs\ClientListController;
use App\Http\Controllers\Admin\News\ArticleCategoryController;
use App\Http\Controllers\Services\ServiceAboutDetailController;
use App\Http\Controllers\Services\ServiceOurMissionController;
use App\Http\Controllers\Services\ServicePreviousWorkController;

// Sales
use App\Http\Controllers\Admin\Sales\ProductCategoryController;
use App\Http\Controllers\Admin\Sales\BrandController as BrandControllers; 
use App\Http\Controllers\Admin\Sales\DocumentationController;
use App\Http\Controllers\Admin\Sales\ProductController;
use App\Http\Controllers\Admin\Sales\OrderController;
use App\Http\Controllers\Admin\Sales\LicenseTypeController;
use App\Http\Controllers\Admin\Sales\ProductLicenseController;
use App\Http\Controllers\Admin\Sales\ReportController;
// products
use App\Http\Controllers\Products\CartController;

// Digital Marketing
use App\Http\Controllers\DigitalMarketing\ContentPlanController;
use App\Http\Controllers\DigitalMarketing\ChannelController;
use App\Http\Controllers\DigitalMarketing\ContentTypeController;
use App\Http\Controllers\DigitalMarketing\ContentPillarController;
use App\Http\Controllers\DigitalMarketing\ContentStatusController;
use App\Http\Controllers\DigitalMarketing\BrandController;
use App\Http\Controllers\Home\NewsController as HomeNewsController;
use App\Http\Controllers\InternshipPublicController;

// CRM Controllers
use App\Http\Controllers\Admin\CRM\ClientController as CRMClientController;
use App\Http\Controllers\Admin\CRM\ProjectController as CRMProjectController;
use App\Http\Controllers\Admin\CRM\ServiceController as CRMServiceController;
use App\Http\Controllers\Admin\CRM\CRMDashboardController;
use App\Http\Controllers\Admin\CRM\WhatsAppTemplateController;
use App\Http\Controllers\Admin\CRM\HampersController;
use App\Http\Controllers\Admin\CRM\LeadController;
use App\Http\Controllers\Admin\CRM\ProjectPositionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// route untuk halaman landing
Route::prefix('/')->name('homes')->group(function () {

  Route::get('contoh', function () {
    $active = 'testing';
    return view('home.pages.ui-ux', compact('active'));
  });

  // route Bio Link
  Route::get('digiyokbio', [HomeBioLinkController::class, 'index'])->name('bio_link');

  Route::get('/', [LandingController::class, 'index'])->name('.index');

  Route::prefix('news')->name('.news')->group(function () {
    Route::get('/', [HomeNewsController::class, 'index'])->name('.index');
    Route::get('tag/{tag?}', [HomeNewsController::class, 'tag'])->name('.tag');
    Route::post('preview-temp', [HomeNewsController::class, 'previewTemp'])->name('.preview-temp');
    Route::get('preview/{slug}', [HomeNewsController::class, 'preview'])->name('.preview');
    Route::get('{slug}', [HomeNewsController::class, 'show'])->name('.show');
  });

  // police privacy
  Route::get('/privacy-policy', function () {
    return view('home.privacy-policy');
  })->name('.police-privacy');

  // contact us
  Route::post('contact-us/store', [ClientListController::class, 'store'])->name('.contact.store');
  Route::get('contacts', function () {
    return view('home.contact');
  })->name('.contact');

  Route::get('about-us', function () {
    return view('home.about-us');
  })->name('.about-us');

  // Products list
  Route::get('products', [ProductController::class, 'listProducts'])->name('.product-list');
  Route::get('products/{slug}', [ProductController::class, 'show'])->name('.product-details');
  Route::get('products/{productSlug}/buy', [CartController::class, 'buyForm'])->name('.product-buy');
  Route::post('products', [CartController::class, 'storeOrder'])->name('.product.order');
  Route::get('products/{orderNumber}/confirmation', [CartController::class, 'orderConfirmation'])->name('.product-confirmation');

  // Internship Program Public Pages
  Route::prefix('program-magang')->name('.internship')->group(function () {
    Route::get('/', [InternshipPublicController::class, 'index'])->name('.index');
    Route::get('/cara-mendaftar', [InternshipPublicController::class, 'howToApply'])->name('.how-to-apply');
    Route::get('/{slug}', [InternshipPublicController::class, 'show'])->name('.show');
  });
});

Route::prefix('services')->name('services')->group(function () {
  // ui/ux
  Route::get('{slug}', [LandingController::class, 'service'])->name('detail.service');
});

Auth::routes();

// SSO System Selection Page
Route::get('/sso', function () {
  return view('auth.sso');
})->middleware('auth')->name('sso');

// Internship Auth Routes
Route::prefix('internship')->group(function () {
  // Welcome page
  Route::get('/', function () {
    return view('internship.auth.welcome');
  })->name('internship.welcome');

  // Login
  Route::get('/login', [App\Modules\Internship\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('internship.login');
  Route::post('/login', [App\Modules\Internship\Controllers\Auth\LoginController::class, 'login'])->name('internship.login.submit');

  // Register
  Route::get('/register', [App\Modules\Internship\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('internship.register');
  Route::post('/register', [App\Modules\Internship\Controllers\Auth\RegisterController::class, 'register'])->name('internship.register.submit');

  // Logout
  Route::post('/logout', [App\Modules\Internship\Controllers\Auth\LoginController::class, 'logout'])->name('internship.logout');
});

// Certificate Verification (Public - for QR Code)
Route::get('/certificate/verify/{certificateNumber}', [App\Modules\Internship\Controllers\CertificateVerificationController::class, 'verify'])
  ->where('certificateNumber', '.*')
  ->name('certificate.verify');

// Include internship routes
require __DIR__ . '/internship_admin.php';
require __DIR__ . '/internship_intern.php';

// Include RBAC routes
require __DIR__ . '/rbac.php';

// admin route
Route::group(["middleware" => "auth"], function () {

  // Keamanan
  Route::prefix('account')->group(function () {
    Route::get('/', function () {
      return redirect()->route('profile.index');;
    })->name('account.index');
    Route::prefix('my-profile')->name('profile')->group(function () {
      Route::get('/', [ProfileController::class, 'index'])->name('.index');
      Route::put('update', [ProfileController::class, 'update'])->name('.update');
    });
    Route::prefix('security')->name('change-password')->group(function () {
      Route::get('/', [ChangePasswordController::class, 'index'])->name('.index');
      Route::put('update', [ChangePasswordController::class, 'update'])->name('.update');
    });
  });

  // home(dashboard admin)
  Route::prefix('home')->name('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('.index');
  });

  // prefix Admin
  Route::prefix('admin')->name('admin')->group(function () {

    Route::get('/', function () {
      return redirect()->route('admin.index');
    })->name('.index');

      // AI Chatbot
      Route::post('ai/chat', [AiChatbotController::class, 'chat'])->name('.ai.chat');

      // route admin digiyokbio - Bio Link Permission
      Route::prefix('bio-profile')->name('.bio-profile')->middleware(['permission:tools.biolink.view'])->group(function () {
        Route::get('/', [BioProfileController::class, 'index'])->name('.index');
        Route::put('update', [BioProfileController::class, 'update'])->middleware('permission:tools.biolink.edit')->name('.update');
      });
      Route::prefix('bio-link')->name('.bio-link')->middleware(['permission:tools.biolink.view'])->group(function () {
        Route::get('/', [BioLinkController::class, 'index'])->name('.index');
        Route::post('store', [BioLinkController::class, 'store'])->middleware('permission:tools.biolink.create')->name('.store');
        Route::post('edit', [BioLinkController::class, 'edit'])->name('.edit');
        Route::put('update', [BioLinkController::class, 'update'])->middleware('permission:tools.biolink.edit')->name('.update');
        Route::delete('{id}/destroy', [BioLinkController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:tools.biolink.delete')->name('.destroy');
      });
      Route::prefix('my-socials')->name('.my-socials')->middleware(['permission:tools.biolink.view'])->group(function () {
        Route::get('/', [MySocialController::class, 'index'])->name('.index');
        Route::post('store', [MySocialController::class, 'store'])->middleware('permission:tools.biolink.create')->name('.store');
        Route::post('edit', [MySocialController::class, 'edit'])->name('.edit');
        Route::put('update', [MySocialController::class, 'update'])->middleware('permission:tools.biolink.edit')->name('.update');
        Route::delete('{id}/destroy', [MySocialController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:tools.biolink.delete')->name('.destroy');
      });

      // route section carousel digiyok - Carousel Permission
      Route::prefix('carousel')->name('.carousel')->middleware(['permission:admin.carousel.view'])->group(function () {
        Route::get('/', [MainCarouselController::class, 'index'])->name('.index');
        Route::post('store', [MainCarouselController::class, 'store'])->middleware('permission:admin.carousel.create')->name('.store');
        Route::post('edit', [MainCarouselController::class, 'edit'])->name('.edit');
        Route::put('update', [MainCarouselController::class, 'update'])->middleware('permission:admin.carousel.edit')->name('.update');
        Route::delete('{id}/destroy', [MainCarouselController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.carousel.delete')->name('.destroy');
      });

      // route section news digiyok - Article Permission
      Route::prefix('article')->name('.article')->middleware(['permission:admin.articles.view'])->group(function () {
        Route::get('/', [ArticleController::class, 'index'])->name('.index');
        Route::get('create', [ArticleController::class, 'create'])->middleware('permission:admin.articles.create')->name('.create');
        Route::post('store', [ArticleController::class, 'store'])->middleware('permission:admin.articles.create')->name('.store');
        Route::get('{id}', [ArticleController::class, 'show'])->name('.show');
        Route::get('{id}/edit', [ArticleController::class, 'edit'])->middleware('permission:admin.articles.edit')->name('.edit');
        Route::put('update', [ArticleController::class, 'update'])->middleware('permission:admin.articles.edit')->name('.update');
        Route::put('publish', [ArticleController::class, 'publish'])->middleware('permission:admin.articles.edit')->name('.publish');
        Route::delete('{id}/destroy', [ArticleController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.articles.delete')->name('.destroy');
      });
      Route::prefix('author')->name('.author')->middleware(['permission:admin.articles.view'])->group(function () {
        Route::get('/', [AuthorController::class, 'index'])->name('.index');
        Route::post('store', [AuthorController::class, 'store'])->middleware('permission:admin.articles.create')->name('.store');
        Route::post('edit', [AuthorController::class, 'edit'])->name('.edit');
        Route::put('update', [AuthorController::class, 'update'])->middleware('permission:admin.articles.edit')->name('.update');
        Route::delete('{id}/destroy', [AuthorController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.articles.delete')->name('.destroy');
      });
      Route::prefix('article-category')->name('.article-category')->middleware(['permission:admin.articles.view'])->group(function () {
        Route::get('/', [ArticleCategoryController::class, 'index'])->name('.index');
        Route::post('store', [ArticleCategoryController::class, 'store'])->middleware('permission:admin.articles.create')->name('.store');
        Route::post('edit', [ArticleCategoryController::class, 'edit'])->name('.edit');
        Route::put('update', [ArticleCategoryController::class, 'update'])->middleware('permission:admin.articles.edit')->name('.update');
        Route::delete('{id}/destroy', [ArticleCategoryController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.articles.delete')->name('.destroy');
      });

      // partners - Partners Permission
      Route::prefix('partners')->name('.partners')->middleware(['permission:admin.partners.view'])->group(function () {
        Route::get('/', [PartnersController::class, 'index'])->name('.index');
        Route::post('store', [PartnersController::class, 'store'])->middleware('permission:admin.partners.create')->name('.store');
        Route::post('edit', [PartnersController::class, 'edit'])->name('.edit');
        Route::put('update', [PartnersController::class, 'update'])->middleware('permission:admin.partners.edit')->name('.update');
        Route::delete('{id}/destroy', [PartnersController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.partners.delete')->name('.destroy');
      });

      // contact-us - Contact Us Permission
      Route::prefix('contact-us')->name('.contact-us')->middleware(['permission:admin.contact-us.view'])->group(function () {
        Route::prefix('visitor-message')->name('.visitor-message')->group(function () {
          Route::get('/', [ClientListController::class, 'index'])->name('.index');
          Route::post('edit', [ClientListController::class, 'edit'])->name('.edit');
          Route::put('update', [ClientListController::class, 'update'])->middleware('permission:admin.contact-us.edit')->name('.update');
          Route::delete('{id}/destroy', [ClientListController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.contact-us.delete')->name('.destroy');
        });
      });

      // route section testimonials digiyok
      // Route::prefix('testimonials')->name('.testimonials')->group(function () {
      //   Route::get('/', [TestimonialController::class, 'index'])->name('.index');
      //   Route::post('store', [TestimonialController::class, 'store'])->name('.store');
      //   Route::post('edit', [TestimonialController::class, 'edit'])->name('.edit');
      //   Route::put('update', [TestimonialController::class, 'update'])->name('.update');
      //   Route::delete('{id}/destroy', [TestimonialController::class, 'destroy'])->where('id', '[0-9]+')->name('.destroy');
      // });
      // Route::prefix('clients')->name('.clients')->group(function () {
      //   Route::get('/', [ClientController::class, 'index'])->name('.index');
      //   Route::post('store', [ClientController::class, 'store'])->name('.store');
      //   Route::post('edit', [ClientController::class, 'edit'])->name('.edit');
      //   Route::put('update', [ClientController::class, 'update'])->name('.update');
      //   Route::delete('{id}/destroy', [ClientController::class, 'destroy'])->where('id', '[0-9]+')->name('.destroy');
      // });

      // social media (footer) - Social Media Permission
      Route::prefix('social-media')->name('.social-media')->middleware(['permission:admin.social-media.view'])->group(function () {
        Route::get('/', [SocialMediaController::class, 'index'])->name('.index');
        Route::post('store', [SocialMediaController::class, 'store'])->middleware('permission:admin.social-media.create')->name('.store');
        Route::post('edit', [SocialMediaController::class, 'edit'])->name('.edit');
        Route::put('update', [SocialMediaController::class, 'update'])->middleware('permission:admin.social-media.edit')->name('.update');
        Route::delete('{id}/destroy', [SocialMediaController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.social-media.delete')->name('.destroy');
      });

      // services section - Services Permission
      Route::prefix('services')->name('.services')->middleware(['permission:admin.services.view'])->group(function () {

        // dinamic daftar services
        try {
          if (Schema::hasTable('tm_services')) {
            $services = Service::active()->get('slug');
            foreach ($services as $s) {
              $slug = $s->slug;

              Route::prefix($slug)->name('.' . $slug)->group(function () {
                // index
                Route::get('/{slug}', [ViewServiceController::class, 'index'])->name('.index');
              });
            }
          }
        } catch (\Exception $e) {
          // Skip jika tabel belum ada
        }

        // crud name service
        Route::get('/', [ServiceController::class, 'index'])->name('.index');
        Route::post('store', [ServiceController::class, 'store'])->middleware('permission:admin.services.create')->name('.store');
        Route::post('edit', [ServiceController::class, 'edit'])->name('.edit');
        Route::put('update', [ServiceController::class, 'update'])->middleware('permission:admin.services.edit')->name('.update');
        Route::delete('{id}/destroy', [ServiceController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.services.delete')->name('.destroy');

        // service carousel
        Route::prefix('carousel')->name('.carousel')->group(function () {
          Route::get('{id}', [ServiceCarouselController::class, 'index'])->name('.index');
          Route::post('store', [ServiceCarouselController::class, 'store'])->middleware('permission:admin.services.create')->name('.store');
          Route::post('edit', [ServiceCarouselController::class, 'edit'])->name('.edit');
          Route::put('update', [ServiceCarouselController::class, 'update'])->middleware('permission:admin.services.edit')->name('.update');
          Route::delete('{id}/destroy', [ServiceCarouselController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.services.delete')->name('.destroy');
        });

        // service our mission
        Route::prefix('our-mission')->name('.our-mission')->group(function () {
          Route::get('{id}', [ServiceOurMissionController::class, 'index'])->name('.index');
          Route::post('store', [ServiceOurMissionController::class, 'store'])->middleware('permission:admin.services.create')->name('.store');
          Route::post('edit', [ServiceOurMissionController::class, 'edit'])->name('.edit');
          Route::put('update', [ServiceOurMissionController::class, 'update'])->middleware('permission:admin.services.edit')->name('.update');
          Route::delete('{id}/destroy', [ServiceOurMissionController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.services.delete')->name('.destroy');
        });

        // about services
        Route::prefix('about')->name('.about')->group(function () {
          Route::get('{id}', [ServiceAboutController::class, 'index'])->name('.index');
          Route::post('store', [ServiceAboutController::class, 'store'])->middleware('permission:admin.services.create')->name('.store');
          Route::post('edit', [ServiceAboutController::class, 'edit'])->name('.edit');
          Route::put('update', [ServiceAboutController::class, 'update'])->middleware('permission:admin.services.edit')->name('.update');
          Route::delete('{id}/destroy', [ServiceAboutController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.services.delete')->name('.destroy');
        });

        // about detail services
        Route::prefix('about-detail')->name('.about-detail')->group(function () {
          Route::get('{id}', [ServiceAboutDetailController::class, 'index'])->name('.index');
          Route::post('store', [ServiceAboutDetailController::class, 'store'])->middleware('permission:admin.services.create')->name('.store');
          Route::post('edit', [ServiceAboutDetailController::class, 'edit'])->name('.edit');
          Route::put('update', [ServiceAboutDetailController::class, 'update'])->middleware('permission:admin.services.edit')->name('.update');
          Route::delete('{id}/destroy', [ServiceAboutDetailController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.services.delete')->name('.destroy');
        });

        // cta
        // previous work
        Route::prefix('previous-works')->name('.previous-works')->group(function () {
          Route::get('{id}', [ServicePreviousWorkController::class, 'index'])->name('.index');
          Route::post('store', [ServicePreviousWorkController::class, 'store'])->middleware('permission:admin.services.create')->name('.store');
          Route::post('edit', [ServicePreviousWorkController::class, 'edit'])->name('.edit');
          Route::put('update', [ServicePreviousWorkController::class, 'update'])->middleware('permission:admin.services.edit')->name('.update');
          Route::delete('{id}/destroy', [ServicePreviousWorkController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:admin.services.delete')->name('.destroy');
        });
      });
    });
 
  });

  // ===== SALES MODULE ====
  Route::prefix('sales')->name('sales')->middleware(['permission:sales.reports.view'])->group(function () {

    Route::get('/', function () {
      return redirect()->route('sales.reports.index');
    })->name('.index');

    Route::prefix('products')->name('.products')->middleware(['permission:sales.products.view'])->group(function () {
      Route::get('/', [ProductController::class, 'index'])->name('.index');
      Route::get('/create', [ProductController::class, 'create'])->name('.create')->middleware(['permission:sales.products.create']);
      Route::post('/', [ProductController::class, 'store'])->name('.store');
      Route::get('{product}/edit', [ProductController::class, 'edit'])->name('.edit')->middleware(['permission:sales.products.edit']);
      Route::put('{product}', [ProductController::class, 'update'])->name('.update');
      Route::delete('{product}', [ProductController::class, 'destroy'])->name('.destroy')->middleware(['permission:sales.products.delete']);
    });

    // route admin product categories
    Route::prefix('categories')->name('.categories')->middleware('permission:sales.categories.view')->group(function () {
      Route::get('/', [ProductCategoryController::class, 'index'])->name('.index');
      Route::post('/', [ProductCategoryController::class, 'store'])->middleware('permission:sales.categories.create')->name('.store');
      Route::get('{category}/edit', [ProductCategoryController::class, 'edit'])->middleware('permission:sales.categories.edit')->name('.edit');
      Route::put('{category}', [ProductCategoryController::class, 'update'])->middleware('permission:sales.categories.edit')->name('.update');
      Route::delete('{category}', [ProductCategoryController::class, 'destroy'])->middleware('permission:sales.categories.delete')->name('.destroy');
    });

    //route admin brand
    Route::prefix('brand')->name('.brand')->middleware('permission:sales.brand.view')->group(function () {
      Route::get('/', [BrandControllers::class, 'index'])->name('.index');
      Route::post('/', [BrandControllers::class, 'store'])->middleware('permission:sales.brand.create')->name('.store');
      Route::get('{brand}/edit', [BrandControllers::class, 'edit'])->middleware('permission:sales.brand.edit')->name('.edit');
      Route::put('{brand}', [BrandControllers::class, 'update'])->middleware('permission:sales.brand.edit')->name('.update');
      Route::delete('{brand}', [BrandControllers::class, 'destroy'])->middleware('permission:sales.brand.delete')->name('.destroy');
    });

    // route admin product orders
    Route::prefix('orders')->name('.orders')->middleware(['permission:sales.orders.view'])->group(function () {
      Route::get('/', [OrderController::class, 'index'])->name('.index');
      Route::get('{order}', [OrderController::class, 'show'])->name('.show');
      Route::put('{order}/status', [OrderController::class, 'updateStatus'])->name('.update-status')->middleware(['permission:sales.orders.process']);
      Route::delete('{order}', [OrderController::class, 'destroy'])->name('.destroy');
    });

    // route admin license types
    Route::prefix('license-types')->name('.licenses-type')->middleware('permission:sales.license-types.view')->group(function () {
      Route::get('/', [LicenseTypeController::class, 'index'])->name('.index');
      Route::post('/', [LicenseTypeController::class, 'store'])->middleware('permission:sales.license-types.create')->name('.store');
      Route::get('{licenseType}/edit', [LicenseTypeController::class, 'edit'])->middleware('permission:sales.license-types.edit')->name('.edit');
      Route::put('{licenseType}', [LicenseTypeController::class, 'update'])->middleware('permission:sales.license-types.edit')->name('.update');
      Route::delete('{licenseType}', [LicenseTypeController::class, 'destroy'])->middleware('permission:sales.license-types.delete')->name('.destroy');
    });

    // route admin product licenses
    Route::prefix('licenses')->name('.licenses')->middleware('permission:sales.licenses.view')->group(function () {
      Route::get('/', [ProductLicenseController::class, 'index'])->name('.index');
      Route::get('/create', [ProductLicenseController::class, 'create'])->middleware('permission:sales.licenses.create')->name('.create');
      Route::post('/', [ProductLicenseController::class, 'store'])->middleware('permission:sales.licenses.create')->name('.store');
      Route::get('{productLicense}', [ProductLicenseController::class, 'show'])->name('.show');
      Route::get('{productLicense}/edit', [ProductLicenseController::class, 'edit'])->middleware('permission:sales.licenses.edit')->name('.edit');
      Route::put('{productLicense}', [ProductLicenseController::class, 'update'])->middleware('permission:sales.licenses.edit')->name('.update');
      Route::delete('{productLicense}', [ProductLicenseController::class, 'destroy'])->middleware('permission:sales.licenses.delete')->name('.destroy');
    });

    // route admin product documentation
    Route::prefix('documentation')->name('.documentation')->middleware('permission:sales.documentation.view')->group(function () {
      Route::get('/', [DocumentationController::class, 'index'])->name('.index');
      Route::get('/create', [DocumentationController::class, 'create'])->middleware('permission:sales.documentation.create')->name('.create');
      Route::post('/', [DocumentationController::class, 'store'])->middleware('permission:sales.documentation.create')->name('.store');
      Route::get('{documentation}/view', [DocumentationController::class, 'view'])->name('.view');
      Route::get('{documentation}/download', [DocumentationController::class, 'download'])->name('.download');
      Route::get('{documentation}/edit', [DocumentationController::class, 'edit'])->middleware('permission:sales.documentation.edit')->name('.edit');
      Route::put('{documentation}', [DocumentationController::class, 'update'])->middleware('permission:sales.documentation.edit')->name('.update');
      Route::delete('{documentation}', [DocumentationController::class, 'destroy'])->middleware('permission:sales.documentation.delete')->name('.destroy');
    });

    // route admin analytics & reports
    Route::get('/reports', [ReportController::class, 'index'])->name('.reports.index');
  });

  // ==== DIGITAL MARKETING MODULE ====
  Route::prefix('digital-marketing')->name('digital-marketing')->middleware(['permission:content-plan.view'])->group(function () {

    Route::get('/', function () {
      return redirect()->route('digital-marketing.content-plan.index');
    })->name('.index');

    // Content Plan
    Route::prefix('content-plan')->name('.content-plan')->group(function () {
      Route::get('/', [ContentPlanController::class, 'index'])->name('.index');
      Route::get('create', [ContentPlanController::class, 'create'])->middleware('permission:content-plan.create')->name('.create');
      Route::post('store', [ContentPlanController::class, 'store'])->middleware('permission:content-plan.create')->name('.store');
      Route::get('{id}', [ContentPlanController::class, 'show'])->where('id', '[0-9]+')->name('.show');
      Route::get('{id}/edit', [ContentPlanController::class, 'edit'])->where('id', '[0-9]+')->middleware('permission:content-plan.edit')->name('.edit');
      Route::put('update', [ContentPlanController::class, 'update'])->middleware('permission:content-plan.edit')->name('.update');
      Route::delete('{id}/destroy', [ContentPlanController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:content-plan.delete')->name('.destroy');
      Route::post('ajax-edit', [ContentPlanController::class, 'ajaxEdit'])->name('.ajax-edit');
      Route::post('update-status', [ContentPlanController::class, 'updateStatus'])->middleware('permission:content-plan.edit')->name('.update-status');
      Route::get('calendar', [ContentPlanController::class, 'calendar'])->name('.calendar');
    });

    // Reference Data: Channel (only super-admin can manage)
    Route::prefix('channel')->name('.channel')->middleware(['permission:channel.view'])->group(function () {
      Route::get('/', [ChannelController::class, 'index'])->name('.index');
      Route::post('store', [ChannelController::class, 'store'])->middleware('permission:channel.create')->name('.store');
      Route::post('edit', [ChannelController::class, 'edit'])->name('.edit');
      Route::put('update', [ChannelController::class, 'update'])->middleware('permission:channel.edit')->name('.update');
      Route::delete('{id}/destroy', [ChannelController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:channel.delete')->name('.destroy');
    });

    // Reference Data: Content Type (only super-admin can manage)
    Route::prefix('content-type')->name('.content-type')->middleware(['permission:content-type.view'])->group(function () {
      Route::get('/', [ContentTypeController::class, 'index'])->name('.index');
      Route::post('store', [ContentTypeController::class, 'store'])->middleware('permission:content-type.create')->name('.store');
      Route::post('edit', [ContentTypeController::class, 'edit'])->name('.edit');
      Route::put('update', [ContentTypeController::class, 'update'])->middleware('permission:content-type.edit')->name('.update');
      Route::delete('{id}/destroy', [ContentTypeController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:content-type.delete')->name('.destroy');
    });

    // Reference Data: Content Pillar (only super-admin can manage)
    Route::prefix('content-pillar')->name('.content-pillar')->middleware(['permission:content-pillar.view'])->group(function () {
      Route::get('/', [ContentPillarController::class, 'index'])->name('.index');
      Route::post('store', [ContentPillarController::class, 'store'])->middleware('permission:content-pillar.create')->name('.store');
      Route::post('edit', [ContentPillarController::class, 'edit'])->name('.edit');
      Route::put('update', [ContentPillarController::class, 'update'])->middleware('permission:content-pillar.edit')->name('.update');
      Route::delete('{id}/destroy', [ContentPillarController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:content-pillar.delete')->name('.destroy');
    });

    // Reference Data: Content Status (only super-admin can manage)
    Route::prefix('content-status')->name('.content-status')->middleware(['permission:content-status.view'])->group(function () {
      Route::get('/', [ContentStatusController::class, 'index'])->name('.index');
      Route::post('store', [ContentStatusController::class, 'store'])->middleware('permission:content-status.create')->name('.store');
      Route::post('edit', [ContentStatusController::class, 'edit'])->name('.edit');
      Route::put('update', [ContentStatusController::class, 'update'])->middleware('permission:content-status.edit')->name('.update');
      Route::delete('{id}/destroy', [ContentStatusController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:content-status.delete')->name('.destroy');
      Route::post('update-order', [ContentStatusController::class, 'updateOrder'])->middleware('permission:content-status.edit')->name('.update-order');
    });

    // Reference Data: Brand (only super-admin can manage)
    Route::prefix('brand')->name('.brand')->middleware(['permission:brand.view'])->group(function () {
      Route::get('/', [BrandController::class, 'index'])->name('.index');
      Route::post('store', [BrandController::class, 'store'])->middleware('permission:brand.create')->name('.store');
      Route::post('edit', [BrandController::class, 'edit'])->name('.edit');
      Route::put('update', [BrandController::class, 'update'])->middleware('permission:brand.edit')->name('.update');
      Route::delete('{id}/destroy', [BrandController::class, 'destroy'])->where('id', '[0-9]+')->middleware('permission:brand.delete')->name('.destroy');
    });
  });

  // ===== CRM MODULE ===== 
  Route::prefix('crm')->name('crm')->middleware(['permission:crm.overview.view'])->group(function () {

    Route::get('/', function () {
      return redirect()->route('crm.overview.index');
    })->name('.index');

    // CRM Overview/Dashboard
    Route::get('/overview', [CRMDashboardController::class, 'index'])->name('.overview.index');

    // Clients
    Route::prefix('clients')->name('.clients')->middleware('permission:crm.clients.view')->group(function () {
      Route::get('/', [CRMClientController::class, 'index'])->name('.index');
      Route::get('create', [CRMClientController::class, 'create'])
        ->middleware('permission:crm.clients.create')
        ->name('.create');
      Route::post('store', [CRMClientController::class, 'store'])
        ->middleware('permission:crm.clients.create')
        ->name('.store');
      Route::get('{id}', [CRMClientController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('.show');
      Route::get('{id}/edit', [CRMClientController::class, 'edit'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.clients.edit')
        ->name('.edit');
      Route::put('{id}/update', [CRMClientController::class, 'update'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.clients.edit')
        ->name('.update');
      Route::delete('{id}/destroy', [CRMClientController::class, 'destroy'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.clients.delete')
        ->name('.destroy');
      Route::post('edit', [CRMClientController::class, 'editAjax'])->name('.edit.ajax');
      Route::post('projects', [CRMClientController::class, 'getProjectsAjax'])->name('.projects.ajax');
    });

    // Leads
    Route::prefix('leads')->name('.leads')->middleware('permission:crm.leads.view')->group(function () {
      Route::get('/', [LeadController::class, 'index'])->name('.index');
      Route::get('create', [LeadController::class, 'create'])
        ->middleware('permission:crm.leads.create')
        ->name('.create');
      Route::post('store', [LeadController::class, 'store'])
        ->middleware('permission:crm.leads.create')
        ->name('.store');
      Route::get('{id}', [LeadController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('.show');
      Route::get('{id}/edit', [LeadController::class, 'edit'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.leads.edit')
        ->name('.edit');
      Route::put('{id}/update', [LeadController::class, 'update'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.leads.edit')
        ->name('.update');
      Route::delete('{id}/destroy', [LeadController::class, 'destroy'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.leads.delete')
        ->name('.destroy');
      Route::get('{id}/convert', [LeadController::class, 'convert'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.leads.convert')
        ->name('.convert');
      Route::post('{id}/convert', [LeadController::class, 'storeConversion'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.leads.convert')
        ->name('.store-conversion');
      Route::post('{id}/quick-update', [LeadController::class, 'quickUpdate'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.leads.edit')
        ->name('.quick-update');
    });

    // Projects
    Route::prefix('projects')->name('.projects')->middleware('permission:crm.projects.view')->group(function () {
      Route::get('/', [CRMProjectController::class, 'index'])->name('.index');
      Route::get('create', [CRMProjectController::class, 'create'])
        ->middleware('permission:crm.projects.create')
        ->name('.create');
      Route::post('store', [CRMProjectController::class, 'store'])
        ->middleware('permission:crm.projects.create')
        ->name('.store');
      Route::get('{id}', [CRMProjectController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('.show');
      Route::get('{id}/edit', [CRMProjectController::class, 'edit'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.projects.edit')
        ->name('.edit');
      Route::put('{id}/update', [CRMProjectController::class, 'update'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.projects.edit')
        ->name('.update');
      Route::delete('{id}/destroy', [CRMProjectController::class, 'destroy'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.projects.delete')
        ->name('.destroy');
      Route::post('edit', [CRMProjectController::class, 'editAjax'])->name('.edit.ajax');
      Route::post('update-status', [CRMProjectController::class, 'updateStatus'])
        ->middleware('permission:crm.projects.edit')
        ->name('.update-status');

      // SPK Generation Routes
      Route::post('{projectId}/pics/{picId}/generate-spk', [CRMProjectController::class, 'generateSpkForPic'])
        ->where(['projectId' => '[0-9]+', 'picId' => '[0-9]+'])
        ->middleware('permission:crm.projects.edit')
        ->name('.generate-spk');
      Route::post('{projectId}/pics/{picId}/regenerate-spk', [CRMProjectController::class, 'regenerateSpkForPic'])
        ->where(['projectId' => '[0-9]+', 'picId' => '[0-9]+'])
        ->middleware('permission:crm.projects.edit')
        ->name('.regenerate-spk');
      Route::post('{projectId}/generate-all-spk', [CRMProjectController::class, 'generateAllSpk'])
        ->where('projectId', '[0-9]+')
        ->middleware('permission:crm.projects.edit')
        ->name('.generate-all-spk');
    });

    // Project Positions
    Route::prefix('positions')->name('.positions')->middleware('permission:crm.positions.view')->group(function () {
      Route::get('/', [ProjectPositionController::class, 'index'])->name('.index');
      Route::get('create', [ProjectPositionController::class, 'create'])
        ->middleware('permission:crm.positions.create')
        ->name('.create');
      Route::post('store', [ProjectPositionController::class, 'store'])
        ->middleware('permission:crm.positions.create')
        ->name('.store');
      Route::get('{id}', [ProjectPositionController::class, 'show'])
        ->name('.show');
      Route::get('{id}/edit', [ProjectPositionController::class, 'edit'])
        ->middleware('permission:crm.positions.edit')
        ->name('.edit');
      Route::put('{id}/update', [ProjectPositionController::class, 'update'])
        ->middleware('permission:crm.positions.edit')
        ->name('.update');
      Route::delete('{id}/destroy', [ProjectPositionController::class, 'destroy'])
        ->middleware('permission:crm.positions.delete')
        ->name('.destroy');
      Route::post('{id}/toggle-status', [ProjectPositionController::class, 'toggleStatus'])
        ->middleware('permission:crm.positions.edit')
        ->name('.toggle-status');
    });

    // Services
    Route::prefix('services')->name('.services')->middleware('permission:crm.services.view')->group(function () {
      Route::get('/', [CRMServiceController::class, 'index'])->name('.index');
      Route::get('create', [CRMServiceController::class, 'create'])
        ->middleware('permission:crm.services.create')
        ->name('.create');
      Route::post('store', [CRMServiceController::class, 'store'])
        ->middleware('permission:crm.services.create')
        ->name('.store');
      Route::get('{id}', [CRMServiceController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('.show');
      Route::get('{id}/edit', [CRMServiceController::class, 'edit'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.services.edit')
        ->name('.edit');
      Route::put('{id}/update', [CRMServiceController::class, 'update'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.services.edit')
        ->name('.update');
      Route::delete('{id}/destroy', [CRMServiceController::class, 'destroy'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.services.delete')
        ->name('.destroy');
      Route::post('edit', [CRMServiceController::class, 'editAjax'])->name('.edit.ajax');
      Route::post('{id}/toggle-status', [CRMServiceController::class, 'toggleStatus'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.services.edit')
        ->name('.toggle-status');
    });

    // WhatsApp Templates
    Route::prefix('whatsapp-templates')->name('.whatsapp-templates')->middleware('permission:crm.whatsapp-templates.view')->group(function () {
      Route::get('/', [WhatsAppTemplateController::class, 'index'])->name('.index');
      Route::get('create', [WhatsAppTemplateController::class, 'create'])
        ->middleware('permission:crm.whatsapp-templates.create')
        ->name('.create');
      Route::post('store', [WhatsAppTemplateController::class, 'store'])
        ->middleware('permission:crm.whatsapp-templates.create')
        ->name('.store');
      Route::get('{id}/edit', [WhatsAppTemplateController::class, 'edit'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.whatsapp-templates.edit')
        ->name('.edit');
      Route::put('{id}/update', [WhatsAppTemplateController::class, 'update'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.whatsapp-templates.edit')
        ->name('.update');
      Route::delete('{id}/destroy', [WhatsAppTemplateController::class, 'destroy'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.whatsapp-templates.delete')
        ->name('.destroy');
      Route::post('edit', [WhatsAppTemplateController::class, 'editAjax'])->name('.edit.ajax');
      Route::post('preview', [WhatsAppTemplateController::class, 'preview'])->name('.preview');
      Route::get('generate-url/{templateId}/{clientId}', [WhatsAppTemplateController::class, 'generateUrl'])
        ->name('.generate-url');
    });

    // Hampers Tracking
    Route::prefix('hampers')->name('.hampers')->middleware('permission:crm.hampers.view')->group(function () {
      Route::get('/', [HampersController::class, 'index'])->name('.index');
      Route::post('initialize', [HampersController::class, 'initialize'])
        ->middleware('permission:crm.hampers.create')
        ->name('.initialize');
      Route::get('export', [HampersController::class, 'export'])->name('.export');
      Route::get('{id}/edit', [HampersController::class, 'edit'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.hampers.edit')
        ->name('.edit');
      Route::put('{id}/update', [HampersController::class, 'update'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.hampers.edit')
        ->name('.update');
      Route::delete('{id}/destroy', [HampersController::class, 'destroy'])
        ->where('id', '[0-9]+')
        ->middleware('permission:crm.hampers.delete')
        ->name('.destroy');
      Route::post('bulk-update', [HampersController::class, 'bulkUpdate'])
        ->middleware('permission:crm.hampers.edit')
        ->name('.bulk-update');
      Route::post('quick-update', [HampersController::class, 'quickUpdate'])
        ->middleware('permission:crm.hampers.edit')
        ->name('.quick-update');
    });
  });
