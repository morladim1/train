<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    
    public function index() 
    {
      
        $messages = Message::orderBy('created_at', 'desc')->get();

        
        return view('messages.index', ['messages' => $messages]);
    }

    
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

       
        $message = new Message();
        $message->name = $validated['name'];
        $message->email = $validated['email'];
        $message->message = $validated['message'];
        $message->save();

    
        return redirect()->route('contact.form');
    }
}