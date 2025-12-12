<?php

namespace App\Http\Controllers\admin;


use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TempImagesController extends Controller
{
    public function create(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $newName = time() . '.' . $file->getClientOriginalExtension();

            // Create temp directory if it doesn't exist
            $tempPath = public_path('temp');
            if (!File::exists($tempPath)) {
                File::makeDirectory($tempPath, 0755, true);
            }

            // Move file to temp directory
            $file->move($tempPath, $newName);

            // Save to database
            $tempImage = new TempImage();
            $tempImage->name = $newName;
            $tempImage->save();

            return response()->json([
                'status' => true,
                'image_id' => $tempImage->id,
                'ImagePath' => asset('temp/' . $newName),
                'message' => 'Fotoğraf başarıyla yüklendi',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Hiçbir dosya gönderilmedi',
        ]);
    }
}
