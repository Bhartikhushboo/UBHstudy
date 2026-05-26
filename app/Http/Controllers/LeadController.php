<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:115',
            'email'   => 'nullable|email|max:225',
            'contact' => ['required', 'regex:/^[6789]\d{9}$/'],
            'grade'   => 'required|string|max:50',
        ], [
            'contact.regex' => 'Please enter a valid 10-digit Indian contact number.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $lead = Lead::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'contact'       => $request->contact,
            'grade'         => $request->grade,
            'subject'       => $request->subject ?? 'General',
            'inquiryType'   => $request->inquiryType ?? 'Study Material Download',
            'ins_name'      => $request->ins_name ?? 'Clariva Viewer',
            'message'       => $request->message ?? "Interested in downloading content for {$request->grade}",
            'formname'      => $request->formname ?? 'DownloadForm',
            'ip_address'    => $request->ip(),
            'form_type'     => $request->form_type ?? 'Popup',
            'referrer_url'  => $request->header('referer'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lead captured successfully!'
        ]);
    }
}
