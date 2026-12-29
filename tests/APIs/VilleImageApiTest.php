<?php namespace Tests\APIs;

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use Tests\ApiTestTrait;
use App\Models\VilleImage;

class VilleImageApiTest extends TestCase
{
    use ApiTestTrait, WithoutMiddleware, DatabaseTransactions;

    /**
     * @test
     */
    public function test_create_ville_image()
    {
        $villeImage = factory(VilleImage::class)->make()->toArray();

        $this->response = $this->json(
            'POST',
            '/api/ville_images', $villeImage
        );

        $this->assertApiResponse($villeImage);
    }

    /**
     * @test
     */
    public function test_read_ville_image()
    {
        $villeImage = factory(VilleImage::class)->create();

        $this->response = $this->json(
            'GET',
            '/api/ville_images/'.$villeImage->id
        );

        $this->assertApiResponse($villeImage->toArray());
    }

    /**
     * @test
     */
    public function test_update_ville_image()
    {
        $villeImage = factory(VilleImage::class)->create();
        $editedVilleImage = factory(VilleImage::class)->make()->toArray();

        $this->response = $this->json(
            'PUT',
            '/api/ville_images/'.$villeImage->id,
            $editedVilleImage
        );

        $this->assertApiResponse($editedVilleImage);
    }

    /**
     * @test
     */
    public function test_delete_ville_image()
    {
        $villeImage = factory(VilleImage::class)->create();

        $this->response = $this->json(
            'DELETE',
             '/api/ville_images/'.$villeImage->id
         );

        $this->assertApiSuccess();
        $this->response = $this->json(
            'GET',
            '/api/ville_images/'.$villeImage->id
        );

        $this->response->assertStatus(404);
    }
}
