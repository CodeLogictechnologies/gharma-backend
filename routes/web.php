<?php

use App\Http\Controllers\BackPanel\AboutUsController;
use App\Http\Controllers\BackPanel\AuthController;
use App\Http\Controllers\BackPanel\BrandController;
use App\Http\Controllers\BackPanel\FaviconController;
use App\Http\Controllers\BackPanel\CategoryController as BackPanelCategoryController;
use App\Http\Controllers\BackPanel\DiscountController;
use App\Http\Controllers\BackPanel\ForgotPasswordController;
use App\Http\Controllers\BackPanel\HeatmapController;
use App\Http\Controllers\BackPanel\HomeController;
use App\Http\Controllers\BackPanel\InventoryController;
use App\Http\Controllers\BackPanel\PushSubscriptionController;
use App\Http\Controllers\BackPanel\FiscalyearController;
use App\Http\Controllers\BackPanel\InventoryReportController;
use App\Http\Controllers\BackPanel\PurchaseVoucherController;
use App\Http\Controllers\BackPanel\PurchaseReturnController;
use App\Http\Controllers\BackPanel\SalesController;
use App\Http\Controllers\BackPanel\SalesReturnController;
use App\Http\Controllers\BackPanel\OtpController;
use App\Http\Controllers\BackPanel\ItemController;
use App\Http\Controllers\BackPanel\NotificationController;
use App\Http\Controllers\BackPanel\OrderController;
use App\Http\Controllers\BackPanel\OrganizationController;
use App\Http\Controllers\BackPanel\OrganizationAccessController;
use App\Http\Controllers\BackPanel\PermissionController;
use App\Http\Controllers\BackPanel\RetailerPriceController;
use App\Http\Controllers\BackPanel\RoleController;
use App\Http\Controllers\BackPanel\SalesReportController;
use App\Http\Controllers\BackPanel\SiteSettingController;
use App\Http\Controllers\BackPanel\CouponController;
use App\Http\Controllers\BackPanel\DriverController;
use App\Http\Controllers\BackPanel\StoreController;
use App\Http\Controllers\BackPanel\ReturnRefundController;
use App\Http\Controllers\BackPanel\TermsConditionController;
use App\Http\Controllers\BackPanel\SubCategoryController;
use App\Http\Controllers\BackPanel\SubSubCategoryController;
use App\Http\Controllers\BackPanel\UserController;
use App\Http\Controllers\DatabaseDumpController;
use App\Http\Controllers\BackPanel\VendorController;
use App\Http\Controllers\BackPanel\WholesalerPriceController;
use App\Http\Controllers\BackPanel\ItemImageController;
use App\Http\Controllers\BackPanel\OrgFiscalyearController;
use App\Http\Controllers\BackPanel\HomeTabController;
use App\Http\Controllers\BackPanel\PromotionController;
use App\Http\Controllers\BackPanel\VariationAttributeController;
use App\Http\Controllers\BackPanel\InvoiceController;
use App\Http\Controllers\BackPanel\LoyaltySetupController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\BackPanel\OrganizationRoleController;
use App\Http\Controllers\BackPanel\UnitController;
use App\Models\Payment;
use App\Models\WholesalerPrice;
use Illuminate\Support\Facades\Route;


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

/* Backend-start */



Route::get('/dump-db-sql', [DatabaseDumpController::class, 'dump']);
// Root route — redirect based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});


// AFTER
// web.php — add this 

Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::get('/privacy/policy', [AuthController::class, 'policy'])->name('policy');

Route::get('admin/login', [AuthController::class, 'index'])->name('admin.login')->middleware('guest');

Route::get('admin/forgotpassword', [ForgotPasswordController::class, 'index'])->name('admin.forgotpassword');
Route::post('admin/checkuser', [ForgotPasswordController::class, 'isRegisteredUser'])->name('admin.checkuser');
Route::get('admin/otp', [OtpController::class, 'index'])->name('admin.otp');
Route::post('admin/validotp', [OtpController::class, 'isValidOtp'])->name('admin.validotp');
Route::get('admin/changepassword', [OtpController::class, 'indexChangePassword'])->name('admin.changepassword');
Route::post('admin/updatepassword', [ForgotPasswordController::class, 'updatePassword'])->name('admin.updatepassword');

