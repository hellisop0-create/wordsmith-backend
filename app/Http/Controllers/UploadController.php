<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller {
 public function store(Request $r){$r->validate(['image'=>'required|file|mimetypes:image/jpeg,image/png,image/webp|max:5120']);$path=$r->file('image')->store('uploads','public');return response()->json(['url'=>asset('storage/'.$path),'path'=>$path],201);}
}
