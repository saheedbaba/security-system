<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\GuardController;
use App\Models\GuardDeployment;
use Carbon\Carbon;
use App\Http\Controllers\Admin\GuardVettingController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ClientSiteController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\SurveyController;
use App\Http\Controllers\Admin\FingerprintVerificationController;
use App\Http\Controllers\Admin\GuardDeploymentController;
use App\Http\Controllers\Admin\GuardApprovalController;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth','role:super_admin|admin|'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->middleware('permission:manage users');
    Route::resource('roles', RoleController::class)->middleware('permission:manage roles');
    Route::resource('permissions', PermissionController::class)->middleware('permission:manage permissions');


});

    Route::get('admin/lgas/{state}', function ($state) {
        $lgas = App\Models\Lga::where('state_id', $state)->get();
        return response()->json($lgas);
    })->name('admin.lgas');


Route::middleware(['auth'])
    ->prefix('admin/guards')
    ->name('admin.guards.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Static Guard Routes
        |--------------------------------------------------------------------------
        */

        Route::get('/vetting', [GuardVettingController::class, 'index'])
            ->name('vetting.index')->middleware('permission:view vetting');

        Route::get('/approval', [GuardController::class, 'approvalDashboard'])
            ->name('approval.dashboard')->middleware('permission:approval dashboard');

        Route::get('/approvals', [GuardApprovalController::class, 'approvalDashboard'])
            ->name('approval')->middleware('permission:view approvals');

        Route::get('/deployments', [GuardController::class, 'deployments'])
            ->name('deployments')->middleware('permission:view deployments');

        Route::get('/bulk-assignment', [GuardController::class, 'showBulkAssignmentForm'])
            ->name('bulk.assignment.form')->middleware('permission:bulk assignment');

        Route::post('/bulk-assignment', [GuardController::class, 'storeBulkAssignment'])
            ->name('bulk.assignment.store')->middleware('permission:bulk assignment');

        Route::get('/cover-duties', [GuardController::class, 'coverDuties'])
            ->name('cover.duties')->middleware('permission:view coverDuties');

        Route::get('/headcount', [GuardController::class, 'headCount'])
            ->name('headcount')->middleware('permission:view headcount');

        Route::get('/headcount/download', [GuardController::class, 'downloadHeadCount'])
            ->name('headcount.download')->middleware('permission:download headcount');

        Route::get('/headcount/download.csv', [GuardController::class, 'downloadHeadCountCsv'])
            ->name('headcount.download.csv')->middleware('permission:download headcount');

        Route::get('/deployment', [GuardDeploymentController::class, 'deploymentDashboard'])
            ->name('deployment')->middleware('permission:view deployment');

        Route::get('/active', [GuardDeploymentController::class, 'activeGuards'])
            ->name('active')->middleware('permission:view activeDeployment');


        /*
        |--------------------------------------------------------------------------
        | Guard-Specific Routes
        |--------------------------------------------------------------------------
        */

        Route::get('/{guard}/vetting', [GuardVettingController::class, 'create'])
            ->name('vetting.create')->middleware('permission:create vetting');

        Route::post('/{guard}/vetting', [GuardVettingController::class, 'storeVetting'])
            ->name('vetting.store')->middleware('permission:store vetting');

        Route::get('/{guard}/cover-duty', [GuardController::class, 'showCoverDutyForm'])
            ->name('cover.duty')->middleware('permission:view coverDuty');

        Route::post('/{guard}/cover-duty', [GuardController::class, 'storeCoverDuty'])
            ->name('cover.duty.store')->middleware('permission:store coverDuty');

        Route::get('/{guard}/deployment-letter', [GuardController::class, 'deploymentLetter'])
            ->name('deployment.letter')->middleware('permission:view deploymentLetter');

        Route::get('/{guard}/deploy', [GuardDeploymentController::class, 'create'])
            ->name('deploy.form')->middleware('permission:create deployment');

        Route::post('/{guard}/deploy', [GuardDeploymentController::class, 'store'])
            ->name('deploy.store')->middleware('permission:store deployments');

        Route::get('/{guard}/deployment/reassign', [GuardController::class, 'showReassignForm'])
            ->name('deployment.reassign')->middleware('permission:reassign deployment');

        Route::post('/{guard}/deployment/reassign', [GuardController::class, 'reassign'])
            ->name('deployment.reassign.store')->middleware('permission:store reassignDeployment');

        Route::post('/{guard}/inactive', [GuardController::class, 'markInactive'])
            ->name('inactive')->middleware('permission:mark inactive');

        Route::get('/{guard}/deployment/history', [GuardController::class, 'deploymentHistory'])
            ->name('deployment.history')->middleware('permission:view deploymentHistory');

        Route::post('/{guard}/approve', [GuardApprovalController::class, 'approve'])
            ->name('approve')->middleware('permission:approve guard');

        Route::post('/{guard}/reject', [GuardApprovalController::class, 'reject'])
            ->name('reject')->middleware('permission:reject guard');

        Route::get('/{guard}/fingerprint/scan', [GuardController::class, 'showFingerprintScan'])
            ->name('fingerprint.scan');

        Route::post('/{guard}/fingerprint/scan-device', [GuardController::class, 'scanFingerprintDevice'])
            ->name('fingerprint.scan.device');

        Route::post('/{guard}/fingerprint/save', [GuardController::class, 'saveFingerprint'])
            ->name('fingerprint.save');

        Route::get('/{id}/step/{step}', [GuardController::class, 'step'])
            ->name('step')->middleware('permission:view guard');

        Route::post('/{id}/step/{step}', [GuardController::class, 'saveStep'])
            ->name('save.step')->middleware('permission:store guard');

        Route::delete('/{guard}/guarantors/{guarantor}', [GuardController::class, 'destroyGuarantor'])
            ->name('guarantors.destroy')->middleware('permission:store guard');

        Route::post('/{id}/submit', [GuardController::class, 'submit'])
            ->name('submit')->middleware('permission:submit guard');

        Route::post('/deployment/{id}/end', [GuardController::class, 'endDeployment'])
            ->name('deployment.end')->middleware('permission:end deployment');


        /*
        |--------------------------------------------------------------------------
        | Resource Routes
        |--------------------------------------------------------------------------
        | IMPORTANT: Keep these LAST.
        |--------------------------------------------------------------------------
        */

        Route::get('/', [GuardController::class, 'index'])
            ->name('index')->middleware('permission:view guards');

        Route::get('/create', [GuardController::class, 'create'])
            ->name('create')->middleware('permission:create guard');

        Route::post('/', [GuardController::class, 'store'])
            ->name('store')->middleware('permission:store guard');

        Route::get('/{guard}', [GuardController::class, 'show'])
            ->name('show')->middleware('permission:view guard');

        Route::get('/{guard}/edit', [GuardController::class, 'edit'])
            ->name('edit')->middleware('permission:edit guard');

        Route::put('/{guard}', [GuardController::class, 'update'])
            ->name('update')->middleware('permission:update guard');

        Route::patch('/{guard}', [GuardController::class, 'update'])
            ->name('update')->middleware('permission:update guard');

        Route::delete('/{guard}', [GuardController::class, 'destroy'])
            ->name('destroy')->middleware('permission:delete guard');   
     });

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class)->middleware('permission: manage client');

    Route::get('/clients/{client}/edit-contract', [ClientController::class, 'edit'])
    ->name('clients.edit')->middleware('permission:edit client');

    Route::put('/clients/{client}/update-contract', [ClientController::class, 'update'])
        ->name('clients.update')->middleware('permission:update client');

    Route::resource('client-sites', ClientSiteController::class)->middleware('permission: manage clientSite');

    Route::get('/contracts/{contract}/mou', [ContractController::class, 'mou'])
        ->name('contracts.mou');

    Route::get('/contracts/{contract}/mou/download', [ContractController::class, 'downloadMou'])
        ->name('contracts.mou.download');

    Route::get('/surveys', [SurveyController::class, 'index'])
        ->name('surveys.index');

    Route::get('/surveys/create/{client}', [SurveyController::class, 'create'])
        ->name('surveys.create');

    Route::post('/surveys/{client}', [SurveyController::class, 'store'])
        ->name('surveys.store');

    Route::get('/surveys/{survey}', [SurveyController::class, 'show'])
        ->name('surveys.show');
});

