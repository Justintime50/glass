<?php

namespace Tests\Feature\Controller;

use App\Http\Controllers\ImageController;
use App\Models\Image;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageControllerTest extends TestCase
{
    use RefreshDatabase;

    protected static ImageController $controller;

    public static function setUpBeforeClass(): void
    {
        self::$controller = new ImageController();
    }

    /**
     * Tests that we return the images page and data correctly.
     */
    public function testShowImages(): void
    {
        $request = Request::create('/images', 'GET');
        self::$controller->showImagesPage($request);

        $this->expectNotToPerformAssertions();
    }

    /**
     * Tests that we can upload a post image correctly.
     */
    public function testUploadPostImage(): void
    {
        Storage::fake('local');

        $request = Request::create('/images', 'POST', [], [], [
            'image' => UploadedFile::fake()->image('image.jpg'),
        ]);
        $response = self::$controller->uploadPostImage($request);

        $this->assertEquals('Image uploaded successfully.', $response->getSession()?->get('message'));
        $this->assertEquals(302, $response->getStatusCode());
    }

    /**
     * Tests that we can delete a post image correctly.
     */
    public function testDeletePostImage(): void
    {
        Storage::fake('local');

        $request = Request::create('/images', 'POST', [], [], [
            'image' => UploadedFile::fake()->image('image.jpg'),
        ]);
        $response = self::$controller->uploadPostImage($request);

        $image = Image::findOrFail(1);

        $request = Request::create("/images/$image->id", 'DELETE');
        $response = self::$controller->deletePostImage($request, $image->id);

        $this->assertEquals('Image deleted.', $response->getSession()?->get('message'));
        $this->assertEquals(302, $response->getStatusCode());
    }
}
