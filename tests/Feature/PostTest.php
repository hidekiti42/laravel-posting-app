<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Post;

class PostTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 未ログインのユーザーは各ページにアクセスできず、ログインページへリダイレクトされる
     */
    public function test_guest_cannot_access_posts_pages()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        // 一覧
        $this->get(route('posts.index'))->assertRedirect(route('login'));
        // 詳細
        $this->get(route('posts.show', $post))->assertRedirect(route('login'));
        // 新規作成
        $this->get(route('posts.create'))->assertRedirect(route('login'));
        // 編集
        $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
    }

    /**
     * ログイン済みのユーザーは投稿一覧ページにアクセスできる
     */
    public function test_user_can_access_posts_index()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('posts.index'));

        $response->assertStatus(200);
        $response->assertSee($post->title);
    }

    /**
     * ログイン済みのユーザーは投稿詳細ページにアクセスできる
     */
    public function test_user_can_access_posts_show()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('posts.show', $post));

        $response->assertStatus(200);
        $response->assertSee($post->title);
    }

    /**
     * ログイン済みのユーザーは新規投稿ページにアクセスできる
     */
    public function test_user_can_access_posts_create()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('posts.create'));

        $response->assertStatus(200);
    }

    /**
     * ログイン済みのユーザーは投稿を作成できる
     */
    public function test_user_can_access_posts_store()
    {
        $user = User::factory()->create();
        $post_data = [
            'title' => 'プログラミング学習1日目',
            'content' => '今日からプログラミング学習開始！頑張るぞ！'
        ];

        $response = $this->actingAs($user)->post(route('posts.store'), $post_data);

        $this->assertDatabaseHas('posts', $post_data);
        $response->assertRedirect(route('posts.index'));
    }

    /**
     * ログイン済みのユーザーは他人の投稿編集ページにアクセスできず、一覧へ戻される
     */
    public function test_cannot_access_others_posts_edit()
    {
        $user = User::factory()->create();
        $other_user = User::factory()->create();
        $others_post = Post::factory()->create(['user_id' => $other_user->id]);

        $response = $this->actingAs($user)->get(route('posts.edit', $others_post));
        $response->assertRedirect(route('posts.index'));
    }

    /**
     * ログイン済みのユーザーは自身の投稿編集ページにアクセスできる
     */
    public function test_user_can_access_own_posts_edit()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('posts.edit', $post));

        $response->assertStatus(200);
    }

    /**
     * ログイン済みのユーザーは他人の投稿を更新できず、一覧へ戻される
     */
    public function test_user_cannot_update_others_post()
    {
        $user = User::factory()->create();
        $other_user = User::factory()->create();
        $others_post = Post::factory()->create(['user_id' => $other_user->id]);

        $update_data = [
            'title' => '書き換えを試みる',
            'content' => '他人の投稿を書き換えることはできません'
        ];

        $response = $this->actingAs($user)->patch(route('posts.update', $others_post), $update_data);

        $this->assertDatabaseMissing('posts', $update_data);
        $response->assertRedirect(route('posts.index'));
    }

    /**
     * ログイン済みのユーザーは自身の投稿を更新できる
     */
    public function test_user_can_update_own_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $update_data = [
            'title' => 'タイトル更新',
            'content' => '内容も更新します'
        ];

        $response = $this->actingAs($user)->patch(route('posts.update', $post), $update_data);

        $this->assertDatabaseHas('posts', $update_data);
        // リダイレクト先が posts.show の場合
        $response->assertRedirect(route('posts.show', $post));
    }

    /**
     * ログイン済みのユーザーは他人の投稿を削除できず、一覧へ戻される
     */
    public function test_user_cannot_destroy_others_post()
    {
        $user = User::factory()->create();
        $other_user = User::factory()->create(); 
        $others_post = Post::factory()->create(['user_id' => $other_user->id]);

        $response = $this->actingAs($user)->delete(route('posts.destroy', $others_post));

        $this->assertDatabaseHas('posts', ['id' => $others_post->id]);
        $response->assertRedirect(route('posts.index'));
    }

    /**
     * ログイン済みのユーザーは自身の投稿を削除できる
     */
    public function test_user_can_destroy_own_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete(route('posts.destroy', $post));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $response->assertRedirect(route('posts.index'));
    }
}