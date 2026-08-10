<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\VisitorLog;
use App\Services\IpLocationService;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
//     > Http::timeout(10)->get(
// .     'https://ipinfo.io/203.163.246.48/json',
// .     [
// .         'token' => config('services.ipinfo.token'),
// .     ]
// . )->json();
// = [
//     "ip" => "203.163.246.48",
//     "hostname" => "246.163.203.48.hathway.com",
//     "city" => "Kolkata",
//     "region" => "West Bengal",
//     "country" => "IN",
//     "loc" => "22.5626,88.3630",
//     "org" => "AS17488 Hathway IP Over Cable Internet",
//     "postal" => "700001",
//     "timezone" => "Asia/Kolkata",
//   ]

    public function track(
        Request $request,
        IpLocationService $ipLocationService
    ) {

        /*
        |--------------------------------------------------------------------------
        | Validate Request
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Visitor
            |--------------------------------------------------------------------------
            */

            'visitor_id' => [
                'nullable',
                'string',
                'max:100',
            ],


            /*
            |--------------------------------------------------------------------------
            | GPS
            |--------------------------------------------------------------------------
            */

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'location_accuracy' => [
                'nullable',
                'numeric',
                'min:0',
            ],


            /*
            |--------------------------------------------------------------------------
            | Device
            |--------------------------------------------------------------------------
            */

            'device_type' => [
                'nullable',
                'string',
                'max:50',
            ],

            'browser' => [
                'nullable',
                'string',
                'max:100',
            ],

            'os' => [
                'nullable',
                'string',
                'max:100',
            ],


            /*
            |--------------------------------------------------------------------------
            | Website
            |--------------------------------------------------------------------------
            */

            'page_url' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'referrer' => [
                'nullable',
                'string',
                'max:2000',
            ],


            /*
            |--------------------------------------------------------------------------
            | UTM
            |--------------------------------------------------------------------------
            */

            'utm_source' => [
                'nullable',
                'string',
                'max:255',
            ],

            'utm_medium' => [
                'nullable',
                'string',
                'max:255',
            ],

            'utm_campaign' => [
                'nullable',
                'string',
                'max:255',
            ],

            'utm_term' => [
                'nullable',
                'string',
                'max:255',
            ],

            'utm_content' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Server Information
        |--------------------------------------------------------------------------
        */

        $ipAddress = $request->ip();

        $data['ip_address'] = $ipAddress;

        $data['user_agent'] = $request->userAgent();

        $data['visited_at'] = now();


        /*
        |--------------------------------------------------------------------------
        | Logged-in User
        |--------------------------------------------------------------------------
        */

        $data['user_id'] = auth()->id();


        /*
        |--------------------------------------------------------------------------
        | IP Based Location
        |--------------------------------------------------------------------------
        */

        $location =
            $ipLocationService->getLocation(
                $ipAddress
            );


        if ($location) {

            $data['country'] =
                $location['country'];

            $data['country_code'] =
                $location['country_code'];

            $data['state'] =
                $location['state'];

            $data['city'] =
                $location['city'];

            $data['ip_latitude'] =
                $location['latitude'];

            $data['ip_longitude'] =
                $location['longitude'];
        }


        /*
        |--------------------------------------------------------------------------
        | Save Visitor
        |--------------------------------------------------------------------------
        */

        $visitor =
            VisitorLog::create($data);


        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'message' =>
                'Visitor tracked successfully.',

            'data' => [

                'id' =>
                    $visitor->id,

            ],

        ]);
    }
}