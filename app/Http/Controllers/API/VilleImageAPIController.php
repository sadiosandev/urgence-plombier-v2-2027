<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\API\CreateVilleImageAPIRequest;
use App\Http\Requests\API\UpdateVilleImageAPIRequest;
use App\Models\VilleImage;
use App\Repositories\VilleImageRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\AppBaseController;
use Response;

/**
 * Class VilleImageController
 * @package App\Http\Controllers\API
 */

class VilleImageAPIController extends AppBaseController
{
    /** @var  VilleImageRepository */
    private $villeImageRepository;

    public function __construct(VilleImageRepository $villeImageRepo)
    {
        $this->villeImageRepository = $villeImageRepo;
    }

    /**
     * @param Request $request
     * @return Response
     *
     * @SWG\Get(
     *      path="/villeImages",
     *      summary="Get a listing of the VilleImages.",
     *      tags={"VilleImage"},
     *      description="Get all VilleImages",
     *      produces={"application/json"},
     *      @SWG\Response(
     *          response=200,
     *          description="successful operation",
     *          @SWG\Schema(
     *              type="object",
     *              @SWG\Property(
     *                  property="success",
     *                  type="boolean"
     *              ),
     *              @SWG\Property(
     *                  property="data",
     *                  type="array",
     *                  @SWG\Items(ref="#/definitions/VilleImage")
     *              ),
     *              @SWG\Property(
     *                  property="message",
     *                  type="string"
     *              )
     *          )
     *      )
     * )
     */
    public function index(Request $request)
    {
        $villeImages = $this->villeImageRepository->all(
            $request->except(['skip', 'limit']),
            $request->get('skip'),
            $request->get('limit')
        );

        return $this->sendResponse($villeImages->toArray(), 'Ville Images retrieved successfully');
    }

    /**
     * @param CreateVilleImageAPIRequest $request
     * @return Response
     *
     * @SWG\Post(
     *      path="/villeImages",
     *      summary="Store a newly created VilleImage in storage",
     *      tags={"VilleImage"},
     *      description="Store VilleImage",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="body",
     *          in="body",
     *          description="VilleImage that should be stored",
     *          required=false,
     *          @SWG\Schema(ref="#/definitions/VilleImage")
     *      ),
     *      @SWG\Response(
     *          response=200,
     *          description="successful operation",
     *          @SWG\Schema(
     *              type="object",
     *              @SWG\Property(
     *                  property="success",
     *                  type="boolean"
     *              ),
     *              @SWG\Property(
     *                  property="data",
     *                  ref="#/definitions/VilleImage"
     *              ),
     *              @SWG\Property(
     *                  property="message",
     *                  type="string"
     *              )
     *          )
     *      )
     * )
     */
    public function store(CreateVilleImageAPIRequest $request)
    {
        $input = $request->all();

        $villeImage = $this->villeImageRepository->create($input);

        return $this->sendResponse($villeImage->toArray(), 'Ville Image saved successfully');
    }

    /**
     * @param int $id
     * @return Response
     *
     * @SWG\Get(
     *      path="/villeImages/{id}",
     *      summary="Display the specified VilleImage",
     *      tags={"VilleImage"},
     *      description="Get VilleImage",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="id",
     *          description="id of VilleImage",
     *          type="integer",
     *          required=true,
     *          in="path"
     *      ),
     *      @SWG\Response(
     *          response=200,
     *          description="successful operation",
     *          @SWG\Schema(
     *              type="object",
     *              @SWG\Property(
     *                  property="success",
     *                  type="boolean"
     *              ),
     *              @SWG\Property(
     *                  property="data",
     *                  ref="#/definitions/VilleImage"
     *              ),
     *              @SWG\Property(
     *                  property="message",
     *                  type="string"
     *              )
     *          )
     *      )
     * )
     */
    public function show($id)
    {
        /** @var VilleImage $villeImage */
        $villeImage = $this->villeImageRepository->find($id);

        if (empty($villeImage)) {
            return $this->sendError('Ville Image not found');
        }

        return $this->sendResponse($villeImage->toArray(), 'Ville Image retrieved successfully');
    }

    /**
     * @param int $id
     * @param UpdateVilleImageAPIRequest $request
     * @return Response
     *
     * @SWG\Put(
     *      path="/villeImages/{id}",
     *      summary="Update the specified VilleImage in storage",
     *      tags={"VilleImage"},
     *      description="Update VilleImage",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="id",
     *          description="id of VilleImage",
     *          type="integer",
     *          required=true,
     *          in="path"
     *      ),
     *      @SWG\Parameter(
     *          name="body",
     *          in="body",
     *          description="VilleImage that should be updated",
     *          required=false,
     *          @SWG\Schema(ref="#/definitions/VilleImage")
     *      ),
     *      @SWG\Response(
     *          response=200,
     *          description="successful operation",
     *          @SWG\Schema(
     *              type="object",
     *              @SWG\Property(
     *                  property="success",
     *                  type="boolean"
     *              ),
     *              @SWG\Property(
     *                  property="data",
     *                  ref="#/definitions/VilleImage"
     *              ),
     *              @SWG\Property(
     *                  property="message",
     *                  type="string"
     *              )
     *          )
     *      )
     * )
     */
    public function update($id, UpdateVilleImageAPIRequest $request)
    {
        $input = $request->all();

        /** @var VilleImage $villeImage */
        $villeImage = $this->villeImageRepository->find($id);

        if (empty($villeImage)) {
            return $this->sendError('Ville Image not found');
        }

        $villeImage = $this->villeImageRepository->update($input, $id);

        return $this->sendResponse($villeImage->toArray(), 'VilleImage updated successfully');
    }

    /**
     * @param int $id
     * @return Response
     *
     * @SWG\Delete(
     *      path="/villeImages/{id}",
     *      summary="Remove the specified VilleImage from storage",
     *      tags={"VilleImage"},
     *      description="Delete VilleImage",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="id",
     *          description="id of VilleImage",
     *          type="integer",
     *          required=true,
     *          in="path"
     *      ),
     *      @SWG\Response(
     *          response=200,
     *          description="successful operation",
     *          @SWG\Schema(
     *              type="object",
     *              @SWG\Property(
     *                  property="success",
     *                  type="boolean"
     *              ),
     *              @SWG\Property(
     *                  property="data",
     *                  type="string"
     *              ),
     *              @SWG\Property(
     *                  property="message",
     *                  type="string"
     *              )
     *          )
     *      )
     * )
     */
    public function destroy($id)
    {
        /** @var VilleImage $villeImage */
        $villeImage = $this->villeImageRepository->find($id);

        if (empty($villeImage)) {
            return $this->sendError('Ville Image not found');
        }

        $villeImage->delete();

        return $this->sendSuccess('Ville Image deleted successfully');
    }
}
