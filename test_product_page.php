<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;
use App\Models\ProductImage;

echo "Testing Product Page Functionality\n";
echo "=================================\n\n";

// Test Products with Images
echo "1. Testing Products with Images:\n";
$products = Product::where('status', 1)->take(5)->get(['id', 'title', 'slug', 'image']);
echo "   Found " . $products->count() . " active products\n";

foreach ($products as $product) {
    echo "   - " . $product->title . " (Slug: " . $product->slug . ")\n";
    echo "     Main Image: " . ($product->image ?: 'No main image') . "\n";
    
    // Check if product has additional images
    $productImages = ProductImage::where('product_id', $product->id)->get();
    echo "     Additional Images: " . $productImages->count() . "\n";
    
    if ($productImages->count() > 0) {
        foreach ($productImages as $image) {
            echo "       - " . $image->image . "\n";
        }
    }
    echo "\n";
}

// Test Product Images Files
echo "2. Testing Product Image Files:\n";
$productImages = glob('public/uploads/products/*');
echo "   Found " . count($productImages) . " product images in uploads/products/\n";
if (count($productImages) > 0) {
    echo "   First image: " . basename($productImages[0]) . "\n";
}

// Test Product Routes
echo "3. Testing Product Routes:\n";
echo "   Product route: /product/{slug}\n";
echo "   Example URLs:\n";
foreach ($products as $product) {
    echo "   - http://127.0.0.1:8000/product/" . $product->slug . "\n";
}

echo "\nTest completed!\n";
echo "\nTo test product pages manually:\n";
echo "1. Go to: http://127.0.0.1:8000/shop\n";
echo "2. Click on any product\n";
echo "3. You should see the product detail page with images\n"; 