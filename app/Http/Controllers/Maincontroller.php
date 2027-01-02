<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use DB;
use Session;
use URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Illuminate\Support\Facades\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use App\Helpers\helpers;


    // 1=>yes user , 2=>health worker , 3=> yes care member, 4=> yes care field worker

class Maincontroller extends Controller
{
    public function index(){
        // $visitorId = getVisitorId();
        
        // $notification = getUnreadNotifications($visitorId);
        // print_r($notification);
        $package = DB::table('members_package')->select('*')->where('status','active')->orderBy('id','desc')->get();
        $yescare_videos = DB::table('yescare_videos')->select('*')->where('status', 'Active')->orderBy('id', 'desc')->skip(2)->take(3)->get();

        $yescare_latest_videos = DB::table('yescare_videos')->select('*')->where('status','Active')->orderBy('id','desc')->limit(2)->get();

        return view('index',array('member_package' => $package,'yescare_videos' => $yescare_videos,'yescare_latest_videos' => $yescare_latest_videos));
    }
    public function health_worker(){
        return view('healthworker');
    }
    // public function sendOtp(Request $request)
    // {
    //     $data = $request->input();
    //     $mobile = $data['mobile'];
    //     $usercount = User::select()
    //             ->where('phone', $mobile)
    //             ->count();
    //     if($usercount == 0)
    //     {
    //         $otp = rand(100000,999999);
    //         Session::put('mobile_otp', $otp);
    //         Session::put('register_mobile', $mobile);
    //         // send_otp($mobile,$otp);
    //         $resarray = array(
    //             'msg'=>'Otp send successfully',
    //             'otp'=>$otp,
    //             'status'=>200
    //             );
    //     }
    //     else
    //     {
    //         $resarray = array(
    //             'msg'=>'Mobile already registered',
    //             'status'=>201
    //             );
    //     }
    //     return $resarray;
    // }
    public function sendOTP(Request $request)
    {
        
        $request->validate([
            'mobile' => 'required'
        ]);

        $mobile = $request->mobile;
        $otp = random_int(100000,999999);

        $exists = DB::table('otp_verifications')
            ->where('mobile', $mobile)
            ->exists();

        if ($exists) {

            DB::table('otp_verifications')
                ->where('mobile', $mobile)
                ->update([
                    'otp' => $otp,
                    'verified' => 0,
                    'expires_at' => now()->addMinutes(5),
                    'updated_at' => now()
                ]);

        } else {

            DB::table('otp_verifications')
                ->insert([
                    'mobile' => $mobile,
                    'otp' => $otp,
                    'verified' => 0,
                    'expires_at' => now()->addMinutes(5),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

        }

        $response = Http::withToken(config('services.whatsapp.token'))
            ->post(
                "https://graph.facebook.com/" .
                config('services.whatsapp.version') .
                "/" .
                config('services.whatsapp.phone_number_id') .
                "/messages",
                [

                    "messaging_product"=>"whatsapp",

                    "to"=>"91".$mobile,

                    "type"=>"template",

                    "template"=>[
                        "name"=>"otp_message",

                        "language"=>[
                            "code"=>"en_US"
                        ],

                        "components"=>[
                            [
                                "type"=>"body",

                                "parameters"=>[
                                    [
                                        "type"=>"text",
                                        "text"=>$otp
                                    ]
                                ]
                            ]
                        ]
                    ]

                ]
            );

        if($response->successful())
        {
            return response()->json([
                'status'=>true,
                'message'=>'OTP sent successfully'
            ]);
        }

        return response()->json([
            'status'=>false,
            'message'=>'Failed to send OTP',
            'error'=>$response->json()
        ]);
    }
    public function verifyOtp(Request $request)
    {
        $data = $request->input();
        $mobile = $data['mobile'];
        $otp = $data['otp'];
        if(Session::get('mobile_otp') == $otp)
        {
            $resarray = array(
            'msg'=>'Otp verified',
            'status'=>200
            );
        }
        else
        {
             $resarray = array(
            'msg'=>'Invalid otp',
            'status'=>201
            );
        }
        return $resarray;
    }
    public function checkRefferalCode(Request $request)
    {
        $data = $request->input();
        $referral_code = $data['referral_code'];
        return DB::table('users')
            ->where('referral_code',$referral_code)
            ->get();
    }
    public function save_health_worker(Request $request)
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
            'address_type'=>'required'
        ]);
        $data = $request->input();
        $email = $data['email'];
        $phone = $data['phone'];
        $pincode = $data['pincode'];
        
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
                    if($request->hasFile('qualification'))
                    { 
                        $file = $request->file('qualification');

                        $qualification = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/qualification/'), $qualification);
                    }
                    else
                    {
                        $qualification = '';
                    }
                    if($request->hasFile('health_care_experience'))
                    { 
                        $file1 = $request->file('health_care_experience');

                        $health_care_experience = time().'.'.$file1->getClientOriginalExtension();

                        $file1->move(public_path('yes/health_care_experience/'), $health_care_experience);
                    }
                    else
                    {
                        $health_care_experience = '';
                    }
                    if($request->hasFile('address_proof'))
                    { 
                        $file = $request->file('address_proof');

                        $address_proof = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/address_proof/'), $address_proof);
                    }
                    else
                    {
                        $address_proof = '';
                    }
                    if(isset($data['refer']) && !empty($data['refer']))
                    {
                        $referred_by = base64_decode($data['refer']);
                        $registered_by = DB::table('users')
                        ->where('phone',$referred_by)
                        ->first();
                        $registered_by = $registered_by->id;
                    }
                    else
                    {
                        $referred_by = env('REFERRED_BY');
                        $registered_by = 0;
                    }
                    $saveuserid = DB::table('users')->insertGetId(
                        [
                        'fname' => $data['fname'],
                        'email' => $data['email'],
                        'gender' => $data['gender'],
                        'phone' => $data['phone'],
                        'parent_referral_code' => $referred_by,
                        'registered_by' => $registered_by,
                        'referral_code' => $data['phone'],
                        'password' => md5($data['password']),
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'status' => 1,
                        'user_type' => 2,
                        'flat' => $data['flat'],
                        'area' => $data['area'],
                        'landmark' => $data['landmark'],
                        'zip' => $data['pincode'],
                        'medical_condition' => $data['medical_condition'],
                        'field_work_experience' => $data['field_work_experience'],
                        'registered_as' => $data['registered_as'],
                        'qualification' => $qualification,
                        'address_proof' => $address_proof,
                        'health_care_experience' => $health_care_experience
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
    }
    public function login()
    {
        return view('login');
    }
    public function logout()
    {
        Session::flush();
        Session::regenerate();
        Session::invalidate();
        return redirect('login');
    }
    public function userLogin(Request $request)
    {
        $request->validate([
            'password'=>'required',
            'auth_id'=>'required'
        ],
        [
            'auth_id.required' => 'Email or Phone is required !',
        ]);
        $data = $request->input();
        $auth_id = $data['auth_id'];

        $getUser = User::select('id','phone','email','fname','user_type','zip')
        ->where(function($q) use ($auth_id){
          $q->where('email', $auth_id)
            ->orWhere('phone', $auth_id);
        })
        ->where('password',md5($data['password']))
        ->where('status',1)
        ->first();
        if($getUser)
        {

            $id = $getUser->id;
            $fname = $getUser->fname." ".$getUser->lname;
            $phone = $getUser->phone;
            $email = $getUser->email;
            $zip = $getUser->zip;
            $user_type = $getUser->user_type;

            Session::put('user_id', $id);
            Session::put('refer', base64_encode($phone));
            Session::put('user_name', $fname);
            Session::put('user_phone', $phone);
            Session::put('user_email', $email);
            Session::put('user_type', $user_type);
            Session::put('user_zip', $zip);
            return redirect('dashboard');
            
        }
        else
        {
            return redirect('login')->with('error', 'Email/Mobile or password was wrong !');
        }
    }
    public function dashboard()
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }
        $package = DB::table('members_package')->select('*')->where('status','active')->get();

