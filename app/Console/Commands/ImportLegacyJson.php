<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class ImportLegacyJson extends Command {
 protected $signature='wordsmith:import-json {file=../data/db.json} {--fresh : Clear Wordsmith tables before importing}';
 protected $description='Import legacy Wordsmith JSON data into Laravel SQLite';
 public function handle(): int {
  $file=base_path($this->argument('file'));if(!is_file($file)){$this->error("Missing $file");return self::FAILURE;}$db=json_decode(file_get_contents($file),true);if(!is_array($db)){$this->error('Invalid JSON');return self::FAILURE;}
  DB::transaction(function()use($db){if($this->option('fresh')){DB::table('comments')->delete();DB::table('posts')->delete();DB::table('categories')->delete();DB::table('users')->delete();}
   $cats=[];foreach($db['categories']??[] as $c){$id=DB::table('categories')->insertGetId(['name'=>$c['name'],'slug'=>$c['slug'],'description'=>$c['description']??'','created_at'=>isset($c['createdAt'])?Carbon::parse($c['createdAt']):now(),'updated_at'=>now()]);$cats[$c['id']]=$id;$cats[$c['slug']]=$id;}
   $users=[];foreach($db['users']??[] as $u){$id=DB::table('users')->insertGetId(['name'=>$u['displayName']??$u['username'],'email'=>$u['email'],'password'=>Hash::make(Str::random(32)),'username'=>$u['username'],'display_name'=>$u['displayName']??$u['username'],'role'=>$u['role']??'user','bio'=>$u['bio']??'','location'=>$u['location']??'','website'=>$u['website']??'','is_banned'=>(bool)($u['isBanned']??false),'created_at'=>isset($u['createdAt'])?Carbon::parse($u['createdAt']):now(),'updated_at'=>now()]);$users[$u['id']]=$id;}
   foreach($db['posts']??[] as $p){DB::table('posts')->insert(['user_id'=>$users[$p['authorId']]??array_values($users)[0]??1,'category_id'=>$cats[$p['categorySlug']]??null,'slug'=>$p['slug']??Str::slug($p['title']),'title'=>$p['title'],'excerpt'=>$p['excerpt']??'','content'=>$p['content']??'','tags'=>json_encode($p['tags']??[]),'cover_url'=>$p['coverUrl']??null,'status'=>$p['status']??'draft','views'=>$p['views']??0,'published_at'=>isset($p['publishedAt'])?Carbon::parse($p['publishedAt']):null,'created_at'=>isset($p['createdAt'])?Carbon::parse($p['createdAt']):now(),'updated_at'=>isset($p['updatedAt'])?Carbon::parse($p['updatedAt']):now()]);}
  });$this->info('Legacy JSON imported. Imported passwords are randomized; users must reset them.');return self::SUCCESS;
 }
}
