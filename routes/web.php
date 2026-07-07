<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\CollegeController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\DailyOfferController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CounsellingController;
use App\Http\Controllers\Admin\StudyAbroadCountryController;
use App\Http\Controllers\Admin\DirectorMessageController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\MissionVisionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ServiceEnquiryController;
use App\Http\Controllers\Admin\ApplyNowController;
use App\Http\Controllers\Admin\ServiceMenuController;
use App\Http\Controllers\Admin\StudyAbroadController;
use App\Http\Controllers\Admin\MbbsCountryFeeController;
use App\Http\Controllers\Admin\MbbsAdditionalCostController;
use App\Http\Controllers\Admin\MbbsIndiaAbroadController;
use App\Http\Controllers\Admin\MbbsFeeAbroadController;
use App\Http\Controllers\Admin\TopUniversityAbroadController;
use App\Http\Controllers\Admin\MbbsFeeComparisonController;
use App\Http\Controllers\Admin\TopUniversityCurrentFeeController;
use App\Http\Controllers\Admin\TopUniversityAdmissionDetailController;
use App\Http\Controllers\Admin\NriQuotaContentController;
use App\Http\Controllers\Admin\TopAbroadUniversityController;
use App\Http\Controllers\Admin\NriSeatStateController;
use App\Http\Controllers\Admin\NriEligibilityController;
use App\Http\Controllers\Admin\NriDocumentController;
use App\Http\Controllers\Admin\NriAdmissionStepController;
use App\Http\Controllers\Admin\MedipediaProcessController;
use App\Http\Controllers\Admin\NriConversionController;
use App\Http\Controllers\Admin\NriServiceController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Mail;

Route::get('/optimize', function () {
    \Artisan::call('optimize:clear');
    return 'All caches cleared!';
});


Route::get('/clear', function () {
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');
    \Artisan::call('config:cache');
    return 'Config and cache cleared!';
});

Route::get('storage-link', function () {

    Artisan::call('storage:link');

    return 'Storage link created successfully.';
})->name('storage-link');

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/login', function () {
//     return view('admin.auth.login');
// })->name('login');

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*------frontend routes-------*/
Route::get('/', fn() => view('frontend.home'))->name('home');
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::get('/menu/{slug}', [HomeController::class, 'show'])->name('menu.details');
Route::get('/contact-us', [HomeController::class, 'contact'])->name('contact.show');
Route::post('/contact', [HomeController::class, 'store'])->name('contact.store');
Route::get('/blog/{slug}', [HomeController::class, 'blogDetails'])->name('blog.details');
Route::get('/counselling-process/{id}', [HomeController::class, 'counsellingProcess'])->name('counselling.process');
Route::get('/study-abroad-show/{id}', [HomeController::class, 'studyAbroad'])->name('study.abroad.show');
Route::get('/service-details/{id?}', [HomeController::class, 'serviceDetails'])->name('service.details');
Route::get('/testimonials', [HomeController::class, 'testimonial'])->name('testimonials');
Route::get('/blog/{slug}', [HomeController::class, 'blogDetails'])->name('blog.details');
Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about.us');
Route::get('/mission-vision', [HomeController::class, 'missionVision'])->name('mission.vision'); 
Route::get('/fee-structure-mbbs-in-abroad', [HomeController::class, 'feeStructure'])->name('fee.structure');
Route::get('/abroad-quota', [HomeController::class, 'abroadQuota'])->name('abroad.quota');
Route::get('/study-abroad', [HomeController::class, 'studyAbroadPage'])->name('study.abroad.page');
Route::get('/facilities', [HomeController::class, 'facilities'])->name('facilities');
Route::get('/service-menu', [HomeController::class, 'serviceMenu'])->name('service.menu');
Route::post('/service-enquiry', [HomeController::class, 'storeServiceEnquiry'])
    ->name('service.enquiry.store');
Route::post('/apply-now', [HomeController::class, 'applyNow'])->name('apply.now');
Route::post('/send-otp', [HomeController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [HomeController::class, 'verifyOtp'])->name('verify.otp');
Route::get('/test-mail', function () {
    Mail::raw('Test Mail from Laravel', function ($message) {
        $message->to('kayum87098@gmail.com')
            ->subject('Test Email');
    });

    return 'Mail Sent!';
});






Route::middleware('auth')->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::resource('hero-section', HeroSectionController::class);
        Route::resource('director-message', DirectorMessageController::class);
        Route::resource('counselling', CounsellingController::class);
        Route::resource('study-abroad-countries', StudyAbroadCountryController::class);
        Route::delete('colleges/{college}/delete-image', [CollegeController::class, 'deleteImage'])->name('colleges.image.delete');
        Route::resource('colleges', CollegeController::class);
        Route::resource('services', ServiceController::class);
        Route::get('/service-enquiries', [ServiceEnquiryController::class, 'index'])
            ->name('service.enquiries.index');

        Route::get('/service-enquiries/{id}', [ServiceEnquiryController::class, 'show'])
            ->name('service.enquiries.show');

        Route::delete('/service-enquiries/{id}', [ServiceEnquiryController::class, 'destroy'])
            ->name('service.enquiries.destroy');
        Route::resource('categories', CategoryController::class);
        Route::resource('menu-items', MenuItemController::class);
        Route::resource('daily-offers', DailyOfferController::class);
        Route::resource('orders', OrderController::class)->only(['index', 'show']);

        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{phone}', [CustomerController::class, 'show'])->name('customers.show');

        Route::resource('reservations', ReservationController::class);
        Route::resource('galleries', GalleryController::class);
        Route::resource('about-us', AboutUsController::class);
        Route::resource('contact-messages', ContactController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('mission-vision', MissionVisionController::class);
        Route::resource('service-menu', ServiceMenuController::class);
        Route::resource('study-abroad', StudyAbroadController::class);
        Route::resource('mbbs-country-fee', MbbsCountryFeeController::class);
        Route::resource('mbbs-additional-cost', MbbsAdditionalCostController::class);
        Route::resource('mbbs-india-abroad', MbbsIndiaAbroadController::class);
        Route::resource('mbbs-fee-abroad', MbbsFeeAbroadController::class);
        Route::resource('top-universities', TopUniversityAbroadController::class);
        Route::resource('mbbs-comparison', MbbsFeeComparisonController::class);
        Route::resource('top-current-fees', TopUniversityCurrentFeeController::class);
        Route::resource('top-university-admission-details', TopUniversityAdmissionDetailController::class);
        Route::resource('nri-quota', NriQuotaContentController::class)->parameters(['nri-quota' => 'nri_quota']);
        Route::resource('top-abroad-universities', TopAbroadUniversityController::class);
        Route::resource('nri-seat-states', NriSeatStateController::class);
        Route::resource('nri-eligibilities', NriEligibilityController::class);
        Route::resource('nri-documents', NriDocumentController::class);
        Route::resource('nri-admission-steps',NriAdmissionStepController::class);
        Route::resource('medipedia-process',MedipediaProcessController::class);
        Route::resource('nri-conversion',NriConversionController::class);
        Route::resource('nri-services',NriServiceController::class);
        Route::resource('apply-now', ApplyNowController::class)
            ->only(['index', 'show', 'destroy']);

        Route::get(
            'apply-now-export',
            [ApplyNowController::class, 'export']
        )->name('apply-now.export');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings');

        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
