<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 🌟 ใส่รายชื่อคอลัมน์ให้ครบเพื่อให้ Laravel ยอมรับข้อมูลจากการยิง API (Postman)
     */
    protected $fillable = [
        'title',
        'description',
        'image_url',
        'calories',
        'protein',
        'carbs',
        'fat',
        'prep_time',
        'cook_time',
        'servings',
        'ingredients',   
        'instructions',  
        'dietary_type',
        'is_published',
        'slug',
        'author_email',
        // ✨ เพิ่มฟิลด์ใหม่สำหรับฟีเจอร์อัปเกรด
        'difficulty',
        'video_url',
        'allergens',
        'tags'
    ];

    /**
     * The attributes that should be cast.
     * 🌟 สำคัญมาก: ส่วนนี้จะแก้ปัญหา recipe.tags.map is not a function 
     * เพราะมันจะสั่งให้ Laravel แปลงข้อมูล JSON จากฐานข้อมูลให้เป็น Array อัตโนมัติก่อนส่งไป Next.js
     */
    protected $casts = [
        'ingredients' => 'array',
        'allergens' => 'array',
        'tags' => 'array',        // 👈 ตัวแก้ Error .map() หลักเลยครับ
        'is_published' => 'boolean',
        'calories' => 'integer',
        'prep_time' => 'integer',
        'cook_time' => 'integer',
    ];
}