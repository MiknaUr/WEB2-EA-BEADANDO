<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function create(): View
    {
        return view('messages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Message::create($request->only(['name', 'email', 'subject', 'message']));

        return redirect('/kapcsolat')->with('status', 'Köszönjük, üzenetét sikeresen elküldtük.');
    }
}
