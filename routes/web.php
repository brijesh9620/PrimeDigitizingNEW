<?php

use App\Models\SiteSettings;

// Route::get('/test-notification', function () {
//     return view('notification-test');
// });
// Route::get('/t', function () {
//     // $customerId = '26';
//     // $actionData = array('team1_score' => 46);
//     // $message ='Hey, Its Working';
//     event(new \App\Events\SendMessage('430'));
//     dd('Event Run Successfully.');
// });
//Route::get('/home', 'HomeController@index')->name('home');
// Route::post('/sendmessage', 'HomeController@index');

Route::get('/', array('uses' => 'HomeController@index'));
Route::get('/check-email-issue', array('uses' => 'AuthenticateController@check_email'));
Route::get('/audio-demo', array('uses' => 'HomeController@audio'));
Route::get('/backup', array('uses' => 'Admin\BaseController@backupDatabaseTables')); //Neeraj Agrawal, 11-06-2020 @for databse backup
Route::any('/about-us', array('uses' => 'HomeController@aboutUs'));
Route::any('/contact-us', array('uses' => 'ContactController@index'));
Route::post('/submit-contact', array('uses' => 'ContactController@contactForm'));
Route::post('/submit-enquiry', array('uses' => 'HomeController@submitEnquiry'));
Route::get('/terms-and-conditions', array('uses' => 'HomeController@termsConditions'));
Route::get('/privacy-policy', array('uses' => 'HomeController@privacyPolicy'));
Route::get('/faqs', array('uses' => 'HomeController@faqs'));
Route::get('/stock-designs/{status?}/{category?}', array('uses' => 'HomeController@shop'));
Route::get('/add-to-cart', array('uses' => 'AuthenticateController@addToCart'));
Route::get('request-access', array('uses' => 'AuthenticateController@RequestIpForAllow'));
Route::get('load-more-design', array('uses' => 'HomeController@loadMore'));
Route::get('search-design/{status?}/{category?}/{search?}', array('uses' => 'HomeController@searchDesign'));
Route::any('add-design-to-cart/{id?}', array('uses' => 'AuthenticateController@addDesignToCart'));
Route::any('remove-design-to-cart/{id?}', array('uses' => 'AuthenticateController@removeDesignToCart'));
Route::any('apply-design-coupon', array('uses' => 'AuthenticateController@applyDesignCoupon'));
Route::any('remove-design-coupon', array('uses' => 'AuthenticateController@removeDesignCoupon'));

Route::get('/embroidery-digitizing', array('uses' => 'ArtEmbroideryController@index'));
Route::get('/download-sample-art/{id}', array('uses' => 'ArtSamplesController@downloadSampleArt'));
Route::get('art-samples/{id?}', array('uses' => 'ArtSamplesController@index'));
Route::get('download-file/{path}/{image}', 'AuthenticateController@downloadFile');
Route::get('view-image/{path}/{image}', 'AuthenticateController@viewImage');
Route::get('get-image/{order_id}/{path}/{image}/{name}', 'AuthenticateController@getImage');
Route::get('get-pdf/{path}/{month}/{image}/{name}', 'AuthenticateController@getMonthlyPdf');
Route::get('get-design-image/{image}/{name}/{order_id?}', 'AuthenticateController@getDesignImage');
Route::get('get-image-ready-file/{order_id}/{path}/{image}/{name}', 'AuthenticateController@getImageReadyFile');
Route::get('get-image-contact-us/{image}/{name}', 'AuthenticateController@getImageForContactUS');
Route::get('get-exist-image/{image}/{folder?}/{folder1?}', 'AuthenticateController@getExistImage');
Route::get('get-exist-designer-image/{image}/{folder?}/{folder1?}/{name?}', 'AuthenticateController@getExistDesignerImage');
Route::get('get-uri/{path}/{vector?}', 'AuthenticateController@getURI');
Route::get('vector', array('uses' => 'ArtVectorsController@index'));
Route::get('our-work', array('uses' => 'ArtVectorsController@ourWork'));
Route::get('load-more-images', array('uses' => 'ArtVectorsController@loadMore'));

Route::post('validate-promocode', 'AuthenticateController@validatePromocode');
Route::get('monthly-payment', 'AuthenticateController@monthlyPayment');
Route::get('send-auto-monthly-mail', 'AuthenticateController@sendAutoMonthlyPaymentMail');
Route::get('send-manual-monthly-mail', 'AuthenticateController@sendManualMonthlyPaymentMail');

Route::get('/pricing/{category?}', array('uses' => 'HomeController@getPricing'));
Route::get('/faqs', array('uses' => 'HomeController@getFaqs'));
Route::get('new-home', array('uses' => 'HomeController@newHome'));

Route::get('new-about-us', array('uses' => 'HomeController@NewaboutUs'));
//Route::get('coming-soon', array('uses' => 'HomeController@comingSoon'));

Route::get('/contact-us-reply', array('uses' => 'HomeController@contactReply'));

Route::get('email-verify/{code}', array('uses' => 'AuthenticateController@emailVerify'));
Route::any('setup-user/{code}', array('uses' => 'AuthenticateController@setupUser'));
Route::any('setup-user-details/{id}', array('uses' => 'AuthenticateController@SetUserDetails'));

Route::get('/test-image-resize', 'AuthenticateController@testImageResize');
Route::post('/test-image-resize', 'AuthenticateController@testImageResize');

Route::any('place-order', 'OrderController@placeOrder');
Route::any('vector-art-place-order', 'VectorOrderController@placeOrder');


Route::group(array('middleware' => 'guest'), function() {
    Route::any('login', array('uses' => 'AuthenticateController@index'));
    Route::any('register', array('uses' => 'AuthenticateController@register'));
    Route::any('forgot-password', array('uses' => 'AuthenticateController@forgotPassword'));
    Route::post('login', array('uses' => 'AuthenticateController@login'));
    Route::any('signup', array('uses' => 'AuthenticateController@signup'));
    Route::any('load-page/{page?}', array('uses' => 'AuthenticateController@loadPage'));
    Route::any('forgot-password', array('uses' => 'AuthenticateController@forgotPassword'));
    Route::any('login/{driver}', array('uses' => 'SocialAuthController@redirectToProvider'));
    Route::any('login/{driver}/callback', array('uses' => 'SocialAuthController@handleProviderCallback'));
    Route::any('login/set/{tz}', array('uses' => 'AuthenticateController@setSession'));
});
Route::any('reset-password/{code}', array('uses' => 'AuthenticateController@resetPassword'));


