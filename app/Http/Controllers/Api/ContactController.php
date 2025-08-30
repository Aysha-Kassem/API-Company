<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // عرض كل الرسائل (مع إمكانية البحث للأدمن)
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('full_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('mobile', 'like', "%$search%");
        }

        $contacts = $query->get();

        return response()->json($contacts, 200);
    }

    // إنشاء رسالة جديدة (من المستخدم العادي)
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'mobile' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($data);
        return response()->json($contact, 201);
    }

    // عرض رسالة معينة
    public function show(Contact $contact)
    {
        return response()->json($contact, 200);
    }

    // تحديث رسالة (للأدمن)
    public function update(Request $request, Contact $contact)
    {
        $data = $request->validate([
            'full_name' => 'string|max:255',
            'email' => 'email',
            'mobile' => 'string|max:20',
            'message' => 'string',
        ]);

        $contact->update($data);
        return response()->json($contact, 200);
    }

    // حذف رسالة (Soft Delete)
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->json(['message' => 'Contact deleted successfully'], 200);
    }
}