        $bookings = array();
        $user_member = array();
        $user_detail = DB::table('users')->select('*')->where('id',Session::get('user_id'))->first();
        $address_detail = DB::table('user_address')->select('address_type')->where('user_id',Session::get('user_id'))->first();

        if(Session::get('user_type') == 2)
        {
            // health worker
            $bookings = DB::table('bookings')->select('*')->where('health_worker_id',Session::get('user_id'))->orderBy('id','desc')->get();
            $user_member = DB::table('users')
            ->join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
            ->join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
            ->select(
                'users.id',
                'users.fname',
                'users.phone',
                'users.email',
                'users.gender',
                'users.address',
                'users.flat',
                'users.area',
                'users.landmark',
                'users.city',
                'users.state',
                'users.zip',
                'users.status',
                'users.created_at',
                'members_package.name as membership_name','members_package.description','purchased_package.payment_method','purchased_package.payment_status'
            )
            ->where('users.status', 1)
            ->where('users.registered_by', Session::get('user_id'))
            ->get();
            $vitals_log = DB::table('vitals_sugar_log')
            ->join('users', 'users.id', '=', 'vitals_sugar_log.user_id')
            ->select(
                'vitals_sugar_log.*',
                'users.fname as user_name'
            )
            ->where('users.status', 1)
            ->where('vitals_sugar_log.recorded_by', Session::get('user_id'))
            ->get();
            $total_report = DB::table('bookings')->select('id')->where('health_worker_id',Session::get('user_id'))->whereNotNull('report_file')->where('report_file', '!=', '')->count();

            $total_vital_log = DB::table('vitals_sugar_log')->select('id')->where('recorded_by',Session::get('user_id'))->count();
            $total_normal_fasting = DB::table('vitals_sugar_log')->select('id')->where('recorded_by',Session::get('user_id'))->where('fasting_sugar','<',100)->count();
            $total_high_alert = DB::table('vitals_sugar_log')->select('id')->where('recorded_by',Session::get('user_id'))->where('fasting_sugar','>=',126)->where('pp_sugar','>=',200)->count();

            return view('health_worker_dashboard',array(
                'member_package' => $package,
                'user_member'=>$user_member,
                'bookings'=>$bookings,
                'user_detail'=>$user_detail,
                'address_detail'=>$address_detail,
                'total_report'=>$total_report,
                'total_vital_log'=>$total_vital_log,
                'total_normal_fasting'=>$total_normal_fasting,
                'total_high_alert'=>$total_high_alert,
                'vitals_log'=>$vitals_log
            ));
        }
        elseif(Session::get('user_type') == 4)
        {
            // field worker
            $bookings = DB::table('bookings')->select('*')->where('field_worker_id',Session::get('user_id'))->orderBy('id','desc')->get();
            // $user_member = DB::table('users')->select('id','fname','phone','email','gender','address','flat','area','landmark','city','state','zip','created_at')->where('status',1)->where('registered_by',Session::get('user_id'))->get();
                        $user_member = DB::table('users')
            ->join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
            ->join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
            ->select(
                'users.id',
                'users.fname',
                'users.phone',
                'users.email',
                'users.gender',
                'users.address',
                'users.flat',
                'users.area',
                'users.landmark',
                'users.city',
                'users.state',
                'users.zip',
                'users.status',
                'users.created_at',
                'members_package.name as membership_name','purchased_package.payment_method','purchased_package.payment_status'
            )
            ->where('users.status', 1)
            ->where('users.registered_by', Session::get('user_id'))
            ->get();
            return view('field_worker_dashboard',array(
                'member_package' => $package,
                'user_member'=>$user_member,
                'bookings'=>$bookings,
                'user_detail'=>$user_detail,
                'address_detail'=>$address_detail
            ));
        }
        else
        {
            // memeber
            $user_pacakge_plan = DB::table('users')
            ->join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
            ->join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
            ->select(
                'users.id',
                'users.city',
                'users.state',
                'members_package.name as membership_name',
                'members_package.description'
            )
            ->where('users.status', 1)
            ->where('users.id', Session::get('user_id'))
            ->first();
            $vitals_log = DB::table('vitals_sugar_log')
            ->join('users', 'users.id', '=', 'vitals_sugar_log.recorded_by')
            ->select(
                'vitals_sugar_log.*',
                'users.fname as user_name'
            )
            ->where('users.status', 1)
            ->where('user_id', Session::get('user_id'))
            ->get();
            $latest_vitals_log = DB::table('vitals_sugar_log')
            ->select('*')
            ->where('user_id', Session::get('user_id'))
            ->orderBy('id','desc')
            ->first();

            $diet_chart = DB::table('diet_charts')
            ->select('*')
            ->where('user_id', Session::get('user_id'))
            ->first();

            $centre_list = DB::table('diagnostic_centre')
            ->select('*')
            ->where('zip', Session::get('user_zip'))
            ->get();
            // dd(Session::get('user_zip'));

            $bookings = DB::table('bookings')->select('*')->where('member_id',Session::get('user_id'))->orderBy('id','desc')->get();
            $user_member = DB::table('users')->select('id','fname','phone','email','gender','address','flat','area','landmark','city','state','zip','created_at')->where('status',1)->where('registered_by',Session::get('user_id'))->get();

            $family_members = DB::table('family_members')->select('*')->where('user_id',Session::get('user_id'))->get();

            $user_payment = DB::table('purchased_package')
            ->where('user_id', Session::get('user_id'))
            ->get();

            return view('member_dashboard',array(
                'member_package' => $package,
                'user_member'=>$user_member,
                'bookings'=>$bookings,
                'user_detail'=>$user_detail,
                'address_detail'=>$address_detail,
                'vitals_log'=>$vitals_log,
                'diet_chart'=>$diet_chart,
                'user_payment'=>$user_payment,
                'centre_list'=>$centre_list,
                'family_members'=>$family_members,
                'latest_vitals_log'=>$latest_vitals_log,
                'user_pacakge_plan'=>$user_pacakge_plan
            ));
        }
    }
    public function members(){
        $package = DB::table('members_package')->select('*')->where('status','active')->orderBy('sequence','asc')->get();
        return view('members',array('member_package' => $package));
    }
    public function saveContactUs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required',
            'email'   => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $savecontactus = DB::table('contactus')->insert([
            'name'       => $request->name,
            'email'      => $request->email,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($savecontactus) {
            return response()->json([
                'status' => true,
                'msg' => 'Message sent. We will contact you soon!'
            ]);
        }

        return response()->json([
            'status' => false,
            'msg' => 'Something went wrong. Please try again!'
        ], 500);
    }
    public function field_worker(){
        return view('fieldworker');
    }
    public function save_field_worker(Request $request)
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
            'address_type'=>'required'
        ]);
        $data = $request->input();
        $email = $data['email'];
        $phone = $data['phone'];
        $pincode = $data['pincode'];
        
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
                    if($request->hasFile('qualification'))
                    { 
                        $file = $request->file('qualification');

                        $qualification = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/qualification/'), $qualification);
                    }
                    else
                    {
                        $qualification = '';
                    }
                    if($request->hasFile('address_proof'))
                    { 
                        $file = $request->file('address_proof');

                        $address_proof = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/address_proof/'), $address_proof);
                    }
                    else
                    {
                        $address_proof = '';
                    }
                    if(isset($data['refer']) && !empty($data['refer']))
                    {
                        $referred_by = base64_decode($data['refer']);
                        $registered_by = DB::table('users')
                        ->where('phone',$referred_by)
                        ->first();
                        $registered_by = $registered_by->id;
                    }
                    else
                    {
                        $referred_by = env('REFERRED_BY');
                        $registered_by = 0;
                    }
                    $saveuserid = DB::table('users')->insertGetId(
                        [
                        'fname' => $data['fname'],
                        'email' => $data['email'],
                        'gender' => $data['gender'],
                        'phone' => $data['phone'],
                        'parent_referral_code' => $referred_by,
                        'registered_by' => $registered_by,
                        'referral_code' => $data['phone'],
                        'password' => md5($data['password']),
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'status' => 1,
                        'user_type' => 4,
                        'flat' => $data['flat'],
                        'area' => $data['area'],
                        'landmark' => $data['landmark'],
                        'zip' => $data['pincode'],
                        'medical_condition' => $data['medical_condition'],
                        'field_work_experience' => $data['field_work_experience'],
                        'registered_as' => $data['registered_as'],
                        'qualification' => $qualification,
                        'address_proof' => $address_proof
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
    }
    public function contact_us()
    {
        return view('contactus');
    }
    public function health_plan(){
        $package = DB::table('members_package')->select('*')->where('status','active')->get();
        return view('health_plan',array('member_package' => $package));
    }
    public function privacy_policy(){
        return view('privacy_policy');
    }
    public function term_condition(){
        return view('term_condition');
    }
    public function about_us(){
        return view('aboutus');
    }
    public function donation(){
        return view('donation');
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
    public function send_email_withoutbcc($arraydata='',$templatename,$subject)
    {
        $send = Mail::send($templatename, [
            'data' => (object) $arraydata
        ], function ($message) use ($arraydata,$subject) {

            $message->to($arraydata['to_email'])
                ->subject($subject);

        });

        return true;     
    }
    public function update_user_address(Request $request)
    {

        $request->validate([
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'pincode'=>'required',
            'address_type'=>'required'
        ]);

        DB::beginTransaction();
        $data = $request->input();
        $user_id = Session::get('user_id');
            $update_user_address = DB::table('users')
            ->where('id',$user_id)
            ->update(
                [
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'state' => $data['state'],
                    'flat' => $data['flat'],
                    'area' => $data['area'],
                    'landmark' => $data['landmark'],
                    'zip' => $data['pincode'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
            if($update_user_address)
            {

                $address_detail = DB::table('user_address')->select('*')->where('user_id',Session::get('user_id'))->first();

                $updateaddress = DB::table('user_address')->where('id',$address_detail->id)->update(
                    [
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'state' => $data['state'],
                    'zip' => $data['pincode'],
                    'flat' => $data['flat'],
                    'area' => $data['area'],
                    'landmark' => $data['landmark'],
                    'address_type' => $data['address_type'],
                    'is_default' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                    ]
                );
                if($updateaddress)
                {
                    DB::commit();
                    $res = array('status' => true , 'msg' => 'Address saved !');
                    echo json_encode($res);
                }
                else
                {
                    DB::rollBack();
                    $res = array('status' => false , 'msg' => 'Unable to save address !');
                    echo json_encode($res);
                }
            }
            else
            {
                DB::rollBack();
                $res = array('status' => false , 'msg' => 'Something went wrong !');
                echo json_encode($res);
            }
    }
    public function update_profile(Request $request)
    {
        $request->validate([
            'fname'=>'required',
            'gender'=>'required'
        ]);

        DB::beginTransaction();
        $data = $request->input();
        $user_id = Session::get('user_id');
            if($request->hasFile('image'))
            { 
                $file1 = $request->file('image');

                $image = time().'.'.$file1->getClientOriginalExtension();

                $file1->move(public_path('yes/profile_image/'), $image);
            }
            else
            {
                $image = '';
            }
            $update_user_profile = DB::table('users')
            ->where('id',$user_id)
            ->update(
                [
                    'fname' => $data['fname'],
                    'email' => $data['email'],
                    'gender' => $data['gender'],
                    'duration_of_diabetes' => $data['duration_of_diabetes']??'',
                    'other_medical_conditions' => $data['other_medical_conditions']??'',
                    'have_any_allergies' => $data['have_any_allergies']??'',
                    'emergency_person_name' => $data['emergency_person_name']??'',
                    'emergency_contact_no' => $data['emergency_contact_no']??'',
                    'emergency_relationship' => $data['emergency_relationship']??'',
                    'hw_qualification' => $data['hw_qualification']??'',
                    'hw_reg_no' => $data['hw_reg_no']??'',
                    'image' => $image,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            if($update_user_profile)
            {
                DB::commit();
                $res = array('status' => true , 'msg' => 'Profile updated !');
                echo json_encode($res);
            }
            else
            {
                DB::rollBack();
                $res = array('status' => false , 'msg' => 'Unable to update profile !');
                echo json_encode($res);
            }
    }
    public function update_password(Request $request)
    {
        $request->validate([
            'password'=>'required',
            'confirm_password'=>'required',
            'current_password'=>'required'
        ]);

        DB::beginTransaction();
        $data = $request->input();
        if($data['password'] == $data['confirm_password'])
        {
            $user_id = Session::get('user_id');
            $user_detail = DB::table('users')->select('password')->where('id',Session::get('user_id'))->first();
            if(md5($data['current_password']) == $user_detail->password)
            {
                $update_user_profile = DB::table('users')
                ->where('id',$user_id)
                ->update(
                    [
                        'password' => md5($data['password']),
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );

                if($update_user_profile)
                {
                    DB::commit();
                    $res = array('status' => true , 'msg' => 'Password changed !');
                    echo json_encode($res);
                }
                else
                {
                    DB::rollBack();
                    $res = array('status' => false , 'msg' => 'Unable to update profile !');
                    echo json_encode($res);
                }
            }
            else
            {
                DB::rollBack();
                $res = array('status' => false , 'msg' => 'Current passworrd was wrong !');
                echo json_encode($res);
            }
        }
        else
        {
            DB::rollBack();
            $res = array('status' => false , 'msg' => 'Passworrd not match !');
            echo json_encode($res);
        }
    }
    public function upload_report(Request $request)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }
        $request->validate([
            'booking'=>'required',
            'status'=>'required'
        ]);

        DB::beginTransaction();
        $data = $request->input();
        if($request->hasFile('report_file'))
        { 
            $file = $request->file('report_file');

            $report_file = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('yes/report_file/'), $report_file);

            $update_booking = DB::table('bookings')
            ->where('id',$data['booking'])
            ->update(
                [
                    'booking_status' => $data['status'],
                    'report_file' => $report_file,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

        }
        else
        {
            $update_booking = DB::table('bookings')
            ->where('id',$data['booking'])
            ->update(
                [
                    'booking_status' => $data['status'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
        }

        if($update_booking)
        {
            if($request->hasFile('diet_chart'))
            { 
                $diet_detail = DB::table('diet_charts')->select('id')->where('user_id',Session::get('user_id'))->first();
                if($diet_detail)
                {
                    $file = $request->file('diet_chart');

                    $diet_chart = time().'.'.$file->getClientOriginalExtension();

                    $file->move(public_path('yes/diet_chart/'), $diet_chart);

                    $update_diet = DB::table('diet_charts')
                    ->where('id',$diet_detail->id)
                    ->update(
                        [
                            'diet_chart' => $diet_chart,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]
                    );
                }
                else
                {
                    $file = $request->file('diet_chart');

                    $diet_chart = time().'.'.$file->getClientOriginalExtension();

                    $file->move(public_path('yes/diet_chart/'), $diet_chart);
                        $save_diet_chart = DB::table('diet_charts')->insertGetId(
                        [
                        'user_id' => Session::get('user_id'),
                        'diet_chart' => $diet_chart,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                        ]
                    );
                }

            }
            DB::commit();
            return redirect('/dashboard')->with('success','Status updated');
        }
        else
        {
            DB::rollBack();
            return redirect('/dashboard')->with('error','Something went wrong');
        }
    }
    public function certificate()
    {
        return view('certificate');
    }
    public function download_idcard()
    {
        // Your actual queries
        $id = Session::get('user_id');
        // $member = DB::table('users')->where('id', $id)->first();
        $member = DB::table('users')
            ->where('status', 1)
            ->where('id', Session::get('user_id'))
            ->first();
        // return view('idcard',array('member'=>$member));

        $pdf = Pdf::loadView('idcard', compact(
            'member'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('idcard.pdf');
    }
    public function download_certificate()
    {
        // Your actual queries
        $id = Session::get('user_id');
        // $member = DB::table('users')->where('id', $id)->first();
        $member = DB::table('users')
            ->join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
            ->join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
            ->select(
                'users.id',
                'users.fname',
                'users.phone',
                'users.email',
                'users.gender',
                'users.address',
                'users.flat',
                'users.area',
                'users.landmark',
                'users.city',
                'users.state',
                'users.zip',
                'users.status',
                'users.created_at',
                'members_package.name as package_name',
                'members_package.description',
                'members_package.price',
                'purchased_package.created_at as issued_date'
            )
            ->where('users.status', 1)
            ->where('members_package.status', 'active')
            ->where('users.id', Session::get('user_id'))
            ->first();
            // return view('bachatcard');
        if($member->description == 'bachat-card'){
            $pdf = Pdf::loadView('bachatcard', compact(
                'member'
            ));
        }else{
            $pdf = Pdf::loadView('certificate_view', compact(
            'member'
            ));
        }


        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('certificate.pdf');
    }
    public function save_vitals_log(Request $request)
    {
        $request->validate([
            'user_id'=>'required',
            'checkup_date'=>'required',
            'fasting_sugar'=>'required',
            'pp_sugar'=>'required',
            'hba1c'=>'required',
            'blood_pressure'=>'required',
            'body_weight'=>'required'
        ]);
        $data = $request->input();
        $save_vitals_log = DB::table('vitals_sugar_log')->insertGetId(
            [
            'user_id' => $data['user_id'],
            'checkup_date' => $data['checkup_date'],
            'fasting_sugar' => $data['fasting_sugar'],
            'pp_sugar' => $data['pp_sugar'],
            'hba1c' => $data['hba1c'],
            'blood_pressure' => $data['blood_pressure'],
            'body_weight' => $data['body_weight'],
            'recorded_by' => Session::get('user_id'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
            ]
        );
        if($save_vitals_log)
        {
            DB::commit();
            $res = array('status' => true , 'msg' => 'Logs saved !', 'url' => 'login');
            echo json_encode($res);
        }
        else
        {
            DB::rollBack();
            $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'dashboard');
            echo json_encode($res);
        }
        
    }
    public function get_centre_list(Request $request)
    {
        $type = $request->centre_type;
        $visit_type = $request->visit_type;
        $zip = Session::get('user_zip');
        // $centre_list = DB::table('diagnostic_centre')
        // ->join('centre_branch', 'diagnostic_centre.id', '=', 'centre_branch.centre_id')
        // ->where('diagnostic_centre.type', $type)
        // ->whereIn('diagnostic_centre.service_type', [$visit_type, 'Both'])
        // ->where('centre_branch.zip', $zip)
        // ->where('diagnostic_centre.status', 'Active')
        // ->where('centre_branch.status', 'Active')
        // ->select('diagnostic_centre.id','centre_branch.branch_name as centre_name','diagnostic_centre.collection_charge',DB::raw("TO_BASE64(CONCAT(diagnostic_centre.id, '_', centre_branch.id)) as c_id"))
        // ->distinct()
        // ->get();
        $centre_list = DB::table('diagnostic_centre')
        ->join('centre_branch', 'diagnostic_centre.id', '=', 'centre_branch.centre_id')
        ->where('diagnostic_centre.type', $type)
        ->whereIn('diagnostic_centre.service_type', [$visit_type, 'Both'])
        ->where('centre_branch.zip', $zip)
        ->where('diagnostic_centre.status', 'Active')
        ->where('centre_branch.status', 'Active')
        ->select(
            'diagnostic_centre.id',
            'centre_branch.branch_name as centre_name',
            'diagnostic_centre.collection_charge',

            DB::raw("
                TRIM(
                    CONCAT_WS(', ',
                        NULLIF(TRIM(centre_branch.address), ''),
                        NULLIF(TRIM(centre_branch.city), ''),
                        NULLIF(TRIM(centre_branch.state), ''),
                        NULLIF(TRIM(centre_branch.landmark), ''),
                        NULLIF(TRIM(centre_branch.zip), '')
                    )
                ) AS address
            "),

            DB::raw("
                TO_BASE64(
                    CONCAT(diagnostic_centre.id, '_', centre_branch.id)
                ) AS c_id
            ")
        )
        ->distinct()
        ->get();
        return $centre_list;
    }
    public function tieup_centre_list(Request $request)
    {
        $centre_list = DB::table('diagnostic_centre')->select()
        ->get();
        return view('centre_list',array('centre_list' => $centre_list));
    }
    public function centre_tie_up()
    {
        return view('centre_registration');
    }
    public function save_centre(Request $request)
    {
        $request->validate([
            'phone'=>'required',
            'password'=>'required',
            'confirm_password'=>'required',
            'centre_name'=>'required',
            'owner_name'=>'required',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'email'=>'required',
            'collection_charge'=>'required',
            'pincode'=>'required'
        ]);
        $data = $request->input();
        $email = $data['email'];

        $usercount = DB::table('diagnostic_centre')->select()
                ->where('email', $email)
                ->count();
                
        if($usercount >= 1)
        {
            $res = array('status' => false , 'msg' => 'Centre already exist !', 'url' => 'centre-tie-up');
            echo json_encode($res);
        }
        else
        {
                DB::beginTransaction();
                if($data['password'] == $data['confirm_password'])
                {
                    if($request->hasFile('registration_copy'))
                    { 
                        $file = $request->file('registration_copy');

                        $registration_copy = time().'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('yes/registration_copy/'), $registration_copy);
                    }
                    else
                    {
                        $registration_copy = '';
                    }
                    if($data['service_type'] == 'Centre')
                    {
                        $collection_charge = 0;
                    }
                    else
                    {
                        $collection_charge = $data['collection_charge'];
                    }
                    $savecentre = DB::table('diagnostic_centre')->insertGetId(
                        [
                        'centre_name' => $data['centre_name'],
                        'centre_code' => $data['centre_code'],
                        'email' => $data['email'],
                        'centre_owner_name' => $data['owner_name'],
                        'phone' => $data['phone'],
                        'password' => md5($data['password']),
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'collection_charge' => $collection_charge,
                        'status' => 'Inactive',
                        'is_verify' => 'Pending',
                        'type' => $data['centre_type'],
                        'service_type' => $data['service_type'],
                        'landmark' => $data['landmark'],
                        'zip' => $data['pincode'],
                        'registration_copy' => $registration_copy
                        ]
                    );
                    if($savecentre)
                    {
                        $save_branch = DB::table('centre_branch')->insertGetId(
                            [
                            'centre_id' => $savecentre,
                            'branch_name' => $data['centre_name'],
                            'phone' => $data['phone'],
                            'address' => $data['address'],
                            'city' => $data['city'],
                            'state' => $data['state'],
                            'landmark' => $data['landmark'],
                            'zip' => $data['pincode'],
                            'status' => 'Active'
                            ]
                        );
                        if($save_branch)
                        {
                            $centreData = [
                                'id' => $savecentre,
                                'centre_name' => $data['centre_name'],
                                'centre_code' => $data['centre_code'],
                                'email' => base64_encode($data['email']),
                                'to_email' => $data['email'],
                                'centre_owner_name' => $data['owner_name']
                            ];
                            $this->send_email_withoutbcc($centreData,'centre_verification','Centre Email Verification - Yes Care Foundation');
                            DB::commit();
                            $res = array('status' => true , 'msg' => 'A link sent to you email, Please verify and proceed to login.', 'url' => 'yescare-centre');
                            echo json_encode($res);
                        }
                        else
                        {
                            DB::rollBack();
                            $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'centre-tie-up');
                            echo json_encode($res);
                        }
                    }
                    else
                    {
                        DB::rollBack();
                        $res = array('status' => false , 'msg' => 'Something went wrong !', 'url' => 'centre-tie-up');
                        echo json_encode($res);
                    }
                }
                else
                {
                    DB::rollBack();
                    $res = array('status' => false , 'msg' => 'Password not match !', 'url' => 'centre-tie-up');
                    echo json_encode($res);
                }
        }
    }
    public function centre_email_verification(Request $request)
    {
        if(!empty($request->e))
        {
            $encoded_email = $request->e;
            $email = base64_decode($encoded_email);
            $centre_details = DB::table('diagnostic_centre')->select()
                    ->where('email', $email)
                    ->where('status', 'Inactive')
                    ->where('is_verify', 'Pending')
                    ->first();
            if($centre_details)
            {
                $update = DB::table('diagnostic_centre')
                ->where('email', $email)
                ->update([
                    'status' => 'Active',
                    'is_verify' => 'Verified',
                    'updated_at' => now()
                ]);
                if($update)
                {
                        $centreData = [
                            'centre_name' => $centre_details->centre_name,
                            'centre_code' => $centre_details->centre_code,
                            'email' => $centre_details->email,
                            'to_email' => $centre_details->email,
                            'centre_owner_name' => $centre_details->centre_owner_name,
                            'phone' => $centre_details->phone,
                            'address' => implode(', ', array_filter([
                                $centre_details->address ?? '',
                                $centre_details->landmark ?? '',
                                $centre_details->city ?? '',
                                $centre_details->state ?? '',
                                $centre_details->pincode ?? '',
                            ], fn($value) => !is_null($value) && $value !== '')),
                            'collection_charge' => $centre_details->collection_charge,
                            'status' => 'Active',
                            'type' => $centre_details->type,
                            'service_type' => $centre_details->service_type,
                        ];
                    $this->send_email($centreData,'centre_registration_notification','Centre Registration - Yes Care Foundation');
                    return redirect('yescare-centre');
                }
                else
                {
                    return redirect('yescare-centre');
                }
            }
            else
            {
                return redirect('yescare-centre');
            }
        }
        
    }
    public function our_videos(){
        $yescare_videos = DB::table('yescare_videos')->select('*')->where('status','Active')->orderBy('id','desc')->get();
        return view('our_videos',array('yescare_videos' => $yescare_videos));
    }
    public function careers(){
        return view('career');
    }
    public function apply_for_job(){
        return view('vacancy');
    }
    public function get_centre_by_searchkey(Request $request)
    {
        $search_key = $request->search_key;
        if(!empty($search_key))
        {
                $centre_list = DB::table('diagnostic_centre')
                ->join('centre_branch', 'diagnostic_centre.id', '=', 'centre_branch.centre_id')
                ->where(function ($query) use ($search_key) {
                $query->where('centre_branch.zip', $search_key)
                    ->orWhere('centre_branch.city', 'LIKE', '%' . $search_key . '%');
                })
                ->where('diagnostic_centre.status', 'Active')
                ->where('centre_branch.status', 'Active')
                ->select('diagnostic_centre.*')
                ->distinct()
                ->get();
        }
        else
        {
                $centre_list = DB::table('diagnostic_centre')
                ->join('centre_branch', 'diagnostic_centre.id', '=', 'centre_branch.centre_id')
                ->where('diagnostic_centre.status', 'Active')
                ->where('centre_branch.status', 'Active')
                ->select('diagnostic_centre.*')
                ->distinct()
                ->get();
        }
        $res = array('status' => true , 'msg' => 'Success','centre_list'=>$centre_list);
        echo json_encode($res);
    }
    private function getVisitorId()
    {
        if (!session()->has('visitor_id')) {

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
