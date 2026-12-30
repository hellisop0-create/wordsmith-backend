<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Post extends Model { protected $fillable=['user_id','category_id','slug','title','excerpt','content','tags','cover_url','status','views','published_at']; protected $casts=['tags'=>'array','published_at'=>'datetime']; public function author(){return $this->belongsTo(User::class,'user_id');} public function category(){return $this->belongsTo(Category::class);} }
