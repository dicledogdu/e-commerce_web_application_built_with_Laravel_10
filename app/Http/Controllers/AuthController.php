<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login()
    {
        return view('front.account.login');
    }

    public function register()
    {
        return view('front.account.register');
    }

    public function processRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:5|confirmed'
        ]);

        if ($validator->passes()) {
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->save();

            session()->flash('success', 'Başarılı bir şekilde giriş yaptınız.');


            return response()->json([
                'status' => true,
            ]);

        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }


    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->passes()) {

            if  (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {
                if(!session()->has('url.intended')) {
                   return redirect(session()->get('url.intended'));
                }
                return redirect()->route('account.profile');

            }else{
               // session()->flash('error','Email ya da şifreyi yanlış girdiniz.');
                return redirect()->route('account.login')
                    ->withErrors($validator)->withInput($request->only('email'))->with('error', 'Email ya da şifreyi yanlış girdiniz.');
            }
        }else {
            return redirect()->route('account.login')
                ->withErrors($validator)->withInput($request->only('email'));
        }
    }

    public function profile()
    {
        $userId=Auth::user()->id;

        $countries=Country::orderBy('name','ASC')->get();

        $user=User::where('id',Auth::user()->id)->first();

        $address = CustomerAddress::where('user_id',$userId)->first();

        return view('front.account.profile',[
            'user'=>$user,
            'countries'=>$countries,
            'address'=>$address

        ]);
    }

    public function updateProfile(Request $request)
    {
        $userId=Auth::user()->id;
        $validator=Validator::make($request->all(),[
           'name'=>'required',
           'email'=>'required|email|unique:users,email,'.$userId.',id',
            'phone'=> 'required'
        ]);
        if($validator->passes()) {

            $user=User::find($userId);
            $user->name=$request->name;
            $user->email=$request->email;
            $user->phone=$request->phone;
            $user->save();

            session()->flash('success','Profiliniz başarıyla güncellendi.');
            return response()->json([
                'status'=>true,
                'message'=>'Profiliniz başarıyla güncellendi.'
            ]);

        }else{
            return response()->json([
               'status'=>false,
               'errors'=>$validator->errors()
            ]);
        }
    }
    public function updateAddress(Request $request)
    {
        $userId=Auth::user()->id;


        $validator= Validator::make($request->all(),[
            'first_name'=>'required',
            'last_name'=>'required',
            'email'=>'required|email',
            'country_id'=>'required',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'zip'=>'required',
            'mobile'=>'required'
        ]);

        if($validator->passes()) {
            CustomerAddress::updateOrCreate(
                ['user_id'=>$userId],
                [
                    'user_id'=>$userId,
                    'first_name'=>$request-> first_name,
                    'last_name'=>$request-> last_name,
                    'email'=>$request-> email,
                    'mobile'=>$request-> mobile,
                    'country_id'=>$request->country_id,
                    'address'=>$request-> address,
                    'apartment'=>$request-> apartment,
                    'city'=>$request-> city,
                    'state'=>$request-> state,
                    'zip'=>$request-> zip,
                ]

            );

            session()->flash('success','Adres başarıyla güncellendi.');
            return response()->json([
                'status'=>true,
                'message'=>'Profiliniz başarıyla güncellendi.'
            ]);

        }else{
            return response()->json([
                'status'=>false,
                'errors'=>$validator->errors()
            ]);
        }
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('account.login')
        ->with('error', 'Başarıyla çıkış yaptınız.');
    }
    public function orders()
    {
        $user=Auth::user();

        $orders=Order::where('user_id',$user->id)->orderBy('created_at','DESC')->get();

        return view('front.account.order',compact('orders'));
    }
    public function orderDetail($id)
    {
        $user=Auth::user();
        $order=Order::where('user_id', $user->id)->where('id',$id)->first();

        $orderItems=OrderItem::where('order_id',$id)->get();
        $orderItemsCount=OrderItem::where('order_id',$id)->count();

        return view('front.account.order-detail',compact('order','orderItems','orderItemsCount'));
    }
    public function showChangePasswordForm()
    {
        return view('front.account.change-password');
    }

    public function changePassword(Request $request)
    {
        $validator= Validator::make($request->all(),[
           'old_password'=>'required',
           'new_password'=>'required|same:confirm_password',
           'confirm_password'=>'required'
        ]);

        if($validator->passes()) {

            $user=User::select('id','password')->where('id',Auth::user()->id)->first();

            if (!Hash::check($request->old_password, $user->password)) {
               session()->flash('error','Eski şifreniz yanlış,yeniden deneyin.');
               return response()->json([
                  'status'=>true,
               ]);
            }

            User::where('id',$user->id)->update([
               'password'=>Hash::make($request->new_password)
            ]);

            session()->flash('success','Şifrenizi başarıyla değiştirdiniz.');
            return response()->json([
                'status'=>true,
            ]);


        }else{
            return response()->json([
                'status'=>false,
                'errors'=>$validator->errors()
            ]);
        }

    }

    public function forgotPassword()
    {
        return view('front.account.forgot-password');
    }
}
