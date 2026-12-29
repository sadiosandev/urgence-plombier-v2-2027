<?php namespace Tests\Repositories;

use App\Models\VilleImage;
use App\Repositories\VilleImageRepository;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use Tests\ApiTestTrait;

class VilleImageRepositoryTest extends TestCase
{
    use ApiTestTrait, DatabaseTransactions;

    /**
     * @var VilleImageRepository
     */
    protected $villeImageRepo;

    public function setUp() : void
    {
        parent::setUp();
        $this->villeImageRepo = \App::make(VilleImageRepository::class);
    }

    /**
     * @test create
     */
    public function test_create_ville_image()
    {
        $villeImage = factory(VilleImage::class)->make()->toArray();

        $createdVilleImage = $this->villeImageRepo->create($villeImage);

        $createdVilleImage = $createdVilleImage->toArray();
        $this->assertArrayHasKey('id', $createdVilleImage);
        $this->assertNotNull($createdVilleImage['id'], 'Created VilleImage must have id specified');
        $this->assertNotNull(VilleImage::find($createdVilleImage['id']), 'VilleImage with given id must be in DB');
        $this->assertModelData($villeImage, $createdVilleImage);
    }

    /**
     * @test read
     */
    public function test_read_ville_image()
    {
        $villeImage = factory(VilleImage::class)->create();

        $dbVilleImage = $this->villeImageRepo->find($villeImage->id);

        $dbVilleImage = $dbVilleImage->toArray();
        $this->assertModelData($villeImage->toArray(), $dbVilleImage);
    }

    /**
     * @test update
     */
    public function test_update_ville_image()
    {
        $villeImage = factory(VilleImage::class)->create();
        $fakeVilleImage = factory(VilleImage::class)->make()->toArray();

        $updatedVilleImage = $this->villeImageRepo->update($fakeVilleImage, $villeImage->id);

        $this->assertModelData($fakeVilleImage, $updatedVilleImage->toArray());
        $dbVilleImage = $this->villeImageRepo->find($villeImage->id);
        $this->assertModelData($fakeVilleImage, $dbVilleImage->toArray());
    }

    /**
     * @test delete
     */
    public function test_delete_ville_image()
    {
        $villeImage = factory(VilleImage::class)->create();

        $resp = $this->villeImageRepo->delete($villeImage->id);

        $this->assertTrue($resp);
        $this->assertNull(VilleImage::find($villeImage->id), 'VilleImage should not exist in DB');
    }
}
