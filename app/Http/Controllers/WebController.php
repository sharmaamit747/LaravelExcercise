<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Rules\Uppercase;
use App\Models\Profile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContactService;

class WebController extends Controller
{
    public function contact()
    {
        $user = Profile::with('user')->first();
        $user = [$user];
        return view('contact', [
            'profile' => $user
        ]);
    }

    public function lang(Request $request)
    {
        $lang = $request->session()->put(['lang' => $request->lang]);
        return redirect()->back()->withFlash(['success', 'Local Language Set Successfully']);
    }

    public function api()
    {
        $user = Profile::with('user')->first();
        return json_encode([
            'type' => true,
            'data' => $user
        ]);
    }

    public function contactSubmit(StoreContactRequest $request, ContactService $contactService)
    {
        $contactService->submit($request->validated());


        return redirect()->back()->with('success', 'Form submitted successfully');
    }
}
