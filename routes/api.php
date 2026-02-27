<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 🍳 กลุ่ม API สำหรับจัดการสูตรอาหาร (CRUD)
// หมายเหตุ: URL ใน Postman จะเป็น http://localhost:8000/api/recipes
Route::get('/recipes', [RecipeController::class, 'index']);      // แสดงทั้งหมด
Route::post('/recipes', [RecipeController::class, 'store']);     // เพิ่มข้อมูล (ตัวที่เคยติด 405)
Route::get('/recipes/{id}', [RecipeController::class, 'show']);  // แสดงตัวเดียว
Route::put('/recipes/{id}', [RecipeController::class, 'update']); // แก้ไข
Route::delete('/recipes/{id}', [RecipeController::class, 'destroy']); // ลบ

// 👤 ดึงข้อมูลโปรไฟล์ (Optional)
Route::get('/user-profile/{email}', function ($email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) return response()->json(['message' => 'ไม่พบผู้ใช้'], 404);
    return response()->json($user);
});