Route::prefix('admin/fingerprint')->name('admin.fingerprint.')->middleware(['auth', 'role:super_admin'])->group(function () {

    // Views
    Route::get('/verify/{guard}',  [FingerprintVerificationController::class, 'verifyPage'])
         ->name('verify.page');

    Route::get('/identify',        [FingerprintVerificationController::class, 'identifyPage'])
         ->name('identify.page');

    // API endpoints (called by blade JS)
    Route::post('/verify/{guard}', [FingerprintVerificationController::class, 'verify'])
         ->name('verify');

    Route::post('/identify',       [FingerprintVerificationController::class, 'identify'])
         ->name('identify');

    Route::get('/records', [FingerprintVerificationController::class, 'records'])
         ->name('records.page');

    Route::get('/records/download', [FingerprintVerificationController::class, 'downloadRecords'])
         ->name('records.download');

    Route::get('/records/download.csv', [FingerprintVerificationController::class, 'downloadRecordsCsv'])
         ->name('records.download.csv');

    Route::get('/service-status',  [FingerprintVerificationController::class, 'serviceStatus'])
         ->name('service-status');
        
    Route::post('/capture', [FingerprintVerificationController::class, 'capture'])
        ->name('capture');

    Route::post('/identify-template', [FingerprintVerificationController::class, 'identifyTemplate'])
        ->name('identify-template');

    Route::get('/candidates', [FingerprintVerificationController::class, 'candidates'])
        ->name('candidates');

    Route::post('/identify-result', [FingerprintVerificationController::class, 'storeIdentifyResult'])
        ->name('identify-result');

});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/deployments/pending-resume', [GuardDeploymentController::class, 'pendingResume'])
        ->name('pending.resume')->middleware('permission:view pendingResume');

    Route::post('/deployments/{deployment}/resume', [GuardDeploymentController::class, 'confirmResume'])
        ->name('deployments.resume')->middleware('permission:mark resume');

    Route::post('/deployments/{deployment}/abandon', [GuardDeploymentController::class, 'markAbandoned'])
        ->name('deployments.abandon')->middleware('permission:mark abandon');

    Route::get('/deployments/completed', [GuardDeploymentController::class, 'completedDeployments'])
        ->name('deployments.completed')->middleware('permission:mark completed');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
