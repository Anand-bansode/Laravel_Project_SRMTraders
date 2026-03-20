<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $req)
    {
     $data = [
    'name' => $req->name,
    'email' => $req->email,
    'phone' => $req->phone,
    'msg' => $req->message
];

Mail::send('emails.contact', $data, function ($message) {
    $message->to('srmtraderinfo@gmail.com')
            ->subject('New Contact Message from Website');
}); 

return back()->with('success', 'Message sent successfully!');
}
}
