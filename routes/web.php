<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WebController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\admin\JobPostController;
use App\Http\Controllers\admin\DocumentRepositoryController;
use App\Http\Controllers\admin\ContactUsController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\NewsLetterController;
use App\Http\Controllers\admin\ContactController;
use App\Http\Controllers\admin\ClientContactController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\PermissionController;
use App\Http\Controllers\admin\PackageController;
use App\Http\Controllers\admin\ProjectCategoryController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\TestimonialController;
use App\Http\Controllers\admin\TeamController;
use App\Http\Controllers\admin\AgentController;
use App\Http\Controllers\admin\AboutUsController;
use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\HomeSliderController;
use App\Http\Controllers\admin\OurSponsorController;
use App\Http\Controllers\admin\EventController;
use App\Http\Controllers\admin\JobPostCategoryController;
use App\Http\Controllers\admin\MemberDirectoryController;
use App\Http\Controllers\admin\PageController;
use App\Http\Controllers\admin\PageSettingController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\FAQController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\admin\ElectricianController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\admin\BidController;
use App\Http\Controllers\admin\SubmittalController;
use App\Http\Controllers\admin\CoverTemplateController;
use App\Http\Controllers\UserBidsController;
use App\Http\Controllers\admin\KeyFeatureController;
use App\Http\Controllers\admin\ServiceController;
use App\Http\Controllers\admin\ProjectController;
use App\Http\Controllers\admin\SpecificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/route-clear', function() {
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    $cache = 'Route cache cleared <br /> View cache cleared <br /> Cache cleared <br /> Config cleared <br /> Config cache cleared';
    return $cache;
});
 
