<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordController extends Controller {
 public function forgot(Request $r){$d=$r->validate(['email'=>'required|email']);$token=Str::random(64);DB::table('password_reset_tokens')->updateOrInsert(['email'=>strtolower($d['email'])],['token'=>hash('sha256',$token),'created_at'=>now()]);return response()->json(['ok'=>true,'message'=>'If that email exists, reset instructions have been sent.','devToken'=>app()->environment('local')?$token:null]);}
 public function reset(Request $r){$d=$r->validate(['email'=>'required|email','token'=>'required|string','password'=>'required|string|min:8|max:128']);$row=DB::table('password_reset_tokens')->where('email',strtolower($d['email']))->first();if(!$row||!hash_equals($row->token,hash('sha256',$d['token']))||now()->diffInMinutes($row->created_at)>60)return response()->json(['error'=>'Invalid or expired reset token.'],422);$u=User::where('email',strtolower($d['email']))->firstOrFail();$u->update(['password'=>Hash::make($d['password'])]);DB::table('password_reset_tokens')->where('email',$u->email)->delete();DB::table('sessions_api')->where('user_id',$u->id)->delete();return response()->json(['ok'=>true]);}
}
