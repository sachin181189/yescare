<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Coupon;
use DB;
use Session;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Wishlist;
use App\Models\Vendor;
use Redirect;
use Image;
use App\Models\Http\Helper;
use Illuminate\Support\Facades\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;



class RazorpayPaymentController extends Controller

{

    public function store(Request $request)

    {

        $input = $request->all();

        $productarray = Session::get('productarr');

        $orderarray = Session::get('orderarr');

        $orderarray["payment_id"]= $input['razorpay_payment_id'];

        $payment = $input['razorpay_payment_id'];

  

        if(count($input)  && !empty($input['razorpay_payment_id'])) {

                    try {

                        DB::beginTransaction();

                        $orderarray["payment_status"]= 1;

                         $orderarray["order_status"]= 1;

                        $saveorder = DB::table('order')->insertGetId($orderarray);

                            if($saveorder)

                            {

                                $saveproduct = DB::table('order_product')->insert($productarray);

                                if($saveproduct)

                                {

                                    DB::commit();

                                    return true;

                                }

                            }

                            else

                            {

                                 DB::rollback();

                                 return false;

                            }

                    } catch (Throwable $e) {

                        DB::rollback();

                        return false;

                    }

        }

    }

    public function paymentSuccess()

    {

        Session::forget('productarr');

        Session::forget('orderarr');

        Session::forget('grand_total');

        $user_id = Session::get('user_id');

        DB::table('cart')->where('user_id', $user_id)->delete();

        return view('payment_success');

    }

    public function paymentFailed()

    {

        return view('payment_failed');

    }

    public function membership_store(Request $request)

    {

        $request->validate([

            'password'=>'required',

            'confirm_password'=>'required',

            'fname'=>'required',

            'gender'=>'required',

            'address'=>'required',

            'city'=>'required',

            'state'=>'required',

            'pincode'=>'required',

            'membership'=>'required',

            'address_type'=>'required'

        ]);

        $data = $request->input();

        $email = $data['email'];

        $phone = $data['phone'];

        

        $usercount = User::select()

                ->where('phone', $phone)

                ->count();



        $usercount1 = User::select()

                ->where('email', $email)

                ->count();

                

        if($usercount == 1)

        {

            $res = array('status' => false , 'msg' => 'Mobile already exist !', 'url' => 'user-register');

            echo json_encode($res);

        }

        elseif($usercount1 == 1)

        {

            $res = array('status' => false , 'msg' => 'Email already exist !', 'url' => 'user-register');

            echo json_encode($res);

        }

        else

        {

                DB::beginTransaction();

                if($data['password'] == $data['confirm_password'])

                {

                    if($data['referred_by'] == '')

                    {

                        $referred_by = '7355671735';

                    }

                    else

                    {

                        $referred_by = $data['referred_by'];

                    }

                    $saveuserid = DB::table('users')->insertGetId(

                        [

                        'fname' => $data['fname'],

                        'email' => $data['email'],

                        'gender' => $data['gender'],

                        'phone' => $data['phone'],

                        'parent_referral_code' => $referred_by,

                        'referral_code' => $data['phone'],

                        'password' => md5($data['password']),

                        'address' => $data['address'],

                        'city' => $data['city'],

                        'state' => $data['state'],

                        'status' => 1,

                        'flat' => $data['flat'],

                        'area' => $data['area'],

                        'landmark' => $data['landmark'],

                        'zip' => $data['pincode']

                        ]

                    );

                }

                else

                {

                    $res = array('status' => false , 'msg' => 'Password not match !', 'url' => 'user-register');

                    echo json_encode($res);

                }

                if($saveuserid)

                {

                    $saveuseraddress = DB::table('user_address')->insert(

                        [

                        'user_id' => $saveuserid,

                        'fname' => $data['fname'],

                        'email' => $data['email'],

                        'phone' => $data['phone'],

                        'address' => $data['address'],

                        'city' => $data['city'],

                        'state' => $data['state'],

                        'zip' => $data['pincode'],

                        'flat' => $data['flat'],

                        'area' => $data['area'],

                        'landmark' => $data['landmark'],

                        'address_type' => $data['address_type'],

                        'is_default' => 1

                        ]

                    );

                    if($saveuseraddress)

                    {

                        $memberships_detail = DB::table('memberships')->select('*')->where('status','active')->where('id',$data['membership'])->first();

                            $duration = $memberships_detail->duration;

                            $duration_type = $memberships_detail->duration_type;

                            $currentDate = date('Y-m-d');

                            $endDate = date(

                                'Y-m-d',

                                strtotime("+$duration $duration_type", strtotime($currentDate))

                            );

                            $save_user_membership = DB::table('purchase_memberships')->insert(

                                [

                                    'user_id' => $saveuserid,

                                    'membership_id' => $memberships_detail->id,

                                    'amount' => $memberships_detail->price,

                                    'payment_status' => 'paid',

                                    'payment_method' => 'online',

                                    'transaction_id' => $data['razorpay_payment_id'],

                                    'start_date' => $currentDate,

                                    'end_date' => $endDate,

                                    'status' => 'active',

                                    'created_at' => date('Y-m-d H:i:s'),

                                    'updated_at' => date('Y-m-d H:i:s')

                                ]

                            );



                        if($save_user_membership)

                        {

                            DB::commit();

                            $res = array('status' => true , 'msg' => 'Registered successfully !', 'url' => 'login');

                            echo json_encode($res);

                        }

                        else

                        {

                            DB::rollBack();

                            $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'user-register');

                            echo json_encode($res);

                        }

                    }

                    else

                    {

                        DB::rollBack();

                        $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'user-register');

                        echo json_encode($res);

                    }

                }

