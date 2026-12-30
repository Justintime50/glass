<?php

namespace Tests\Feature\Controller;

use App\Http\Controllers\RssFeedController;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class RssFeedControllerTest extends TestCase
{
    use RefreshDatabase;

    protected static RssFeedController $controller;

    public static function setUpBeforeClass(): void
    {
        self::$controller = new RssFeedController();
    }

    /**
     * Tests that we return the RSS feed correctly.
     */
    public function testFeed(): void
    {
        Post::factory()->create();

        $request = Request::create('/feed', 'GET');
        $response = self::$controller->getFeed($request);

        $content = $response->getContent();
        $this->assertIsString($content);
        $xml = simplexml_load_string($content);
        $this->assertInstanceOf(\SimpleXMLElement::class, $xml);
    }
}
