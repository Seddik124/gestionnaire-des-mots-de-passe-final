<?php

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use Illuminate\Http\Request;

class AccountRequestController extends Controller
{
    public function create()
    {
        return view('account_requests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:account_requests,email',
            'login' => 'required|string|unique:account_requests,login',
            'notes' => 'nullable|string',
        ]);

        AccountRequest::create($request->all());

        return redirect()->route('welcome')
            ->with('success', 'Votre demande de compte a été envoyée avec succès !');
    }

    public function testQr()
    {
        return view('test-qr');
    }
} 