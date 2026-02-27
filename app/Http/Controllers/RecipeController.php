<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class RecipeController extends Controller
{
    // 1. แสดงผลข้อมูล (GET)
    public function index(Request $request)
    {
        $email = $request->query('email');
        $query = Recipe::where('is_published', true);

        if ($email) {
            $query->where('author_email', $email);
        }

        $recipes = $query->latest()->get();
        return response()->json($recipes, 200, [], JSON_UNESCAPED_UNICODE);
    }

    // 2. เพิ่มข้อมูลใหม่ (POST)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'calories' => 'numeric',
            'prep_time' => 'integer',
            'cook_time' => 'integer',
            'ingredients' => 'required|array', 
            'tags' => 'nullable|array', // 🌟 เพิ่มการตรวจสอบ tags เป็น array
            'instructions' => 'required|string',
            'dietary_type' => 'nullable|string',
            'author_email' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422, [], JSON_UNESCAPED_UNICODE);
        }

        $data = $request->all();
        $data['slug'] = Str::slug($data['title']) . '-' . uniqid();

        // 🌟 แปลง Array เป็น JSON string ก่อนบันทึก (สำหรับฟิลด์ที่เป็น Text/JSON ใน DB)
        if (isset($data['ingredients']) && is_array($data['ingredients'])) {
            $data['ingredients'] = json_encode($data['ingredients'], JSON_UNESCAPED_UNICODE);
        }
        
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags'], JSON_UNESCAPED_UNICODE);
        } else {
            $data['tags'] = json_encode([], JSON_UNESCAPED_UNICODE); // กันเหนียวให้เป็นอาเรย์ว่าง
        }
        
        $data['is_published'] = true;
        $recipe = Recipe::create($data);

        return response()->json(['message' => 'เพิ่มสูตรอาหารเรียบร้อยแล้ว!', 'data' => $recipe], 201, [], JSON_UNESCAPED_UNICODE);
    }

    // 3. แสดงผลรายตัว (GET)
    public function show($id)
    {
        $recipe = Recipe::find($id);
        if (!$recipe) {
            return response()->json(['message' => 'ไม่พบข้อมูล'], 404);
        }
        return response()->json($recipe, 200, [], JSON_UNESCAPED_UNICODE);
    }

    // 4. แก้ไขข้อมูล (PUT)
    public function update(Request $request, $id)
    {
        $recipe = Recipe::find($id);
        if (!$recipe) return response()->json(['message' => 'ไม่พบข้อมูล'], 404);

        $data = $request->all();
        
        // 🌟 แปลงข้อมูลก่อน Update
        if (isset($data['ingredients']) && is_array($data['ingredients'])) {
            $data['ingredients'] = json_encode($data['ingredients'], JSON_UNESCAPED_UNICODE);
        }
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags'], JSON_UNESCAPED_UNICODE);
        }

        $recipe->update($data);
        return response()->json(['message' => 'อัปเดตเรียบร้อย!', 'data' => $recipe], 200, [], JSON_UNESCAPED_UNICODE);
    }

    // 5. ลบข้อมูล (DELETE)
    public function destroy($id)
    {
        $recipe = Recipe::find($id);
        if (!$recipe) return response()->json(['message' => 'ไม่พบข้อมูล'], 404);
        $recipe->delete();
        return response()->json(['message' => 'ลบสูตรอาหารเรียบร้อย!'], 200, [], JSON_UNESCAPED_UNICODE);
    }
}