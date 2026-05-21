<?php

use App\Support\Dashboard\SamsDashboardData;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/app');
});

Route::get('/app', function () {
    return view('mobile.role-gateway', [
        'roles' => SamsDashboardData::roleGateway(),
    ]);
});

Route::get('/app/student', function () {
    return view('mobile.student-dashboard', [
        'dashboard' => SamsDashboardData::studentMobileDashboard(),
    ]);
});

Route::get('/app/student/present', function () {
    return view('mobile.present', [
        'dashboard' => SamsDashboardData::studentMobileDashboard(),
    ]);
});
