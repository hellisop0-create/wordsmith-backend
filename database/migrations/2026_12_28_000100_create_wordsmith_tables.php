<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('slug')->unique(); $table->text('description')->nullable(); $table->timestamps();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name'); $table->string('display_name')->nullable()->after('username');
            $table->string('role')->default('user')->index(); $table->text('bio')->nullable(); $table->string('location')->nullable(); $table->string('website')->nullable();
            $table->string('avatar_url')->nullable(); $table->boolean('is_banned')->default(false)->index();
        });
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique(); $table->string('title'); $table->text('excerpt')->nullable(); $table->longText('content'); $table->json('tags')->nullable();
            $table->string('cover_url')->nullable(); $table->string('status')->default('draft')->index(); $table->unsignedBigInteger('views')->default(0); $table->timestamp('published_at')->nullable(); $table->timestamps();
        });
        Schema::create('comments', function (Blueprint $table) { $table->id(); $table->foreignId('post_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('parent_id')->nullable()->constrained('comments')->cascadeOnDelete(); $table->text('content'); $table->timestamps(); });
        Schema::create('likes', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->morphs('likeable'); $table->unique(['user_id','likeable_type','likeable_id']); });
        Schema::create('bookmarks', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('post_id')->constrained()->cascadeOnDelete(); $table->timestamps(); $table->unique(['user_id','post_id']); });
        Schema::create('follows', function (Blueprint $table) { $table->id(); $table->foreignId('follower_id')->constrained('users')->cascadeOnDelete(); $table->foreignId('following_id')->constrained('users')->cascadeOnDelete(); $table->timestamps(); $table->unique(['follower_id','following_id']); });
        Schema::create('reports', function (Blueprint $table) { $table->id(); $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete(); $table->string('target_type'); $table->unsignedBigInteger('target_id'); $table->string('reason'); $table->text('details')->nullable(); $table->string('status')->default('pending')->index(); $table->timestamps(); $table->index(['target_type','target_id']); });
        Schema::create('sessions_api', function (Blueprint $table) { $table->string('token_hash')->primary(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->timestamp('expires_at')->index(); $table->timestamps(); });
    }
    public function down(): void { foreach (['sessions_api','reports','follows','bookmarks','likes','comments','posts','categories'] as $table) Schema::dropIfExists($table); Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['username','display_name','role','bio','location','website','avatar_url','is_banned'])); }
};
