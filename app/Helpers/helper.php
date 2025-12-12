<?php
use App\Models\Category;
use App\Models\Product;

function getCategories()
{
    return Category::orderBy('name','ASC')
        ->with('sub_category')
        ->withCount('products')
        ->orderBy('id','DESC')
        ->where('status',1)
        ->where('showHome','Yes')->get();
}

function getProductImage($productId)
{
    return Product::where('id', $productId)->value('image');
}

?>
