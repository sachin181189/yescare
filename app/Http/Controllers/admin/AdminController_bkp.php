<?php

namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Image;
use URL;

class AdminController extends Controller
{
    public function index()
    {
    	return view('admin/login');
    }
    public function dashboard()
    {
        $totol_booking = DB::table('bookings')->count();
        $totol_complete_booking = DB::table('bookings')->where('booking_status','Complete')->count();
        $totol_active_booking = DB::table('bookings')->where('booking_status','Confirmed')->count();
        $totol_inprocess_booking = DB::table('bookings')->where('booking_status','Processing')->count();
        $totol_cancelled_booking = DB::table('bookings')->where('booking_status','Cancelled')->count();
        $total_member = DB::table('users')->where('user_type',3)->count();
        $total_field_worker = DB::table('users')->where('user_type',4)->count();
        $total_health_worker = DB::table('users')->where('user_type',2)->count();

    	return view('admin/dashboard')
        ->with('totol_booking', $totol_booking)
        ->with('totol_complete_booking', $totol_complete_booking)
        ->with('totol_active_booking', $totol_active_booking)
        ->with('totol_inprocess_booking', $totol_inprocess_booking)
        ->with('totol_cancelled_booking', $totol_cancelled_booking)
        ->with('total_health_worker', $total_health_worker)
        ->with('total_field_worker', $total_field_worker)
        ->with('total_member', $total_member);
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
    public function memberList()
    {
        // $member = DB::table('users')->where('user_type',3)->select()
        // ->get();
        $member = DB::table('users')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->where('users.user_type', 3)
        ->select(
            'users.*',
            'purchased_package.package_id',
            'members_package.name as package_name'
        )
        ->get();
        return view('admin/member_list')->with('memberList', $member);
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
        
        
        $booking = DB::table('bookings')->select()
        ->where('member_id',$id)
        ->get();
        
        
        return view('admin/member_detail')
        ->with('member_detail', $member_detail)
        ->with('customer_address',$customer_address)
        ->with('booking', $booking);
    }
    public function healthWorkerList()
    {
        $healthworker = DB::table('users')->where('user_type',2)->select()
        ->get();
        return view('admin/healthworker_list')->with('healthworkerList', $healthworker);
    }
    public function fieldWorkerList()
    {
        $fieldworker = DB::table('users')->where('user_type',4)->select()
        ->get();
        return view('admin/fieldworker_list')->with('fieldworkerList', $fieldworker);
    }
    
    public function transaction_history()
    {
        $transaction = DB::table('users')
        ->leftJoin('purchased_package', 'users.id', '=', 'purchased_package.user_id')
        ->leftJoin('members_package', 'purchased_package.package_id', '=', 'members_package.id')
        ->where('users.user_type', 3)
        ->select(
            'users.fname',
            'purchased_package.*',
            'members_package.name as package_name'
        )->get();
        return view('admin/transaction')->with('transaction', $transaction);
    }
    public function donation_list()
    {
        $donation = DB::table('donations')->select()
        ->get();
        return view('admin/donation_list')->with('donation', $donation);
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
    public function bookingList()
    {
        $date = request()->get('date');
        $member_id = request()->get('member_id');
        $healthworker = request()->get('healthworker');
        $status = request()->get('status');
        $booking = DB::table('bookings')
        ->when(!empty($date), function ($query) use ($date) {
            $query->whereDate('booking_date', $date);
        })
        ->when(!empty($healthworker), function ($query) use ($healthworker) {
            $query->where('health_worker_id', $healthworker);
        })
        ->when(!empty($member_id), function ($query) use ($member_id) {
            $query->where('member_id', $member_id);
        })
        ->when(!empty($status), function ($query) use ($status) {
            $query->where('booking_status', $status);
        })
        ->get();
        $healthworker = DB::table('users')->where('user_type',2)->select()
        ->get();
        $member_list = DB::table('users')->where('user_type',3)->select()
        ->get();
        return view('admin/booking_list')->with('booking', $booking)->with('healthworker', $healthworker)->with('member_list', $member_list);
    }
    public function bookingDetail(Request $request)
    {
        $booking_no = $request->id;
        
        $booking = DB::table('bookings')->select()
        ->where('booking_no',$booking_no)
        ->first();
        
        return view('admin/booking_detail')
        ->with('booking', $booking);
    }
    public function userList()
    {
        $user = Admin::select()
        ->get();
        return view('admin/user_list')->with('userList', $user);
    }
    public function addNewUser(Request $request)
    {
        if($request->id)
        {
            $id = $request->id;
            $user = Admin::orderBy('id', 'DESC')
                ->where('id', $id)
                ->get();
            return view('admin/new_user')->with('user', $user)->with('id',$id);
        }
        else
        {
            return view('admin/new_user')->with('id','');;
        }
    }
    public function saveUser(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'role'=>'required'
        ]);
        $data = $request->input();
        $saveuser = DB::table('admins')->insertGetId(
            [
             'name' => $data['name'],
             'email' => $data['email'],
             'phone' => $data['phone'],
             'role' => $data['role'],
             'password' => md5($data['password']),
             'plain_password' => $data['password'],
             'created_at'=>date('y-m-d'),
             'updated_at'=>date('y-m-d')
             ]
        );
        if($saveuser)
        {
            return  redirect('admin/add-new-user')->with('success', 'Data saved !');
        }
        else
        {
             return redirect('admin/add-new-user')->with('error', 'Data not saved !');
        }
    }
    public function updateUser(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'role'=>'required'
        ]);
        $data = $request->input();
        $updateuser = DB::table('admins')
                ->where('id', $data['hidden_id'])
                ->update(
                    [
                         'name' => $data['name'],
                         'email' => $data['email'],
                         'phone' => $data['phone'],
                         'role' => $data['role'],
                         'password' => md5($data['password']),
                         'plain_password' => $data['password'],
                         'updated_at'=>date('y-m-d')
                    ]
                );
        
        if($updateuser)
        {
            return  redirect('admin/edit-user/'.$data['hidden_id'])->with('success', 'Data updated !');
        }
        else
        {
             return redirect('admin/edit-user/'.$data['hidden_id'])->with('error', 'Data not updated !');
        }
    }
    public function logout(Request $request)
    {
        Session::flush();
        return redirect('yescare-admin');
    }
    public function adminProfile()
    {
        $id = Session::get('admin_id');
        $profile = DB::table('admins')->select()
        ->where('id',$id)
        ->first();
        return view('admin/admin_profile')->with('admin_profile', $profile);
    }
    public function updateAdminProfile(Request $request)
    {
        $data = $request->input();
        if($data['password'] != '' && $data['cpassword'] != '')
        {
            if($data['password'] == $data['cpassword'])
            {
                $updateadminprofile = DB::table('admins')
                ->where('id', $data['hidden_id'])
                ->update(
                    [
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'password' => md5($data['password']),
                        'updated_at'=>date('y-m-d')
                    ]
                );
            }
            else
            {
                return redirect('admin/profile')->with('error', 'Password not match !');
            }

        }
        else
        {
            $updateadminprofile = DB::table('admins')
            ->where('id', $data['hidden_id'])
            ->update(
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'updated_at'=>date('y-m-d')
                ]
            );
        }
        if($updateadminprofile)
        {
            return  redirect('admin/profile')->with('success', 'Data saved !');
        }
        else
        {
            return redirect('admin/profile')->with('error', 'Something went wrong !');
        }
    }
    public function forgetPassword()
    {
        return view('admin/forget_password');
    }
    public function sendResetCode(Request $request)
    {
        $data = $request->input();
        $mailto = $data['email'];
        $from_name = "YES";
        $from_mail = "yourearningshop@gmail.com";
        $subject = "Forget Password.";
        $base_64 = base64_encode($mailto);
        $url = URL::to('change-password?token='.$base_64);
        $message = "<a href='".$url."'>Click here to reset your password</a>";
        $saveToken = DB::table('admins')
        ->where('email', $mailto)
        ->update(
            [
                'token' => $base_64,
                'updated_at'=>date('y-m-d H:i:s')
            ]
        );
        if($saveToken)
        {
            $sendm = $this->sendMail($mailto, $from_mail, $from_name, $subject, $message);
            if($sendm)
            {
                return  redirect('admin/forget-password')->with('success', 'Link sent to your mail Please check mail ..');
            }
            else
            {
                return  redirect('admin/forget-password')->with('error', 'Something went wrong !');
            }
        }
        else
        {
            return  redirect('admin/forget-password')->with('error', 'Something went wrong !');
        }
        
    }
    public function viewResetForm()
    {
        $encpEmail = $_GET['token'];
        $plainEmail = base64_decode($encpEmail);
        $admintok = Admin::select()
        ->where('token',$encpEmail)
        ->get();
        if(count($admintok) > 0)
        {
            return view('admin/reset_password')->with('email',$plainEmail);
        }
        else
        {
            return  redirect('admin/')->with('error', 'Token Expired !');
        }
    }
    public function resetPassword(Request $request)
    {
        $data = $request->input();
        if($data['password'] == $data['cpassword'])
            {
                $updateadminpassword = DB::table('admins')
                ->where('email', $data['email'])
                ->update(
                    [
                        'password' => md5($data['password']),
                        'token' => '',
                        'updated_at'=>date('y-m-d')
                    ]
                );
                if($updateadminpassword)
                {
                    return redirect('admin/')->with('success', 'Password reset !');
                }
                else
                {
                    return redirect('admin/reset-password')->with('error', 'Something went wrong !');
                }
            }
            else
            {
                return redirect('admin/reset-password')->with('error', 'Password not match !');
            }

    }
    public function sendMail($mailto, $from_mail, $from_name, $subject, $message)
    {  

        $header = "From: ".$from_name." <".$from_mail.">\r\n";
        $header .= "MIME-Version: 1.0\n";
        $header .= "This is a multi-part message in MIME format.\r\n";
        $header .= $message."\r\n\r\n";
        if (mail($mailto, $subject, $from_name, $header)) 
        {
            return true;
        }
        else 
        {
            return false;
        }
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

    public function uploadImage($rimage,$imageName,$folder)
    {
         $image_resize = Image::make($rimage->getRealPath());
        //  $image_resize->resize($width,$height);
         $image_resize->save(public_path($folder.$imageName));
         if( $image_resize->save(public_path($folder.$imageName)))
         {
             return $imageName;
         }
         else
         {
            return 'default.png';
         }
    }
    
    // Testimonial 
    public function testimonialList()
    {
        $user = DB::table('tbl_testimonial')->select('tbl_testimonial.*')
        ->get();
        
        return view('admin/testimonial_list')->with('testimonial', $user);
    }
    public function add_new_testimonial(Request $request)
    {
        if($request->id)
        {
            $id = $request->id;
            $testimonial = DB::table('tbl_testimonial')
                ->where('id', $id)
                ->get();

            return view('admin/new_testimonial')->with('testimonial', $testimonial)->with('id',$id);
        }
        else
        {
            return view('admin/new_testimonial')->with('id','');
        }
    }
    public function save_testimonial(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'role'=>'required',
            'message'=>'required',
            'image_url'=>'required',
            'status'=>'required'
        ]);

        $data = $request->input();
        $savetestimonial = DB::table('tbl_testimonial')->insert(
            [
             'name' => $data['name'],
             'role' => $data['role'],
             'message' => $data['message'],
             'image_url' => $data['image_url'],
             'status' => $data['status'],
             'create_date'=>date('y-m-d'),
             'update_date'=>date('y-m-d')
             ]
        );
        if($savetestimonial)
        {
            return  redirect('admin/add-new-testimonial')->with('success', 'Data saved !');
        }
        else
        {
             return redirect('admin/add-new-testimonialname')->with('error', 'Data not saved !');
        }
    }
    public function update_testimonial(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'role'=>'required',
            'message'=>'required',
            'image_url'=>'required',
            'status'=>'required'
        ]);
        $data = $request->input();

        $updatetestimonial = DB::table('tbl_testimonial')
                ->where('id', $data['hidden_id'])
                ->update(
                    [
                         'name' => $data['name'],
                         'role' => $data['role'],
                         'status' => $data['status'],
                         'message' => $data['message'],
                         'image_url' => $data['image_url'],
                         'create_date'=>date('y-m-d'),
                         'update_date'=>date('y-m-d')
                    ]
                );
        if($updatetestimonial)
        {
            return  redirect('admin/edit-testimonial/'.$data['hidden_id'])->with('success', 'Data saved !');
        }
        else
        {
             return redirect('admin/edit-testimonial/'.$data['hidden_id'])->with('error', 'Data not saved !');
        }
    }
    public function remove_testimonial(Request $request)
    {
        $data = $request->input();
        $id = $data['testimonialid'];
        $removetestimonial = DB::table('tbl_testimonial')
        ->where('id', $id)
        ->delete();
        if($removetestimonial)
        {
            echo 'Changed';
        }
        else
        {
            echo 'error';
        }
    }
    
}
