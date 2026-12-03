<?php

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\AffiliationController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContactDetailController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeatureCardController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\PropertySectionController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\RegistrationController as FrontendRegistrationController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontendController::class, 'home'])->name('home');


Route::get('/about', [FrontendController::class, 'about'])->name('about');

Route::get('/services', [FrontendController::class, 'services'])->name('services');


Route::get('/affiliations', [FrontendController::class, 'affiliations'])->name('affiliations');

Route::get('/careers', [FrontendController::class, 'careers'])->name('careers');

Route::get('/faq', [FrontendController::class, 'faq'])->name('faq');
Route::get('/testimonials', [FrontendController::class, 'testimonials'])->name('testimonials');
Route::get('/treatments', [FrontendController::class, 'treatments'])->name('treatments');
Route::get('/treatment/{id}', [FrontendController::class, 'treatment'])->name('treatment');


Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');

// Newsletter subscription
Route::post('/newsletter-subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
// Fallback for form submissions directed to home /
Route::post('/', [NewsletterController::class, 'subscribe']);


Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/registrations', [AdminRegistrationController::class, 'index'])
            ->name('registrations.index');
        Route::get('/registrations/export', [AdminRegistrationController::class, 'export'])
            ->name('registrations.export');
        Route::get('/registrations/{registration}/document/{field}', [AdminRegistrationController::class, 'document'])
            ->name('registrations.document');
        Route::get('/registrations/{registration}/edit', [AdminRegistrationController::class, 'edit'])
            ->name('registrations.edit');
        Route::put('/registrations/{registration}', [AdminRegistrationController::class, 'update'])
            ->name('registrations.update');
        Route::delete('/registrations/{registration}', [AdminRegistrationController::class, 'destroy'])
            ->name('registrations.destroy');

        Route::resource('slider', SliderController::class);

        Route::get('/enquiries', [ContactController::class, 'index'])
            ->name('enquiries.index');

        Route::get('/enquiries/contact', [ContactController::class, 'contactEnquiries'])
            ->name('enquiries.contact');

        Route::get('/enquiries/appraisal', [ContactController::class, 'appraisalEnquiries'])
            ->name('enquiries.appraisal');

        Route::delete('/enquiries/delete/{id}', [ContactController::class, 'delete'])
            ->name('enquiries.delete');
        Route::get('/property-enquiries', [ContactController::class, 'propertyEnquiries'])
            ->name('enquiries.property');
        Route::get('/contact-details', [ContactDetailController::class, 'edit'])
            ->name('contact-details.edit');

        Route::post('/contact-details/update', [ContactDetailController::class, 'update'])
            ->name('contact-details.update');
        Route::get('/features', [FeatureCardController::class, 'index'])
            ->name('features.index');

        Route::get('/features/create', [FeatureCardController::class, 'create'])
            ->name('features.create');

        Route::post('/features/store', [FeatureCardController::class, 'store'])
            ->name('features.store');

        Route::get('/features/{id}/edit', [FeatureCardController::class, 'edit'])
            ->name('features.edit');

        Route::post('/features/{id}/update', [FeatureCardController::class, 'update'])
            ->name('features.update');

        Route::delete('/features/{id}', [FeatureCardController::class, 'destroy'])
            ->name('features.destroy');
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('services', ServiceController::class);
        Route::resource('affiliations', AffiliationController::class);
        Route::resource('faqs', FaqController::class);

        // Homepage Sections Admin
        Route::get('/home-sections/edit', [HomeSectionController::class, 'edit'])
            ->name('home-sections.edit');
        Route::post('/home-sections/update', [HomeSectionController::class, 'update'])
            ->name('home-sections.update');
        Route::post('/home-sections/items/store', [HomeSectionController::class, 'storeItem'])
            ->name('home-sections.items.store');
        Route::delete('/home-sections/items/{id}', [HomeSectionController::class, 'destroyItem'])
            ->name('home-sections.items.destroy');

        // About Page Admin
        Route::get('/about/edit', [AboutPageController::class, 'edit'])
            ->name('about.edit');

        Route::post('/about/update', [AboutPageController::class, 'update'])
            ->name('about.update');

        Route::delete('/about/founder/{id}', [AboutPageController::class, 'deleteFounder'])
            ->name('about.founder.delete');

        // Careers Page Admin
        Route::get('/careers', [CareerController::class, 'edit'])
            ->name('careers.edit');
        Route::post('/careers/page', [CareerController::class, 'updatePage'])
            ->name('careers.page.update');
        Route::post('/careers/items', [CareerController::class, 'storeItem'])
            ->name('careers.items.store');
        Route::put('/careers/items/{id}', [CareerController::class, 'updateItem'])
            ->name('careers.items.update');
        Route::delete('/careers/items/{id}', [CareerController::class, 'destroyItem'])
            ->name('careers.items.destroy');

        Route::get(
            '/property-section/edit',
            [PropertySectionController::class, 'edit']
        )->name('property-section.edit');

        Route::post(
            '/property-section/update',
            [PropertySectionController::class, 'update']
        )->name('property-section.update');

        Route::get('/newsletters', [NewsletterController::class, 'index'])
            ->name('newsletters.index');
    });
});




/*
|--------------------------------------------------------------------------
| Profile Routes (Breeze default)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Auth Routes (IMPORTANT)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
