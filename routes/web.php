
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Company\PlacementApplicationController as CompanyPlacementApplicationController;
use App\Http\Controllers\Company\PlacementOpportunityController as CompanyPlacementOpportunityController;
use App\Http\Controllers\Student\PlacementOpportunityController;
use App\Http\Controllers\Student\PlacementApplicationController as StudentPlacementApplicationController;
use App\Http\Controllers\Student\MyApplicationController;
use App\Http\Controllers\Student\CvDocumentController;
use App\Http\Controllers\Company\DashboardController as CompanyDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Counsellor\DashboardController as CounsellorDashboardController;
use App\Http\Controllers\Admin\CounsellorApprovalController;
use App\Http\Controllers\Admin\CompanyApprovalController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentManagementController;
use App\Http\Controllers\Admin\AuditLogController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// AUTHENTICATED DASHBOARD
// AUTHENTICATED DASHBOARD
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role?->name === 'Administrator') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role?->name === 'Student') {
        return redirect()->route('student.dashboard');
    }

    if ($user->role?->name === 'Counsellor') {
        return redirect()->route('counsellor.dashboard');
    }

    if ($user->role?->name === 'Company') {
        return redirect()->route('company.dashboard');
    }

    abort(403, 'Dashboard not yet configured for this account.');
})->name('dashboard');

// COMPANY ROUTES
Route::middleware(['auth', 'role:Company'])
    ->prefix('company')
    ->name('company.')
    ->group(function () {

        Route::get('/applications', [
            CompanyPlacementApplicationController::class,
            'index'
        ])->name('applications.index');

        Route::get('/applications/{application}', [
            CompanyPlacementApplicationController::class,
            'show'
        ])->name('applications.show');

        Route::patch('/applications/{application}', [
            CompanyPlacementApplicationController::class,
            'update'
        ])->name('applications.update');

        Route::get('/applications/{application}/download-cv', [
    CompanyPlacementApplicationController::class,
    'downloadCv'
])->name('applications.download-cv');

Route::get('/opportunities', [CompanyPlacementOpportunityController::class, 'index'])
    ->name('opportunities.index');

    Route::get('/opportunities/create', [CompanyPlacementOpportunityController::class, 'create'])
    ->name('opportunities.create');

    Route::post('/opportunities', [CompanyPlacementOpportunityController::class, 'store'])
    ->name('opportunities.store');

    Route::get('/opportunities/{opportunity}', [
    CompanyPlacementOpportunityController::class,
    'show'
])->name('opportunities.show');

Route::get('/opportunities/{opportunity}/edit', [
    CompanyPlacementOpportunityController::class,
    'edit'
])->name('opportunities.edit');

Route::put('/opportunities/{opportunity}', [
    CompanyPlacementOpportunityController::class,
    'update'
])->name('opportunities.update');

Route::patch('/opportunities/{opportunity}/toggle-status', [
    CompanyPlacementOpportunityController::class,
    'toggleStatus'
])->name('opportunities.toggle-status');

Route::delete('/opportunities/{opportunity}', [
    CompanyPlacementOpportunityController::class,
    'destroy'
])->name('opportunities.destroy');

Route::get('/dashboard', [
    CompanyDashboardController::class,
    'index'
])->name('dashboard');

    });

