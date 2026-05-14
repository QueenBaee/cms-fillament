<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function show()
    {
        return view('public.contact');
    }

    public function submit(ContactFormRequest $request)
    {
        // Rate limit: max 3 submissions per IP per 10 minutes
        $key = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()
                ->withInput()
                ->withErrors(['message' => 'Terlalu banyak percobaan. Silakan coba lagi dalam beberapa menit.']);
        }
        RateLimiter::hit($key, 600);

        $data = $request->validated();

        ContactMessage::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'phone'   => $data['phone'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
        ]);

        // Send email notification if mail is configured
        $adminEmail = Setting::get('email');
        if ($adminEmail && config('mail.mailer') !== 'log') {
            try {
                Mail::raw(
                    "Pesan baru dari: {$data['name']} ({$data['email']})\n\n{$data['message']}",
                    fn($m) => $m->to($adminEmail)->subject('Pesan Baru: ' . ($data['subject'] ?? 'Tanpa Subjek'))
                );
            } catch (\Throwable) {
                // Fail silently — message is already saved to DB
            }
        }

        return redirect()->route('contact')
            ->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan menghubungi Anda segera. Terima kasih!');
    }
}