Route::get('admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('admin/authenticate', [AdminController::class, 'authenticate'])->name('admin.authenticate');

Route::get('sign-up', [WebController::class, 'SignUp'])->name('sign-up');
Route::post('user/store', [WebController::class, 'storeUser'])->name('user.register.store');

Route::get('email-verification/{token}', [WebController::class, 'verifyEmail'])->name('email-verification');

//admin reset password
Route::get('admin/forgot_password', [AdminController::class, 'forgotPassword'])->name('admin.forgot_password');
Route::get('admin/send-password-reset-link', [AdminController::class, 'passwordResetLink'])->name('admin.send-password-reset-link');
Route::get('admin/reset-password/{token}', [AdminController::class, 'resetPassword'])->name('admin.reset-password');
Route::post('admin/change_password', [AdminController::class, 'changePassword'])->name('admin.change_password');


// User forgot password
Route::get('forgot-password', [WebController::class, 'forgotPassword'])->name('forgot-password');
Route::post('forgot-password', [WebController::class, 'passwordResetLink'])->name('password.reset-link');

// User reset password (from email)
Route::get('reset-password/{verify_token}', [WebController::class, 'resetPassword'])->name('reset-password');
Route::post('reset-password', [WebController::class, 'changePassword'])->name('password.change');



Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

Route::get('/admin/profile/edit', [AdminController::class, 'editProfile'])->name('admin.profile.edit');
Route::post('/admin/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
Route::post('admin/logout', [AdminController::class, 'logOut'])->name('admin.logout');


Route::post('user/authenticate', [UserController::class, 'authenticate'])->name('user.authenticate');

Route::get('/electrician/profile/edit', [UserController::class, 'ElectricianEditProfile'])->name('electrician.profile.edit');

/* Route::get('/contractor/profile/edit', [UserController::class, 'ContractorEditProfile'])->name('contractor.profile.edit'); */
Route::get('/user/profile/edit', [UserController::class, 'UserEditProfile'])->name('user.profile.edit');

Route::post('/user/profile/update', [UserController::class, 'userUpdateProfile'])->name('user.profile.update');

Route::post('user/logout', [UserController::class, 'logOut'])->name('user.logout');


//Frontend
Route::get('/', [WebController::class, 'index'])->name('index'); 
Route::get('about-us', [WebController::class, 'AboutUs'])->name('about-us'); 
Route::get('events', [WebController::class, 'Events'])->name('events');
Route::get('key-features', [WebController::class, 'KeyFeatures'])->name('key-features'); 
Route::get('testimonials', [WebController::class, 'Testimonials'])->name('testimonials');
Route::get('registration', [WebController::class, 'Registration'])->name('registration');
Route::get('contact-us', [WebController::class, 'ContactUs'])->name('contact-us');
Route::get('faqs', [WebController::class, 'Faqs'])->name('faqs'); 
Route::get('privacy-policy', [WebController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('term-and-conditions', [WebController::class, 'termAndConditions'])->name('term-and-conditions');
 
Route::middleware(['auth', 'role:User'])->group(function () {   
    Route::get('/jobpost/job-post-bids/{id}', [JobPostController::class, 'jobPostBids'])->name('jobpost.job-post-bids');
    Route::post('/jobpost/accept-bid/{id}', [JobPostController::class, 'acceptBid'])->name('jobpost.accept-bid');
    Route::post('/jobpost/reject-bid/{id}', [JobPostController::class, 'rejectBid'])->name('jobpost.reject-bid');
    Route::post('/jobpost/complete-job/{id}', [JobPostController::class, 'completeJob'])->name('jobpost.complete-job');
    Route::get('/user/received-bids', [UserBidsController::class, 'index'])->name('user.received-bids');
    
});

Route::get('listing', [WebController::class, 'Listing'])->name('listing');
//stripe payment
Route::get('stripe/create', [StripeController::class, 'create'])->name('stripe.create');
Route::get('stripe/checkout/{id}', [StripeController::class, 'checkout'])->name('stripe.checkout');
Route::post('stripe/store', [StripeController::class, 'store'])->name('stripe.post');


Route::get('admin/projects/pdf/{slug}', [ProjectController::class, 'downloadPDF'])->name('projects.pdf');
Route::get('admin/projects/projectspdf/{id}', [ProjectController::class, 'downloadProjectPDF'])->name('projects.gamespdf');
Route::get('admin/projects/projectshow/{id}', [ProjectController::class, 'projectShow'])->name('project.details');

//documents repository
Route::get('admin/document_repositories/pdf/{slug}', [DocumentRepositoryController::class, 'downloadPDF'])->name('documents.pdf');
Route::get('admin/document_repositories/documentpdf/{id}', [DocumentRepositoryController::class, 'downloadDocumentPDF'])->name('documents.documentspdf');
Route::get('admin/document_repositories/documentshow/{id}', [DocumentRepositoryController::class, 'documentShow'])->name('documents.documentshow');
Route::delete('documents/{id}/delete-file', [DocumentRepositoryController::class, 'deleteFile'])->name('delete-file');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home'); 
//NewsLetter
Route::resource('newsletter', NewsLetterController::class);

//Contact
Route::resource('contact', ContactController::class);

//Client Contact
Route::resource('client_contact', ClientContactController::class); 


Route::group(['middleware' => ['auth']], function () {
     
    //Roles
    Route::resource('role', RoleController::class);
    
    //ContactUs
    Route::resource('contactus', ContactUsController::class);
    
    //Stripe
    Route::get('stripe', [WebController::class, 'Stripe'])->name('stripe');

    //users
    Route::resource('admin/users', UserController::class)->names('user');

    //permissions
    Route::resource('permission', PermissionController::class);

    //Packages
    Route::resource('package', PackageController::class);

    //Category
    Route::resource('project_category', ProjectCategoryController::class);

    //Services
    Route::resource('services', ServiceController::class);
    
    //Category
    Route::resource('category', CategoryController::class);
    

    //testimonial
    Route::resource('testimonial', TestimonialController::class);

    //team
    Route::resource('meet_the_team', TeamController::class);

    //Agents
    Route::resource('agents', AgentController::class);


    //About
    Route::resource('about', AboutUsController::class);

    //Setting
    Route::resource('page', PageController::class);

    //payment
    Route::resource('payment', PaymentController::class);
    
    
    //FAQS
    Route::resource('faq', FAQController::class);
    
    //Banner
    Route::resource('banner', BannerController::class);
    
    //Home Slider
    Route::resource('homeslider', HomeSliderController::class);
    
    //Key Features
    Route::resource('key_feature', KeyFeatureController::class);

    //Projects
    Route::resource('projects', ProjectController::class);
    
    //jobposts
    Route::resource('jobpost', JobPostController::class);

    //jobcategory
    Route::resource('jobcategory', JobPostCategoryController::class);
    //Events
    Route::resource('event', EventController::class);

    // Electrician Dashboard & Bidding (Electrician-only)
    Route::middleware(['auth', 'role:Electrician'])->prefix('electrician')->name('electrician.')->group(function () {
        Route::get('/dashboard', [ElectricianController::class, 'dashboard'])->name('dashboard');
        Route::get('/jobs', [ElectricianController::class, 'jobs'])->name('jobs');
        Route::get('/jobs/{id}', [ElectricianController::class, 'jobDetail'])->name('job-detail');
        Route::post('/jobs/{id}/bid', [ElectricianController::class, 'submitBid'])->name('submit-bid');
        Route::get('/my-bids', [ElectricianController::class, 'myBids'])->name('my-bids');
        Route::put('/bids/{id}', [ElectricianController::class, 'updateBid'])->name('update-bid');
        Route::delete('/bids/{id}', [ElectricianController::class, 'withdrawBid'])->name('withdraw-bid');
    });
    
    //Projects
    Route::resource('documents', DocumentRepositoryController::class);
    
    //Projects
    Route::resource('member_directory', MemberDirectoryController::class);
    Route::resource('project', ProjectController::class);
    Route::resource('specification', SpecificationController::class);
    Route::get('specification/{id}/download', [SpecificationController::class, 'download'])->name('specification.download');
    Route::get('specification-search', [SpecificationController::class, 'index'])->name('specification.search');
    // Submittals
    Route::resource('submittal', SubmittalController::class);
    Route::post('submittal/{id}/upload-spec', [SubmittalController::class, 'uploadSpec'])->name('submittal.upload-spec');
    Route::post('submittal/{id}/breakout', [SubmittalController::class, 'breakoutSections'])->name('submittal.breakout');
    Route::get('submittal/{id}/export-pdf', [SubmittalController::class, 'exportPdf'])->name('submittal.export-pdf');
    Route::post('submittal/{id}/send-email', [SubmittalController::class, 'sendEmail'])->name('submittal.send-email');
    Route::post('submittal/{id}/status', [SubmittalController::class, 'updateStatus'])->name('submittal.status');
    Route::post('submittal/{id}/reminder', [SubmittalController::class, 'setReminder'])->name('submittal.reminder');
    Route::post('submittal/{id}/received', [SubmittalController::class, 'markReceived'])->name('submittal.received');
    Route::post('submittal/{id}/send-vendor', [SubmittalController::class, 'sendToVendor'])->name('submittal.send-vendor');
    Route::post('submittal/{id}/vendor-returned', [SubmittalController::class, 'vendorReturned'])->name('submittal.vendor-returned');
    Route::post('submittal/{id}/extract-comments', [SubmittalController::class, 'extractComments'])->name('submittal.extract-comments');

    // Cover Templates
    Route::resource('cover-templates', CoverTemplateController::class)->only(['index','create','store','destroy']);
    
    //pages settings
    Route::resource('page', PageController::class);
    Route::resource('page_setting', PageSettingController::class);

    // Super Admin Routes (temporarily without role restriction for testing)
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/companies', function () { return view('admin.companies.index', ['page_title' => 'Companies Management']); })->name('companies');
        Route::get('/users', function () { return view('admin.users.index', ['page_title' => 'Users Management']); })->name('users');
        Route::get('/projects', function () { return view('admin.projects.index', ['page_title' => 'Global Projects Management']); })->name('projects');
        Route::get('/billing', function () { return view('admin.billing.index', ['page_title' => 'Billing Management']); })->name('billing');
        Route::get('/notifications', function () { return view('admin.notifications.index', ['page_title' => 'System Notifications']); })->name('notifications');
        Route::get('/profile', function () { return view('admin.profile.index', ['page_title' => 'Super Admin Profile']); })->name('profile');
    });

    // Electrician/Company Admin Routes (temporarily without role restriction for testing)
    Route::middleware(['auth'])->prefix('electrician')->name('electrician.')->group(function () {
        Route::get('/projects', function () { return view('electrician.projects.index', ['page_title' => 'Projects Management']); })->name('projects');
        Route::get('/company-profile', function () { return view('electrician.company-profile.index', ['page_title' => 'Company Profile']); })->name('company-profile');
        Route::get('/users', function () { return view('electrician.users.index', ['page_title' => 'Users Management']); })->name('users');
        Route::get('/billing', function () { return view('electrician.billing.index', ['page_title' => 'Billing Management']); })->name('billing');
    });

    // Project Manager/User Routes (temporarily without role restriction for testing)
    Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
        Route::get('/assigned-projects', function () { return view('user.assigned-projects.index', ['page_title' => 'Assigned Projects']); })->name('assigned-projects');
        Route::get('/notifications', function () { return view('user.notifications.index', ['page_title' => 'Notifications']); })->name('notifications');
        Route::get('/profile', function () { return view('user.profile.index', ['page_title' => 'Profile Management']); })->name('profile');
    });
});

 