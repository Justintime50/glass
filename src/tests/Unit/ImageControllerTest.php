<?php

namespace Tests\Unit;

use App\Http\Controllers\ImageController;
use Tests\TestCase;

class ImageControllerTest extends TestCase
{
    protected static ImageController $controller;

    public static function setUpBeforeClass(): void
    {
        self::$controller = new ImageController();
    }

    /**
     * Tests that we get the image asset path correctly.
     */
    public function testGetImageAssetPath(): void
    {
        $assetPath = self::$controller->getImageAssetPath(ImageController::$postImagesSubdirectory, 'mock-image.png');

        $this->assertIsString($assetPath);
        $this->assertStringContainsString('storage/images/posts/mock-image.png', $assetPath);
    }

    /**
     * Tests that we get the public image path correctly.
     */
    public function testGetImagePublicPath(): void
    {
        $assetPath = self::$controller->getImagePublicPath(ImageController::$postImagesSubdirectory, 'mock-image.png');

        $this->assertIsString($assetPath);
        $this->assertStringContainsString('storage/images/posts/mock-image.png', $assetPath);
    }
}
