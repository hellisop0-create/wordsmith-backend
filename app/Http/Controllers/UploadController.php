<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller {
 public function store(Request $r){$r->validate(['image'=>'required|file|mimetypes:image/jpeg,image/png,image/webp|max:5120']);$path=$r->file('image')->store('uploads','public');return response()->json(['url'=>url('/api/media/'.$path),'path'=>$path],201);}
 public function show(string $path){$file=Storage::disk('public')->path($path);abort_unless(is_file($file),404);return response()->file($file);}
}
