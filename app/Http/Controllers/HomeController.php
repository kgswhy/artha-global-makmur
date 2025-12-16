<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        // Format message for WhatsApp
        $whatsappMessage = "Halo, saya *" . $validated['name'] . "*\n\n";
        $whatsappMessage .= "Email: " . $validated['email'] . "\n";
        if (!empty($validated['phone'])) {
            $whatsappMessage .= "Phone: " . $validated['phone'] . "\n";
        }
        $whatsappMessage .= "\nPesan:\n" . $validated['message'];

        // WhatsApp number (remove +, spaces, and dashes)
        $whatsappNumber = '6281374298395'; // +62 813-7429-8395

        // Encode message for URL
        $encodedMessage = urlencode($whatsappMessage);

        // Create WhatsApp link
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";

        // Redirect to WhatsApp
        return redirect($whatsappUrl);
    }
}
