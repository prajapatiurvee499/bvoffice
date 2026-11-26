<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Record;
use App\Support\Site;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()      { return view('public.home'); }
    public function about()     { return view('public.page', ['page' => 'about']); }
    public function features()  { return view('public.page', ['page' => 'features']); }
    public function solutions() { return view('public.page', ['page' => 'solutions']); }
    public function privacy()   { return view('public.page', ['page' => 'privacy']); }
    public function terms()     { return view('public.page', ['page' => 'terms']); }
    public function contact()   { return view('public.contact'); }

    /** Website enquiry is saved in the inquiries table (and also becomes a CRM lead). */
    public function send(Request $request)
    {
        $d = $request->validate([
            'name' => 'required|string|max:120', 'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:40', 'company' => 'nullable|string|max:160', 'message' => 'required|string|max:2000',
        ]);
        Inquiry::create([
            'name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null, 'company' => $d['company'] ?? null,
            'message' => $d['message'], 'status' => 'New', 'ip' => $request->ip(),
        ]);
        Record::of('leads')->fill([
            'name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null, 'company' => $d['company'] ?? null,
            'source' => 'Website', 'status' => 'New', 'priority' => 'Medium', 'notes' => $d['message'],
        ])->save();
        return redirect()->route('contact')->with('ok', Site::get('pages.contact.success_message', 'Thank you! Our team will contact you shortly.'));
    }
}
