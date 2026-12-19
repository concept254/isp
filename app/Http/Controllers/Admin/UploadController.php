<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    /** Image upload for the rich text editor. Returns a root-relative URL so it works on any domain. */
    public function image(Request $request)
    {
        $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']]);
        $path = Media::upload($request->file('image'), 'content');

        return response()->json(['url' => '/'.$path]);
    }
}
