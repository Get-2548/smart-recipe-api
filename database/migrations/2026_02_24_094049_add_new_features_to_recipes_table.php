<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('recipes', function (Blueprint $table) {
            // 1. ระดับความยาก (Easy, Medium, Hard)
            $table->string('difficulty')->default('Medium')->after('dietary_type');
            
            // 2. ลิงก์วิดีโอสอนทำ (เผื่อไม่มีเลยให้เป็น nullable)
            $table->string('video_url')->nullable()->after('image_url');
            
            // 3. สารก่อภูมิแพ้ (เก็บเป็น JSON เพราะอาจจะมีหลายอัน เช่น ["นม", "ถั่ว"])
            $table->json('allergens')->nullable()->after('difficulty');
            
            // 4. ป้ายกำกับ Tags (เก็บเป็น JSON เช่น ["เมนูเด็กหอ", "ทำง่าย"])
            $table->json('tags')->nullable()->after('allergens');
        });
    }

    public function down()
    {
        Schema::table('recipes', function (Blueprint $table) {
            // คำสั่งสำหรับลบคอลัมน์ทิ้ง เวลาย้อนกลับ Migration
            $table->dropColumn(['difficulty', 'video_url', 'allergens', 'tags']);
        });
    }
};