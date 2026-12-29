<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\API\CreateVilleAPIRequest;
use App\Http\Requests\API\UpdateVilleAPIRequest;
use App\Models\Ville;
use App\Repositories\VilleRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\AppBaseController;
use Response;

/**
 * Class VilleController
 * @package App\Http\Controllers\API
 */

class VilleAPIController extends AppBaseController
{
    /** @var  VilleRepository */
    private $villeRepository;

    public function __construct(VilleRepository $villeRepo)
    {
        $this->villeRepository = $villeRepo;
    }

    /**
     * @param Request $request
     * @return Response
     *
     * @SWG\Get(
     *      path="/villes",
     *      summary="Get a listing of the Villes.",
     *      tags={"Ville"},
     *      description="Get all Villes",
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
     *                  @SWG\Items(ref="#/definitions/Ville")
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
        $villes = $this->villeRepository->all(
            $request->except(['skip', 'limit']),
            $request->get('skip'),
            $request->get('limit')
        );

        return $this->sendResponse($villes->toArray(), 'Villes retrieved successfully');
    }

    /**
     * @param CreateVilleAPIRequest $request
     * @return Response
     *
     * @SWG\Post(
     *      path="/villes",
     *      summary="Store a newly created Ville in storage",
     *      tags={"Ville"},
     *      description="Store Ville",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="body",
     *          in="body",
     *          description="Ville that should be stored",
     *          required=false,
     *          @SWG\Schema(ref="#/definitions/Ville")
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
     *                  ref="#/definitions/Ville"
     *              ),
     *              @SWG\Property(
     *                  property="message",
     *                  type="string"
     *              )
     *          )
     *      )
     * )
     */
    public function store(CreateVilleAPIRequest $request)
    {
        $input = $request->all();

        $ville = $this->villeRepository->create($input);

        return $this->sendResponse($ville->toArray(), 'Ville saved successfully');
    }

    /**
     * @param int $id
     * @return Response
     *
     * @SWG\Get(
     *      path="/villes/{id}",
     *      summary="Display the specified Ville",
     *      tags={"Ville"},
     *      description="Get Ville",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="id",
     *          description="id of Ville",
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
     *                  ref="#/definitions/Ville"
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
        /** @var Ville $ville */
        $ville = $this->villeRepository->find($id);

        if (empty($ville)) {
            return $this->sendError('Ville not found');
        }

        return $this->sendResponse($ville->toArray(), 'Ville retrieved successfully');
    }

    /**
     * @param int $id
     * @param UpdateVilleAPIRequest $request
     * @return Response
     *
     * @SWG\Put(
     *      path="/villes/{id}",
     *      summary="Update the specified Ville in storage",
     *      tags={"Ville"},
     *      description="Update Ville",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="id",
     *          description="id of Ville",
     *          type="integer",
     *          required=true,
     *          in="path"
     *      ),
     *      @SWG\Parameter(
     *          name="body",
     *          in="body",
     *          description="Ville that should be updated",
     *          required=false,
     *          @SWG\Schema(ref="#/definitions/Ville")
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
     *                  ref="#/definitions/Ville"
     *              ),
     *              @SWG\Property(
     *                  property="message",
     *                  type="string"
     *              )
     *          )
     *      )
     * )
     */
    public function update($id, UpdateVilleAPIRequest $request)
    {
        $input = $request->all();

        /** @var Ville $ville */
        $ville = $this->villeRepository->find($id);

        if (empty($ville)) {
            return $this->sendError('Ville not found');
        }

        $ville = $this->villeRepository->update($input, $id);

        return $this->sendResponse($ville->toArray(), 'Ville updated successfully');
    }

    /**
     * @param int $id
     * @return Response
     *
     * @SWG\Delete(
     *      path="/villes/{id}",
     *      summary="Remove the specified Ville from storage",
     *      tags={"Ville"},
     *      description="Delete Ville",
     *      produces={"application/json"},
     *      @SWG\Parameter(
     *          name="id",
     *          description="id of Ville",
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
        /** @var Ville $ville */
        $ville = $this->villeRepository->find($id);

        if (empty($ville)) {
            return $this->sendError('Ville not found');
        }

        $ville->delete();

        return $this->sendSuccess('Ville deleted successfully');
    }
}
