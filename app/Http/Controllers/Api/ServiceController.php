<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // عرض كل الخدمات
    public function index()
    {
        return response()->json(Service::all(), 200);
    }

    // إنشاء خدمة جديدة
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'is_active' => 'boolean',
        ]);

        $service = Service::create($data);
        return response()->json($service, 201);
    }

    // عرض خدمة واحدة
    public function show(Service $service)
    {
        return response()->json($service, 200);
    }

    // تحديث خدمة
    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'price' => 'sometimes|numeric',
            'is_active' => 'sometimes|boolean',
        ]);
        if(empty($data)) {
            return response()->json(['message' => 'No data provided to update'], 400);
        }
        $service->update($data);
        return response()->json($service, 200);
    }



    // حذف خدمة (Soft Delete)
    public function destroy(Service $service)
    {
        $service->delete();
        return response()->json(['message' => 'Service deleted successfully'], 200);
    }
}