Route::group(array('middleware' => 'auth'), function() {
    Route::get('dashboard', array('uses' => 'AuthenticateController@dashboard'));
    Route::any('feedback/answer', array('uses' => 'AuthenticateController@feedbackAnswer'));
    Route::any('test', array('uses' => 'AuthenticateController@test'));
    Route::get('logout', array('uses' => 'AuthenticateController@logout'));
    Route::any('my-account', array('uses' => 'AuthenticateController@myAccount'));
    Route::any('save-card', array('uses' => 'AuthenticateController@saveCard'));
    Route::any('retry-payment/{card_id?}', array('uses' => 'AuthenticateController@retryPayment'));
    Route::get('my-account/stripe-intent', 'AuthenticateController@stripeIntent');
    Route::any('my-account/remove-card/{id}', array('uses' => 'AuthenticateController@removeCard'));
    Route::any('my-account/edit-card/{id?}', array('uses' => 'AuthenticateController@editCard'));
    Route::any('my-account/mark-card-as-default/{id}', array('uses' => 'AuthenticateController@markCardAsDefault'));
    Route::any('send-verification-email/{type?}', array('uses' => 'AuthenticateController@sendVerificationEmail'));
    Route::any('edit-account', array('uses' => 'AuthenticateController@editAccount'));
    Route::any('sewout-price', 'AuthenticateController@getSewOutPrice');
    Route::any('sewout-price-check', 'AuthenticateController@checkSewOutPrice');
    Route::any('check-sewout', 'AuthenticateController@checkSewOut');
    Route::get('/sample-art-download-response/{id}', array('uses' => 'ArtSamplesController@sampleArtDownloadResponse'));
    Route::get('/sample-art-download-cancel', array('uses' => 'ArtSamplesController@sampleArtDownloadCancel'));
    Route::get('test_ip/{ip?}', array('uses' => 'AuthenticateController@testIpLocation'));
    Route::any('check-default-card', 'AuthenticateController@checkDefaultCard');
    Route::any('change-email', 'AuthenticateController@changeEmail');

    // For Embroidery orders
    Route::any('test-sendpulse-email', 'OrderController@testEmail');
    Route::any('test-mailgun-email', 'OrderController@testEmailMailgun');
    Route::any('test-mailgun-list', 'OrderController@mailingList');
    Route::any('pdf-to-image', 'OrderController@testPDFtoImage');
//    Route::any('place-order', 'OrderController@placeOrder');
    Route::any('new-place-order', 'OrderController@newPlaceOrder');
    Route::any('order-lock-unlock', 'OrderController@orderLockUnlock');
    Route::any('save-order/{status?}', 'OrderController@saveFreeOrder');

    Route::any('mailbox-form', 'OrderController@mailboxForm');

    Route::any('save-cards-account', 'OrderController@saveCardsAccount');
    Route::get('save-cards-account/stripe-intent', 'AuthenticateController@stripeIntent');
    Route::any('save-cards-account/remove-card/{id}', array('uses' => 'AuthenticateController@saveremoveCard'));
    Route::any('change-password', 'OrderController@changePassword');
    Route::any('change-old-password', 'AuthenticateController@changeOldPassword');

    Route::any('order-reports-account/{download?}', 'OrderController@orderReportsAccount');
    Route::any('payment-details', 'OrderController@paymentDetails');
    Route::any('order/payment-invoice-list-ajax', 'OrderController@anyPaymentInvoiceListAjax');
    Route::any('notification-settings-account', 'OrderController@notificationSettingsAccount');
    Route::any('notification-settings-account/{name}', 'OrderController@changeNotificationSetting');

    Route::any('invoice/{order_id}/{download?}', 'OrderController@invoiceIndividualDetails');
    Route::any('invoice-group-details', 'OrderController@invoiceGroupDetails');
    Route::any('new-order-details', 'OrderController@newOrderDetails');

    Route::get('get-a-quote', 'OrderController@getAQuote');
//    Route::any('vector-art-place-order', 'VectorOrderController@placeOrder');
    Route::get('vector-art-get-a-quote', 'VectorOrderController@getAQuote');
    Route::get('place-order-after-login', 'OrderController@placeOrderAfterLogin');
    Route::get('orders/{order_id?}', 'OrderController@myOrders');
    Route::any('order/search-order/{order_id?}', 'OrderController@myOrdersAjax');
    Route::any('order/order-detail-ajax', 'OrderController@orderDetailAjax');
    Route::any('order/order-image-carousel-ajax', 'OrderController@orderImageCarouselAjax');
    Route::any('order/quote-image-carousel-ajax', 'OrderController@quoteImageCarouselAjax');
    Route::any('order/get-orders/{status?}', 'OrderController@getOrderAjaxData');
    Route::any('order/get-updated-quote-details/{status?}', 'OrderController@getUpdatedQuoteDetails');
    Route::any('order/dashboard-list-ajax', 'OrderController@anyDashboardListOrderAjax');
    Route::any('order/order-monthly-payment', 'OrderController@OrderMonthlyPayment');
    Route::get('order/{order_id}', 'OrderController@orderDetails');
    Route::any('order/edit/{order_id}', 'OrderController@editOrder');
    Route::any('order/cancel/{order_id}', 'OrderController@deleteOrder');
    Route::any('order/restore/{order_id}', 'OrderController@RestoreOrder');
    Route::any('order/additional-cost-approved/{order_id}', 'OrderController@additionalCostApproved');
    Route::post('order/save-comment', 'OrderController@saveComment');
    Route::get('order/payment/{order_id}/{sewout?}', 'OrderController@orderPayment');
    Route::get('order/payment-response/{order_id}', 'OrderController@paymentResponse');
    Route::get('order/payment-cancel/{order_id}', 'OrderController@paymentCancel');
    Route::get('order/download-design/{order_id}', 'OrderController@downloadDesign');
//    Route::get('order/reopen-order/{order_id}', 'OrderController@reopenOrder');
    Route::post('order/reopen-order', 'OrderController@reopenOrder');
    Route::any('order/payment-method/{order_id?}', 'OrderController@paymentMethod');
    Route::post('order/stripe-payment/{order_id}', 'OrderController@stripePayment');
    Route::get('order/stripe-intent/{order_id}/{card_id?}/{coupon?}', 'OrderController@stripeIntent');
    Route::any('order/stripe-card', 'OrderController@stripeSavedCardValidation');
    Route::post('order/get-application', 'OrderController@getApplicationByType');
    Route::get('order/get-files-details/{order_id}', 'OrderController@getFilesDetails');
    Route::get('order/get-quotation-details/{order_id}', 'OrderController@getQuotationDetails');


    // For Embroidery quotations
    Route::get('quotations', 'OrderController@myQuotations');
    Route::any('quotation/get-quotations', 'OrderController@getQuoteAjaxData');
    Route::any('order/get-quotes', 'OrderController@myQuotationAjax');
    Route::get('quotation/{order_id}', 'OrderController@quotationDetail');
    Route::get('quote-generate-as-order/{order_id}', 'OrderController@quoteGenerateAsOrder');
    Route::any('quotation/edit/{order_id}', 'OrderController@editQuote');


    //For vector art orders
    Route::get('vector-place-order-after-login', 'VectorOrderController@placeOrderAfterLogin');
//    Route::get('vector-art-orders', 'VectorOrderController@myOrders');
//    Route::get('vector-art-order/{order_id}', 'VectorOrderController@orderDetails');
//    Route::any('vector-art-order/edit/{order_id}', 'VectorOrderController@editOrder');
//    Route::any('vector-art-order/additional-cost-approved/{order_id}', 'VectorOrderController@additionalCostApproved');
//    Route::post('vector-art-order/save-comment', 'VectorOrderController@saveComment');
//    Route::get('vector-art-order/payment/{order_id}', 'VectorOrderController@orderPayment');
//    Route::get('vector-art-order/payment-response/{order_id}', 'VectorOrderController@paymentResponse');
//    Route::get('vector-art-order/payment-cancel/{order_id}', 'VectorOrderController@paymentCancel');
//    Route::get('vector-art-order/download-design/{order_id}', 'VectorOrderController@downloadDesign');
//    Route::get('vector-art-order/reopen-order/{order_id}', 'VectorOrderController@reopenOrder');
//    Route::get('vector-art-order/payment-method/{order_id}', 'VectorOrderController@paymentMethod');
//    Route::post('vector-art-order/stripe-payment/{order_id}', 'VectorOrderController@stripePayment');
    // For vector art quotations
//    Route::get('vector-art-quotations', 'VectorOrderController@myQuotations');
//    Route::get('vector-art-quotation/{order_id}', 'VectorOrderController@quotationDetail');
//    Route::get('vector-art-quote/generate-as-order/{order_id}', 'VectorOrderController@quoteGenerateAsOrder');
//    Route::any('vector-art-quotation/edit/{order_id}', 'VectorOrderController@editQuote');

    Route::post('header-notifications', 'AuthenticateController@getNotifications');
    Route::post('notifications/mark-all', 'AuthenticateController@MarkAllRead');
    Route::get('notifications/mark-payment-notification/{id}', 'AuthenticateController@MarkPaymentNotification');
    Route::any('notification-session', 'AuthenticateController@notificationSession');
    Route::any('get-notification-order', 'OrderController@getNotificationOrder');
    Route::get('notifications', 'NotificationsController@index');
    Route::any('notifications/list-ajax', 'NotificationsController@anyListAjax');
    Route::any('notifications/get-notifications', 'NotificationsController@getNotificationAjaxData');
});

