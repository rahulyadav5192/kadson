<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use App\Models\Brands;
use App\Models\ContactDetails;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;


class ContactUsController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact_no' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string',
            'message' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get brand_id from request or default to 1
        $brand_id = $request->has('brand_id') && $request->brand_id != '' ? $request->brand_id : 1;
        
        // Get brand information
        $brand = Brands::find($brand_id);
        $brand_name = $brand ? $brand->name : 'Default Brand';
        
        // Get contact details
        $contact_details = ContactDetails::find(1);

        $contactUs = ContactUs::create([
            'name' => $request->name,
            'contact_no' => $request->contact_no,
            'email' => $request->email, 
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 0,
            'brand_id' => $brand_id
        ]);

        // Prepare email content
        $mailContent = array();
        $mailContent['customer_name'] = $request->name;
        $mailContent['contact_no'] = $request->contact_no;
        $mailContent['email'] = $request->email;
        $mailContent['subject'] = $request->subject;
        $mailContent['message'] = $request->message;
        $mailContent['item'] = isset($request->item_name) ? $request->item_name : '';
        $mailContent['brand_name'] = $brand_name;
        $mailContent['contact_details'] = $contact_details;

        // Send email via Brevo
        $emailSent = false;
        $emailError = null;
        
        try {
            $client = new Client();
        
            $htmlContent = '
            <div style="font-family:Arial,sans-serif;background:#f6f6f6;padding:20px;">
                <div style="max-width:600px;margin:auto;background:#ffffff;border-radius:8px;overflow:hidden;">
                    <div style="background:#0f766e;color:#ffffff;padding:20px;text-align:center;">
                        <h2 style="margin:0;">New Contact Enquiry</h2>
                        <p style="margin:5px 0;">' . e($brand_name) . '</p>
                    </div>
        
                    <div style="padding:20px;">
                        <p><strong>Name:</strong> ' . e($request->name) . '</p>
                        <p><strong>Email:</strong> ' . e($request->email) . '</p>
                        <p><strong>Contact No:</strong> ' . e($request->contact_no) . '</p>
                        <p><strong>Subject:</strong> ' . e($request->subject) . '</p>
        
                        <hr style="margin:20px 0;">
        
                        <p><strong>Message:</strong></p>
                        <p style="background:#f9fafb;padding:15px;border-radius:5px;">
                            ' . nl2br(e($request->message)) . '
                        </p>
                    </div>
        
                    <div style="background:#f1f5f9;padding:15px;text-align:center;font-size:12px;color:#64748b;">
                        <p>Sent via Sun Cleaning Website</p>
                        <p>Email: info@sun-cleaning.com</p>
                    </div>
                </div>
            </div>';
        
            $response = $client->post('https://api.brevo.com/v3/smtp/email', [
                'headers' => [
                    'api-key' => env('BREVO_API_KEY'),
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'sender' => [
                        'name' => 'Sun Cleaning',
                        'email' => 'info@sun-cleaning.com',
                    ],
                    'to' => [
                        [
                            'email' => 'sales@sun-cleaning.com',
                            'name'  => 'Rahul Yadav',
                        ]
                    ],
                    'subject' => 'Contact Us - ' . $request->subject,
                    'htmlContent' => $htmlContent,
                ]
            ]);
        
            $emailSent = true;
        
            Log::info('Brevo Contact Email Sent', [
                'contact_id' => $contactUs->id,
                'to' => 'ryadav20179@gmail.com'
            ]);
        
        } catch (\Exception $e) {
            $emailError = $e->getMessage();
        
            Log::error('Brevo Email Error', [
                'error' => $e->getMessage(),
                'contact_id' => $contactUs->id
            ]);
        }


        return response()->json([
            'success' => true,
            'message' => 'Contact enquiry submitted successfully',
            'email_sent' => $emailSent,
            'email_error' => $emailError,
            'data' => $contactUs
        ], 201);
    }
}

