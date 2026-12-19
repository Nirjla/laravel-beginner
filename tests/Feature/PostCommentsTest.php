<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCommentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_post_with_comments_can_be_viewed(): void
    {
        $this->withoutVite();

        $post = Post::factory()->create(['thumbnail' => 'thumbnail.jpg', 'status' => 1]);
        $comment = Comment::factory()->create(['post_id' => $post->id]);

        $this->get('/posts/'.$post->slug)
            ->assertOk()
            ->assertSee($comment->body);
    }
}