Route::post('order/get-latest-chat', 'OrderController@getLatestChat');
Route::post('vector-art-order/get-latest-chat', 'VectorOrderController@getLatestChat');

Route::get('/{page?}', array('uses' => 'HomeController@indexPage'));
Route::group(array('prefix' => ADMIN_PATH, 'middleware' => 'guest.admin'), function() {
    Route::any('/', array('uses' => 'Admin\AuthenticateController@index'));
    Route::any('login', array('uses' => 'Admin\AuthenticateController@index'));
    Route::post('/form-admin-login', array(
        'as' => 'form-admin-login',
        'uses' => 'Admin\AuthenticateController@index'
    ));
    Route::post('/form-admin-forgot', array(
        'as' => 'form-admin-forgot',
        'uses' => 'Admin\AuthenticateController@forgot_password'
    ));
    Route::any('/reset-password/{code}', array('as' => 'reset-password', 'uses' => 'Admin\AuthenticateController@reset_password'));
    Route::any('/login-as-admin-user/{id}', array('uses' => 'Admin\AuthenticateController@loginAsAdminUser'), function() {
        return response('hi');
    });
});

Route::group(array('prefix' => ADMIN_PATH, 'middleware' => 'auth.admin'), function() {
    Route::get('send_notification', array('uses' => 'Admin\AuthenticateController@sendNotification'));

    Route::any('new_design', 'Admin\AuthenticateController@new_design');
    Route::any('dashboard', 'Admin\AuthenticateController@dashboard');
    Route::any('my_profile', 'Admin\AuthenticateController@my_profile');
    Route::get('logout', 'Admin\AuthenticateController@logout');
    Route::get('hours-logout', 'Admin\AuthenticateController@hoursLogout');
    Route::get('view-image/{path}/{image}', 'Admin\AuthenticateController@viewImage');
    Route::get('download-file/{path}/{image}', 'Admin\AuthenticateController@downloadFile');

    Route::post('search-order', 'Admin\AuthenticateController@searchOrder');
    Route::any('resend-completed-order-email', 'Admin\OrdersController@resendCompleteOrderEmail');
    Route::any('search-customer', 'Admin\AuthenticateController@searchCustomer');
    Route::any('get_tracker_log', 'Admin\AuthenticateController@getTrackerLog');

    /* Users */
    Route::any('users', 'Admin\AdminUserController@getIndex');
    Route::any('users/list-ajax', 'Admin\AdminUserController@anyListAjax');
    Route::any('users/add', 'Admin\AdminUserController@anyAdd');
    Route::any('users/edit/{id}', 'Admin\AdminUserController@anyEdit');
    Route::any('users/delete/{id}', 'Admin\AdminUserController@getDelete');
    Route::any('users/bulk-action', 'Admin\AdminUserController@postBulkAction');
    Route::any('users/edit-status/{id}', 'Admin\AdminUserController@editStatus');
//    Route::any('users/login-as-admin-user/{id}',array('uses' => 'Admin\AdminUserController@loginAsAdminUser'));


    /* CMS Pages */
    Route::get('cms-pages', 'Admin\CMSPagesController@getIndex');
    Route::any('cms-pages/list-ajax', 'Admin\CMSPagesController@anyListAjax');
    Route::any('cms-pages/add', 'Admin\CMSPagesController@anyAdd');
    Route::any('cms-pages/edit/{id}', 'Admin\CMSPagesController@anyEdit');
    Route::any('cms-pages/view/{id}', 'Admin\CMSPagesController@anyView');
    Route::any('cms-pages/delete/{id}', 'Admin\CMSPagesController@anyDelete');
    //  Route::any('cms-pages/export-to-excel','Admin\CMSPagesController@anyExportToExcel');
    Route::post('cms-pages/check-slug-exists', 'Admin\CMSPagesController@postCheckSlugExists');
    Route::any('cms-pages/edit-status/{id}', 'Admin\CMSPagesController@editStatus');


    /* Customers */
    Route::any('customers', 'Admin\CustomersController@getIndex');
    Route::get('customer/add', 'Admin\CustomersController@create');
    Route::post('customer/store', 'Admin\CustomersController@store');
    Route::any('customers/list-ajax', 'Admin\CustomersController@anyListAjax');
    Route::any('customer/edit/{id}', 'Admin\CustomersController@anyEdit');
    Route::get('customer/view/{id}', 'Admin\CustomersController@getView');
    Route::any('customer/delete/{id}', 'Admin\CustomersController@getDelete');
    Route::any('customer/archive/{id}', 'Admin\CustomersController@anyArchive');
    Route::any('customer/restore/{id}', 'Admin\CustomersController@anyRestore');
    Route::any('customer/change-customer-level/{id}', 'Admin\CustomersController@changeCustomerLevel');
    Route::any('customer/archived', 'Admin\CustomersController@getArchived');
    Route::any('customer/archived-list-ajax', 'Admin\CustomersController@anyArchivedListAjax');
    Route::any('customer/bulk-action', 'Admin\CustomersController@postBulkAction');
    Route::any('customer/allow-monthly-payment/{id}', 'Admin\CustomersController@allowMonthlyPayment');
    Route::any('customer/cancel-monthly-payment/{id}', 'Admin\CustomersController@cancelMonthlyPayment');
    Route::any('customer/order-monthly-payment/{cust_id?}', 'Admin\CustomersController@OrderMonthlyPayment');
    Route::get('customers/find-customer', 'Admin\CustomersController@findCustomer');
    Route::get('customers/getCustomer/{id}', 'Admin\CustomersController@getCustomer');
    Route::get('customers/login-as-customer/{id}', 'Admin\CustomersController@loginAsCustomer');
    Route::any('customers/edit-status/{id}', 'Admin\CustomersController@editStatus');
    Route::any('customers/reset-password', 'Admin\CustomersController@resetPassword');
    Route::any('customers/customer-invoice/{id?}/{invoice?}', 'Admin\CustomersController@getInvoiceListAjax');
    Route::any('customers/customer-group-invoice/{id?}', 'Admin\CustomersController@getGroupInvoiceListAjax');
    Route::any('customers/customer-monthly-invoice/{id?}/{invoice?}', 'Admin\CustomersController@getMonthlyInvoiceListAjax');
    Route::get('customers/monthly-invoice-order/{id}', 'Admin\CustomersController@getMonthlyInvoiceOrder');
    Route::any('customers/monthly-billing-order', 'Admin\CustomersController@getMonthlyBillingOrder');
    Route::get('customers/monthly-invoice-order-price/{id}', 'Admin\CustomersController@getInvoiceOrderPrice');
    Route::any('customer/refund-monthly-payment/{id}', 'Admin\CustomersController@refundMonthlyPayment');
    Route::any('single-invoice/{order_id}/{download?}', 'Admin\CustomersController@invoiceIndividual');
    Route::any('group-invoice/{customer_id?}/{invoice_id?}/{download?}', 'Admin\CustomersController@groupInvoice');
    Route::any('customers/order-list-ajax/{customer_id?}', 'Admin\CustomersController@anyOrderListAjax');
    Route::any('login/set/{tz}', array('uses' => 'Admin\CustomersController@setSession'));
    Route::any('customer/order-reports/{download?}', 'Admin\CustomersController@orderReportsAccount');
    Route::any('customers/sewout-settings/{field?}', 'Admin\CustomersController@changeSewoutSetting');
    Route::any('customers/auto-canceled-settings/{id}/{email_sent?}', 'Admin\CustomersController@autoCanceledLimitSetting');
    Route::any('customers/generate-login-link/{id}', 'Admin\CustomersController@generateLoginLink');
    Route::any('customers/generate-login-link-for-all', 'Admin\CustomersController@generateLoginLinkForAll');

    // Applications
    Route::any('order-applications', 'Admin\OrderApplicationsController@getIndex');
    Route::any('order-applications/list-ajax', 'Admin\OrderApplicationsController@anyListAjax');
    Route::any('order-applications/add', 'Admin\OrderApplicationsController@create');
    Route::post('order-applications/store', 'Admin\OrderApplicationsController@store');
    Route::any('order-applications/edit/{id}', 'Admin\OrderApplicationsController@anyEdit');
    Route::any('order-applications/delete/{id}', 'Admin\OrderApplicationsController@getDelete');
    Route::any('order-applications/bulk-action', 'Admin\OrderApplicationsController@postBulkAction');
    Route::any('order-applications/edit-status/{id}', 'Admin\OrderApplicationsController@editStatus');
    Route::any('order-application/remove-upload-image', 'Admin\OrderApplicationsController@removeUploadImage');

    // Turnaround
    Route::any('order-turnaround', 'Admin\OrderTurnaroundController@getIndex');
    Route::any('order-turnaround/list-ajax', 'Admin\OrderTurnaroundController@anyListAjax');
    Route::any('order-turnaround/add', 'Admin\OrderTurnaroundController@create');
    Route::post('order-turnaround/store', 'Admin\OrderTurnaroundController@store');
    Route::any('order-turnaround/edit/{id}', 'Admin\OrderTurnaroundController@anyEdit');
    Route::any('order-turnaround/delete/{id}', 'Admin\OrderTurnaroundController@getDelete');
    Route::any('order-turnaround/bulk-action', 'Admin\OrderTurnaroundController@postBulkAction');
    Route::any('order-turnaround/edit-status/{id}', 'Admin\OrderTurnaroundController@editStatus');

    // Stich File
    Route::any('order-stitch-file', 'Admin\OrderStitchController@getIndex');
    Route::any('order-stitch-file/list-ajax', 'Admin\OrderStitchController@anyListAjax');
    Route::any('order-stitch-file/add', 'Admin\OrderStitchController@create');
    Route::post('order-stitch-file/store', 'Admin\OrderStitchController@store');
    Route::any('order-stitch-file/edit/{id}', 'Admin\OrderStitchController@anyEdit');
    Route::any('order-stitch-file/delete/{id}', 'Admin\OrderStitchController@getDelete');
    Route::any('order-stitch-file/bulk-action', 'Admin\OrderStitchController@postBulkAction');
    Route::any('order-stitch-file/edit-status/{id}', 'Admin\OrderStitchController@editStatus');

    // Thread File
    Route::any('order-thread', 'Admin\OrderThreadController@getIndex');
    Route::any('order-thread/list-ajax', 'Admin\OrderThreadController@anyListAjax');
    Route::any('order-thread/add', 'Admin\OrderThreadController@create');
    Route::post('order-thread/store', 'Admin\OrderThreadController@store');
    Route::any('order-thread/edit/{id}', 'Admin\OrderThreadController@anyEdit');
    Route::any('order-thread/delete/{id}', 'Admin\OrderThreadController@getDelete');
    Route::any('order-thread/bulk-action', 'Admin\OrderThreadController@postBulkAction');
    Route::any('order-thread/edit-status/{id}', 'Admin\OrderThreadController@editStatus');

    // Fabrics File
    Route::any('order-fabric', 'Admin\OrderFabricController@getIndex');
    Route::any('order-fabric/list-ajax', 'Admin\OrderFabricController@anyListAjax');
    Route::any('order-fabric/add', 'Admin\OrderFabricController@create');
    Route::post('order-fabric/store', 'Admin\OrderFabricController@store');
    Route::any('order-fabric/edit/{id}', 'Admin\OrderFabricController@anyEdit');
    Route::any('order-fabric/delete/{id}', 'Admin\OrderFabricController@getDelete');
    Route::any('order-fabric/bulk-action', 'Admin\OrderFabricController@postBulkAction');
    Route::any('order-fabric/edit-status/{id}', 'Admin\OrderFabricController@editStatus');

    //Important Notes
    Route::any('order-important-notes', 'Admin\OrderImportantNotesController@getIndex');
    Route::any('order-important-notes/list-ajax', 'Admin\OrderImportantNotesController@anyListAjax');
    Route::any('order-important-notes/add', 'Admin\OrderImportantNotesController@create');
    Route::post('order-important-notes/store', 'Admin\OrderImportantNotesController@store');
    Route::any('order-important-notes/edit/{id}', 'Admin\OrderImportantNotesController@anyEdit');
    Route::any('order-important-notes/delete/{id}', 'Admin\OrderImportantNotesController@getDelete');
    Route::any('order-important-notes/bulk-action', 'Admin\OrderImportantNotesController@postBulkAction');
    Route::any('order-important-notes/edit-status/{id}', 'Admin\OrderImportantNotesController@editStatus');

    //Format
    Route::any('order-format', 'Admin\OrderFormatController@getIndex');
    Route::any('order-format/list-ajax', 'Admin\OrderFormatController@anyListAjax');
    Route::any('order-format/add', 'Admin\OrderFormatController@create');
    Route::post('order-format/store', 'Admin\OrderFormatController@store');
    Route::any('order-format/edit/{id}', 'Admin\OrderFormatController@anyEdit');
    Route::any('order-format/delete/{id}', 'Admin\OrderFormatController@getDelete');
    Route::any('order-format/bulk-action', 'Admin\OrderFormatController@postBulkAction');
    Route::any('order-format/edit-status/{id}', 'Admin\OrderFormatController@editStatus');

    //Order Updates
    Route::any('order-updates', 'Admin\OrderUpdatesController@getIndex');
    Route::any('order-updates/list-ajax', 'Admin\OrderUpdatesController@anyListAjax');
    Route::any('order-updates/add', 'Admin\OrderUpdatesController@create');
    Route::post('order-updates/store', 'Admin\OrderUpdatesController@store');
    Route::any('order-updates/edit/{id}', 'Admin\OrderUpdatesController@anyEdit');
    Route::any('order-updates/delete/{id}', 'Admin\OrderUpdatesController@getDelete');
    Route::any('order-updates/bulk-action', 'Admin\OrderUpdatesController@postBulkAction');
    Route::any('order-updates/edit-status/{id}', 'Admin\OrderUpdatesController@editStatus');

    // Testimonials
    Route::any('customer-testimonials', 'Admin\TestimonialsController@getIndex');
    Route::any('customer-testimonials/list-ajax', 'Admin\TestimonialsController@anyListAjax');
    Route::any('customer-testimonials/add', 'Admin\TestimonialsController@create');
    Route::post('customer-testimonials/store', 'Admin\TestimonialsController@store');
    Route::any('customer-testimonials/edit/{id}', 'Admin\TestimonialsController@anyEdit');
    Route::any('customer-testimonials/delete/{id}', 'Admin\TestimonialsController@getDelete');
    Route::any('customer-testimonials/bulk-action', 'Admin\TestimonialsController@postBulkAction');
    Route::any('customer-testimonials/edit-status/{id}', 'Admin\TestimonialsController@editStatus');
    Route::post('customer-testimonials/remove-upload-image', 'Admin\TestimonialsController@removeUploadImage');
    Route::any('customer-testimonials/get-message', 'Admin\TestimonialsController@getMessage');

    // News
    Route::any('news', 'Admin\NewsController@getIndex');
    Route::any('news/list-ajax', 'Admin\NewsController@anyListAjax');
    Route::any('news/archived', 'Admin\NewsController@getArchived');
    Route::any('news/archived-list-ajax', 'Admin\NewsController@anyArchivedListAjax');
    Route::any('news/add', 'Admin\NewsController@create');
    Route::post('news/store', 'Admin\NewsController@anyAdd');
    Route::any('news/edit/{id}', 'Admin\NewsController@anyEdit');
    Route::any('news/delete/{id}', 'Admin\NewsController@getDelete');
    Route::any('news/archive/{id}', 'Admin\NewsController@anyArchive');
    Route::any('news/restore/{id}', 'Admin\NewsController@anyRestore');
    Route::any('news/bulk-action', 'Admin\NewsController@postBulkAction');
    Route::any('news/edit-status/{id}', 'Admin\NewsController@editStatus');
    Route::post('news/remove-upload-image', 'Admin\NewsController@removeUploadImage');
    Route::any('news/get-message', 'Admin\NewsController@getMessage');

    // Feedback
    Route::any('feedback', 'Admin\FeedbackController@getIndex');
    Route::any('feedback/list-ajax', 'Admin\FeedbackController@anyListAjax');
    Route::any('feedback/archived', 'Admin\FeedbackController@getArchived');
    Route::any('feedback/archived-list-ajax', 'Admin\FeedbackController@anyArchivedListAjax');
    Route::any('feedback/answer/list-ajax/{id?}', 'Admin\FeedbackController@anyAnswerListAjax');
    Route::any('feedback/add', 'Admin\FeedbackController@anyEdit');
    Route::any('feedback/edit/{id?}', 'Admin\FeedbackController@anyEdit');
    Route::any('feedback/answer/{id?}', 'Admin\FeedbackController@getAnswer');
    Route::any('feedback/delete/{id}', 'Admin\FeedbackController@anyDelete');
    Route::any('feedback/archive/{id}', 'Admin\FeedbackController@anyArchive');
    Route::any('feedback/restore/{id}', 'Admin\FeedbackController@anyRestore');
    Route::any('feedback/bulk-action', 'Admin\FeedbackController@postBulkAction');
    Route::any('feedback/edit-status/{id}', 'Admin\FeedbackController@editStatus');
    Route::any('feedback/answer/edit-status/{id}', 'Admin\FeedbackController@editStatusAnswer');
    Route::post('feedback/remove-upload-image', 'Admin\FeedbackController@removeUploadImage');
    Route::any('feedback/get-customers', 'Admin\FeedbackController@getMessageCustomers');
    Route::any('feedback/change-expiry-date/{id}', 'Admin\feedbackController@changeExpiryDate');

    //Order Notifications
    Route::any('order-notifications', 'Admin\OrderNotificationsController@getIndex');
    Route::any('order-notifications/list-ajax', 'Admin\OrderNotificationsController@anyListAjax');
    Route::any('order-notifications/add', 'Admin\OrderNotificationsController@create');
    Route::post('order-notifications/store', 'Admin\OrderNotificationsController@store');
    Route::any('order-notifications/edit/{id}', 'Admin\OrderNotificationsController@anyEdit');
    Route::any('order-notifications/delete/{id}', 'Admin\OrderNotificationsController@getDelete');
    Route::any('order-notifications/bulk-action', 'Admin\OrderNotificationsController@postBulkAction');
    Route::any('order-notifications/edit-status/{id}', 'Admin\OrderNotificationsController@editStatus');

    // Design category
    Route::any('design-category', 'Admin\DesignCategoryController@getIndex');
    Route::any('design-category/list-ajax', 'Admin\DesignCategoryController@anyListAjax');
    Route::any('design-category/add', 'Admin\DesignCategoryController@create');
    Route::post('design-category/store', 'Admin\DesignCategoryController@store');
    Route::any('design-category/edit/{id}', 'Admin\DesignCategoryController@anyEdit');
    Route::any('design-category/delete/{id}', 'Admin\DesignCategoryController@getDelete');
    Route::any('design-category/bulk-action', 'Admin\DesignCategoryController@postBulkAction');
    Route::any('design-category/edit-status/{id}', 'Admin\DesignCategoryController@editStatus');

    // Design category
    Route::any('design-file-type', 'Admin\DesignFileTypeController@getIndex');
    Route::any('design-file-type/list-ajax', 'Admin\DesignFileTypeController@anyListAjax');
    Route::any('design-file-type/add', 'Admin\DesignFileTypeController@create');
    Route::any('design-file-type/get-list', 'Admin\DesignFileTypeController@getList');
    Route::post('design-file-type/store', 'Admin\DesignFileTypeController@store');
    Route::any('design-file-type/edit/{id}', 'Admin\DesignFileTypeController@anyEdit');
    Route::any('design-file-type/delete/{id}', 'Admin\DesignFileTypeController@getDelete');
    Route::any('design-file-type/edit-status/{id}', 'Admin\DesignFileTypeController@editStatus');


    // For Admin Embroidery orders
    Route::any('order/start', 'Admin\OrdersController@timerStart');
    Route::any('order/break', 'Admin\OrdersController@timerBreak');
    Route::any('order/resume', 'Admin\OrdersController@timerResume');
    Route::any('order/get_pause_order', 'Admin\OrdersController@getPauseOrder');
    Route::any('order/get_inprogress_order', 'Admin\OrdersController@getInProgressOrderCount');
    Route::any('order/stop', 'Admin\OrdersController@timerStop');
    Route::any('order/edit-chat', 'Admin\OrdersController@editChatMessage');
    Route::any('order/cancel-assigned-user', 'Admin\OrdersController@cancelAssignedUser');
    Route::any('order/designer-chat-read/{from?}', 'Admin\OrdersController@designerChatRead');
    Route::any('orders/place-order/{request_type}', 'Admin\OrdersController@placeOrder');
    Route::any('orders/place-complete-order', 'Admin\OrdersController@placeCompleteOrder');
    Route::any('orders/list-ajax/{customer_id?}', 'Admin\OrdersController@anyListAjax');
    Route::any('orders/list-ajax/{status?}/{id?}', 'Admin\OrdersController@anyListAjax');
    Route::any('orders/refund-amount/{id?}', 'Admin\OrdersController@orderPaymentRefund');
    Route::any('orders/dashboard-list-ajax/{status?}', 'Admin\OrdersController@anyDashboardListAjax');
    Route::any('orders/customer-unpaid-orders/{cid?}', 'Admin\OrdersController@anyUnpaidListAjax');
    Route::any('order/edit/{id}', 'Admin\OrdersController@anyEdit');
    Route::get('order/detail/{id}/{from?}', 'Admin\OrdersController@orderDetail');
    Route::any('order/delete/{id}', 'Admin\OrdersController@anyDelete');
    Route::any('order/restore/{id}', 'Admin\OrdersController@anyRestore');
    Route::any('order/restoredetail/{id}', 'Admin\OrdersController@detailAnyRestore')->name('restore');
    Route::post('order/assign-designer', 'Admin\OrdersController@assignDesigner');
    Route::post('order/assign-edit-designer', 'Admin\OrdersController@assignEditDesigner');
    Route::post('order/add-additional-cost', 'Admin\OrdersController@addAdditionalCost');
    Route::post('order/update-estimated-price', 'Admin\OrdersController@updateEstimatedPrice');
    Route::post('order/update-private-note', 'Admin\OrdersController@updatePrivateNote');
    Route::any('order/upload-designer-files', 'Admin\OrdersController@uploadDesignerFiles');
    Route::any('order/upload-digitizer-files', 'Admin\OrdersController@uploadDigitizerFiles');
    Route::post('order/upload-new-files', 'Admin\OrdersController@uploadNewDesignerFiles');
    Route::get('order/download/{fileType?}/{order_id?}', 'Admin\OrdersController@downloadOrderFile');
    Route::any('order/design-check/{status}/{order_id}', 'Admin\OrdersController@approvedDesign');
    Route::any('order/allow-without-payment/{status}/{order_id}', 'Admin\OrdersController@allowWithoutPayment');
    Route::post('order/remove-upload-image', 'Admin\OrdersController@removeUploadImage');
    Route::post('order/change-upload-image-status', 'Admin\OrdersController@changeUploadImageStatus');
    Route::any('order/upload-file-validation', 'Admin\OrdersController@UploadFileValidation');
//    Route::get('order/reopen-order/{order_id}', 'Admin\OrdersController@reopenOrder');
    Route::post('order/reopen-order', 'Admin\OrdersController@reopenOrder');
    Route::any('order/cancel-reopen-order/{order_id}', 'Admin\OrdersController@cancelReopenOrder');
    Route::get('order/upfront-payment/{type}/{order_id}', 'Admin\OrdersController@requiredUpfrontPayment');
    Route::post('order/send-comment', 'Admin\OrdersController@sendComment');
    Route::get('order/additional-cost-approved/{order_id}', 'Admin\OrdersController@additionalCostApproved');
    Route::any('order-logs/get-message', 'Admin\OrdersController@getOrderLogMessage');
    Route::post('order/admin-upload-read', 'Admin\OrdersController@uploadMarkAsRead');
    Route::post('get-search-customer', 'Admin\OrdersController@getSearchCustomers');
    Route::post('order/stop-order-tracker/{id}', 'Admin\OrdersController@stopOrderTracker');
    Route::post('order/start-order-tracker/{id}/{downloaded?}', 'Admin\OrdersController@startOrderTracker');
    Route::post('order/stop-order-tracker-indivisual/{id}', 'Admin\OrdersController@stopOrderTrackerIndivisual');
    Route::any('order/send-completed-email/{order_id}', 'Admin\OrdersController@sendCompletedEmail');
    Route::any('orders/archive/{id}', 'Admin\OrdersController@anyArchive');
    Route::any('orders/restore-archived/{id}', 'Admin\OrdersController@anyArchivedRestore');
    Route::any('promocode/remove/{id}', 'Admin\OrdersController@removePromocodes');
    Route::any('promocode/add', 'Admin\OrdersController@addPromocodes');

    Route::any('order/copy-order-detail/{id}', 'Admin\OrdersController@orderDetailCopy');
    Route::get('order/change-status-in-process/{order_id}', 'Admin\OrdersController@changeStatusInProcess');
    Route::any('orders/{field?}/{id?}', 'Admin\OrdersController@getIndex');
    Route::any('quote-generate-as-order/{order_id}', 'Admin\OrdersController@quoteGenerateAsOrder');
    Route::post('email-send-to-customer', 'Admin\OrdersController@emailSendToCustomer');
    Route::any('order/test-data', 'Admin\OrdersController@testAddData');
    Route::any('order/put_on_hold/{id}', 'Admin\OrdersController@putOnHold');
    Route::any('order/put_on_unhold/{id}', 'Admin\OrdersController@putOnUnHold');

    Route::any('order/change-design-bg-status/{order_id}', 'Admin\OrdersController@changeDesignBgStatus');
    Route::any('order/insert-files-in-logs', 'Admin\OrdersController@insertFilesInLogs');

    // For Admin Vector art Orders
    Route::any('vector-art-orders/list-ajax/{customer_id?}', 'Admin\VectorOrdersController@anyListAjax');
    Route::any('vector-art-order/edit/{id}', 'Admin\VectorOrdersController@anyEdit');
    Route::get('vector-art-order/detail/{id}', 'Admin\VectorOrdersController@orderDetail');
    Route::any('vector-art-order/delete/{id}', 'Admin\VectorOrdersController@anyDelete');
    Route::post('vector-art-order/assign-designer', 'Admin\VectorOrdersController@assignDesigner');
    Route::post('vector-art-order/add-additional-cost', 'Admin\VectorOrdersController@addAdditionalCost');
    Route::post('vector-art-order/upload-designer-files', 'Admin\VectorOrdersController@uploadDesignerFiles');
    Route::get('vector-art-order/download/{fileType?}/{order_id?}', 'Admin\VectorOrdersController@downloadOrderFile');
    Route::get('vector-art-order/design-check/{status}/{order_id}', 'Admin\VectorOrdersController@approvedDesign');
//    Route::get('vector-art-order/reopen-order/{order_id}', 'Admin\VectorOrdersController@reopenOrder');
    Route::post('vector-art-order/reopen-order', 'Admin\VectorOrdersController@reopenOrder');
    Route::get('vector-art-order/cancel-reopen-order/{order_id}', 'Admin\VectorOrdersController@cancelReopenOrder');
    Route::get('vector-art-order/upfront-payment/{type}/{order_id}', 'Admin\VectorOrdersController@requiredUpfrontPayment');
    Route::post('vector-art-order/send-comment', 'Admin\VectorOrdersController@sendComment');
    Route::get('vector-art-order/additional-cost-approved/{order_id}', 'Admin\VectorOrdersController@additionalCostApproved');
    Route::get('vector-art-order/change-status-in-process/{order_id}', 'Admin\VectorOrdersController@changeStatusInProcess');
    Route::any('vector-art-orders/{field?}/{id?}', 'Admin\VectorOrdersController@getIndex');
    Route::get('vector-art-order/quote-generate-as-order/{order_id}', 'Admin\VectorOrdersController@quoteGenerateAsOrder');


    // For Admin Quotations orders
    Route::any('quotations/list-ajax/{status?}', 'Admin\QuotationsController@anyListAjax');
    Route::any('quotations/dashboard-list-ajax/{status?}', 'Admin\QuotationsController@anyDashboardListAjax');
    Route::any('quotation/edit/{id}', 'Admin\QuotationsController@anyEdit');
    Route::get('quotations/detail/{id}/{from?}', 'Admin\QuotationsController@orderDetail');
    Route::any('quotations/delete/{id}', 'Admin\QuotationsController@anyDelete');
    Route::any('quotations/restore/{id}', 'Admin\QuotationsController@anyRestore');
    Route::post('quotations/assign-designer', 'Admin\QuotationsController@assignDesigner');
    Route::post('quotations/add-additional-cost', 'Admin\QuotationsController@addAdditionalCost');
    Route::post('quotations/upload-designer-files', 'Admin\QuotationsController@uploadDesignerFiles');
    Route::post('quotations/send-updation-mail', 'Admin\QuotationsController@sendUpdateQuotation');
    Route::any('quotations/archive/{id}', 'Admin\QuotationsController@anyArchive');
    Route::any('quotations/restore-archived/{id}', 'Admin\QuotationsController@anyArchivedRestore');
    Route::get('quotations/download/{fileType?}/{order_id?}', 'Admin\QuotationsController@downloadOrderFile');
    Route::any('quotations/{status?}', 'Admin\QuotationsController@getIndex');
    Route::any('quotation/upload-quotations-files', 'Admin\QuotationsController@uploadQuotationFiles');


    // For Admin Vector Quotations orders
    Route::any('vector-art-quotations', 'Admin\VectorQuotationsController@getIndex');
    Route::any('vector-art-quotations/list-ajax', 'Admin\VectorQuotationsController@anyListAjax');
    Route::any('vector-art-quotation/edit/{id}', 'Admin\VectorQuotationsController@anyEdit');
    Route::get('vector-art-quotations/detail/{id}', 'Admin\VectorQuotationsController@orderDetail');
    Route::any('vector-art-quotations/delete/{id}', 'Admin\VectorQuotationsController@anyDelete');
    Route::post('vector-art-quotations/assign-designer', 'Admin\VectorQuotationsController@assignDesigner');
    Route::post('vector-art-quotations/add-additional-cost', 'Admin\VectorQuotationsController@addAdditionalCost');
    Route::post('vector-art-quotations/upload-designer-files', 'Admin\VectorQuotationsController@uploadDesignerFiles');
    Route::get('vector-art-quotations/download/{fileType?}/{order_id?}', 'Admin\VectorQuotationsController@downloadOrderFile');

    Route::get('landing-page', 'Admin\BannersController@getIndex');
    Route::any('landing-page/list-ajax/{status?}', 'Admin\BannersController@anyListAjax');
    Route::any('landing-page/add', 'Admin\BannersController@anyAdd');
    Route::any('landing-page/edit/{id}', 'Admin\BannersController@anyEdit');
    Route::get('landing-page/delete/{id}', 'Admin\BannersController@anyDelete');
    Route::any('landing-page/edit-status/{id}', 'Admin\BannersController@editStatus');
    Route::any('landing-page/count-order', 'Admin\BannersController@countOrder');

    Route::get('login-images', 'Admin\LoginImagesController@getIndex');
    Route::any('login-images/list-ajax', 'Admin\LoginImagesController@anyListAjax');
    Route::any('login-images/add', 'Admin\LoginImagesController@anyAdd');
    Route::any('login-images/add-multiple', 'Admin\LoginImagesController@anyAddMultiple');
    Route::get('login-images/delete/{id}', 'Admin\LoginImagesController@anyDelete');
    Route::any('login-images/edit-status/{id}', 'Admin\LoginImagesController@editStatus');

    Route::any('contact_us', 'Admin\ContactUsController@getIndex');
    Route::any('contact_us/list-ajax', 'Admin\ContactUsController@anyListAjax');
    Route::any('contact_us/reply/{id}', 'Admin\ContactUsController@anyReply');
    Route::any('contact_us/block_ip/{ip}/{id?}', 'Admin\ContactUsController@block_contact_ip');
    Route::any('contact_us/export-to-csv', ['uses' => 'Admin\ContactUsController@anyExportToCsv']);
    Route::any('contact_us/export-to-excel', ['uses' => 'Admin\ContactUsController@anyExportToExcel']);
    Route::any('contact_us/get-message', 'Admin\ContactUsController@getMessage');
    Route::get('contact_us/test_ip/{ip?}', array('uses' => 'Admin\ContactUsController@testContactIpLocation'));

    Route::get('art-samples', 'Admin\ArtSamplesController@getIndex');
    Route::any('art-samples/list-ajax', 'Admin\ArtSamplesController@anyListAjax');
    Route::any('art-samples/add', 'Admin\ArtSamplesController@anyAdd');
    Route::any('art-samples/edit/{id}', 'Admin\ArtSamplesController@anyEdit');
    Route::get('art-samples/delete/{id}', 'Admin\ArtSamplesController@anyDelete');

    Route::get('art-vectors', 'Admin\ArtVectorsController@getIndex');
    Route::any('art-vectors/list-ajax', 'Admin\ArtVectorsController@anyListAjax');
    Route::any('art-vectors/add', 'Admin\ArtVectorsController@anyAdd');
    Route::any('art-vectors/edit/{id}', 'Admin\ArtVectorsController@anyEdit');
    Route::get('art-vectors/delete/{id}', 'Admin\ArtVectorsController@anyDelete');
    Route::any('art-vectors/edit-status/{id}', 'Admin\ArtVectorsController@editStatus');
    Route::any('art-vectors/edit-landing-status/{id}', 'Admin\ArtVectorsController@editLandingPageStatus');
    Route::any('art-vectors/bulk-action', 'Admin\ArtVectorsController@postBulkAction');
    Route::get('sample-orders', 'Admin\SampleOrdersController@getIndex');
    Route::any('sample-orders/list-ajax', 'Admin\SampleOrdersController@anyListAjax');
    Route::get('sample-orders/view/{id}', 'Admin\SampleOrdersController@anyView');
    Route::any('landing-page-art', 'Admin\ArtVectorsController@totalLandingPageArt');
    // Route::any('samples-orders/add','Admin\SampleOrdersController@anyAdd');
    // Route::any('samples-orders/edit/{id}','Admin\SampleOrdersController@anyEdit');
    // Route::get('samples-orders/delete/{id}','Admin\SampleOrdersController@anyDelete');


    Route::get('price', 'Admin\PriceController@getIndex');
    Route::any('price/list-ajax', 'Admin\PriceController@anyListAjax');
    Route::any('price/add', 'Admin\PriceController@anyAdd');
    Route::any('price/edit/{id}', 'Admin\PriceController@anyEdit');
    Route::get('price/delete/{id}', 'Admin\PriceController@anyDelete');
    Route::any('price/edit-status/{id}', 'Admin\PriceController@editStatus');
    Route::any('price/set-price-dynamically', 'Admin\PriceController@SetPriceDynamically');
    Route::any('price/edit-price/{id}', 'Admin\PriceController@editPrice');
    Route::any('price/edit-sewout-price/{id}', 'Admin\PriceController@editSewoutPrice');

    Route::get('customer-price-settings', 'Admin\CustomerPriceSettingsController@getIndex');
    Route::any('customer-price-settings/list-ajax', 'Admin\CustomerPriceSettingsController@anyListAjax');
    Route::any('customer-price-settings/add', 'Admin\CustomerPriceSettingsController@anyAdd');
    Route::post('customer-price-settings/store', 'Admin\CustomerPriceSettingsController@store');
    Route::any('customer-price-settings/edit/{id}', 'Admin\CustomerPriceSettingsController@anyEdit');
    Route::get('customer-price-settings/delete/{id}', 'Admin\CustomerPriceSettingsController@anyDelete');

    Route::get('design', 'Admin\DesignController@getIndex');
    Route::any('design/list-ajax', 'Admin\DesignController@anyListAjax');
    Route::any('design/add', 'Admin\DesignController@anyAdd');
    Route::any('design/edit/{id}', 'Admin\DesignController@anyEdit');
    Route::get('design/delete/{id}', 'Admin\DesignController@anyDelete');
    Route::any('design/edit-status/{id}', 'Admin\DesignController@editStatus');
    Route::any('design/remove-upload-image', 'Admin\DesignController@removeUploadImage');
    Route::any('design/change-design-price', 'Admin\DesignController@changeDesignPrice');
    Route::any('design/change-design-discount-price', 'Admin\DesignController@changeDesignDiscountPrice');
    Route::any('design/remove-design-discount-price', 'Admin\DesignController@removeDesignDiscountPrice');
    Route::any('design/change-upload-image-status', 'Admin\DesignController@changeUploadImageStatus');
    Route::any('design/get', 'Admin\DesignController@getDetails');

    Route::any('notifications', 'Admin\NotificationsController@getIndex');
    Route::any('notifications/list-ajax/{status?}', 'Admin\NotificationsController@anyListAjax');

    Route::any('chat-notifications', 'Admin\ChatNotificationsController@getIndex');
    Route::any('chat-notifications-sent', 'Admin\ChatNotificationsController@getSentIndex');
    Route::any('chat-notifications/list-ajax/{action?}', 'Admin\ChatNotificationsController@anyListAjax');

    Route::any('requests', 'Admin\RequestIpsController@getIndex');
    Route::any('request-ips/list-ajax', 'Admin\RequestIpsController@anyListAjax');
    Route::post('request-ips/change-status/{status}/{id}', 'Admin\RequestIpsController@changeStatus');
    Route::post('request-ips/check-location/{ip}/{id}', 'Admin\RequestIpsController@checkLocation');

    Route::any('access-countries', 'Admin\AccessCountriesController@getIndex');
    Route::any('access-countries/list-ajax', 'Admin\AccessCountriesController@anyListAjax');
    Route::post('access-countries/store', 'Admin\AccessCountriesController@store');

    /* Site Setting */
    Route::any('site_settings', 'Admin\SiteSettingsController@getIndex');
    Route::any('site_settings/sew-out-status/{id?}', 'Admin\SiteSettingsController@sewOutStatusChanges');
    Route::any('site_settings/social-signin-setting/{name}', 'Admin\SiteSettingsController@changeSocialSinginSetting');
    Route::any('site_settings/notification-settings-account/{name}', 'Admin\SiteSettingsController@changeNotificationSetting');
    Route::any('site_settings/check-password', 'Admin\SiteSettingsController@checkPassword');
    Route::any('site_settings/free-limit-setting', 'Admin\SiteSettingsController@freeLimitSetting');

    Route::any('api_settings', 'Admin\SiteSettingsController@getAPISetting');
    Route::any('paypal_settings', 'Admin\SiteSettingsController@getPayPalAPISetting');

    Route::any('email_template', 'Admin\EmailTemplateController@getIndex');
    Route::any('email_template/list-ajax', 'Admin\EmailTemplateController@anyListAjax');
    Route::any('email_template/add', 'Admin\EmailTemplateController@anyAdd');
    Route::any('email_template/edit/{id}', 'Admin\EmailTemplateController@anyEdit');
    Route::any('email_template/delete/{id}', 'Admin\EmailTemplateController@getDelete');
    Route::any('email_template/bulk-action', 'Admin\EmailTemplateController@postBulkAction');

    Route::get('messages', 'Admin\MessagesController@getIndex');
    Route::any('messages/list-ajax', 'Admin\MessagesController@anyListAjax');
    Route::any('messages/add', 'Admin\MessagesController@anyAdd');
    Route::any('messages/add-default', 'Admin\MessagesController@anyDefaultAdd');
    Route::any('messages/edit-default/{id}', 'Admin\MessagesController@anyDefaultedit');
    Route::any('messages/edit/{id}', 'Admin\MessagesController@anyEdit');
    Route::get('messages/delete/{id}', 'Admin\MessagesController@anyDelete');
    Route::any('messages/edit-status/{id}', 'Admin\MessagesController@editStatus');
    Route::any('message/get-customers', 'Admin\MessagesController@getMessageCustomers');

    Route::get('news', 'Admin\NewsController@getIndex');
    Route::any('news/list-ajax', 'Admin\NewsController@anyListAjax');
    Route::any('news/add', 'Admin\NewsController@anyAdd');
    Route::any('news/add-default', 'Admin\NewsController@anyDefaultAdd');
    Route::any('news/edit-default/{id}', 'Admin\NewsController@anyDefaultedit');
    Route::any('news/edit/{id}', 'Admin\NewsController@anyEdit');
    Route::get('news/delete/{id}', 'Admin\NewsController@anyDelete');
    Route::any('news/edit-status/{id}', 'Admin\NewsController@editStatus');
    Route::any('news/get-customers', 'Admin\NewsController@getMessageCustomers');
    Route::any('news/change-expiry-date/{id}', 'Admin\NewsController@changeExpiryDate');

    Route::get('promocodes', 'Admin\PromocodesController@getIndex');
    Route::any('promocodes/list-ajax', 'Admin\PromocodesController@anyListAjax');
    Route::any('promocodes/list-ajax-sampling', 'Admin\PromocodesController@anyListSamplingAjax');
    Route::any('promocodes/list-ajax-design', 'Admin\PromocodesController@anyListDeisgnAjax');
    Route::any('promocodes/add', 'Admin\PromocodesController@anyAdd');
    Route::any('promocodes/edit/{id}', 'Admin\PromocodesController@anyEdit');
    Route::get('promocodes/delete/{id}', 'Admin\PromocodesController@anyDelete');
    Route::any('promocodes/edit-status/{id}', 'Admin\PromocodesController@editStatus');
    Route::any('promocodes/change-expiry-date/{id}', 'Admin\PromocodesController@changeExpiryDate');
    Route::any('promocodes/get-customers', 'Admin\PromocodesController@getPromocodeCustomers');
    Route::any('promocodes/view/{id}/{type}', 'Admin\PromocodesController@getPromocodeUsed');
    Route::any('promocodes/total-used', 'Admin\PromocodesController@getPromocodeTotal');

    /* Customer Login Logs */
    Route::any('customer-login-logs', 'Admin\CustomerLoginLogsController@getIndex');
    Route::any('customer-login-logs/list-ajax/{cust_id?}', 'Admin\CustomerLoginLogsController@anyListAjax');
    Route::any('customer-login-logs/remove-login-logs/{cust_id?}', 'Admin\CustomerLoginLogsController@removeCustomerLoginLogs');

    /* Admin Login Logs */
    Route::any('admin-login-logs', 'Admin\AdminLoginLogsController@getIndex');
    Route::any('admin-login-logs/list-ajax', 'Admin\AdminLoginLogsController@anyListAjax');


    Route::any('payments', 'Admin\OrderTransactionsController@getIndex');
    Route::any('payments/list-ajax', 'Admin\OrderTransactionsController@anyListAjax');
    Route::any('payments/add', 'Admin\OrderTransactionsController@addPayment');
    Route::any('payments/add-monthly', 'Admin\OrderTransactionsController@addMonthlyPayment');
    Route::get('payments/find-customer', 'Admin\OrderTransactionsController@findCustomer');
    Route::any('payments/customer-order/{id}', 'Admin\OrderTransactionsController@getCustomerOrders');
    Route::any('payments/customer-order-price/{id}', 'Admin\OrderTransactionsController@getCustomerOrdersPrice');
    Route::get('payments/get-customer/{id}', 'Admin\OrderTransactionsController@getCustomer');
    //
    Route::post('header-notifications', 'Admin\AuthenticateController@getNotifications');
    Route::post('notifications/mark-all', 'Admin\AuthenticateController@MarkAllRead');
    Route::post('chat-notifications', 'Admin\AuthenticateController@getChatNotifications');
    Route::post('chat-notifications/mark-all', 'Admin\AuthenticateController@MarkAllReadChat');
    Route::post('contact-notifications', 'Admin\AuthenticateController@getContactNotifications');
    Route::post('request-notifications', 'Admin\AuthenticateController@getRequestNotifications');
    Route::any('contact_us/delete/{id}', 'Admin\ContactUsController@anyDelete');
    Route::get('notifications/mark-payment-notification/{id}', 'Admin\AuthenticateController@MarkPaymentNotification');
    Route::any('start-tracker-for-last-pause-order/{continue?}', 'Admin\AuthenticateController@startTrackerForLastPauseOrder');

    //Support Panel
    Route::any('support-panel/list-ajax', 'Admin\SupportPanelController@anyListAjax');
    Route::any('support-panel/order/detail/{order_id}', 'Admin\SupportPanelController@orderDetail');
    Route::post('support-panel/submit-queries', 'Admin\SupportPanelController@submitQueries');

    //Sewout
    Route::any('sewout', 'Admin\SewoutController@getIndex');
    Route::any('sewout/list-ajax', 'Admin\SewoutController@anyListAjax');
    Route::any('sewout/add', 'Admin\SewoutController@create');
    Route::post('sewout/store', 'Admin\SewoutController@store');
    Route::any('sewout/edit/{id}', 'Admin\SewoutController@anyEdit');
    Route::any('sewout/delete/{id}', 'Admin\SewoutController@anyDelete');
    Route::any('sewout/edit-status/{id}', 'Admin\SewoutController@editStatus');
    Route::any('sewout/get-applications', 'Admin\SewoutController@getSewoutApplication');
    Route::any('sewout/check-sewout', 'Admin\SewoutController@checkSewoutApplication');

    //Sewout Price Settings
    Route::get('sewout-price-settings', 'Admin\SewoutPriceController@getIndex');
    Route::any('sewout-price-settings/list-ajax', 'Admin\SewoutPriceController@anyListAjax');
    Route::any('sewout-price-settings/add', 'Admin\SewoutPriceController@anyAdd');
    Route::post('sewout-price-settings/store', 'Admin\SewoutPriceController@store');
    Route::any('sewout-price-settings/edit/{id}', 'Admin\SewoutPriceController@anyEdit');
    Route::get('sewout-price-settings/delete/{id}', 'Admin\SewoutPriceController@anyDelete');
    Route::any('sewout-price-settings/edit-status/{id}', 'Admin\SewoutPriceController@editStatus');
    Route::any('sewout-price-settings/edit-price/{id}', 'Admin\SewoutPriceController@editPrice');
});

Route::fallback(function() {
    if (auth('admin')->check() && Request::segment(1) == 'admin') {
        return view('admin.authenticate.404');
    }
    $siteSettings = SiteSettings::first();
    return view('errors.404', ['siteSettings' => $siteSettings]);
});
