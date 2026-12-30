<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UploadController extends Controller {
 public function store(Request $r){$r->validate(['image'=>'required|file|mimetypes:image/jpeg,image/png,image/webp|max:5120']);$cloud=env('CLOUDINARY_CLOUD_NAME');$key=env('CLOUDINARY_API_KEY');$secret=env('CLOUDINARY_API_SECRET');if(!$cloud||!$key||!$secret)return response()->json(['error'=>'Cloudinary is not configured.'],503);$timestamp=time();$signature=sha1('timestamp='.$timestamp.$secret);$response=Http::asMultipart()->attach('file',fopen($r->file('image')->getRealPath(),'r'),$r->file('image')->getClientOriginalName())->post("https://api.cloudinary.com/v1_1/{$cloud}/image/upload",['api_key'=>$key,'timestamp'=>(string)$timestamp,'signature'=>$signature,'folder'=>'wordsmith']);if(!$response->successful())return response()->json(['error'=>'Cloudinary upload failed.'],502);$data=$response->json();return response()->json(['url'=>$data['secure_url'],'path'=>$data['public_id']??null],201);}
}
