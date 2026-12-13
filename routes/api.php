<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\PayStackController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login',[AuthenticationController::class,'login']);
Route::post('/logout',[AuthenticationController::class,'logout'])->middleware('auth:sanctum');
Route::post('/register',[AuthenticationController::class,'register']);

// sales Dashboard

Route::get('/getSalesOverview',[SalesController::class,'getSalesOverview'])->middleware('auth:sanctum');
Route::get('/getSalesDetails',[SalesController::class,'getSalesDetails'])->middleware('auth:sanctum');

Route::post('/salesDrug',[SalesController::class,'salesDrugUpdated'])->middleware('auth:sanctum');
//Route::post('/getSalesOverview',[SalesController::class,'getSalesOverview'])->middleware('auth:sanctum');
Route::post('/newDrugRequest',[SalesController::class,'newDrugRequest'])->middleware('auth:sanctum');
Route::post('/restockRequest',[SalesController::class,'restockRequest'])->middleware('auth:sanctum');


// manager dashboard
Route::get('/getManagerOverview',[ManagerController::class,'getManagerOverview'])->middleware('auth:sanctum');
Route::get('/getDrugSales',[ManagerController::class,'getDrugSales'])->middleware('auth:sanctum');

Route::post('/managerSalesDrug',[ManagerController::class,'managerSalesDrug'])->middleware('auth:sanctum');
Route::post('/updateSuspension',[ManagerController::class,'updateSuspension'])->middleware('auth:sanctum');
Route::post('/restockApproval',[ManagerController::class,'restockApproval'])->middleware('auth:sanctum');
Route::post('/approveNewDrug',[ManagerController::class,'approveNewDrug'])->middleware('auth:sanctum');
Route::post('/paymentEntry',[ManagerController::class,'paymentEntry'])->middleware('auth:sanctum');
Route::post('/editPayment',[ManagerController::class,'editPayment'])->middleware('auth:sanctum');
Route::post('/updateDrugPrice',[ManagerController::class,'updateDrugPrice'])->middleware('auth:sanctum');
Route::post('/managerNewDrugRequest',[ManagerController::class,'managerNewDrugRequest'])->middleware('auth:sanctum');
Route::post('/addDrugBatch',[ManagerController::class,'addDrugBatch'])->middleware('auth:sanctum');
Route::post('/updateUser', [ManagerController::class, 'updateUser'])->middleware('auth:sanctum');



// admin Dashboard

Route::get('/getAdminOverview',[AdminController::class,'getAdminOverview'])->middleware('auth:sanctum');

Route::post('/updateDrugStock', [AdminController::class, 'updateDrugStock'])->middleware('auth:sanctum');
Route::post('/adminSalesDrug',[AdminController::class,'adminSalesDrug'])->middleware('auth:sanctum');
Route::post('/adminRestockApproval',[AdminController::class,'adminRestockApproval'])->middleware('auth:sanctum');
Route::post('/adminApproveNewDrug',[AdminController::class,'adminApproveNewDrug'])->middleware('auth:sanctum');
Route::post('/adminPaymentEntry',[AdminController::class,'adminPaymentEntry'])->middleware('auth:sanctum');
Route::post('/adminEditPayment',[AdminController::class,'adminEditPayment'])->middleware('auth:sanctum');
Route::post('/adminUpdateDrugPrice',[AdminController::class,'updateDrugPrice'])->middleware('auth:sanctum');
Route::post('/adminNewDrugRequest',[AdminController::class,'adminNewDrugRequest'])->middleware('auth:sanctum');
Route::post('/adminAddDrugBatch',[AdminController::class,'adminAddDrugBatch'])->middleware('auth:sanctum');

/*payStack Controller*/

Route::post('/initializeEnrollmentPayment',[PayStackController::class,'initializeEnrollmentPayment']);
Route::post('/initializeSubscriptionPayment',[PayStackController::class,'initializeSubscriptionPayment']);
Route::get('/enrollmentPaymentCallback',[PayStackController::class,'enrollmentPaymentCallback']);
Route::get('/subscriptionPaymentCallback',[PayStackController::class,'subscriptionPaymentCallback']);


/*super admin Dashboard*/

Route::get('/getPharmacy', [SuperAdminController::class,'getPharmacy']);
Route::get('/getPlan', [SuperAdminController::class,'getPlan']);
Route::get('/getOnboardingPlan', [SuperAdminController::class,'getOnBoardingPlan']);
Route::post('/createPharmacy', [SuperAdminController::class,'createPharmacy'])->middleware('auth:sanctum');
Route::post('/addSubscription', [SuperAdminController::class,'addSubscription'])->middleware('auth:sanctum');
Route::post('/addBranch', [SuperAdminController::class,'addBranch'])->middleware('auth:sanctum');
Route::post('/deleteBranch', [SuperAdminController::class,'deleteBranch'])->middleware('auth:sanctum');
Route::post('/editBranch', [SuperAdminController::class,'editBranch'])->middleware('auth:sanctum');
Route::post('/editPharmacy', [SuperAdminController::class,'editPharmamcy'])->middleware('auth:sanctum');

