<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // عرض كل الأوردرات (مع فلترة حسب الحالة والتاريخ)
    public function index(Request $request)
    {
        $query = Order::with('service');

        if ($request->has('state')) {
            $query->where('state', $request->state);
        }

        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $query->get();
        return response()->json($orders, 200);
    }

    // إنشاء أوردر جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'order_number' => 'required|string|unique:orders,order_number',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'message' => 'nullable|string',
            'total_amount' => 'required|numeric',
            'state' => 'in:pending,approved,rejected',
        ]);

        $order = Order::create($data);
        return response()->json($order, 201);
    }

    // عرض أوردر معين
    public function show(Order $order)
    {
        return response()->json($order->load('service'), 200);
    }

    // تحديث أوردر
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'service_id' => 'exists:services,id',
            'order_number' => 'string|unique:orders,order_number,' . $order->id,
            'customer_name' => 'string|max:255',
            'customer_email' => 'email',
            'customer_phone' => 'string|max:20',
            'message' => 'nullable|string',
            'total_amount' => 'numeric',
            'state' => 'in:pending,approved,rejected',
        ]);

        $order->update($data);
        return response()->json($order, 200);
    }

    // تغيير حالة الأوردر فقط (للأدمن)
    public function updateState(Request $request, Order $order)
    {
        $data = $request->validate([
            'state' => 'required|in:pending,approved,rejected',
        ]);

        $order->update(['state' => $data['state']]);

        return response()->json([
            'message' => 'Order state updated successfully',
            'order' => $order->load('service')
        ], 200);
    }

    // حذف أوردر (Soft Delete)
    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(['message' => 'Order deleted successfully'], 200);
    }
}
