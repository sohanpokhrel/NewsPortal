<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ReporterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends BaseController
{
    //

    public function sendEmail(Request $request)
    {

        $data = [
            'name' => 'News Portal',
            'subject' => 'New Reporter Request Received',
            'body' => 'You have received a new reporter request from ' . $request->name . ' with email ' . $request->email .' and company name ' . $request->company_name . ', address ' . $request->location . ', phone ' . $request->phone . '.',
        ];

        $data2 = [
            'name' => $request->name,
            'subject' => 'Reporter Request Received',
            'body' => 'You have successfully sent a new reporter request to our team. We will get back to you as soon as possible.',
        ];

        Mail::to('sohanpokhrel57@gmail.com')->send(new ReporterRequest($data));
        Mail::to($request->email)->send(new ReporterRequest($data2));

        return redirect()->back()->with('success', 'Email sent successfully!');
    }
}
