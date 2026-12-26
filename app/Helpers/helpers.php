<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
// use Session;

if (!function_exists('update_auth_key')) {

    function update_auth_key($user_id)

    {

        $auth_key = Str::random(8);
        $update_auth = DB::table('users')
        ->where('id', $user_id)
        ->update(
            [
                'auth_key' => $auth_key,
                'updated_at'=>date('Y-m-d H:i:s')
            ]
        );

        if($update_auth){
            return $auth_key;
        }else{
            return false;
        }

    }

}

if (!function_exists('verify_otp')) {

    function verify_otp($phone,$otp)

    {

        $users = DB::table('users')->select()

        ->where('phone',$phone)

        ->where('otp',$otp)

        ->first();

        if($users){

            $update_auth = DB::table('users')

            ->where('phone', $phone)

            ->update(

                [

                    'otp' => '',

                    'updated_at'=>date('Y-m-d H:i:s')

                ]

            );

            return true;



        }else{

            return false;

        }

    }

}

if (!function_exists('send_otp')) {

    function send_otp($phone,$otp)

    {



        $send_otp = true;

        if($send_otp){

            return true;

        }else{

            return false;

        }

    }

}
if(!function_exists('getVisitorId')) 
{
    function getVisitorId()
    {
        if (!session()->has('visitor_id')) 
        {
            $visitorId = request()->cookie('visitor_id');
            if (!$visitorId) {
                $visitorId = (string) Str::uuid();
            }
            session(['visitor_id' => $visitorId]);
            cookie()->queue(
                cookie('visitor_id', $visitorId, 60 * 24 * 365)
            );
        }

        return session('visitor_id');
    }
}
if(!function_exists('getUnreadNotifications')) 
{
    function getUnreadNotifications($visitorId)
    {

        return DB::table('yescare_notification')
            ->where('status', 'Active')
            ->whereNotExists(function ($query) use ($visitorId) {
                $query->select(DB::raw(1))
                    ->from('notification_reads')
                    ->whereColumn(
                        'notification_reads.notification_id',
                        'yescare_notification.id'
                    )
                    ->where(function ($q) use ($visitorId) {
                        if (session()->has('user_id')) {
                            $q->where('user_id', Session::get('user_id'));
                        } else {
                            $q->where('visitor_id', $visitorId);
                        }
                    });
            })
            // ->where(function ($q) {
            //     $q->whereNull('start_date')
            //       ->orWhere('start_date', '<=', now());
            // })
            // ->where(function ($q) {
            //     $q->whereNull('end_date')
            //       ->orWhere('end_date', '>=', now());
            // })
            ->latest()
            ->get();
    }
}