// STUDENT ROUTES
Route::middleware(['auth', 'role:Student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        // Browse placement opportunities
        Route::get('/opportunities', [
            PlacementOpportunityController::class,
            'index'
        ])->name('opportunities.index');

        Route::get('/opportunities/{opportunity}', [
            PlacementOpportunityController::class,
            'show'
        ])->name('opportunities.show');

        // Submit placement applications
        Route::get('/opportunities/{opportunity}/apply', [
            StudentPlacementApplicationController::class,
            'create'
        ])->name('opportunities.apply');

        Route::post('/opportunities/{opportunity}/apply', [
            StudentPlacementApplicationController::class,
            'store'
        ])->name('opportunities.apply.store');

        // Track submitted applications
        Route::get('/my-applications', [
            MyApplicationController::class,
            'index'
        ])->name('applications.index');

        Route::get('/my-applications/{application}', [
            MyApplicationController::class,
            'show'
        ])->name('applications.show');

        // CV Management
Route::get('/my-cvs', [
    CvDocumentController::class,
    'index'
])->name('cvs.index');

Route::post('/my-cvs', [
    CvDocumentController::class,
    'store'
])->name('cvs.store');

Route::get('/my-cvs/{cvDocument}/download', [
    CvDocumentController::class,
    'download'
])->name('cvs.download');

Route::patch(
    '/applications/{application}/withdraw',
    [MyApplicationController::class, 'withdraw']
)->name('applications.withdraw');

Route::get('/dashboard', [
    StudentDashboardController::class,
    'index'
])->name('dashboard');

Route::get('/appointments/create', [
    \App\Http\Controllers\Student\AppointmentController::class,
    'create'
])->name('appointments.create');

Route::get('/appointments', [
    \App\Http\Controllers\Student\AppointmentController::class,
    'index'
])->name('appointments.index');

Route::post('/appointments', [
    \App\Http\Controllers\Student\AppointmentController::class,
    'store'
])->name('appointments.store');

Route::get('/appointments/{appointment}/reschedule', [
    \App\Http\Controllers\Student\AppointmentController::class,
    'reschedule'
])->name('appointments.reschedule');

Route::post('/appointments/{appointment}/reschedule', [
    \App\Http\Controllers\Student\AppointmentController::class,
    'storeReschedule'
])->name('appointments.reschedule.store');

Route::patch('/appointments/{appointment}/cancel', [
    \App\Http\Controllers\Student\AppointmentController::class,
    'cancel'
])->name('appointments.cancel');

 });
//Counsellor Routes
    Route::middleware(['auth', 'role:Counsellor'])
    ->prefix('counsellor')
    ->name('counsellor.')
    ->group(function () {

        Route::get('/dashboard', [
            CounsellorDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/appointments', [
    \App\Http\Controllers\Counsellor\AppointmentController::class,
    'index'
])->name('appointments.index');

Route::get('/appointments/{appointment}', [
    \App\Http\Controllers\Counsellor\AppointmentController::class,
    'show'
])->name('appointments.show');

Route::patch('/appointments/{appointment}/respond', [
    \App\Http\Controllers\Counsellor\AppointmentController::class,
    'respond'
])->name('appointments.respond');

Route::patch('/appointments/{appointment}/outcome', [
    \App\Http\Controllers\Counsellor\AppointmentController::class,
    'updateOutcome'
])->name('appointments.outcome');

Route::get('/calendar-events', [
    \App\Http\Controllers\Counsellor\DashboardController::class,
    'calendarEvents'
])->name('calendar.events');

    });

    // ADMINISTRATOR ROUTES
Route::middleware(['auth', 'role:Administrator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/counsellors', [
            CounsellorApprovalController::class,
            'index'
        ])->name('counsellors.index');

        Route::patch('/counsellors/{counsellor}', [
    CounsellorApprovalController::class,
    'update'
])->name('counsellors.update');

Route::get('/companies', [
    CompanyApprovalController::class,
    'index'
])->name('companies.index');

Route::patch('/companies/{company}', [
    CompanyApprovalController::class,
    'update'
])->name('companies.update');

Route::get('/dashboard', [
    AdminDashboardController::class,
    'index'
])->name('dashboard');

Route::get('/students', [
    StudentManagementController::class,
    'index'
])->name('students.index');

Route::get('/students/{student}', [
    StudentManagementController::class,
    'show'
])->name('students.show');

Route::patch('/students/{student}/status', [
    StudentManagementController::class,
    'updateStatus'
])->name('students.update-status');

Route::get('/audit-logs', [AuditLogController::class, 'index'])
    ->name('audit-logs.index');

    Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])
    ->name('audit-logs.show');
    });

    require __DIR__.'/auth.php';
