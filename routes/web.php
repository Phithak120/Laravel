<?php

use Illuminate\Support\Facades\Route; // เพิ่มบรรทัดนี้เพื่อแก้ Error 'Route' ใน VS Code
use App\Http\Controllers\GradeController;

Route::get('/grade', [GradeController::class, 'showForm']);
Route::post('/calculate-grade', [GradeController::class, 'calculate']);