                else

                {

                    DB::rollBack();

                    $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'user-register');

                    echo json_encode($res);

                }

        }

    }

// yescare funtionality start here

    public function yes_member_store(Request $request)
    {

        $request->validate([
            'phone'=>'required',
            'password'=>'required',
            'confirm_password'=>'required',
            'fname'=>'required',
            'gender'=>'required',
            'package'=>'required'
        ]);
        $data = $request->input();
        $email = $data['email'];
        $phone = $data['phone'];
        $usercount = User::select()->where('phone', $phone)->count();
        $usercount1 = 0;
        if (!empty($email)) {
            $usercount1 = User::where('email', $email)->count();
        }

        if($usercount == 1)
        {
            $res = array('status' => false , 'msg' => 'Mobile already exist !', 'url' => 'members');
            echo json_encode($res);
        }
        elseif($usercount1 == 1)
        {
            $res = array('status' => false , 'msg' => 'Email already exist !', 'url' => 'members');
            echo json_encode($res);
        }
        else
        {
                DB::beginTransaction();
                if($data['password'] == $data['confirm_password'])
                {
                    $referred_by = '7355671735';
                    $saveuserid = DB::table('users')->insertGetId(
                        [
                        'fname' => $data['fname'],
                        'email' => $data['email'],
                        'gender' => $data['gender'],
                        'phone' => $data['phone'],
                        'parent_referral_code' => $referred_by,
                        'referral_code' => $data['phone'],
                        'password' => md5($data['password']),
                        'status' => 0,
                        'user_type' => 3,
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'flat' => $data['flat'],
                        'area' => $data['area'],
                        'landmark' => $data['landmark'],
                        'zip' => $data['pincode'],
                        'registered_by' => $data['registered_by'],
                        'duration_of_diabetes' => $data['duration_of_diabetes']??'',
                        'other_medical_conditions' => $data['other_medical_conditions']??'',
                        'have_any_allergies' => $data['have_any_allergies']??'',
                        'diabetes_type' => $data['diabetes_type']??'',
                        'blood_group' => $data['blood_group']??'',
                        'emergency_person_name' => $data['emergency_person_name']??'',
                        'emergency_contact_no' => $data['emergency_contact_no']??''
                        ]

                    );
                }
                else
                {
                    $res = array('status' => false , 'msg' => 'Password not match !', 'url' => 'members');
                    echo json_encode($res);
                }
                if($saveuserid)
                {
                    $saveuseraddress = DB::table('user_address')->insert(
                        [
                        'user_id' => $saveuserid,
                        'fname' => $data['fname'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'is_default' => 1
                        ]
                    );
                    if($saveuseraddress)
                    {
                            $package_detail = DB::table('members_package')->select('*')->where('status','active')->where('id',$data['package'])->first();
                            $duration = $package_detail->duration;
                            $package_price = $package_detail->offer_price;
                            $duration_type = $package_detail->duration_type;
                            $currentDate = date('Y-m-d');
                            $endDate = date(
                                'Y-m-d',
                                strtotime("+$duration $duration_type", strtotime($currentDate))
                            );
                            $save_member_package = DB::table('purchased_package')->insert(
                                [
                                    'user_id' => $saveuserid,
                                    'package_id' => $package_detail->id,
                                    'payment_method' => $data['payment_method'],
                                    'amount' => $package_price,
                                    'payment_status' => 'pending',
                                    'start_date' => $currentDate,
                                    'end_date' => $endDate,
                                    'status' => 'inactive',
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'updated_at' => date('Y-m-d H:i:s')

                                ]

                            );
                        if($save_member_package)
                        {
                                $parent_family_array = array(
                                    'name'       => $data['fname'],
                                    'age'        => $data['age'],
                                    'gender'     => $data['gender'],
                                    'is_parent'     => 'Yes'
                                );
                                if (array_key_exists('family_members', $data)) {
                                    $familyMembers = $data['family_members'];
                                } else {
                                    $familyMembers = [];
                                }
                                array_push($familyMembers, $parent_family_array);

                                if (!empty($familyMembers)) 
                                {
                                    $now = now();

                                    $insertData = collect($familyMembers)->map(function ($member) use ($saveuserid, $now) {
                                        return [
                                            'user_id'    => $saveuserid,
                                            'name'       => $member['name'],
                                            'age'        => $member['age'],
                                            'gender'     => $member['gender'],
                                            'is_parent'  => $member['is_parent'],
                                            'created_at' => $now,
                                            'updated_at' => $now,
                                        ];
                                    })->toArray();

                                    DB::table('family_members')->insert($insertData);
                                }

                            DB::commit();

                            $total_family_count = count($familyMembers);
                            $total_amount = $total_family_count*$package_price;
                            $razorpay_amount = $total_amount*100;

                            $res = array(
                                'status' => true ,
                                'user_id' => $saveuserid,
                                'razorpay_amount' => $razorpay_amount,
                                'total_amount' => $total_amount,
                                'payment_method' => $data['payment_method'],
                                'msg' => 'Saved successfully !',
                                'url' => 'members'
                              );

                            echo json_encode($res);

                        }

                        else

                        {

                            DB::rollBack();

                            $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'members');

                            echo json_encode($res);

                        }

                    }

                    else

                    {

                        DB::rollBack();

                        $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'members');

                        echo json_encode($res);

                    }

                }

                else

                {

                    DB::rollBack();

                    $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'members');

                    echo json_encode($res);

                }

        }
    }

    public function yes_member_payment_success(Request $request)
    {
        $data = $request->input();
        if(empty($data['user_id']))
        {
            $res = array('status' => false , 'msg' => 'Invalid request !');
            echo json_encode($res);
        }
        else
        {
            DB::beginTransaction();
            $update_user_status = DB::table('users')
            ->where('id',$data['user_id'])
            ->update(
                [
                    'status' =>1,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
            if($update_user_status)
            {
                $update_package_status = DB::table('purchased_package')
                ->where('user_id',$data['user_id'])
                ->update(
                    [
                        'transaction_id' =>$data['razorpay_payment_id'],
                        'payment_status' =>'paid',
                        'status' =>'active',
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );
                if($update_package_status)
                {
                    DB::commit();
                    $res = array('status' => true , 'msg' => 'Registered successfully !', 'url' => 'member-login');
                    echo json_encode($res);
                }
                else
                {
                    $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'members');
                    echo json_encode($res);
                    DB::rollBack();
                }
            }
            else
            {
                $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'members');
                echo json_encode($res);
                DB::rollBack();
            }
        }
    }

    public function saveBooking(Request $request)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }
        $request->validate([
            'booking_date'=>'required',
            'booking_time'=>'required',
            'member_name'=>'required',
            'visit_type'=>'required'
        ]);
        $data = $request->input();
        $booking_date = date("Y-m-d", strtotime($data['booking_date']));
        $booking_time = $data['booking_time'];
        $user_id = Session::get('user_id');
        
        $user_detail = DB::table('users')->select('users.*', 'purchased_package.package_id')
        ->join('purchased_package', 'purchased_package.user_id', '=', 'users.id')
        ->where('users.id', $user_id)
        ->first();
        $package_detail = DB::table('members_package')->where('id', $user_detail->package_id)->first();
        if($user_detail)
        {
            if($package_detail->description == 'diabetic-care' || $package_detail->description == 'anual-health-care')
            {
                if($booking_date < $user_detail->next_booking)
                {
                    $res = array('status' => false , 'msg' => 'Booking not valid, Your next booking date is '.$user_detail->next_booking);
                    echo json_encode($res);
                    die;
                }
            }
                DB::beginTransaction();
                $encoded_centre = $data['centre'];
                $decoded_centre = base64_decode($encoded_centre);
                $explodecentre_branch = explode("_",$decoded_centre);
                $centre_id = $explodecentre_branch[0];
                $centre_branch_id = $explodecentre_branch[1];
            
                if($data['test_type'] == 'Other')
                {
                    if($request->hasFile('prescription'))
                    { 
                        $file = $request->file('prescription');

                        $prescription = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/prescription/'), $prescription);
                    }
                    else
                    {
                        $prescription = '';
                    }
                }
                else
                {
                    $prescription = '';
                }
                $availableFieldWorker = DB::table('users')->where('user_type',4)->where('zip',$user_detail->zip)->where('status',1)
                ->whereNotIn('id', function ($query) use ($booking_date, $booking_time) {
                    $query->select('field_worker_id')
                        ->from('bookings')
                        ->whereDate('booking_date', $booking_date)
                        ->whereTime('booking_time', $booking_time)
                        ->whereIn('booking_status', ['Pending', 'Confirmed', 'Processing']);
                })
                ->first();
                $centre_detail = DB::table('diagnostic_centre')->where('id', $centre_id)->first();
                $email = $centre_detail->email;
                $centre_code = $centre_detail->centre_code;
                $centre_email = $centre_detail->email;
                if($data['visit_type'] == 'Home')
                {
                    $payment_status = 'Unpaid';
                    $collection_charge = $centre_detail->collection_charge;
                    $razorpay_amount = $collection_charge*100;
                    $msg = 'Saved successfully !';
                }
                else
                {
                    $payment_status = 'Paid';
                    $collection_charge = 0;
                    $razorpay_amount = 0;
                    $msg = 'Your booking is confirmed !';
                }
                // check booking for user
                $check_previous_booking = DB::table('bookings')->where('member_id', $user_detail->id)->first();
                if($package_detail->description == 'anual-health-care')
                {
                    if($check_previous_booking)
                    {
                        $test_name = 'Thyroid profile, CBC, Random Blood sugar, Urine complete, BP , weight';
                    }
                    else
                    {
                        $test_name = 'CBC, Random Blood sugar, Urine complete. BP, weight';
                    }
                    $next_booking_date = date('Y-m-d', strtotime('+3 months'));
                }
                elseif($package_detail->description == 'diabetic-care')
                {
                    if($check_previous_booking)
                    {
                        $test_name = 'Blood sugar, Weight, BP';
                    }
                    else
                    {
                        $test_name = 'HbA1c, CBC, Blood sugar, Creatinine, weight, BP';
                    }
                    $next_booking_date = date('Y-m-d', strtotime('+1 months'));

                }
                else
                {
                    $test_name = 'As mention in prescription';
                    $next_booking_date = date('Y-m-d');
                }
                $booking_no = 'BOK'.rand(1000000,9999999);
                $postdata = array(
                    'booking_no' => $booking_no,
                    'customer_name' => $data['member_name'],
                    'centre_id' => $centre_id,
                    'centre_branch_id' => $centre_branch_id,
                    'package_id' => $user_detail->package_id,
                    'email' => $user_detail->email,
                    'mobile' => $user_detail->phone,
                    'booking_date' => $booking_date,
                    'booking_time' => $booking_time,
                    'prescription' => $prescription,
                    'test_type' => $data['test_type'],
                    'visit_type' => $data['visit_type'],
                    'booking_status' => 'Confirmed',
                    'payment_status' => $payment_status,
                    'test_name' => $test_name,
                    'health_worker_name' => 'NA',
                    'health_worker_email' => 'NA',
                    'health_worker_mobile' => 'NA',
                    'health_worker_id' => '0',
                    'field_worker_id' => $availableFieldWorker->id??'0',
                    'collection_charge' => $collection_charge,
                    'member_id' => $user_detail->id,
                    'created_at' => date('Y-m-d H:i:s')
                );
                $savebooking = DB::table('bookings')->insertGetId($postdata);
                if($savebooking)
                {
                    DB::table('users')
                    ->where('id',$user_detail->id)
                    ->update(
                        [
                            'next_booking' =>$next_booking_date,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]
                    );
                    if($data['visit_type'] != 'Home')
                    {
                        save_settlements('booking',$savebooking,$centre_id);
                        $centre_branch_detail = DB::table('centre_branch')->where('id', $centre_branch_id)->first();
                        $bookingData = [
                            'id' => $booking_no,
                            'member_name' => $data['member_name'],
                            'phone' => $user_detail->phone,
                            'email' => $email,
                            'booking_date' => $booking_date,
                            'booking_time' => $booking_time,
                            'package_name' => $package_detail->name,
                            'health_worker_email' => 'NA',
                            'health_worker_name' => 'NA',
                            'field_worker_email' => $availableFieldWorker->email??'NA',
                            'centre_email' => $centre_email,
                            'to_email' => $centre_email,
                            'centre_name' => $centre_branch_detail->branch_name,
                            'address' => implode(', ', array_filter([
                                $centre_branch_detail->address ?? '',
                                $centre_branch_detail->city ?? '',
                                $centre_branch_detail->state ?? '',
                                $centre_branch_detail->pincode ?? '',
                                $centre_branch_detail->landmark ?? '',
                            ], fn($value) => !is_null($value) && $value !== '')),
                            'centre_code' => $centre_code,
                            'test_name' => $test_name,
                            'booking_status' => 'Confirmed',
                            'payment_status' => 'Paid',
                        ];
                        $this->send_email($bookingData,'booking_confirmation','Booking Confirmation - Yes Care Foundation');
                    }
                    DB::commit();
                    $res = array(
                                'status' => true ,
                                'booking_id' => $savebooking,
                                'user_id' => $user_detail->id,
                                'razorpay_amount' => $razorpay_amount,
                                'msg' => $msg
                              );

                    echo json_encode($res);
                }
                else
                {
                    DB::rollBack();
                    $res = array('status' => false , 'msg' => 'Unable to book your test , please try again later.');
                    echo json_encode($res);
                }
        }
        else
        {
            DB::rollBack();
            $res = array('status' => false , 'msg' => 'Invalid user.');
            echo json_encode($res);
        }
    }
    public function send_email($arraydata='',$templatename,$subject)
    {
        $send = Mail::send($templatename, [
            'data' => (object) $arraydata
        ], function ($message) use ($arraydata,$subject) {

            $message->to($arraydata['to_email'])
                ->bcc([
                    'info@yescarefoundation.org'
                ])
                ->subject($subject);

        });

        return true;    
    }
    public function yes_booking_success(Request $request)
    {
        $data = $request->input();
        if(empty($data['id']))
        {
            $res = array('status' => false , 'msg' => 'Invalid request !');
            echo json_encode($res);
        }
        else
        {
            DB::beginTransaction();
            $update_booking_status = DB::table('bookings')
            ->where('id',$data['id'])
            ->update(
                [
                    'payment_status' =>'Paid',
                    'txn_no' =>$data['razorpay_payment_id'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
            if($update_booking_status)
            {
                $booking_detail = DB::table('bookings')->where('id', $data['id'])->first();

                save_settlements('booking',$data['id'],$booking_detail->centre_id);

                $package_detail = DB::table('members_package')->where('id', $booking_detail->package_id)->first();
                $centre_detail = DB::table('diagnostic_centre')->where('id', $booking_detail->centre_id)->first();
                $centre_branch_detail = DB::table('centre_branch')->where('id', $booking_detail->centre_branch_id)->first();
                $availableFieldWorker = DB::table('users')->where('id',$booking_detail->field_worker_id)->where('status',1)->first();
                $bookingData = [
                    'id' => $booking_detail->booking_no,
                    'member_name' => $booking_detail->customer_name,
                    'phone' => $booking_detail->mobile,
                    'email' => $booking_detail->email,
                    'to_email' => $centre_detail->email,
                    'booking_date' => $booking_detail->booking_date,
                    'booking_time' => $booking_detail->booking_time,
                    'test_name' => $booking_detail->test_name,
                    'package_name' => $package_detail->name,
                    'health_worker_email' => 'NA',
                    'health_worker_name' => 'NA',
                    'field_worker_email' => $availableFieldWorker->email??'NA',
                    'centre_email' => $centre_detail->email,
                    'centre_name' => $centre_branch_detail->branch_name,
                    'centre_code' => $centre_detail->centre_code,
                    'address' => implode(', ', array_filter([
                        $centre_branch_detail->address ?? '',
                        $centre_branch_detail->city ?? '',
                        $centre_branch_detail->state ?? '',
                        $centre_branch_detail->pincode ?? '',
                        $centre_branch_detail->landmark ?? '',
                    ], fn($value) => !is_null($value) && $value !== '')),
                    'booking_status' => 'Confirmed',
                    'payment_status' => 'Paid'
                ];
                $this->send_email($bookingData,'booking_confirmation','Booking Confirmation - Yes Care Foundation');

                DB::commit();
                $res = array('status' => true , 'msg' => 'Your booking is confirmed !');
                echo json_encode($res);
            }
            else
            {
                $res = array('status' => false , 'msg' => 'Something went wrong !');
                echo json_encode($res);
                DB::rollBack();
            }
        }
    }

    public function apply_job(Request $request)
    {

        $request->validate([

            'position_applied'=>'required',
            
            'mobile_number'=>'required',

            'candidate_name'=>'required',

            'father_husband_name'=>'required',

            'date_of_birth'=>'required',

            'gender'=>'required',

            'address'=>'required',

            'city'=>'required',

            'state'=>'required',

            'pincode'=>'required',

            'qualification'=>'required',

            'candidate_photo'=>'required|file|max:8048',

            'identity_proof'=>'required|file|max:8048',

            'declaration_accepted'=>'required',

            'email'=>'required'

        ]);

        $amount = 50;

        $data = $request->input();

        $email = $data['email'];

        $mobile_number = $data['mobile_number'];

        $usercount = DB::table('job_applications')->select()

                ->where('mobile_number', $mobile_number)

                ->count();



        $usercount1 = DB::table('job_applications')->select()

                ->where('email', $email)

                ->count();

                

        if($usercount == 1)

        {

            $res = array('status' => false , 'msg' => 'You already applied for this job !');

            echo json_encode($res);

        }

        elseif($usercount1 == 1)

        {

            $res = array('status' => false , 'msg' => 'You already applied for this job !');

            echo json_encode($res);

        }

        else

        {

                    if($request->hasFile('identity_proof'))
                    { 
                        $file = $request->file('identity_proof');

                        $identity_proof = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/identity_proof/'), $identity_proof);
                    }
                    else
                    {
                        $identity_proof = '';
                    }
                    if($request->hasFile('candidate_photo'))
                    { 
                        $file = $request->file('candidate_photo');

                        $candidate_photo = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/candidate_photo/'), $candidate_photo);
                    }
                    else
                    {
                        $candidate_photo = '';
                    }
                    DB::beginTransaction();
                    $saveformid = DB::table('job_applications')->insertGetId(
                        [
                        'position_applied' => $data['position_applied'],
                        'mobile_number' => $data['mobile_number'],
                        'candidate_name' => $data['candidate_name'],
                        'father_husband_name' => $data['father_husband_name'],
                        'date_of_birth' => $data['date_of_birth'],
                        'email' => $data['email'],
                        'gender' => $data['gender'],
                        'address' => $data['address'],
                        'flat' => $data['flat'],
                        'area' => $data['area'],
                        'landmark' => $data['landmark'],
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'pincode' => $data['pincode'],
                        'qualification' => $data['qualification'],
                        'has_experience' => $data['has_experience'],
                        'experience_details' => $data['experience_details'],
                        'candidate_photo' => $candidate_photo,
                        'identity_proof' => $identity_proof,
                        'declaration_accepted' => $data['declaration_accepted'],
                        'amount' => $amount,
                        'payment_status' => 'Pending',
                        ]

                    );

                if($saveformid)

                {

                    DB::commit();
                    $razorpay_amount = $amount*100;

                    $res = array(
                        'status' => true ,
                        'id' => $saveformid,
                        'razorpay_amount' => $razorpay_amount,
                        'msg' => 'Saved successfully !',
                      );

                    echo json_encode($res);

                }

                else

                {

                    DB::rollBack();

                    $res = array('status' => false , 'msg' => 'Something went wrong !');

                    echo json_encode($res);

                }

        }
    }
    public function apply_job_success(Request $request)
    {
        $data = $request->input();
        if(empty($data['id']))
        {
            $res = array('status' => false , 'msg' => 'Invalid request !');
            echo json_encode($res);
        }
        else
        {
            DB::beginTransaction();
            $update_user_status = DB::table('job_applications')
            ->where('id',$data['id'])
            ->update(
                [
                    'payment_status' =>'Success',
                    'txn_no' =>$data['razorpay_payment_id'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
            if($update_user_status)
            {
                $job_detail = DB::table('job_applications')->where('id', $data['id'])->first();

                $jobData = [
                    'position_applied' => $job_detail->position_applied,
                    'mobile_number' => $job_detail->mobile_number,
                    'candidate_name' => $job_detail->candidate_name,
                    'date_of_birth' => $job_detail->date_of_birth,
                    'email' => $job_detail->email,
                    'to_email' => 'info@yescarefoundation.org',
                    'gender' => $job_detail->gender,
                    'qualification' => $job_detail->qualification,
                    'payment_status' => $job_detail->payment_status
                ];
                $this->send_email($jobData,'applied_job_notification','Job Applied - Yes Care Foundation');
                DB::commit();
                $res = array('status' => true , 'msg' => 'Applied successfully !');
                echo json_encode($res);
            }
            else
            {
                $res = array('status' => false , 'msg' => 'Something went wrong !');
                echo json_encode($res);
                DB::rollBack();
            }
        }
    }
    public function donation_store(Request $request)
    {

        $request->validate([
            'donor_name'=>'required',
            'donor_address'=>'required',
            'donor_mobile'=>'required',
            'donor_email'=>'required',
            'amount'=>'required'
        ]);

        $data = $request->input();

        DB::beginTransaction();

            $savedonationid = DB::table('donations')->insertGetId(
                [
                    'donor_name' => $data['donor_name'],
                    'donor_email' => $data['donor_email'],
                    'donor_address' => $data['donor_address'],
                    'donor_mobile' => $data['donor_mobile'],
                    'amount' => $data['amount'],
                    'payment_status' => 'pending',
                    'remarks' => $data['remarks'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'razorpay_order_id' => 'DNO'.rand(100000,99999999)
                ]
            );
        if($savedonationid)
        {
            DB::commit();
            $razorpay_amount = $data['amount']*100;
            $res = array(
                'status' => true ,
                'id' => $savedonationid,
                'razorpay_amount' => $razorpay_amount,
                'msg' => 'Saved successfully !',
              );
            echo json_encode($res);
        }
        else
        {
            DB::rollBack();
            $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'index');
            echo json_encode($res);
        }
    }
    public function donation_store_success(Request $request)
    {
        $data = $request->input();
        if(empty($data['id']))
        {
            $res = array('status' => false , 'msg' => 'Invalid request !');
            echo json_encode($res);
        }
        else
        {
            DB::beginTransaction();
            $update_user_status = DB::table('donations')
            ->where('id',$data['id'])
            ->update(
                [
                    'payment_status' =>'paid',
                    'transaction_id' =>$data['razorpay_payment_id'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
            if($update_user_status)
            {
                $donation_detail = DB::table('donations')->where('id', $data['id'])->first();

                $donation = [
                    'certificate_no' => 'DON-'.$data['id'],
                    'donor_name' => $donation_detail->donor_name,
                    'amount' => $donation_detail->amount,
                    'donation_date' => date('d F Y'),
                    'transaction_id' => $data['razorpay_payment_id'],
                    'to_email' => $donation_detail->donor_email
                ];
                $this->send_email($donation,'donation_certificate','Donation - Yes Care Foundation');

                DB::commit();
                $res = array('status' => true , 'msg' => 'Donated successfully !');
                echo json_encode($res);
            }
            else
            {
                $res = array('status' => false , 'msg' => 'Something went wrong !');
                echo json_encode($res);
                DB::rollBack();
            }
        }
    }

}

