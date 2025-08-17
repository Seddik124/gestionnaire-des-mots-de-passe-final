<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;


class AccountRequestController extends Controller
{
    public function index()
    {
        $requests = AccountRequest::where('status', 'pending')->get();
        return view('admin.account_requests.index', compact('requests'));
    }

    public function valider($id)
{
    $request = AccountRequest::findOrFail($id);

    // Création utilisateur
    $user = new User();
    $user->login = $request->login;
    $user->first_name = $request->first_name;
    $user->last_name = $request->last_name;
    $user->email = $request->email;
    $user->password = Hash::make('password123');
    $user->role = 'user';

    // Génération clé 2FA
    $google2fa = new Google2FA();
    $secret = $google2fa->generateSecretKey();
    $user->two_factor_secret = $secret;
    $user->is_2fa_enabled = true;
    $user->save();

    // Marquer la demande comme approuvée
    $request->status = 'approved';
    $request->save();

    // Générer URL otpauth
    $qrCodeUrl = $google2fa->getQRCodeUrl(
        config('app.name'),
        $user->email,
        $secret
    );

    // Générer l'image QR Code (format SVG)
    $renderer = new ImageRenderer(
        new RendererStyle(200),
        new SvgImageBackEnd()
    );
    $writer = new Writer($renderer);
    $qrCodeSvg = $writer->writeString($qrCodeUrl);

    return view('admin.account_requests.success', [
        'user' => $user,
        'secret' => $secret,
        'qrCodeSvg' => $qrCodeSvg,
        'message' => 'Compte créé avec succès !'
    ]);
}

    public function refuser($id)
    {
        $request = AccountRequest::findOrFail($id);
        $request->status = 'rejected';
        $request->save();

        return redirect()->route('admin.account_requests.index')
            ->with('success', 'Demande refusée avec succès.');
    }
}
