
<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'category' => [
                'required',
                'in:Job Opportunity,Consulting,Training,Mentorship',
            ],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        try {
            Mail::raw(
                "New enquiry from PlasyProject Hub\n\n"
                ."Name: {$validated['name']}\n"
                ."Email: {$validated['email']}\n"
                ."Enquiry type: {$validated['category']}\n"
                ."Subject: {$validated['subject']}\n\n"
                ."Message:\n{$validated['message']}",
                function ($mail) use ($validated) {
                    $mail->to(config('mail.contact_recipient'))
                        ->replyTo($validated['email'], $validated['name'])
                        ->subject('Website enquiry: '.$validated['subject']);
                }
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'contact' => 'Your enquiry could not be sent. Please try again later or contact us directly by email.',
            ])->withInput();
        }

        return back()->with('success', 'Your enquiry has been submitted successfully.');
    }
}


namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
}
