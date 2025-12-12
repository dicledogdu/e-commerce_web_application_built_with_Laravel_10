<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request,$categorySlug=null, $subCategorySlug=null)
    {
        $categorySelected='';
        $subCategorySelected='';
        $brandsArray=[];
        if(!empty($request->get('brand'))) {
            $brandsArray=explode(',',$request->get('brand'));
        }

        $categories=Category::orderBy('name','ASC')->with('sub_category')->where('status',1)->get();
        $brands=Brand::orderBy('name','ASC')->where('status',1)->get();

        $products=Product::where('status',1);
        //apply filters
        if(!empty($categorySlug)) {
            $category=Category::where('slug',$categorySlug)->first();
            $products=$products->where('category_id',$category->id);
            $categorySelected=$category->id;
        }

        if(!empty($subCategorySlug)) {
            $subCategory=SubCategory::where('slug',$subCategorySlug)->first();
            $products=$products->where('sub_category_id',$subCategory->id);
            $subCategorySelected=$subCategory->id;
        }
        if(!empty($request->get('brand'))) {
            $brandsArray=explode(',',$request->get('brand'));
            $products=$products->whereIn('brand_id',$brandsArray);
        }

         if($request->get('price_max')!= '' && $request->get('price_max')!='') {
             $products=$products->whereBetween('price',[intval($request->get('price_min')),intval($request->get('price_max'))]);

}
         if(!empty($request->get('search'))){
             $products=$products->where('title','like','%'.$request->get('search').'%');
         }



         if($request->get('sort') !=='') {
             if($request->get('sort')=='latest') {
                 $products=$products->orderBy('id','DESC');
             }else if($request->get('sort')=='price_asc') {
                 $products=$products->orderBy('price','ASC');
             }else{
                 $products=$products->orderBy('price','DESC');
             }
         }else{
             $products=$products->orderBy('id','DESC');
         }
        $products=$products->paginate(6);
        $priceMax = (int) $request->get('price_max', 1000);
        $priceMin = (int) $request->get('price_min', 0);
        $sort=$request->get('sort');

        return view('front.shop', compact(
            'categories',
            'brands',
            'products',
            'categorySelected',
            'subCategorySelected',
            'brandsArray',
            'priceMin',
            'priceMax',
            'sort'
        ));

    }
    public function product($slug)
    {
            $product=Product::where('slug',$slug)->with('images')->first();
            if($product==null) {
                abort(404);
            }


            $relatedProducts=[];
        if($product->related_products != '') {
            $productArray = json_decode($product->related_products, true);


            $relatedProducts=Product::whereIn('id',$productArray)->get();
        }



        return view('front.product',compact('product','relatedProducts'));
    }
}
