<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\User;
use App\Models\Testimonial;
use App\Mail\ContactUsMail;
use DB;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function contactUs()
    {
        $data['page'] = getPage('Contact Us');
        $data['user'] = auth()->user();
        return view('www.support.contact-us', $data);
    }

    public function careers()
    {
        $data['page'] = getPage('Careers');
        $data['user'] = auth()->user();

        $data['jobs'] = Testimonial::where(['type' => 'Job','status' => 'Active'])->orderBy('position', 'asc')->get();

        return view('www.support.careers', $data);
    }

    public function store(Request $request)
    {
        $fields = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|numeric|digits:10',
            'source_url' => 'required|string',
            'type' => 'required|in:Contact Us,Collection,Product,Blog,Facebook Ads,Google Ads,Page'
        ];

        $request->validate($fields);

        try {
            $inputs = [];

            $user = getUser($request);

            $inputs = [
                'date' => $request->date,
                'time' => $request->time,
                'subject' => $request->subject,
                'message' => $request->message,
                'user_id' => $user->id,
                'item_id' => $request->item_id,
                'source_url' => $request->source_url,
                'type' => $request->type,
                'request_no' => getRequestId(),
                'status' => 'Scheduled',
            ];

            $enquiry = Enquiry::create($inputs);

            if($enquiry->user->email) {
                // \Mail::to($enquiry->user->email)->send(new ContactUsMail($enquiry, "Thank you for enquiry | " . config('app.name')));
            }

            return $this->successMessage('Thank you for enquiry, Our team will contact you soon...');

        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function thankyou()
    {
        $data['page'] = getPage('Thank You');
        return view('www.support.thankyou', $data);
    }
}