// $source_type => booking / member_registration,$source_id => Booking ID or Member User ID
if (!function_exists('save_settlements')) {

    function save_settlements($source_type, $source_id, $centre_id)
    {
        if (
            empty($source_type) ||
            empty($source_id) ||
            empty($centre_id) ||
            !in_array($source_type, ['booking', 'member_registration'])
        ) {
            return false;
        }

        try {

            return DB::transaction(function () use ($source_type, $source_id, $centre_id) {

                // Settlement configuration
                $settlement_type = DB::table('settlement_type')->first();

                if (!$settlement_type) {
                    return false;
                }

                $amount = 0;
                $collection_charge = 0;
                $total_amount = 0;
                $earning_type = '';

                /*
                |--------------------------------------------------------------------------
                | Booking Settlement
                |--------------------------------------------------------------------------
                */

                if ($source_type == 'booking') {

                    // Lock centre row to prevent simultaneous first-booking calculations
                    $centre = DB::table('diagnostic_centre')
                        ->where('id', $centre_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$centre) {
                        return false;
                    }

                    $booking_detail = DB::table('bookings')
                        ->where('id', $source_id)
                        ->where('centre_id', $centre_id)
                        ->first();

                    if (!$booking_detail) {
                        return false;
                    }

                    // Check duplicate settlement
                    $already_exists = DB::table('centre_settlement_collection')
                        ->where('source_type', 'booking')
                        ->where('source_id', $source_id)
                        ->exists();

                    if ($already_exists) {
                        return false;
                    }

                    // Count bookings for this centre, not for the member
                    $booking_count = DB::table('bookings')
                        ->where('centre_id', $centre_id)
                        ->count();

                    if ($booking_count <= 1) {

                        $amount = $settlement_type->first_booking_amount;
                        $earning_type = 'first_booking_amount';

                    } else {

                        $amount = $settlement_type->other_booking_amount;
                        $earning_type = 'other_booking_amount';
                    }

                    $collection_charge = $booking_detail->collection_charge ?? 0;

                    $total_amount = $amount + $collection_charge;
                    $status = 'Pending';
                }

                /*
                |--------------------------------------------------------------------------
                | Member Registration Settlement
                |--------------------------------------------------------------------------
                */

                elseif ($source_type == 'member_registration') {

                    $user_package = DB::table('users')
                        ->join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
                        ->join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
                        ->where('users.id', $source_id)
                        ->where('users.centre_id', $centre_id)
                        ->where('users.status', 1)
                        ->orderByDesc('purchased_package.id')
                        ->select(
                            'users.id',
                            'members_package.duration'
                        )
                        ->first();

                    if (!$user_package) {
                        return false;
                    }

                    // Check duplicate settlement
                    $already_exists = DB::table('centre_settlement_collection')
                        ->where('source_type', 'member')
                        ->where('source_id', $source_id)
                        ->exists();

                    if ($already_exists) {
                        return false;
                    }

                    if ($user_package->duration == 12) {

                        $amount = $settlement_type->member_registration_yearly_amount;
                        $earning_type = 'member_registration_yearly_amount';

                    } else {

                        $amount = $settlement_type->member_registration_monthly_amount;
                        $earning_type = 'member_registration_monthly_amount';
                    }

                    $total_amount = $amount;
                    $status = 'Clear';
                }

                // Do not insert an invalid settlement
                if ($earning_type == '') {
                    return false;
                }

                $data_array = [
                    'centre_id'        => $centre_id,
                    'source_type'      => $source_type,
                    'source_id'        => $source_id,
                    'earning_type'     => $earning_type,
                    'amount'           => $amount,
                    'collection_charge'=> $collection_charge,
                    'total_amount'     => $total_amount,
                    'status'     => $status,
                    'date'             => date('Y-m-d'),
                ];

                // Change settlements to your actual settlement table name
                $inserted = DB::table('centre_settlement_collection')->insert($data_array);

                return $inserted ? true : false;

            });

        } catch (\Throwable $e) {

            \Log::error('Settlement Error: ' . $e->getMessage(), [
                'source_type' => $source_type,
                'source_id'   => $source_id,
                'centre_id'   => $centre_id,
            ]);

            return false;
        }
    }
}
// if(!function_exists('save_settlements')) 
// {
//     function save_settlements($source_type,$source_id,$centre_id)
//     {
//         DB::beginTransaction();
//         if(!empty($source_type) && !empty($source_id) && !empty($centre_id))
//         {
//             $settlement_type = DB::table('settlement_type')->first();
//             $collection_charge = 0;
//             $amount = 0;
//             $total_amount = 0;
//             $earning_type = '';
//             if($source_type == 'booking')
//             {
//                 $booking_detail = DB::table('bookings')
//                     ->where('id', $source_id)
//                     ->first();
//                 $check_booking_count = DB::table('bookings')
//                     ->where('member_id', $booking_detail->member_id)
//                     ->count();
//                 if($check_booking_count > 1)
//                 {
//                     $amount = $settlement_type->other_booking_amount;
//                     $earning_type = 'other_booking_amount';
//                 }
//                 else
//                 {
//                     $amount = $settlement_type->first_booking_amount;
//                     $earning_type = 'first_booking_amount';
//                 }
//                 $collection_charge = $booking_detail->collection_charge;
//                 $total_amount = $amount + $collection_charge;
//             }
//             else
//             {
//                 $user_pacakge_plan = DB::table('users')
//                 ->join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
//                 ->join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
//                 ->select(
//                     'members_package.duration'
//                 )
//                 ->where('users.status', 1)
//                 ->where('users.id', $source_id)
//                 ->first();
//                 if($user_pacakge_plan)
//                 {
//                     if($user_pacakge_plan->duration == 12)
//                     {
//                         $amount = $settlement_type->member_registration_yearly_amount;
//                         $earning_type = 'member_registration_yearly_amount';
//                     }
//                     else
//                     {
//                         $amount = $settlement_type->member_registration_monthly_amount;
//                         $earning_type = 'member_registration_monthly_amount';
//                     }
//                     $total_amount = $amount;
//                 }
//             }
//             $data_array = array(
//                 'centre_id' => $centre_id,
//                 'source_type' => $source_type,
//                 'source_id' => $source_id,
//                 'earning_type' => $earning_type,
//                 'amount' => $amount,
//                 'collection_charge' => $collection_charge,
//                 'total_amount' => $total_amount,
//                 'date' => date('Y-m-d'),
//             );
//             DB::table('user_address')->insert($data_array);
//             DB::commit();
//             return true;
//         }
//         else
//         {
//             DB::rollBack();
//             return false;
//         }
//     }
// }


