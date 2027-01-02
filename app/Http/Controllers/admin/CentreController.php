<?php

namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Image;
use URL;
use Barryvdh\DomPDF\Facade\Pdf;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use App\Models\Http\Helper;
use Illuminate\Support\Facades\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class CentreController extends Controller
{
    public function index()
    {
        return view('admin/centre_login');
    }
    public function login(Request $req)
    {
        $email = $req->input('email');
        $password = $req->input('password');
        $users = DB::table('diagnostic_centre')->select()
                     ->where('email', $email)
                     ->where('status', 'Active')
                     ->where('is_verify', 'Verified')
                     ->where('password', md5($password))
                     ->first();
         
        if($users)
        {
            if($users->status == 'Inactive')
            {
                return redirect('yescare-centre')->with('msg', 'User is not active');;
            }
            elseif($users->status == 'Pending')
            {
                return redirect('yescare-centre')->with('msg', 'User is not verified');;
            }
            else
            {
                $id = $users->id;
                $email = $users->email;
                Session::put('centre_id', $id);
                Session::put('centre_email', $email);
                return redirect('centre/dashboard');
            }
        }
        else
        {
            return redirect('yescare-centre')->with('msg', 'Invalid credential !');;
        }
    }
    public function dashboard()
    {
        $centre_id = Session::get('centre_id');
        $healthworker_arr = [];
        $all_health_worker = DB::table('users')->where('user_type',2)->where('centre_id',$centre_id)->get();
        foreach ($all_health_worker as $key => $value) {
            array_push($healthworker_arr, $value->id);
        }

        $totol_booking = DB::table('bookings')->whereIn('health_worker_id',$healthworker_arr)->count();
        $totol_complete_booking = DB::table('bookings')->where('booking_status','Complete')->whereIn('health_worker_id',$healthworker_arr)->count();
        $totol_active_booking = DB::table('bookings')->where('booking_status','Confirmed')->whereIn('health_worker_id',$healthworker_arr)->count();
        $totol_inprocess_booking = DB::table('bookings')->where('booking_status','Processing')->whereIn('health_worker_id',$healthworker_arr)->count();
        $totol_cancelled_booking = DB::table('bookings')->where('booking_status','Cancelled')->whereIn('health_worker_id',$healthworker_arr)->count();
        $total_member = DB::table('users')->where('user_type',3)->where('centre_id',$centre_id)->count();
        $recent_member = DB::table('users')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->leftJoin('users as creator', 'users.registered_by', '=', 'creator.id')
        ->where('users.user_type', 3)
        ->where('users.centre_id',$centre_id)
        ->select(
            'users.*',
            'purchased_package.package_id',
            'purchased_package.end_date',
            'purchased_package.amount',
            'purchased_package.payment_method',
            'members_package.name as package_name',
            'creator.fname as created_by_name'
        )->limit(10)
        ->orderBy('id','desc')
        ->get();

        $recent_booking = DB::table('bookings')
        ->leftJoin('users', 'bookings.member_id', '=', 'users.id')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->select(
            'bookings.*',
            'users.fname as member_name',
            'users.phone as member_mobile',
            'members_package.name as package_name'
        )->whereIn('bookings.health_worker_id',$healthworker_arr)
        ->limit(10)
        ->orderBy('id','desc')
        ->get();
        $total_field_worker = DB::table('users')->where('user_type',4)->where('centre_id',$centre_id)->count();
        $total_health_worker = DB::table('users')->where('user_type',2)->where('centre_id',$centre_id)->count();

        return view('admin/centre_dashboard')
        ->with('totol_booking', $totol_booking)
        ->with('totol_complete_booking', $totol_complete_booking)
        ->with('totol_active_booking', $totol_active_booking)
        ->with('totol_inprocess_booking', $totol_inprocess_booking)
        ->with('totol_cancelled_booking', $totol_cancelled_booking)
        ->with('total_health_worker', $total_health_worker)
        ->with('total_field_worker', $total_field_worker)
        ->with('recent_member', $recent_member)
        ->with('recent_booking', $recent_booking)
        ->with('total_member', $total_member);
    }
    public function logout()
    {
        Session::flush();
        Session::regenerate();
        Session::invalidate();
        return redirect('yescare-centre');
    }
    public function memberList()
    {
        $centre_id = Session::get('centre_id');
        $plan = request()->query('plan');
        $status = request()->query('status');
        $member = DB::table('users')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->leftJoin('users as creator', 'users.registered_by', '=', 'creator.id')
        ->where('users.user_type', 3)
        ->where('users.centre_id',$centre_id)
        // Filter by plan name
        ->when(!empty($plan), function ($query) use ($plan) {
            $query->where('members_package.id', $plan);
        })
        // Filter by status
        ->when(!empty($status), function ($query) use ($status) {
            $query->where('users.status', $status);
        })
        ->select(
            'users.*',
            'purchased_package.package_id',
            'purchased_package.end_date',
            'purchased_package.amount',
            'purchased_package.payment_method',
            'members_package.name as package_name',
            'creator.fname as created_by_name',
            DB::raw("
                CASE
                    WHEN users.registered_by = 0 THEN 'Centre Portal'
                    WHEN creator.user_type = 2 THEN CONCAT('Health Worker (', creator.fname, ')')
                    WHEN creator.user_type = 4 THEN CONCAT('Field Worker (', creator.fname, ')')
                    ELSE 'N/A'
                END as registered_by_display
            ")
        )
        ->get();
        $package_list = DB::table('members_package')->where('status',1)->get();

        return view('admin/centre_member_list')->with('package_list', $package_list)->with('memberList', $member);
    }
    public function bookingDetail(Request $request)
    {
        $id = $request->id;
        $booking_detail = $booking = DB::table('bookings')
        ->Join('users', 'bookings.member_id', '=', 'users.id')
        ->Join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->Join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->where('bookings.id', $id)
        ->select(
            'bookings.*',
            'users.fname as member_name',
            'users.phone as member_mobile',
            'users.address',
            'users.flat',
            'users.area',
            'users.landmark',
            'users.city',
            'users.state',
            'users.zip',
            'members_package.name as package_name'
        )
        ->first();
        
        return view('admin/centre_booking_detail')
        ->with('booking_detail',$booking_detail);
    }
    public function healthWorkerList()
    {
        $centre_id = Session::get('centre_id');
        $zip = request()->query('zip');
        $status = request()->query('status');
        $city = request()->query('city');
        $healthworker = DB::table('users')
        ->where('users.user_type', 2)
        ->where('users.centre_id',$centre_id)
        // Filter by plan name
        ->when(!empty($zip), function ($query) use ($zip) {
            $query->where('users.zip', $zip);
        })

        // Filter by payment method
        ->when(!empty($city), function ($query) use ($city) {
            $query->where('users.city', $city);
        })

        // Filter by status
        ->when(!empty($status), function ($query) use ($status) {
            $query->where('users.status', $status);
        })
        ->select(
            'users.*',

            // Total registered users
            DB::raw("(
                SELECT COUNT(*)
                FROM users AS registered_users
                WHERE registered_users.registered_by = users.id
                  AND registered_users.registered_by != 0
            ) AS total_registered_users"),

            // Total completed bookings
            DB::raw("(
                SELECT COUNT(*)
                FROM bookings
                WHERE bookings.health_worker_id = users.id
                  AND bookings.booking_status = 'Completed'
            ) AS total_completed_bookings"),

            // Total reports uploaded
            DB::raw("(
                SELECT COUNT(*)
                FROM bookings
                WHERE bookings.health_worker_id = users.id
                  AND bookings.report_file IS NOT NULL
                  AND bookings.report_file != ''
            ) AS total_reports_uploaded")
        )
        ->get();
        $pincode_list = DB::table('users')->select('zip')->groupBy('zip')->whereNotNull('zip')->get();
        $city_list = DB::table('users')->select('city')->groupBy('city')->whereNotNull('city')->get();
        return view('admin/centre_healthworker_list')->with('healthworkerList', $healthworker)->with('pincode_list', $pincode_list)->with('city_list', $city_list);
    }
    public function bookingList()
    {
        $date = request()->get('date');
        $member_id = request()->get('member_id');
        $status = request()->get('status');
        $centre_id = Session::get('centre_id');
        $booking = DB::table('bookings')
        ->leftJoin('users', 'bookings.member_id', '=', 'users.id')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->where('bookings.centre_id',$centre_id)
        ->when(!empty($date), function ($query) use ($date) {
            $query->whereDate('bookings.booking_date', $date);
        })
        ->when(!empty($member_id), function ($query) use ($member_id) {
            $query->where('bookings.member_id', $member_id);
        })
        ->when(!empty($status), function ($query) use ($status) {
            $query->where('bookings.booking_status', $status);
        })

        ->select(
            'bookings.*',
            'users.fname as member_name',
            'users.phone as member_mobile',
            'users.address',
            'users.flat',
            'users.area',
            'users.landmark',
            'users.city',
            'users.state',
            'users.zip',
            'members_package.name as package_name'
        )
        ->get();
        $member_list = DB::table('users')
            ->where('users.user_type', 3)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('bookings')
                    ->whereColumn('bookings.member_id', 'users.id');
            })
            ->select('users.*')
            ->get();
        
        return view('admin/centre_booking_list')->with('booking', $booking)->with('member_list', $member_list);
    }
    public function save_member(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'gender'=>'required',
            'password'=> 'required',
            'status'=>'required'
        ]);
        $data = $request->input();
        $centre_id = Session::get('centre_id');

            DB::beginTransaction();
            $checemail = DB::table('users')->select('id')->where('email',$data['email'])->get();
            $checkphone = DB::table('users')->select('id')->where('phone',$data['phone'])->get();
            if(count($checemail) == 0 && count($checkphone) == 0)
            {
                $saveuserid = DB::table('users')->insertGetId(
                    [
                    'fname' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'centre_id' => $centre_id,
                    'gender' => $data['gender'],
                    'password' => md5($data['password']),
                    'status' => $data['status'],
                    'referral_code' => $data['phone'],
                    'parent_referral_code' => '7355671735',
                    'user_type' => 3,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                    ]
                );

                if($saveuserid)
                {
                    $package_detail = DB::table('members_package')->select('*')->where('status','active')->where('id',$data['package'])->first();

                            $duration = $package_detail->duration;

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

                                    'amount' => $package_detail->price,

                                    'payment_status' => 'paid',

                                    'payment_method' => $data['payment_method'],

                                    'transaction_id' => 'NA',

                                    'start_date' => $currentDate,

                                    'end_date' => $endDate,

                                    'status' => 'active',

                                    'created_at' => date('Y-m-d H:i:s'),

                                    'updated_at' => date('Y-m-d H:i:s')

                                ]

                            );



                        if($save_member_package)

                        {

                            DB::commit();

                            $res = array('status' => true , 'msg' => 'Registered successfully !', 'url' => 'member-login');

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
                    $res = array('status' => false , 'msg' => 'Something went wrong !');
                    echo json_encode($res);
                } 
            }
            else
            {
                DB::rollBack();
                $res = array('status' => false , 'msg' => 'User alreday exist !');
                echo json_encode($res);
            }
    }

    public function save_health_worker(Request $request)
    {
        $request->validate([
            'password'=>'required',
            'name'=>'required',
            'gender'=>'required',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'pincode'=>'required',
            'address_type'=>'required',
            'pincodes' => 'required|array|min:1',
            'pincodes.*' => [
            'required',
            'distinct',
            'regex:/^[0-9]{6}$/'
            ]
        ],
        [
            'pincodes.required' => 'Please assign at least one pincode.',
            'pincodes.min' => 'Please assign at least one pincode.',
            'pincodes.*.distinct' => 'Duplicate pincodes are not allowed.',
            'pincodes.*.regex' => 'Each pincode must be exactly 6 digits.'
        ]);
        $data = $request->input();
        $centre_id = Session::get('centre_id');

            DB::beginTransaction();
            $checemail = DB::table('users')->select('id')->where('email',$data['email'])->get();
            $checkphone = DB::table('users')->select('id')->where('phone',$data['phone'])->get();
            if(count($checemail) == 0 && count($checkphone) == 0)
            {
                $saveuserid = DB::table('users')->insertGetId(
                    [
                    'fname' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'centre_id' => $centre_id,
                    'gender' => $data['gender'],
                    'password' => md5($data['password']),
                    'status' => $data['status'],
                    'referral_code' => $data['phone'],
                    'parent_referral_code' => '7355671735',
                    'user_type' => 2,
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'state' => $data['state'],
                    'flat' => $data['flat'],
                    'area' => $data['area'],
                    'landmark' => $data['landmark'],
                    'zip' => $data['pincode'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                    ]
                );

                if($saveuserid)
                {
                    $assignedStaff = [
                        'centre_id' => $centre_id,
                        'user_id'   => $saveuserid,
                    ];
                    $assign_staff = DB::table('centre_assigned_staff')->insert($assignedStaff);
                    if($assign_staff)
                    {
                        DB::table('health_worker_pincodes')
                        ->where('user_id', $saveuserid)
                        ->delete();

                        $pindata = [];
                        foreach ($data['pincodes'] as $pincode) {

                            $pindata[] = [
                                'user_id' => $saveuserid,
                                'pincode' => $pincode,
                                'created_at' => now(),
                                'updated_at' => now()
                            ];
                        }
                        $save_pincode = DB::table('health_worker_pincodes')->insert($pindata);
                        if($save_pincode)
                        {
                            DB::commit();
                            $res = array('status' => true , 'msg' => 'Registered successfully !', 'url' => 'member-login');
                            echo json_encode($res);
                        }
                        else
                        {
                            DB::rollBack();
                            $res = array('status' => false , 'msg' => 'Something went wrong !');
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
                else
                {
                    DB::rollBack();
                    $res = array('status' => false , 'msg' => 'Something went wrong !');
                    echo json_encode($res);
                } 
            }
            else
            {
                DB::rollBack();
                $res = array('status' => false , 'msg' => 'User alreday exist !');
                echo json_encode($res);
            }
    }
    public function memberDetail(Request $request)
    {
        $id = $request->id;
        $member_detail = DB::table('users')->select()
        ->where('id',$id)
        ->first();
        
        $customer_address = DB::table('user_address')->select()
        ->where('user_id',$id)
        ->get();
        
        
        $bookings = DB::table('bookings')->select('*')->where('member_id',$id)->orderBy('id','desc')->get();

        $user_pacakge_plan = DB::table('users')
            ->join('purchased_package', 'users.id', '=', 'purchased_package.user_id')
            ->join('members_package', 'purchased_package.package_id', '=', 'members_package.id')
            ->select(
                'users.id',
                'users.city',
                'users.state',
                'purchased_package.end_date',
                'members_package.name as membership_name'
            )
            ->where('users.status', 1)
            ->where('users.id',$id)
            ->first();
            $vitals_log = DB::table('vitals_sugar_log')
            ->join('users', 'users.id', '=', 'vitals_sugar_log.recorded_by')
            ->select(
                'vitals_sugar_log.*',
                'users.fname as user_name'
            )
            ->where('users.status', 1)
            ->where('user_id', $id)
            ->get();
        
        return view('admin/centre_member_detail')
        ->with('member_detail', $member_detail)
        ->with('customer_address',$customer_address)
        ->with('user_pacakge_plan',$user_pacakge_plan)
        ->with('vitals_log',$vitals_log)
        ->with('bookings', $bookings);
    }
    public function healthWorkerDetail(Request $request)
    {
        $id = $request->id;
        $health_worker_detail = DB::table('users')->select()
        ->where('id',$id)
        ->first();
        
        
        $assigned_patient = DB::table('users')->select()
        ->where('user_type',3)
        ->where('registered_by',$id)
        ->count();

        $completed_health_checkup = DB::table('bookings')->select('*')->where('health_worker_id',$id)->where('booking_status','booking_status')->count();
        $report_uploaded = DB::table('bookings')->select('id')->where('health_worker_id',$id)->whereNotNull('report_file')->where('report_file', '!=', '')->count();
        $bookings = DB::table('bookings')->select('*')->where('health_worker_id',$id)->orderBy('id','desc')->get();
        
        return view('admin/centre_health_worker_detail')
        ->with('health_worker_detail', $health_worker_detail)
        ->with('assigned_patient',$assigned_patient)
        ->with('report_uploaded',$report_uploaded)
        ->with('bookings',$bookings)
        ->with('completed_health_checkup', $completed_health_checkup);
    }

    public function download_centre_certificate()
    {
        // Your actual queries
        $id = Session::get('centre_id');
        $centre = DB::table('diagnostic_centre')
            ->where('status', 'Active')
            ->where('id', Session::get('centre_id'))
            ->first();
            // return view('bachatcard');

        $pdf = Pdf::loadView('admin/certificate_view', compact(
            'centre'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('tieup_certificate.pdf');
    }
    public function changeBookingStatus(Request $request)
    {
        $data = $request->input();
        $id = $data['id'];
        $status = $data['status'];
        $updatestatus = DB::table('bookings')
                ->where('id', $id)
                ->update(
                    [
                        'booking_status' => $status
                    ]
                );
        if($updatestatus)
        {
            return "Changed";
        }
        else
        {
             return "Failed";
        }
    }
    public function earning()
    {
        $centre_id = Session::get('centre_id');
        $earning = DB::table('centre_settlement_collection')->select('*')->where('status', 'Clear')->where('centre_id',$centre_id)->orderBy('id','desc')->get();
        $total_earning = DB::table('centre_settlement_collection')
        ->where('centre_id', $centre_id)
        ->where('status', 'Clear')
        ->sum('total_amount');
        return view('admin/earning')->with('earning',$earning)->with('total_earning',$total_earning);
    }
    public function add_centre_member()
    {
        $member_package = DB::table('members_package')->select('*')->where('status','active')->orderBy('sequence','asc')->get();
        return view('admin/add_centre_member')->with('member_package',$member_package);
    }
    public function centre_member_store(Request $request)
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

        $usercount = User::select()

                ->where('phone', $phone)

                ->count();



        $usercount1 = User::select()

                ->where('email', $email)

                ->count();

                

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
                        'centre_id' => Session::get('centre_id'),
                        'registered_by' => 0,
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'flat' => $data['flat'],
                        'area' => $data['area'],
                        'landmark' => $data['landmark'],
                        'zip' => $data['pincode'],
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

    public function centre_member_payment_success(Request $request)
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
                    save_settlements('member_registration',$data['user_id'],Session::get('centre_id'));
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
    public function account()
    {
        $centre_id = Session::get('centre_id');
        $bank = DB::table('centre_bank_details')
        ->where('centre_id', $centre_id)
        ->first();

        if ($bank) {

            $bank->account_holder_name = Crypt::decryptString($bank->account_holder_name);

            $bank->bank_name = Crypt::decryptString($bank->bank_name);

            $bank->account_number = Crypt::decryptString($bank->account_number);

            $bank->ifsc_code = Crypt::decryptString($bank->ifsc_code);

            $bank->branch_name = $bank->branch_name
                ? Crypt::decryptString($bank->branch_name)
                : null;
            $bank->upi_id = $bank->upi_id
                ? Crypt::decryptString($bank->upi_id)
                : null;
        }
        return view('admin/account')->with('bank_details',$bank);
    }
    public function save_account_detail(Request $request)
    {
        $request->validate([
        'account_holder_name' => 'required|string|max:255',
        'bank_name'           => 'required|string|max:255',
        'account_number'      => 'required|string|max:50',
        'ifsc_code'           => 'required|string|max:20',
        'branch_name'         => 'nullable|string|max:255',
        ]);

        $centre_id = session('centre_id');

        $save = DB::table('centre_bank_details')->updateOrInsert(
            ['centre_id' => $centre_id],
            [
                'account_holder_name' => Crypt::encryptString($request->account_holder_name),
                'bank_name'           => Crypt::encryptString($request->bank_name),
                'account_number'      => Crypt::encryptString($request->account_number),
                'ifsc_code'           => Crypt::encryptString($request->ifsc_code),
                'branch_name'         => $request->branch_name
                    ? Crypt::encryptString($request->branch_name)
                    : null,
                'upi_id'         => $request->upi_id
                    ? Crypt::encryptString($request->upi_id)
                    : null,
                'status' => 'Active',
                'updated_at'          => now(),
                'created_at'          => now(),
            ]
        );
        if($save)
        {
            $msg = "Bank detail saved.";
            $status = true;
        }
        else
        {
            $msg = "Error in saving details.";
            $status = false;
        }
        $res = array('status' => $status , 'msg' => $msg);
        echo json_encode($res);
    }
    public function upload_report(Request $request)
    {
        $request->validate([
        'booking_id'=>'required',
        'report_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10048',
        ], [
            'report_file.required' => 'Please select a document.',
            'report_file.mimes' => 'Only PDF, JPG, JPEG and PNG files are allowed.',
            'report_file.max' => 'File size should not exceed 10MB.',
        ]);

        DB::beginTransaction();
        $data = $request->input();
        if($request->hasFile('report_file'))
        { 
            $booking_data = DB::table('bookings')->select('booking_date','booking_time')->where('id',$data['booking_id'])->first();
            if ($booking_data) 
            {
                $booking_datetime = Carbon::parse(
                    $booking_data->booking_date . ' ' . $booking_data->booking_time
                );
                if (Carbon::now()->greaterThan($booking_datetime)) 
                {
                    $file = $request->file('report_file');
                    $report_file = time().'.'.$file->getClientOriginalExtension();
                    $file->move(public_path('yes/report_file/'), $report_file);
                    $upload_report = DB::table('bookings')
                    ->where('id',$data['booking_id'])
                    ->update(
                        [
                            'report_file' => $report_file,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]
                    );
                    if($upload_report)
                    {
                        $change_settlement_status = DB::table('centre_settlement_collection')
                        ->where('source_id',$data['booking_id'])
                        ->update(
                            [
                                'status' => 'Clear',
                                'updated_at' => date('Y-m-d H:i:s')
                            ]
                        );
                        if($change_settlement_status)
                        {
                            DB::commit();
                            $res = array('status' => true , 'msg' => 'Report uploaded.');
                            echo json_encode($res);
                        }
                        else
                        {
                            DB::rollBack();
                            $res = array('status' => false , 'msg' => 'Unable to upload report.');
                            echo json_encode($res);
                        }
                    }  
                } 
                else 
                {
                    DB::rollBack();
                    $res = array('status' => false , 'msg' => 'Report upload is not allowed before the booking time.');
                    echo json_encode($res);
                }
            }
            else
            {
                    DB::rollBack();
                    $res = array('status' => false , 'msg' => 'Invalid booking.');
                    echo json_encode($res);
            }
        }
        else
        {
            DB::rollBack();
            $res = array('status' => false , 'msg' => 'Please select file to upload.');
            echo json_encode($res);
        }
    }
    public function centre_branch()
    {
        $centre_id = Session::get('centre_id');
        $branch_list = DB::table('centre_branch')
        ->where('centre_id', $centre_id)
        ->get();
        return view('admin/centre_branch')->with('branch_list',$branch_list);
    }
    public function save_centre_branch(Request $request)
    {
        $request->validate([
            'branch_name'=>'required',
            'phone'=>'required',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'zip'=>'required',
        ]);
        $data = $request->input();
        $centre_id = Session::get('centre_id');

        $zipcount = DB::table('centre_branch')
        ->where('zip', $data['zip'])
        ->where('centre_id', $centre_id)
        ->count();
        if($zipcount > 0)
        {
            return redirect('centre/centre-branch')->with('error', 'Pincode already exist');;
        }
        else
        {
            $savecentre = DB::table('centre_branch')->insertGetId(
                [
                'centre_id' => Session::get('centre_id'),
                'branch_name' => $data['branch_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'state' => $data['state'],
                'landmark' => $data['landmark'],
                'zip' => $data['zip'],
                'status' => 'Active'
                ]
            );
            if($savecentre)
            {
                return redirect('centre/centre-branch')->with('success', 'Centre branch created');;
            }
            else
            {
                return redirect('centre/centre-branch')->with('error', 'Something went wrong, Please try again.');;
            }

        }
    }
    public function changeBranchStatus(Request $request)
    {
        $data = $request->input();
        $id = $data['id'];
        $status = $data['status'];
        $updatestatus = DB::table('centre_branch')
                ->where('id', $id)
                ->update(
                    [
                        'status' => $status
                    ]
                );
        if($updatestatus)
        {
            return "Changed";
        }
        else
        {
             return "Failed";
        }
    }
    public function edit_centre_branch(Request $request)
    {
        $centre_id = Session::get('centre_id');
        $id = $request->id;
        $branch_list = DB::table('centre_branch')
        ->where('centre_id', $centre_id)
        ->get();
        $branch_detail = DB::table('centre_branch')
        ->where('centre_id', $centre_id)
        ->where('id', $id)
        ->first();
        return view('admin/centre_branch')->with('branch_list',$branch_list)->with('branch_detail',$branch_detail);
    }
    public function update_centre_branch(Request $request)
    {
        $request->validate([
            'branch_name'=>'required',
            'phone'=>'required',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'zip'=>'required',
            'hidden_id'=>'required',
        ]);
        $data = $request->input();
        $centre_id = Session::get('centre_id');
        $id = $data['hidden_id'];
        $zipcount = DB::table('centre_branch')
        ->where('zip', $data['zip'])
        ->where('centre_id', $centre_id)
        ->where('id','!=' , $id)
        ->count();
        if($zipcount > 0)
        {
            return redirect('centre/centre-branch')->with('error', 'Pincode already exist');;
        }
        else
        {
            $updatecentre = DB::table('centre_branch')
            ->where('id', $id)
            ->where('centre_id', Session::get('centre_id'))
            ->update([
                'address' => $data['address'],
                'branch_name' => $data['branch_name'],
                'phone' => $data['phone'],
                'city' => $data['city'],
                'state' => $data['state'],
                'landmark' => $data['landmark'],
                'zip' => $data['zip'],
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            if($updatecentre)
            {
                return redirect('centre/centre-branch')->with('success', 'Centre branch details updated');;
            }
            else
            {
                return redirect('centre/centre-branch')->with('error', 'Something went wrong, Please try again.');;
            }

        }
    }
}