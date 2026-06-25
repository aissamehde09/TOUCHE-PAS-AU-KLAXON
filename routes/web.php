<?php
declare(strict_types=1);

use App\Controllers\Admin\AgencyController as AdminAgencyController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\TripController as AdminTripController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\TripController;
use App\Core\Router;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;

$router = new Router();
$home = new HomeController();
$auth = new AuthController();
$trips = new TripController();
$admin = new DashboardController();
$adminUsers = new AdminUserController();
$adminAgencies = new AdminAgencyController();
$adminTrips = new AdminTripController();

$router->get('/', [$home, 'index']);
$router->get('/login', [$auth, 'showLogin']);
$router->post('/login', [$auth, 'login']);
$router->post('/logout', [$auth, 'logout'], [AuthMiddleware::class]);

$router->get('/trips/create', [$trips, 'create'], [AuthMiddleware::class]);
$router->post('/trips', [$trips, 'store'], [AuthMiddleware::class]);
$router->get('/trips/{id}/edit', [$trips, 'edit'], [AuthMiddleware::class]);
$router->post('/trips/{id}/update', [$trips, 'update'], [AuthMiddleware::class]);
$router->post('/trips/{id}/delete', [$trips, 'delete'], [AuthMiddleware::class]);

$adminOnly = [AuthMiddleware::class, AdminMiddleware::class];
$router->get('/admin', [$admin, 'index'], $adminOnly);
$router->get('/admin/users', [$adminUsers, 'index'], $adminOnly);
$router->get('/admin/agencies', [$adminAgencies, 'index'], $adminOnly);
$router->get('/admin/agencies/create', [$adminAgencies, 'create'], $adminOnly);
$router->post('/admin/agencies', [$adminAgencies, 'store'], $adminOnly);
$router->get('/admin/agencies/{id}/edit', [$adminAgencies, 'edit'], $adminOnly);
$router->post('/admin/agencies/{id}/update', [$adminAgencies, 'update'], $adminOnly);
$router->post('/admin/agencies/{id}/delete', [$adminAgencies, 'delete'], $adminOnly);
$router->get('/admin/trips', [$adminTrips, 'index'], $adminOnly);
$router->post('/admin/trips/{id}/delete', [$adminTrips, 'delete'], $adminOnly);

return $router;
