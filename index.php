<?php
declare(strict_types=1);

// Front controller

require __DIR__ . '/src/bootstrap.php';

use App\Core\Router;

$router = new Router();

// Public routes
$router->get('/', 'DashboardController@index');
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

// Product routes
$router->get('/products', 'ProductController@index');
$router->get('/products/create', 'ProductController@create');
$router->post('/products', 'ProductController@store');
$router->get('/products/{id}/edit', 'ProductController@edit');
$router->post('/products/{id}', 'ProductController@update');
$router->post('/products/{id}/delete', 'ProductController@destroy');

// Stock routes
$router->get('/stocks', 'StockController@index');
$router->get('/stocks/create', 'StockController@create');
$router->post('/stocks', 'StockController@store');

// Sales routes
$router->get('/pos', 'SaleController@pos');
$router->get('/pos/find', 'SaleController@find');
$router->post('/pos/add', 'SaleController@addToCart');
$router->post('/pos/checkout', 'SaleController@checkout');
$router->post('/pos/update-qty', 'SaleController@updateQty');
$router->post('/pos/remove', 'SaleController@removeItem');
$router->post('/pos/clear', 'SaleController@clearCart');
$router->get('/pos/return', 'SaleController@startReturn');
$router->get('/pos/normal', 'SaleController@startNormal');
$router->get('/pos/edit/{id}', 'SaleController@startEdit');
$router->get('/receipt/{id}', 'SaleController@receipt');
$router->get('/receipt/thermal/{id}', 'SaleController@receiptThermal');
$router->get('/receipt/preview', 'SaleController@preview');
$router->get('/receipt/live', 'SaleController@receiptLive');

// Khata (credit ledger) routes
$router->get('/khata', 'KhataController@index');
$router->get('/khata/customers', 'KhataController@customers');
$router->get('/khata/customers/create', 'KhataController@createCustomer');
$router->post('/khata/customers', 'KhataController@storeCustomer');
$router->get('/khata/statement/{id}', 'KhataController@statement');
$router->post('/khata/payment/{id}', 'KhataController@recordPayment');

// Settings routes
$router->get('/settings', 'SettingsController@index');
$router->post('/settings', 'SettingsController@update');

// Reports routes
$router->get('/reports', 'ReportsController@index');
$router->get('/reports/sales', 'ReportsController@sales');
$router->get('/reports/inventory', 'ReportsController@inventory');

// Supplier routes
$router->get('/suppliers', 'SupplierController@index');
$router->get('/suppliers/create', 'SupplierController@create');
$router->post('/suppliers', 'SupplierController@store');
$router->get('/suppliers/{id}/edit', 'SupplierController@edit');
$router->post('/suppliers/{id}', 'SupplierController@update');
$router->post('/suppliers/{id}/delete', 'SupplierController@destroy');

// Purchase routes
$router->get('/purchases', 'PurchaseController@index');
$router->get('/purchases/create', 'PurchaseController@create');
$router->post('/purchases', 'PurchaseController@store');
$router->get('/purchases/{id}', 'PurchaseController@show');

// Enhanced Khata routes
$router->get('/khata/suppliers', 'KhataController@suppliers');
$router->get('/khata/suppliers/{id}/statement', 'KhataController@supplierStatement');
$router->post('/khata/suppliers/{id}/payment', 'KhataController@recordSupplierPayment');

$router->dispatch();


