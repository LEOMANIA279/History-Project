<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Mail\ContactConfirmationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContactController extends Controller
{
    public function sendMessage(Request $request)
    {
        // Validate dữ liệu (thêm subject)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',  // Thêm subject
            'content' => 'required|string|min:5',
        ]);

        try {
            DB::beginTransaction();

            // Lưu tin nhắn vào database
            $message = Message::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'] ?? null,  // Thêm subject
                'content' => $validated['content'],
                'sent_at' => Carbon::now(),
            ]);

            // Gửi mail xác nhận
            Mail::to($validated['email'])->send(
                new ContactConfirmationMail(
                    $validated['name'],
                    $validated['email'],
                    $validated['subject'] ?? '',
                    $validated['content']
                )
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã liên hệ! Chúng tôi đã nhận được tin nhắn và sẽ phản hồi trong thời gian sớm nhất.',
                'data' => $message
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getMessages()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();
        return response()->json($messages);
    }
}
