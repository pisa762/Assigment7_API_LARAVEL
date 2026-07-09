<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

Route::get('/users-roles', function () {
    return view('users-roles');
})->name('users-roles');

Route::get('/analytics-reports', function () {
    return view('analytics-reports');
})->name('analytics-reports');

Route::get('/approvals', function () {
    return view('approvals');
})->name('approvals');

Route::get('/projects-operations', function () {
    return view('projects-operations');
})->name('projects-operations');

Route::get('/system-settings', function () {
    return view('system-settings');
})->name('system-settings');

Route::get('/audit-logs', function () {
    return view('audit-logs');
})->name('audit-logs');
