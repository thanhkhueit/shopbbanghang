<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Hiển thị form liên hệ
     * GET /contact
     */
    public function showForm()
    {
        // trả về view resources/views/contact.blade.php
        return view('contact');
    }

    /**
     * Xử lý form liên hệ
     * POST /contact
     */
    public function submit(Request $request)
    {
        // Validate dữ liệu gửi lên
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // TODO: tuỳ bạn xử lý:
        // - Lưu vào DB (bảng contacts)
        // - Gửi mail cho admin
        // Ở đây demo đơn giản: chỉ flash thông báo
        // Contact::create($data); // nếu có model Contact

        return back()->with('success', 'Cảm ơn bạn đã liên hệ, chúng tôi sẽ phản hồi sớm nhất!');
    }
}
