<?php

namespace Tests\Feature\Controller;

use App\Http\Controllers\PostController;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    protected static PostController $controller;

    public static function setUpBeforeClass(): void
    {
        self::$controller = new PostController();
    }

    /**
     * Tests that we return the posts page and data correctly.
     */
    public function testShowPosts(): void
    {
        $category = Category::factory()->create();
        Post::factory(['category_id' => $category->id])->create();

        $request = Request::create('/posts', 'GET');
        $response = self::$controller->showPosts($request);

        $viewData = $response->getData();

        $this->assertGreaterThanOrEqual(1, count($viewData['posts']));
        $this->assertGreaterThanOrEqual(1, count($viewData['categories']));
        $this->assertGreaterThanOrEqual(1, count($viewData['authors']));
    }

    /**
     * Tests that we return the posts page and data correctly when filtering by category.
     */
    public function testShowPostsByCategory(): void
    {
        $category = Category::factory()->create();
        Post::factory(['category_id' => $category->id])->create();

        $request = Request::create("/posts/category/$category->category", 'GET');
        $response = self::$controller->showPostsByCategory($request, $category->category);

        $viewData = $response->getData();

        $this->assertEquals($category->category, $viewData['categoryRecord']['category']);
        $this->assertGreaterThanOrEqual(1, count($viewData['posts']));
        $this->assertGreaterThanOrEqual(1, count($viewData['categories']));
        $this->assertGreaterThanOrEqual(1, count($viewData['authors']));
    }

    /**
     * Tests that we return the posts page and data correctly when filtering by user.
     */
    public function testShowPostsByUser(): void
    {
        $user = User::findOrFail(1);
        Post::factory(['user_id' => $user->id])->create();

        $request = Request::create("/posts/user/$user->name", 'GET');
        $response = self::$controller->showPostsByUser($request, $user->name);

        $viewData = $response->getData();

        $this->assertEquals($user->name, $viewData['userRecord']['name']);
        $this->assertGreaterThanOrEqual(1, count($viewData['posts']));
        $this->assertGreaterThanOrEqual(1, count($viewData['categories']));
        $this->assertGreaterThanOrEqual(1, count($viewData['authors']));
    }

    /**
     * Tests that we return a single post page and data correctly.
     */
    public function testShowPost(): void
    {
        $authorUser = User::findOrFail(1);
        $post = Post::factory([
            'user_id' => $authorUser->id,
            'published' => 1,
        ])->create();
        Comment::factory(['post_id' => $post->id])->create();

        $request = Request::create("/$authorUser->name/$post->slug", 'GET');
        $response = self::$controller->showPost($request, $authorUser->name, $post->slug);

        $viewData = $response->getData();

        $this->assertEquals($post->post, $viewData['post']['post']);
        $this->assertGreaterThanOrEqual(1, count($viewData['comments']));
    }

    /**
     * Tests that we return a single post page that is unpublished for admins to see.
     */
    public function testShowPostAdmin(): void
    {
        $authedUser = User::findOrFail(1);
        $this->actingAs($authedUser);
        $post = Post::factory([
            'user_id' => $authedUser->id,
            'published' => 0, // test that an unpublished post can be viewed by admins
        ])->create();
        Comment::factory(['post_id' => $post->id])->create();

        $request = Request::create("/$authedUser->name/$post->slug", 'GET');
        $response = self::$controller->showPost($request, $authedUser->name, $post->slug);

        $viewData = $response->getData();

        $this->assertEquals($post->post, $viewData['post']['post']);
        $this->assertGreaterThanOrEqual(1, count($viewData['comments']));
    }

    /**
     * Tests that we return the create post page and data correctly.
     */
    public function testShowCreatePage(): void
    {
        Category::factory()->create();

        $request = Request::create('/create-post', 'GET');
        $response = self::$controller->showCreatePage($request);

        $viewData = $response->getData();

        $this->assertGreaterThanOrEqual(1, count($viewData['categories']));
    }

    /**
     * Tests that we return the create post page and data correctly.
     */
    public function testShowEditPage(): void
    {
        $authorUser = User::findOrFail(1);
        $post = Post::factory()->create();
        Category::factory()->create();

        $request = Request::create("/$authorUser->name/$post->slug", 'GET');
        $response = self::$controller->showEditPage($request, $authorUser->name, $post->slug);

        $viewData = $response->getData();

        $this->assertEquals($post->post, $viewData['post']['post']);
        $this->assertGreaterThanOrEqual(1, count($viewData['categories']));
    }

    /**
     * Tests that we create a post correctly.
     */
    public function testCreate(): void
    {
        $authedUser = User::findOrFail(1);
        $this->actingAs($authedUser);

        $request = Request::create('/posts', 'POST', [
            'title' => 'new post',
            'slug' => 'new-post',
            'keywords' => 'keyword',
            'category' => 'category',
            'post' => 'mock content here',
            'published' => 1,
        ]);
        $response = self::$controller->create($request);

        $this->assertDatabaseHas('posts', ['post' => 'mock content here']);
        $this->assertEquals('Post created.', $response->getSession()?->get('message'));
        $this->assertEquals(302, $response->getStatusCode());
    }

    /**
     * Tests that we update a post correctly.
     */
    public function testUpdate(): void
    {
        $authedUser = User::findOrFail(1);
        $this->actingAs($authedUser);
        $post = Post::factory()->create();

        $request = Request::create("/posts/$post->id", 'PATCH', [
            'title' => 'new post',
            'slug' => 'new-post',
            'keywords' => 'keyword',
            'category' => 'category',
            'post' => 'mock content here',
            'published' => 1,
        ]);
        $response = self::$controller->update($request, $post->id);

        $this->assertDatabaseHas('posts', ['post' => 'mock content here']);
        $this->assertEquals('Post updated.', $response->getSession()?->get('message'));
        $this->assertEquals(302, $response->getStatusCode());
    }

    /**
     * Tests that we can delete a post correctly.
     */
    public function testDelete(): void
    {
        $post = Post::factory(['post' => 'deleted post'])->create();

        $request = Request::create("/posts/$post->id", 'DELETE');
        $response = self::$controller->delete($request, $post->id);

        $this->assertSoftDeleted('posts', ['post' => 'deleted post']);
        $this->assertEquals('Post deleted.', $response->getSession()?->get('message'));
        $this->assertEquals(302, $response->getStatusCode());
    }

    /**
     * Tests that we generate the reading time correctly.
     */
    public function testGenerateReadingTime(): void
    {
        $post = Post::factory()->create();

        $readingTime = self::$controller::generateReadingTime($post);

        $this->assertEquals(1, $readingTime);
    }
}