Route::post('/loginuser', [AuthController::class, 'loginUser'])->name('loginuser');
Route::get('/logout', [AuthController::class, 'logOut'])->name('logout');

/* Reset password - start */
Route::get('admin/reset-password', [AuthController::class, 'resetPasswordForm'])->name('admin.reset-password');
/* Reset password  - end */

/* Reset password - start */
Route::post('/admin/resetpassword', [AuthController::class, 'resetPassword'])->name('admin.resetpassword');
/* Reset password  - end */

// Route::group(['middleware' => ['auth', 'role:admin']], function () {
Route::group(['middleware' => ['auth']], function () {

    /* Dashboard - start */
    /* Dashboard  - end */
    Route::group(['prefix' => 'admin'], function () {

        Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('admin.dashboard');
        Route::group(['prefix' => 'favicon'], function () {
            Route::get('/',      [FaviconController::class, 'index'])->name('favicon');
            Route::put('/update', [FaviconController::class, 'update'])->name('favicon.update');
        });
        Route::get('/organization', [OrganizationController::class, 'index'])->name('organization');
        Route::get('/organization/list', [OrganizationController::class, 'list'])->name('organization.list');
        Route::any('/organization/form', [OrganizationController::class, 'form'])->name('organization.form');
        Route::post('/organization/save', [OrganizationController::class, 'save'])->name('organization.save');
        Route::post('/delete', [OrganizationController::class, 'delete'])->name('organization.delete');
        Route::post('/view', [OrganizationController::class, 'view'])->name('organization.view');

        Route::group(['prefix' => 'organization/access'], function () {
            Route::get('/', [OrganizationAccessController::class, 'index'])->name('organization.access');
            Route::post('/save', [OrganizationAccessController::class, 'save'])->name('organization.access.save');
            Route::post('/list', [OrganizationAccessController::class, 'list'])->name('organization.access.list');
            Route::post('/delete', [OrganizationAccessController::class, 'delete'])->name('organization.access.delete');
            Route::post('/permissions', [OrganizationAccessController::class, 'getPermissions'])->name('organization.access.getPermissions');
            Route::post('/save-permissions', [OrganizationAccessController::class, 'savePermissions'])->name('organization.access.save-permissions');
        });

        // Add OrganizationRoleController
        Route::group(['prefix' => 'organization/role'], function () {
            Route::get('/',                  [OrganizationRoleController::class, 'index'])->name('organization.role');
            Route::post('/users',            [OrganizationRoleController::class, 'getUsers'])->name('organization.role.users');
            Route::post('/user-permissions', [OrganizationRoleController::class, 'getUserPermissions'])->name('organization.role.user-permissions');
            Route::post('/save-permissions', [OrganizationRoleController::class, 'saveUserPermissions'])->name('organization.role.save-permissions');
        });

        Route::group(['prefix' => 'driver'], function () {
            Route::get('/', [DriverController::class, 'index'])->name('driver');
            Route::get('/list', [DriverController::class, 'list'])->name('driver.list');
            Route::post('/save', [DriverController::class, 'saveDriver'])->name('driver.save');
            Route::post('/delete', [DriverController::class, 'delete'])->name('driver.delete');
            // Route::get('/delete', [DriverController::class, 'delete'])->name('driver.delete');

            Route::get('/assign', [DriverController::class, 'assignIndex'])->name('assign.driver');
            Route::get('/assign/modal', [DriverController::class, 'assignModal'])->name('assign.driver.modal');
            Route::get('/assign/list', [DriverController::class, 'assignList'])->name('assign.driver.list');
            Route::post('/assign/save', [DriverController::class, 'save'])->name('assign.driver.save');
            Route::post('/assign/bulk-save', [DriverController::class, 'bulkSave'])->name('assign.driver.bulk-save');
            Route::get('/assign/workload', [DriverController::class, 'driverWorkload'])->name('assign.driver.workload');
            Route::get('/assign/stats', [DriverController::class, 'assignStats'])->name('assign.driver.stats');
            Route::any('/form', [DriverController::class, 'form'])->name('driver.form');
            Route::post('/view', [DriverController::class, 'view'])->name('driver.view');
            Route::post('/status-update', [DriverController::class, 'updateStatus'])->name('driver.status');
        });

        Route::group(['prefix' => 'role'], function () {
            Route::get('/', [RoleController::class, 'index'])->name('role');
            Route::post('/save', [RoleController::class, 'save'])->name('role.save');
            Route::post('/list', [RoleController::class, 'list'])->name('role.list');
            Route::post('/delete', [RoleController::class, 'delete'])->name('role.delete');
            Route::post('/permissions', [RoleController::class, 'getPermissions'])->name('role.getPermissions');
            Route::post('/save-permissions', [RoleController::class, 'savePermissions'])->name('role.savePermissions');
        });

        Route::group(['prefix' => 'fiscalyear'], function () {
            Route::get('/',       [FiscalyearController::class, 'index'])->name('fiscalyear');
            Route::any('/list',  [FiscalyearController::class, 'list'])->name('fiscalyear.list');
            Route::any('/form',   [FiscalyearController::class, 'form'])->name('fiscalyear.form');
            Route::post('/save',  [FiscalyearController::class, 'save'])->name('fiscalyear.save');
            Route::post('/delete', [FiscalyearController::class, 'delete'])->name('fiscalyear.delete');
            Route::post('/view',  [FiscalyearController::class, 'view'])->name('fiscalyear.view');
        });

        Route::group(['prefix' => 'permission'], function () {
            Route::get('/', [PermissionController::class, 'index'])->name('permission');
            Route::post('/save', [PermissionController::class, 'save'])->name('permission.save');
            Route::post('/list', [PermissionController::class, 'list'])->name('permission.list');
            Route::post('/delete', [PermissionController::class, 'delete'])->name('permission.delete');
        });

        Route::group(['prefix' => 'user'], function () {
            Route::get('/', [UserController::class, 'index'])->name('user');
            Route::post('/tab', [UserController::class, 'tabs'])->name('user.tab');
            Route::get('/list', [UserController::class, 'list'])->name('user.list');
            Route::get('/inactiveuserlist', [UserController::class, 'inActivelist'])->name('inactive.user.list');
            Route::any('/form', [UserController::class, 'form'])->name('user.form');
            Route::post('/save', [UserController::class, 'save'])->name('user.save');
            Route::any('/customer/form', [UserController::class, 'customerForm'])->name('user.customer.form');
            Route::post('/customer/save', [UserController::class, 'customerSave'])->name('user.customer.save');
            Route::post('/edit', [UserController::class, 'edit'])->name('user.edit');
            Route::post('/delete', [UserController::class, 'delete'])->name('user.delete');
            Route::post('/view', [UserController::class, 'view'])->name('user.view');
            Route::post('/status-update', [UserController::class, 'updateStatus'])->name('user.status');
        });

        // Route::group(['prefix' => 'category'], function () {
        //     Route::get('/', [BackPanelCategoryController::class, 'index'])->name('category');
        //     Route::post('/tabs', [BackPanelCategoryController::class, 'tabs'])->name('category.tabs');
        //     Route::post('/list', [BackPanelCategoryController::class, 'list'])->name('category.list');
        //     Route::any('/form', [BackPanelCategoryController::class, 'form'])->name('category.form');
        //     Route::post('/save', [BackPanelCategoryController::class, 'save'])->name('category.save');
        //     Route::post('/delete', [BackPanelCategoryController::class, 'delete'])->name('category.delete');
        // });

        // Route::group(['prefix' => 'subcategory'], function () {
        //     Route::get('/', [SubCategoryController::class, 'index'])->name('subcategory');
        //     Route::post('/list', [SubCategoryController::class, 'list'])->name('subcategory.list');
        //     Route::any('/form', [SubCategoryController::class, 'form'])->name('subcategory.form');
        //     Route::post('/save', [SubCategoryController::class, 'save'])->name('subcategory.save');
        //     Route::post('/delete', [SubCategoryController::class, 'delete'])->name('subcategory.delete');
        // });

        // Replace your existing 'category' route group in web.php with this:

        Route::group(['prefix' => 'category'], function () {
            Route::get('/',                [BackPanelCategoryController::class, 'index'])->name('category');
            Route::post('/list',           [BackPanelCategoryController::class, 'list'])->name('category.list');
            Route::post('/save',           [BackPanelCategoryController::class, 'save'])->name('category.save');
            Route::post('/delete',         [BackPanelCategoryController::class, 'delete'])->name('category.delete');
            Route::get('/parent-options',  [BackPanelCategoryController::class, 'getParentOptions'])->name('category.parent-options');

            Route::get('/top-level',       [BackPanelCategoryController::class, 'topLevel'])->name('category.top-level');
            Route::get('/subcategories',   [BackPanelCategoryController::class, 'getSubcategories'])->name('category.subcategories');
        });

        Route::group(['prefix' => 'hometab'], function () {
            Route::get('/',        [HomeTabController::class, 'index'])->name('hometab');
            Route::get('/list',    [HomeTabController::class, 'list'])->name('hometab.list');
            Route::any('/form',    [HomeTabController::class, 'form'])->name('hometab.form');
            Route::post('/save',   [HomeTabController::class, 'save'])->name('hometab.save');
            Route::post('/delete', [HomeTabController::class, 'delete'])->name('hometab.delete');
        });

        Route::group(['prefix' => 'promotion'], function () {
            Route::get('/',               [PromotionController::class, 'index'])->name('promotion');
            Route::get('/list',           [PromotionController::class, 'list'])->name('promotion.list');
            Route::any('/form',           [PromotionController::class, 'form'])->name('promotion.form');
            Route::post('/save',          [PromotionController::class, 'save'])->name('promotion.save');
            Route::post('/delete',        [PromotionController::class, 'delete'])->name('promotion.delete');
            Route::post('/toggle-status', [PromotionController::class, 'toggleStatus'])->name('promotion.toggle-status');
        });


        Route::group(['prefix' => 'brand'], function () {
            Route::get('/', [BrandController::class, 'index'])->name('brand');
            Route::post('/tabs', [BrandController::class, 'tabs'])->name('brand.tabs');
            Route::post('/list', [BrandController::class, 'list'])->name('brand.list');
            Route::any('/form', [BrandController::class, 'form'])->name('brand.form');
            Route::post('/save', [BrandController::class, 'save'])->name('brand.save');
            Route::post('/delete', [BrandController::class, 'delete'])->name('brand.delete');
        });

        Route::group(['prefix' => 'variation-attribute'], function () {
            Route::get('/',        [VariationAttributeController::class, 'index'])->name('variation-attribute');
            Route::post('/list',   [VariationAttributeController::class, 'list'])->name('variation-attribute.list');
            Route::post('/save',   [VariationAttributeController::class, 'save'])->name('variation-attribute.save');
            Route::post('/delete', [VariationAttributeController::class, 'delete'])->name('variation-attribute.delete');
        });

        Route::group(['prefix' => 'org-fiscalyear'], function () {
            Route::get('/',       [OrgFiscalyearController::class, 'index'])->name('org-fiscalyear.index');
            Route::get('/list',   [OrgFiscalyearController::class, 'list'])->name('org-fiscalyear.list');
            Route::post('/assign', [OrgFiscalyearController::class, 'assign'])->name('org-fiscalyear.assign');
        });

        Route::group(['prefix' => 'unit'], function () {
            Route::get('/',        [UnitController::class, 'index'])->name('unit');
            Route::post('/list',   [UnitController::class, 'list'])->name('unit.list');
            Route::post('/save',   [UnitController::class, 'save'])->name('unit.save');
            Route::post('/delete', [UnitController::class, 'delete'])->name('unit.delete');
        });

        Route::group(['prefix' => 'item'], function () {
            Route::get('/', [ItemController::class, 'index'])->name('item');
            Route::get('/list', [ItemController::class, 'list'])->name('item.list');
            Route::any('/form', [ItemController::class, 'form'])->name('item.form');
            Route::post('/save', [ItemController::class, 'save'])->name('item.save');
            Route::post('/delete', [ItemController::class, 'delete'])->name('item.delete');
            Route::post('/view', [ItemController::class, 'view'])->name('item.view');
            Route::post('/images/reorder', [ItemImageController::class, 'reorder'])->name('item.images.reorder'); // ← ADD HERE
            Route::get('subcategories', [ItemController::class, 'getSubcategoriesForItem'])->name('item.subcategories');
            Route::get('subsubcategories', [ItemController::class, 'getSubSubcategories'])->name('item.subsubcategories');
        });


        Route::group(['prefix' => 'order'], function () {
            Route::get('/', [OrderController::class, 'index'])->name('order');
            Route::get('/list', [OrderController::class, 'list'])->name('order.list');
            Route::get('/status-counts', [OrderController::class, 'statusCounts'])->name('order.status.counts');
            Route::post('/view', [OrderController::class, 'view'])->name('order.view');
            Route::post('/order-status-update', [OrderController::class, 'updateStatus'])->name('order.status.update');
            Route::post('/order/invoice/generate', [OrderController::class, 'generateInvoice'])
                ->name('order.invoice.generate');
        });

        Route::group(['prefix' => 'inventory'], function () {
            Route::get('/', [InventoryController::class, 'index'])->name('inventory');
            Route::post('/save', [InventoryController::class, 'save'])->name('inventory.save');
            Route::get('/variations', [InventoryController::class, 'getVariations'])->name('inventory.variations');
            Route::get('/low-stock-alerts', [InventoryController::class, 'lowStockAlerts'])->name('inventory.low-stock-alerts');
        });

        Route::group(['prefix' => 'push'], function () {
            Route::get('/vapid-public-key', [PushSubscriptionController::class, 'vapidPublicKey'])->name('push.vapid-public-key');
            Route::post('/subscribe', [PushSubscriptionController::class, 'subscribe'])->name('push.subscribe');
            Route::post('/unsubscribe', [PushSubscriptionController::class, 'unsubscribe'])->name('push.unsubscribe');

            Route::post('/list', [InventoryController::class, 'list'])->name('inventory.list');
            Route::post('/view', [InventoryController::class, 'view'])->name('inventory.view');
            Route::any('/form', [InventoryController::class, 'form'])->name('inventory.form');
        });

        Route::group(['prefix' => 'purchase-voucher'], function () {
            Route::get('/', [PurchaseVoucherController::class, 'index'])->name('purchase-voucher');
            Route::post('/list', [PurchaseVoucherController::class, 'list'])->name('purchase-voucher.list');
            Route::any('/form', [PurchaseVoucherController::class, 'form'])->name('purchase-voucher.form');
            Route::post('/save', [PurchaseVoucherController::class, 'save'])->name('purchase-voucher.save');
            Route::post('/view', [PurchaseVoucherController::class, 'view'])->name('purchase-voucher.view');
            Route::post('/delete', [PurchaseVoucherController::class, 'delete'])->name('purchase-voucher.delete');
        });

        Route::group(['prefix' => 'purchase-return'], function () {
            Route::get('/', [PurchaseReturnController::class, 'index'])->name('purchase-return');
            Route::post('/list', [PurchaseReturnController::class, 'list'])->name('purchase-return.list');
            Route::any('/form', [PurchaseReturnController::class, 'form'])->name('purchase-return.form');
            Route::post('/save', [PurchaseReturnController::class, 'save'])->name('purchase-return.save');
            Route::post('/view', [PurchaseReturnController::class, 'view'])->name('purchase-return.view');
            Route::post('/delete', [PurchaseReturnController::class, 'delete'])->name('purchase-return.delete');
            Route::get('/vendor-vouchers', [PurchaseReturnController::class, 'vendorVouchers'])->name('purchase-return.vendor-vouchers');
            Route::get('/voucher-items', [PurchaseReturnController::class, 'voucherItems'])->name('purchase-return.voucher-items');
            Route::post('/status', [PurchaseReturnController::class, 'updateStatus'])->name('purchase-return.status');
        });

        Route::group(['prefix' => 'sales'], function () {
            Route::get('/', [SalesController::class, 'index'])->name('sales');
            Route::post('/list', [SalesController::class, 'list'])->name('sales.list');
            Route::any('/form', [SalesController::class, 'form'])->name('sales.form');
            Route::post('/save', [SalesController::class, 'save'])->name('sales.save');
            Route::post('/view', [SalesController::class, 'view'])->name('sales.view');
            Route::post('/delete', [SalesController::class, 'delete'])->name('sales.delete');
            Route::get('/customer-orders', [SalesController::class, 'customerOrders'])->name('sales.customer-orders');
            Route::get('/order-items', [SalesController::class, 'orderItems'])->name('sales.order-items');
            Route::get('/item-price', [SalesController::class, 'itemPrice'])->name('sales.item-price');
        });

        Route::group(['prefix' => 'sales-return'], function () {
            Route::get('/', [SalesReturnController::class, 'index'])->name('sales-return');
            Route::post('/list', [SalesReturnController::class, 'list'])->name('sales-return.list');
            Route::any('/form', [SalesReturnController::class, 'form'])->name('sales-return.form');
            Route::post('/save', [SalesReturnController::class, 'save'])->name('sales-return.save');
            Route::post('/view', [SalesReturnController::class, 'view'])->name('sales-return.view');
            Route::post('/delete', [SalesReturnController::class, 'delete'])->name('sales-return.delete');
            Route::get('/customer-vouchers', [SalesReturnController::class, 'customerVouchers'])->name('sales-return.customer-vouchers');
            Route::get('/voucher-items', [SalesReturnController::class, 'voucherItems'])->name('sales-return.voucher-items');
            Route::post('/status', [SalesReturnController::class, 'updateStatus'])->name('sales-return.status');
            Route::get('/voucher-customer', [SalesReturnController::class, 'voucherCustomer'])->name('sales-return.voucher-customer');
        });


        Route::group(['prefix' => 'vendor'], function () {
            Route::group(['prefix' => 'info'], function () {
                Route::get('/', [VendorController::class, 'index'])->name('vendor.info');
                Route::get('/list', [VendorController::class, 'list'])->name('vendor.info.list');
                Route::any('/form', [VendorController::class, 'form'])->name('vendor.info.form');
                Route::post('/save', [VendorController::class, 'save'])->name('vendor.info.save');
                Route::post('/delete', [VendorController::class, 'delete'])->name('vendor.info.delete');
                Route::post('/view', [VendorController::class, 'view'])->name('vendor.info.view');
            });
            Route::group(['prefix' => 'subcategory'], function () {
                Route::get('/', [SubCategoryController::class, 'index'])->name('subcategory');
                Route::post('/list', [SubCategoryController::class, 'list'])->name('subcategory.list');
                Route::any('/form', [SubCategoryController::class, 'form'])->name('subcategory.form');
                Route::post('/save', [SubCategoryController::class, 'save'])->name('subcategory.save');
                Route::post('/delete', [SubCategoryController::class, 'delete'])->name('subcategory.delete');
            });
        });

        Route::group(['prefix' => 'subsubcategory'], function () {
            Route::get('/',              [SubSubCategoryController::class, 'index'])->name('subsubcategory');
            Route::post('/list',         [SubSubCategoryController::class, 'list'])->name('subsubcategory.list');
            Route::post('/save',         [SubSubCategoryController::class, 'save'])->name('subsubcategory.save');
            Route::post('/delete',       [SubSubCategoryController::class, 'delete'])->name('subsubcategory.delete');
            Route::get('/subcategories', [SubSubCategoryController::class, 'getSubcategoriesByCategory'])->name('subsubcategory.subcategories');
        });

        Route::group(['prefix' => 'notification'], function () {
            Route::get('/', [NotificationController::class, 'index'])->name('notification');
            Route::post('/save', [NotificationController::class, 'save'])->name('notification.save');

            Route::get('/list', [NotificationController::class, 'list'])->name('notification.list');
            Route::post('/view', [NotificationController::class, 'view'])->name('notification.view');
            Route::any('/form', [NotificationController::class, 'form'])->name('notification.form');
            Route::post('/delete', [NotificationController::class, 'delete'])->name('notification.delete');
        });


        Route::group(['prefix' => 'price'], function () {
            Route::group(['prefix' => 'retailer'], function () {
                Route::get('/', [RetailerPriceController::class, 'index'])->name('retailer');
                Route::post('/save', [RetailerPriceController::class, 'save'])->name('retailer.save');
                Route::post('/list', [RetailerPriceController::class, 'list'])->name('retailer.list');
                Route::post('/delete', [RetailerPriceController::class, 'delete'])->name('retailer.delete');
            });
            Route::group(['prefix' => 'wholesaler'], function () {
                Route::get('/', [WholesalerPriceController::class, 'index'])->name('wholesaler');
                Route::post('/save', [WholesalerPriceController::class, 'save'])->name('wholesaler.save');
                Route::get('/list', [WholesalerPriceController::class, 'list'])->name('wholesaler.list');
                Route::post('/view', [WholesalerPriceController::class, 'view'])->name('wholesaler.view');
                Route::post('/delete', [WholesalerPriceController::class, 'delete'])->name('wholesaler.delete');
                Route::any('/form', [WholesalerPriceController::class, 'form'])->name('wholesaler.form');
            });
        });

        Route::group(['prefix' => 'discount'], function () {
            Route::get('/', [DiscountController::class, 'index'])->name('discount');
            Route::post('/save', [DiscountController::class, 'save'])->name('discount.save');
            Route::get('/list', [DiscountController::class, 'list'])->name('discount.list');
            Route::post('/delete', [DiscountController::class, 'delete'])->name('discount.delete');
            Route::any('/form', [DiscountController::class, 'form'])->name('discount.form');
            Route::post('/view', [DiscountController::class, 'view'])->name('discount.view');
            Route::get('/items/list', [DiscountController::class, 'lists'])->name('api.items.list');
            Route::get('/categories', [DiscountController::class, 'categoriesByLevel']);
            Route::get('/brands', [DiscountController::class, 'brandsList']);

            // Get variations for a specific item
            Route::get('/items/{id}/variations', [DiscountController::class, 'variations']);
        });


        Route::group(['prefix' => 'coupon'], function () {
            Route::get('/',                          [CouponController::class, 'index'])->name('coupon');
            Route::get('/list',                      [CouponController::class, 'list'])->name('coupon.list');
            Route::any('/form',                      [CouponController::class, 'form'])->name('coupon.form');
            Route::post('/save',                     [CouponController::class, 'save'])->name('coupon.save');
            Route::post('/delete',                   [CouponController::class, 'delete'])->name('coupon.delete');
            Route::post('/view',                     [CouponController::class, 'view'])->name('coupon.view');
            Route::get('/items/list',                [CouponController::class, 'items'])->name('api.coupon.items.list');
            Route::get('/items/{id}/variations',     [CouponController::class, 'variations']);
        });

        /* Profile-start */
        Route::group(['prefix' => 'profile'], function () {
            Route::get('/', [AuthController::class, 'profile'])->name('admin.profile');
            Route::post('/tab/get', [AuthController::class, 'getTabContent'])->name('admin.gettabcontent');
            Route::post('/image/update', [AuthController::class, 'uploadImage'])->name('admin.updateprofileimage');
            Route::post('/setting/update', [AuthController::class, 'updatePassword'])->name('admin.update');
            Route::post('/editprofile/updateprofile', [AuthController::class, 'updateProfileAll'])->name('admin.updateprofile');
        });
        /* Profile-end */
        /* Profile-start */
        Route::group(['prefix' => 'payment'], function () {
            Route::get('/esewa', [AuthController::class, 'esewa'])->name('esewa');
        });


        /* Profile-end */


        Route::group(['prefix' => 'store'], function () {
            Route::get('', [StoreController::class, 'index'])->name('store');
            Route::get('/list', [StoreController::class, 'list'])->name('store.list');
            Route::any('/form', [StoreController::class, 'form'])->name('store.form');
            Route::post('/save', [StoreController::class, 'save'])->name('store.save');
            Route::post('/delete', [StoreController::class, 'delete'])->name('store.delete');
            Route::post('/view', [StoreController::class, 'view'])->name('store.view');
        });

        // Return Refund Policy
        Route::group(['prefix' => 'return-refund'], function () {
            Route::get('/',     [ReturnRefundController::class, 'index'])->name('refunds.policy');
            Route::post('/save', [ReturnRefundController::class, 'savePolicy'])->name('refunds.policy.save');
        });

        // Terms & Conditions / Privacy Policy
        Route::group(['prefix' => 'terms-conditions'], function () {
            Route::get('/',     [TermsConditionController::class, 'index'])->name('terms.conditions');
            Route::post('/save', [TermsConditionController::class, 'savePolicy'])->name('terms.conditions.save');
        });

        Route::group(['prefix' => 'refund'], function () {
            Route::get('', [RefundController::class, 'index'])->name('refund');
            Route::get('/list', [RefundController::class, 'list'])->name('refund.list');
            Route::post('/changeStatus', [RefundController::class, 'updateStatus'])->name('refund.update.status');
            Route::post('/view', [RefundController::class, 'view'])->name('refund.view');
        });

        Route::group(['prefix' => 'report'], function () {
            Route::group(['prefix' => 'sales'], function () {
                Route::get('report/sales',              [SalesReportController::class, 'index'])->name('report.sales');
                Route::get('report/sales/data',         [SalesReportController::class, 'data'])->name('report.sales.data');
                Route::get('report/sales/export/excel', [SalesReportController::class, 'exportExcel'])->name('report.sales.export.excel');
                Route::get('report/sales/export/pdf',   [SalesReportController::class, 'exportPdf'])->name('report.sales.export.pdf');
            });

            Route::group(['prefix' => 'inventory'], function () {
                Route::get('', [InventoryReportController::class, 'index'])->name('inventory.report');
                Route::get('/list', [InventoryReportController::class, 'data'])->name('report.inventory.data');

                Route::get('report/sales/export/excel', [InventoryReportController::class, 'exportExcel'])->name('report.inventory.export.excel');
                Route::get('report/sales/export/pdf',   [InventoryReportController::class, 'exportPdf'])->name('report.inventory.export.pdf');
            });
        });


        // routes/web.php
        Route::get('/heatmap', [HeatmapController::class, 'index'])
            ->name('admin.heatmap.index');

        // AJAX data endpoint for live filter updates
        Route::get('/heatmap/data', [HeatmapController::class, 'data'])
            ->name('admin.heatmap.data');

        Route::group(['prefix' => 'invoice'], function () {
            Route::get('/', [InvoiceController::class, 'index'])
                ->name('invoice');
            Route::get('/list', [InvoiceController::class, 'list'])->name('invoice.list');

            Route::get('/orders/{id}/invoice/download', [InvoiceController::class, 'download'])
                ->name('invoice.download');

            Route::get('/orders/{id}/invoice/preview', [InvoiceController::class, 'preview'])
                ->name('invoice.preview');
        });

        Route::group(['prefix' => 'loyalty'], function () {
            Route::get('/', [LoyaltySetupController::class, 'index'])->name('loyalty');
            Route::post('/list', [LoyaltySetupController::class, 'list'])->name('loyalty.list');
            Route::post('/save', [LoyaltySetupController::class, 'save'])->name('loyalty.save');
            Route::post('/delete', [LoyaltySetupController::class, 'delete'])->name('loyalty.delete');
        });
    });
});


Route::get('auth/{provider}/redirect',  [SocialAuthController::class, 'redirect'])->name('admin.sitesetting');
Route::get('auth/{provider}/call-back', [SocialAuthController::class, 'callback'])->name('admin.sitesetting');

Route::get('/success', [PaymentController::class, 'success']);
Route::get('/failure', [PaymentController::class, 'failure']);

Route::get('/khalti/success', [PaymentController::class, 'success']);
Route::get('/khalti/failure', [PaymentController::class, 'failure']);

Route::get('/payment', [PaymentController::class, 'index']);
Route::post('/payment/initiate', [PaymentController::class, 'initiate'])->name('payment.initiate');
Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
