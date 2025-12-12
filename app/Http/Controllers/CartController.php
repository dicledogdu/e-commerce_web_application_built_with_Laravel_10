<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
        public function addToCart(Request $request)
    {

        $product=Product::with('images')->find($request->id);

        if($product==null) {
            return response()->json([
               'status'=>false,
               'message'=>'Ürün bulunamadı.'
            ]);
        }

        // Check if product is out of stock
        if($product->track_qty == 'Yes' && $product->qty <= 0) {
            return response()->json([
               'status'=>false,
               'message'=>'Bu ürün stokta bulunmamaktadır.'
            ]);
        }

        if(Cart::count() > 0) {

            $cartContent=Cart::content();
            $productAlreadyExist=false;

            foreach ($cartContent as $item) {
                if($item->id == $product->id) {
                    $productAlreadyExist=true;
                }
            }
            if($productAlreadyExist == false) {

                $imageName = null;

                if ($product->image) {
                    $imageName = $product->image;
                } elseif ($product->images && $product->images->count() > 0) {
                    $imageName = $product->images->first()->image;
                }

                Cart::add($product->id, $product->title, 1, $product->price, [
                    'images' => $imageName
                ]);

                $status=true;
                $message=$product->title. 'sepete eklendi';

                session()->flash('success',$message);
            } else {
                $status=false;
                $message=$product->title. ' zaten sepette.';
            }

        } else {
            //Cart boş
            $imageName = null;

            if ($product->image) {
                $imageName = $product->image;
            } elseif ($product->images && $product->images->count() > 0) {
                $imageName = $product->images->first()->image;
            }

            Cart::add($product->id, $product->title, 1, $product->price, [
                'images' => $imageName
            ]);
            $status=true;
            $message=$product->title. ' sepete eklendi';

            session()->flash('success',$message);
        }
        return response()->json([
            'status'=> $status,
            'message'=>$message
        ]);

        //Cart::add('293ad', 'Product 1', 1, 9.99);
    }

    public function cart()
    {
       $cartContent=Cart::content();
       
       // Check stock availability for each cart item and remove out-of-stock items
       foreach($cartContent as $item) {
           $product = Product::find($item->id);
           if($product && $product->track_qty == 'Yes') {
               if($product->qty <= 0) {
                   // Remove completely out-of-stock items
                   Cart::remove($item->rowId);
                   session()->flash('error', $product->title . ' stokta bulunmadığı için sepetten çıkarıldı.');
               } elseif($product->qty < $item->qty) {
                   // Adjust quantity if insufficient stock
                   Cart::update($item->rowId, $product->qty);
                   session()->flash('warning', $product->title . ' için yeterli stok bulunmadığından miktar ' . $product->qty . ' olarak güncellendi.');
               }
           }
       }
       
       // Refresh cart content after potential updates
       $cartContent = Cart::content();
       
        return view("front.cart",compact('cartContent'));
    }
    public function updateCart(Request $request)
    {
        $rowId=$request->rowId;
        $qty=$request->qty;

        $itemInfo=Cart::get($rowId);

        $product=Product::find($itemInfo->id);

        if($product->track_qty =='Yes') {
            if($qty<= $product->qty) {
                Cart::update($rowId,$qty);
                $message='Sepet başarılı bir şekilde güncellendi.';
                $status=true;
            }else{
                $message='Request qty('.$qty.') stoklarda bulunmamaktadır.';
                $status=false;
                session()->flash('error',$message);
            }
        }else{
            Cart::update($rowId, $qty);
            $message='Sepet başarılı bir şekilde güncellendi.';
            $status=true;
            session()->flash('success',$message);
        }

        return response()->json([
            'status'=>$status,
            'message'=>$message

        ]);
    }

    public function deleteItem(Request $request)
    {
        $rowId = $request->rowId;
        $itemInfo=Cart::get($rowId);

        if($itemInfo==null) {
            $errorMessage='Item sepette bulunamadı.';
            session()->flash('error',$errorMessage);
            return response()->json([
                'status'=>false,
                'message'=>$errorMessage

            ]);
        }
        Cart::remove($request->rowId);

        $message='Item sepetten başarıyla çıkartıldı.';
        session()->flash('success',$message);
        return response()->json([
            'status'=>true,
            'message'=>$message

        ]);

    }
    public function checkout()
    {
        if(Cart::count()==0) {
            return redirect()->route('front.cart');
        }

        // Check stock availability before checkout
        $cartContent = Cart::content();
        $stockIssues = [];
        
        foreach($cartContent as $item) {
            $product = Product::find($item->id);
            if($product && $product->track_qty == 'Yes') {
                if($product->qty <= 0) {
                    $stockIssues[] = $product->title . ' stokta bulunmamaktadır.';
                } elseif($item->qty > $product->qty) {
                    $stockIssues[] = $product->title . ' için yeterli stok bulunmamaktadır. Mevcut stok: ' . $product->qty;
                }
            }
        }
        
        if(!empty($stockIssues)) {
            foreach($stockIssues as $issue) {
                session()->flash('error', $issue);
            }
            return redirect()->route('front.cart');
        }

        //eğer user giriş yapmamışsa login sayfasına yönlendirilir.

        if(Auth::check()==false) {

            if(!session()->has('url.intended')) {
                session(['url.intended'=>url()->current()]);
            }
            return redirect()->route('account.login');
        }

        $customerAddress=CustomerAddress::where('user_id',Auth::user()->id)->first();

        session()->forget('url.intended');

        $countries=Country::orderBy('name','ASC')->get();

        return view('front.checkout',[
           'countries'=> $countries,
            'customerAddress' => $customerAddress
        ]);

    }
    public function processCheckout(Request $request)
    {
        $validator= Validator::make($request->all(),[
            'first_name'=>'required',
            'last_name'=>'required',
            'email'=>'required|email',
            'country'=>'required',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'zip'=>'required',
            'mobile'=>'required'
        ]);
        if($validator->fails()) {
            return response()->json([
                'message'=>'Please fix the errors.',
                'status'=>false,
                'errors'=>$validator->errors()
            ]);
        }

       $user=Auth::user();

        CustomerAddress::updateOrCreate(
           ['user_id'=>$user->id],
           [
               'user_id'=>$user->id,
              'first_name'=>$request-> first_name,
              'last_name'=>$request-> last_name,
              'email'=>$request-> email,
              'mobile'=>$request-> mobile,
              'country_id'=>$request->country,
              'address'=>$request-> address,
              'apartment'=>$request-> apartment,
              'city'=>$request-> city,
              'state'=>$request-> state,
              'zip'=>$request-> zip,
           ]

        );
        if($request->payment_method=='cod') {


            $shipping=0;
            $subTotal=Cart::subtotal(2,'.','');
            $grandTotal= $subTotal+$shipping;

            $order= new Order;
            $order->subtotal= $subTotal;
            $order->shipping= $shipping;
            $order->grand_total= $grandTotal;
            $order->user_id= $user->id;

            $order->payment_status= 'not paid';
            $order->status= 'pending';



            $order->first_name=$request->first_name;
            $order->last_name=$request->last_name;
            $order->email=$request->email;
            $order->mobile = $request->mobile;
            $order->address=$request->address;
            $order->apartment=$request->apartment;
            $order->state=$request->state;
            $order->city=$request->city;
            $order->zip=$request->zip;
            $order->notes=$request->order_notes;
            $order->country_id=$request->country;
            $order->save();


            foreach (Cart::content() as $item) {
                $orderItem= new OrderItem;
                $orderItem->product_id=$item->id;
                $orderItem->order_id=$order->id;
                $orderItem->name=$item->name;
                $orderItem->qty=$item->qty;
                $orderItem->price=$item->price;
                $orderItem->total=$item->price*$item->qty;
                $orderItem->save();

                $productData=Product::find($item->id);
                if($productData->track_qty=='Yes') {
                    $currentQty = $productData->qty;
                    $updatedQty = $currentQty - $item->qty;
                    $productData->qty = $updatedQty;
                    $productData->save();

                }

            }




            session()->flash('success','Siparişiniz alındı.');

            Cart::destroy();

            return response()->json([
                'message'=>'Sipariş başarıyla oluşturuldu.',
                'orderId'=>$order->id,
                'status'=>true,
            ]);

        }
    }
    public function thankyou($orderId)
    {
        return view('front.thanks',['id' => $orderId]);
    }
}
