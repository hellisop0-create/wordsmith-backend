<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WordsmithApiTest extends TestCase {
 use RefreshDatabase;
 public function test_auth_and_post_journey(): void {
  $register=$this->postJson('/api/auth/register',['displayName'=>'Test Writer','username'=>'testwriter','email'=>'writer@example.com','password'=>'password123']);
  $register->assertCreated()->assertJsonPath('user.username','testwriter');
  $token=$register->json('token');
  $this->withToken($token)->getJson('/api/auth/me')->assertOk()->assertJsonPath('user.email','writer@example.com');
  $this->withToken($token)->postJson('/api/posts',['title'=>'A Laravel Story','content'=>'## Hello','status'=>'published','tags'=>['laravel']])->assertCreated()->assertJsonPath('post.status','published');
  $this->getJson('/api/posts')->assertOk()->assertJsonPath('pagination.total',1);
 }
 public function test_writing_requires_authentication(): void { $this->postJson('/api/posts',['title'=>'Blocked','content'=>'No'])->assertUnauthorized(); }
 public function test_social_and_report_actions(): void {
  $a=$this->postJson('/api/auth/register',['displayName'=>'Writer A','username'=>'writera','email'=>'a@example.com','password'=>'password123']);$token=$a->json('token');
  $b=$this->postJson('/api/auth/register',['displayName'=>'Writer B','username'=>'writerb','email'=>'b@example.com','password'=>'password123']);$userId=$b->json('user.id');
  $post=$this->withToken($token)->postJson('/api/posts',['title'=>'Social Story','content'=>'Story','status'=>'published'])->json('post');
  $this->withToken($token)->postJson('/api/users/'.$userId.'/follow')->assertOk()->assertJsonPath('isFollowing',true);
  $this->withToken($token)->postJson('/api/posts/'.$post['id'].'/like')->assertOk()->assertJsonPath('isLiked',true);
  $this->withToken($token)->postJson('/api/posts/'.$post['id'].'/bookmark')->assertOk()->assertJsonPath('isBookmarked',true);
  $comment=$this->withToken($token)->postJson('/api/posts/'.$post['id'].'/comments',['content'=>'Useful post'])->assertCreated();
  $this->withToken($token)->postJson('/api/reports',['targetType'=>'post','targetId'=>$post['id'],'reason'=>'spam'])->assertCreated();
  $this->getJson('/api/posts/'.$post['id'].'/comments')->assertOk();
 }
}
