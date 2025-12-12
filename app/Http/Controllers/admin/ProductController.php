<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use App\Models\TempImage;

class ProductController extends Controller
{
    public function index()
    {
        $products=Product::latest('id')->paginate();
        return view('admin.product.list',compact('products'));
    }



    public function create()
    {
        $categories=Category::orderBy('name','ASC')->get();
        $brands=Brand::orderBy('name','ASC')->get();
        return view('admin.product.create',compact('categories','brands'));
    }
    public function store(Request $request)
    {
        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:products',
            'price' => 'required|numeric',
            'sku' => 'required|unique:products',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            'is_featured' => 'required|in:Yes,No',
        ];

        if (!empty($request->track_qty) && $request->track_qty == 'Yes') {
            $rules['qty'] = 'required|numeric';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->passes()) {
            $product = new Product;
            $product->title = $request->title;
            $product->slug = $request->slug;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price;
            $product->sku = $request->sku;
            $product->barcode = $request->barcode;
            $product->track_qty = $request->track_qty;
            $product->qty = $request->qty;
            $product->status = $request->status;
            $product->category_id = $request->category;
            $product->sub_category_id = $request->sub_category;
            $product->brand_id = $request->brand;
            $product->is_featured = $request->is_featured;
            $product->shipping_returns = $request->shipping_returns;
            $product->short_description = $request->short_description;
            $product->related_products = (!empty($request->related_products )) ? implode(',',$request->related_products): '';

            // Save product first to get the ID
            $product->save();

            // Handle temp image if provided
            if (!empty($request->image_id)) {
                $tempImage = TempImage::find($request->image_id);
                if ($tempImage) {
                    $extArray = explode('.', $tempImage->name);
                    $ext = last($extArray);

                    $newImageName = time() . '_' . $product->id . '.' . $ext;
                    $sPath = public_path() . '/temp/' . $tempImage->name;
                    $dPath = public_path() . '/uploads/products/' . $newImageName;

                    if (File::copy($sPath, $dPath)) {
                        $product->image = $newImageName;
                        $product->save();
                        // Delete temp image after copying
                        File::delete($sPath);
                        $tempImage->delete();
                    }
                }
            }
            // Fallback to direct file upload if no temp image
            elseif ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/products'), $imageName);
                $product->image = $imageName;
                $product->save();
            }

            // Handle related products
            if (!empty($request->related_products)) {
                $product->related_products = json_encode($request->related_products);
                $product->save();
            }

            $request->session()->flash('success', 'Ürün başarılı bir şekilde eklendi.');

            return response()->json([
                'status' => true,
                'message' => 'Ürün başarılı bir şekilde eklendi.'
            ]);


        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);

        }
    }
    public function edit($id,Request $request)
    {
        $product=Product::find($id);

        $subCategories=SubCategory::where('category_id',$product->category_id)->get();

        $relatedProducts=[];
        if($product->related_products != '') {
            $productArray=explode(',',$product->related_products);

            $relatedProducts=Product::whereIn('id',$productArray)->get();
        }


        $categories=Category::orderBy('name','ASC')->get();
        $brands=Brand::orderBy('name','ASC')->get();
        return view('admin.product.edit',compact('categories','brands','product','subCategories','relatedProducts'));

    }
    public function update($id,Request $request)
    {
        $product=Product::find($id);

        if(empty($product)){

            return redirect()->route('products.index')->with('error','Ürün bulunamadı.');
        }

        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:products,slug,'.$product->id.',id',
            'price' => 'required|numeric',
            'sku' => 'required|unique:products,sku,'.$product->id.',id',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            'is_featured' => 'required|in:Yes,No',
        ];

        if (!empty($request->track_qty) && $request->track_qty == 'Yes') {
            $rules['qty'] = 'required|numeric';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->passes()) {

            $product->title = $request->title;
            $product->slug = $request->slug;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price;
            $product->sku = $request->sku;
            $product->barcode = $request->barcode;
            $product->track_qty = $request->track_qty;
            $product->qty = $request->qty;
            $product->status = $request->status;
            $product->category_id = $request->category;
            $product->sub_category_id = $request->sub_category;
            $product->brand_id = $request->brand;
            $product->is_featured = $request->is_featured;
            $product->shipping_returns = $request->shipping_returns;
            $product->related_products = (!empty($request->related_products )) ? implode(',',$request->related_products): '';

            // Handle temp image if provided
            if (!empty($request->image_id)) {
                $tempImage = TempImage::find($request->image_id);
                if ($tempImage) {
                    // Delete old image if exists
                    if (!empty($product->image) && file_exists(public_path('uploads/products/' . $product->image))) {
                        File::delete(public_path('uploads/products/' . $product->image));
                    }

                    $extArray = explode('.', $tempImage->name);
                    $ext = last($extArray);

                    $newImageName = time() . '_' . $product->id . '.' . $ext;
                    $sPath = public_path() . '/temp/' . $tempImage->name;
                    $dPath = public_path() . '/uploads/products/' . $newImageName;

                    if (File::copy($sPath, $dPath)) {
                        $product->image = $newImageName;
                        // Delete temp image after copying
                        File::delete($sPath);
                        $tempImage->delete();
                    }
                }
            }
            elseif ($request->hasFile('image')) {
                if (!empty($product->image) && file_exists(public_path('uploads/products/' . $product->image))) {
                    File::delete(public_path('uploads/products/' . $product->image));
                }

                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/products'), $imageName);
                $product->image = $imageName;
            }

            // Handle related products
            if (!empty($request->related_products)) {
                $product->related_products = json_encode($request->related_products);
            } else {
                $product->related_products = null;
            }

            $product->save();

            $request->session()->flash('success', 'Ürün başarılı bir şekilde güncellendi.');

            return response()->json([
                'status' => true,
                'message' => 'Ürün başarılı bir şekilde güncellendi.'
            ]);


        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);

        }

    }

    public function destroy($id,Request $request)
    {
        $product=Product::find($id);

        if(empty($product)) {
            $request->session()->flash('error','Ürün bulunamadı.');
            return response()->json([
                'status' => false,
                'notFound' => true
            ]);
        }
        $productImages=ProductImage::where('product_id',$id)->get();

        if(!empty($productImages)) {
            foreach ($productImages as $productImage) {
                File::delete(public_path('uploads/product/'.$productImage->image));
            }
            ProductImage::where('product_id',$id)->delete();
        }
        $product->delete();

        $request->session()->flash('success','Ürün başarılı bir şekilde silindi.');

        if(empty($product)) {
            return response()->json([
                'status' => true,
                'message' => 'Ürün başarılı bir şekilde silindi.'
            ]);
        }
    }

    public function getProducts(Request $request)
    {
        $tempProduct=[];
        if($request->term !="") {
            $products=Product::where('title','like','%'.$request->term.'%')->get();

            if($products != null) {
                foreach ($products as $product) {
                    $tempProduct[]=array('id'=>$product->id,'text'=>$product->title);
                }

            }
        }

        return response()->json([
            'tags'=>$tempProduct,
            'status'=>true
        ]);
    }
}
