<?php

namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Image;
use URL;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin/login');
    }
    public function login(Request $req)
    {
        $email = $req->input('email');
        $password = $req->input('password');
        $users = DB::table('admins')->select()
                     ->where('email', $email)
                     ->where('password', md5($password))
                     ->get();
         
        if(count($users) == 1)
        {
            foreach($users as $val)
            {
                $id = $val->id;
                $role = $val->role;
            }
            Session::put('admin_id', $id);
            Session::put('role', $role);
            return redirect('admin/dashboard');
        }
        else
        {
            return redirect('yescare-admin')->with('msg', 'Invalid credential !');;
        }
    }
    public function dashboard()
    {
        $totol_booking = DB::table('bookings')->count();
        $totol_complete_booking = DB::table('bookings')->where('booking_status','Complete')->count();
        $totol_active_booking = DB::table('bookings')->where('booking_status','Confirmed')->count();
        $totol_inprocess_booking = DB::table('bookings')->where('booking_status','Processing')->count();
        $totol_cancelled_booking = DB::table('bookings')->where('booking_status','Cancelled')->count();
        $total_member = DB::table('users')->where('user_type',3)->count();
        $recent_member = DB::table('users')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->leftJoin('users as creator', 'users.registered_by', '=', 'creator.id')
        ->where('users.user_type', 3)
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
        )->limit(10)
        ->orderBy('id','desc')
        ->get();
        $total_field_worker = DB::table('users')->where('user_type',4)->count();
        $total_health_worker = DB::table('users')->where('user_type',2)->count();
        $total_amount = DB::table('donations')->sum('amount');
        $donation = DB::table('donations')->select()->get();

        return view('admin/dashboard')
        ->with('totol_booking', $totol_booking)
        ->with('totol_complete_booking', $totol_complete_booking)
        ->with('totol_active_booking', $totol_active_booking)
        ->with('totol_inprocess_booking', $totol_inprocess_booking)
        ->with('totol_cancelled_booking', $totol_cancelled_booking)
        ->with('total_health_worker', $total_health_worker)
        ->with('total_field_worker', $total_field_worker)
        ->with('total_amount', $total_amount)
        ->with('recent_member', $recent_member)
        ->with('recent_booking', $recent_booking)
        ->with('donation', $donation)
        ->with('total_member', $total_member);
    }
    public function memberList()
    {
        $plan = request()->query('plan');
        $payment_method = request()->query('payment_method');
        $status = request()->query('status');
        $member = DB::table('users')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->leftJoin('users as creator', 'users.registered_by', '=', 'creator.id')
        ->where('users.user_type', 3)
        // Filter by plan name
        ->when(!empty($plan), function ($query) use ($plan) {
            $query->where('members_package.id', $plan);
        })

        // Filter by payment method
        ->when(!empty($payment_method), function ($query) use ($payment_method) {
            $query->where('purchased_package.payment_method', $payment_method);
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
                    WHEN users.registered_by = 0 THEN 'Direct Member Portal'
                    WHEN creator.user_type = 2 THEN CONCAT('Health Worker (', creator.fname, ')')
                    WHEN creator.user_type = 4 THEN CONCAT('Field Worker (', creator.fname, ')')
                    ELSE 'N/A'
                END as registered_by_display
            ")
        )
        ->get();
        $package_list = DB::table('members_package')->where('status',1)->get();

        return view('admin/member_list')->with('package_list', $package_list)->with('memberList', $member);
    }
    public function healthWorkerList()
    {
        $zip = request()->query('zip');
        $status = request()->query('status');
        $city = request()->query('city');
        $healthworker = DB::table('users')
        ->where('users.user_type', 2)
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
        return view('admin/healthworker_list')->with('healthworkerList', $healthworker)->with('pincode_list', $pincode_list)->with('city_list', $city_list);
    }
    public function fieldWorkerList()
    {
        $zip = request()->query('zip');
        $status = request()->query('status');
        $city = request()->query('city');
        $fieldworker = DB::table('users')
        ->where('users.user_type', 2)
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
        return view('admin/fieldworker_list')->with('fieldworkerList', $fieldworker)->with('pincode_list', $pincode_list)->with('city_list', $city_list);;
    }
    public function bookingList()
    {
        $date = request()->get('date');
        $member_id = request()->get('member_id');
        $healthworker = request()->get('healthworker');
        $status = request()->get('status');
        $booking = DB::table('bookings')
        ->leftJoin('users', 'bookings.member_id', '=', 'users.id')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')

        ->when(!empty($date), function ($query) use ($date) {
            $query->whereDate('bookings.booking_date', $date);
        })
        ->when(!empty($healthworker), function ($query) use ($healthworker) {
            $query->where('bookings.health_worker_id', $healthworker);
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
        $healthworker = DB::table('users')->where('user_type',2)->select()
        ->get();
        $member_list = DB::table('users')->where('user_type',3)->select()
        ->get();
        
        return view('admin/booking_list')->with('booking', $booking)->with('healthworker', $healthworker)->with('member_list', $member_list);
    }
    public function changeStatus(Request $request)
    {
        $data = $request->input();
        $user_id = $data['userid'];
        $status = $data['status'];
        $updatestatus = DB::table('users')
                ->where('id', $user_id)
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
    public function changeUserStatus(Request $request)
    {
        $data = $request->input();
        $id = $data['id'];
        $status = $data['status'];
        $updatestatus = DB::table('admins')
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
    public function changeCentreStatus(Request $request)
    {
        $data = $request->input();
        $id = $data['id'];
        $status = $data['status'];
        $updatestatus = DB::table('diagnostic_centre')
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
    public function remove_assign_staff(Request $request)
    {
        $data = $request->input();
        $user_id = $data['user_id'];
        $centre_id = $data['centre_id'];
        $deletestaff = DB::table('centre_assigned_staff')
                ->where('user_id', $user_id)
                ->where('centre_id', $centre_id)
                ->delete();
        if($deletestaff)
        {
            return "Removed";
        }
        else
        {
             return "Failed";
        }
    }
    public function centre_list()
    {
        $centre = DB::table('diagnostic_centre as dc')
            ->leftJoinSub(
                DB::table('centre_assigned_staff as ast')
                    ->join('users as u', 'u.id', '=', 'ast.user_id')
                    ->select(
                        'ast.centre_id',
                        DB::raw("JSON_ARRAYAGG(
                            JSON_OBJECT(
                                'id', u.id,
                                'name', u.fname
                            )
                        ) as staff_list")
                    )
                    ->groupBy('ast.centre_id'),
                'staff',
                'staff.centre_id',
                '=',
                'dc.id'
            )
            ->select('dc.*', 'staff.staff_list')
            ->get();
        $centre->transform(function ($item) {
            $item->staff_list = $item->staff_list
                ? json_decode($item->staff_list, true)
                : [];

            return $item;
        });
        $staff_list = DB::table('users as u')->where('user_type',2)->where('status',1)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                      ->from('centre_assigned_staff as a')
                      ->whereColumn('a.user_id', 'u.id');
            })
        ->get();
        return view('admin/centre_list')->with('centre', $centre)->with('staff_list',$staff_list);
    }
    public function contactusList()
    {
        $contact = DB::table('contactus')
        ->get();
        return view('admin/contactuslist')->with('contact', $contact);
    }
    public function deleteMessage(Request $request)
    {
        $data = $request->input();
        $id = $data['msgid'];
        $removemessage = DB::table('contactus')
        ->where('id', $id)
        ->delete();
        if($removemessage)
        {
            echo 'Changed';
        }
        else
        {
            echo 'error';
        }
    }
    public function donation_list()
    {
        $donation = DB::table('donations')->select()
        ->get();
        return view('admin/donation_list')->with('donation', $donation);
    }
    public function save_centre(Request $request)
    {
        $request->validate([
            'centre_name'=>'required',
            'centre_owner_name'=>'required',
            'phone'=>'required',
            // 'registration_copy'=> 'required|file',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'type'=>'required',
            // 'assigned_staff'   => 'required|array',
            'zip'=>'required'
        ]);
        $data = $request->input();

                DB::beginTransaction();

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

                    $saveuserid = DB::table('diagnostic_centre')->insertGetId(
                        [
                        'centre_name' => $data['centre_name'],
                        'centre_owner_name' => $data['centre_owner_name'],
                        'phone' => $data['phone'],
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'type' => $data['type'],
                        'status' => 'Active',
                        'zip' => $data['zip'],
                        'registration_copy' => $registration_copy,
                        ]
                    );

                    if($saveuserid)
                    {
                        // $assignedStaff = [];
                        // foreach ($request->assigned_staff as $staffId) {
                        // $assignedStaff[] = [
                        //         'centre_id' => $saveuserid,
                        //         'user_id'   => $staffId,
                        //     ];
                        // }
                        // $save_staff = DB::table('centre_assigned_staff')->insert($assignedStaff);
                        // if($save_staff)
                        // {
                            DB::commit();
                            $res = array('status' => true , 'msg' => 'Registered successfully !');
                            echo json_encode($res);
                        // }
                        // else
                        // {
                        //     DB::rollBack();
                        //     $res = array('status' => false , 'msg' => 'Unable to save data !');
                        //     echo json_encode($res);
                        // }
                    }
                    else
                    {
                        DB::rollBack();
                        $res = array('status' => false , 'msg' => 'Something went wrong !');
                        echo json_encode($res);
                    } 
    }
    public function admin_user_list()
    {
        $admins = DB::table('admins')->select()
        ->get();
        return view('admin/admin_user_list')->with('admins', $admins);
    }
    public function save_admin_user(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'password'=> 'required',
            'role'=>'required'
        ]);
        $data = $request->input();

            DB::beginTransaction();
            $checkuser = DB::table('admins')->select('id')->where('email',$data['email'])->get();
            if(count($checkuser) == 0)
            {
                $saveuserid = DB::table('admins')->insertGetId(
                    [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'password' => md5($data['password']),
                    'plain_password' => $data['password'],
                    'role' => $data['role'],
                    'status' => $data['status']
                    ]
                );

                if($saveuserid)
                {
                    DB::commit();
                    $res = array('status' => true , 'msg' => 'Registered successfully !');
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
                $res = array('status' => false , 'msg' => 'User alreday exist !');
                echo json_encode($res);
            }
    }
    public function changeAdminStatus(Request $request)
    {
        $data = $request->input();
        $id = $data['id'];
        $status = $data['status'];
        $updatestatus = DB::table('admins')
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
        
        return view('admin/member_detail')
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
        
        return view('admin/health_worker_detail')
        ->with('health_worker_detail', $health_worker_detail)
        ->with('assigned_patient',$assigned_patient)
        ->with('report_uploaded',$report_uploaded)
        ->with('bookings',$bookings)
        ->with('completed_health_checkup', $completed_health_checkup);
    }
    public function fieldWorkerDetail(Request $request)
    {
        $id = $request->id;
        $health_worker_detail = DB::table('users')->select()
        ->where('id',$id)
        ->first();
        
        
        $assigned_patient = DB::table('users')->select()
        ->where('user_type',4)
        ->where('registered_by',$id)
        ->count();

        $completed_health_checkup = DB::table('bookings')->select('*')->where('field_worker_id',$id)->where('booking_status','booking_status')->count();
        $report_uploaded = DB::table('bookings')->select('id')->where('field_worker_id',$id)->whereNotNull('report_file')->where('report_file', '!=', '')->count();
        $bookings = DB::table('bookings')->select('*')->where('field_worker_id',$id)->orderBy('id','desc')->get();
        
        return view('admin/field_worker_detail')
        ->with('health_worker_detail', $health_worker_detail)
        ->with('assigned_patient',$assigned_patient)
        ->with('report_uploaded',$report_uploaded)
        ->with('bookings',$bookings)
        ->with('completed_health_checkup', $completed_health_checkup);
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
        
        return view('admin/booking_detail')
        ->with('booking_detail',$booking_detail);
    }
    public function logout()
    {
        Session::flush();
        Session::regenerate();
        Session::invalidate();
        return redirect('yescare-admin');
    }
    public function assign_staff(Request $request)
    {
        $request->validate([
            'assigned_staff'=> 'required|array',
            'centre_id'=>'required',
        ]);
        $data = $request->input();
        $assignedStaff = [];
        foreach ($request->assigned_staff as $staffId) {
        $assignedStaff[] = [
                'centre_id' => $data['centre_id'],
                'user_id'   => $staffId,
            ];
        }
        $save_staff = DB::table('centre_assigned_staff')->insert($assignedStaff);
        if($save_staff)
        {
            $res = array('status' => true , 'msg' => 'Registered successfully !');
            echo json_encode($res);
        }
        else
        {
            $res = array('status' => false , 'msg' => 'Unable to save data !');
            echo json_encode($res);
        }
    }
    public function video_list()
    {
        $video_list = DB::table('yescare_videos')->select()
        ->get();
        return view('admin/video_list')->with('video_list', $video_list);
    }
    public function changeVideoStatus(Request $request)
    {
        $data = $request->input();
        $id = $data['id'];
        $status = $data['status'];
        $updatestatus = DB::table('yescare_videos')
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
    public function save_video(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'video_url'=>'required',
            'status'=>'required'
        ]);
        $data = $request->input();

            DB::beginTransaction();
            $checkvideo = DB::table('yescare_videos')->select('id')->where('video_url',$data['video_url'])->get();
            if(count($checkvideo) == 0)
            {
                $savevideo = DB::table('yescare_videos')->insertGetId(
                    [
                    'title' => $data['title'],
                    'video_url' => $data['video_url'],
                    'status' => $data['status']
                    ]
                );

                if($savevideo)
                {
                    DB::commit();
                    $res = array('status' => true , 'msg' => 'Saved successfully !');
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
                $res = array('status' => false , 'msg' => 'Video alreday exist !');
                echo json_encode($res);
            }
    }
    public function delete_video(Request $request)
    {
        $data = $request->input();
        $id = $data['id'];
        $deletevideo = DB::table('yescare_videos')
                ->where('id', $id)
                ->delete();
        if($deletevideo)
        {
            return "Removed";
        }
        else
        {
             return "Failed";
        }
    }
    public function centre_settlement()
    {
        $centre = DB::table('diagnostic_centre as dc')
            ->leftJoinSub(
                DB::table('centre_assigned_staff as ast')
                    ->join('users as u', 'u.id', '=', 'ast.user_id')
                    ->select(
                        'ast.centre_id',
                        DB::raw("JSON_ARRAYAGG(
                            JSON_OBJECT(
                                'id', u.id,
                                'name', u.fname
                            )
                        ) as staff_list")
                    )
                    ->groupBy('ast.centre_id'),
                'staff',
                'staff.centre_id',
                '=',
                'dc.id'
            )
            ->select('dc.*', 'staff.staff_list')
            ->get();
        $centre->transform(function ($item) {
            $item->staff_list = $item->staff_list
                ? json_decode($item->staff_list, true)
                : [];

            return $item;
        });
        $staff_list = DB::table('users as u')->where('user_type',2)->where('status',1)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                      ->from('centre_assigned_staff as a')
                      ->whereColumn('a.user_id', 'u.id');
            })
        ->get();
        return view('admin/centre_settlement')->with('centre', $centre)->with('staff_list',$staff_list);
    }
    public function centre_payment_transfer()
    {
        return view('admin/payment_transfer');
    }

    public function transferPayment(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'phone' => 'required|digits:10',
            'email' => 'nullable|email',
            'transfer_type' => 'required|in:BANK,UPI',
            'amount' => 'required|numeric|min:1',
            'remark' => 'nullable|string|max:30',
        ];

        if ($request->transfer_type == 'BANK') {
            $rules['account_number'] = 'required|string|max:30';
            $rules['confirm_account_number'] = 'required|same:account_number';
            $rules['ifsc'] = 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/i';
        } else {
            $rules['upi_id'] = 'required|string|max:100';
        }

        $data = $request->validate($rules);

        // Generate unique reference
        $data['reference_id'] = 'PAY-' . \Illuminate\Support\Str::uuid();

        // Direct RazorpayX transfer
        $result = razorpayx_payment_transfer($data);

        if (!$result['status']) {

            return back()->withInput()->with(
                'error',
                $result['message']
            );
        }

        return back()->with(
            'success',
            'Payout submitted successfully. Payout ID: '.$result['payout_id']
        );
    }

}