if (!function_exists('razorpayx_payment_transfer')) {

    function razorpayx_payment_transfer($data)
    {
        try {

            $key = config('services.razorpayx.key');
            $secret = config('services.razorpayx.secret');
            $account_number = config('services.razorpayx.account_number');

            $http = \Illuminate\Support\Facades\Http::withBasicAuth(
                $key,
                $secret
            )->acceptJson()->timeout(30);

            // 1. Create Contact
            $contactResponse = $http->post(
                'https://api.razorpay.com/v1/contacts',
                [
                    'name' => $data['name'],
                    'email' => $data['email'] ?? null,
                    'contact' => $data['phone'],
                    'type' => 'vendor',
                    'reference_id' => 'CON-' . \Illuminate\Support\Str::uuid(),
                ]
            );

            if (!$contactResponse->successful()) {
                return [
                    'status' => false,
                    'message' => $contactResponse->json('error.description')
                        ?? 'Contact creation failed.'
                ];
            }

            $contact_id = $contactResponse->json('id');

            // 2. Create Fund Account
            if ($data['transfer_type'] == 'BANK') {

                $fundPayload = [
                    'contact_id' => $contact_id,
                    'account_type' => 'bank_account',
                    'bank_account' => [
                        'name' => $data['name'],
                        'ifsc' => strtoupper($data['ifsc']),
                        'account_number' => $data['account_number'],
                    ],
                ];

                $mode = 'IMPS';

            } else {

                $fundPayload = [
                    'contact_id' => $contact_id,
                    'account_type' => 'vpa',
                    'vpa' => [
                        'address' => $data['upi_id'],
                    ],
                ];

                $mode = 'UPI';
            }

            $fundResponse = $http->post(
                'https://api.razorpay.com/v1/fund_accounts',
                $fundPayload
            );

            if (!$fundResponse->successful()) {
                return [
                    'status' => false,
                    'message' => $fundResponse->json('error.description')
                        ?? 'Fund account creation failed.'
                ];
            }

            $fund_account_id = $fundResponse->json('id');

            // 3. Create Payout
            $reference_id = 'PAY-' . \Illuminate\Support\Str::uuid();

            $idempotency_key = (string) \Illuminate\Support\Str::uuid();

            $payoutPayload = [
                'account_number' => $account_number,
                'fund_account_id' => $fund_account_id,
                'amount' => (int) round($data['amount'] * 100),
                'currency' => 'INR',
                'mode' => $mode,
                'purpose' => 'payout',
                'queue_if_low_balance' => false,
                'reference_id' => $reference_id,
                'narration' => $data['remark'] ?? 'YESCARE PAYMENT',
            ];

            $payoutResponse = $http
                ->withHeaders([
                    'X-Payout-Idempotency' => $idempotency_key,
                ])
                ->post(
                    'https://api.razorpay.com/v1/payouts',
                    $payoutPayload
                );

            if (!$payoutResponse->successful()) {
                return [
                    'status' => false,
                    'message' => $payoutResponse->json('error.description')
                        ?? 'Payout creation failed.',
                    'data' => $payoutResponse->json(),
                ];
            }

            $payout = $payoutResponse->json();

            return [
                'status' => true,
                'message' => 'Payment request submitted successfully.',
                'contact_id' => $contact_id,
                'fund_account_id' => $fund_account_id,
                'payout_id' => $payout['id'] ?? null,
                'razorpay_status' => $payout['status'] ?? null,
                'utr' => $payout['utr'] ?? null,
                'data' => $payout,
            ];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {

            return [
                'status' => false,
                'unknown' => true,
                'message' => 'Connection error. Payout status verify karein before retrying.',
            ];

        } catch (\Throwable $e) {

            \Illuminate\Support\Facades\Log::error(
                'RazorpayX Transfer Error: '.$e->getMessage()
            );

            return [
                'status' => false,
                'message' => 'Payment processing error. Please check logs.',
            ];
        }
    }
}
