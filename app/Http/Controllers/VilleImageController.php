<?php

namespace App\Http\Controllers;

use App\DataTables\VilleImageDataTable;
use App\Http\Requests;
use App\Http\Requests\CreateVilleImageRequest;
use App\Http\Requests\UpdateVilleImageRequest;
use App\Repositories\VilleImageRepository;
use App\Http\Controllers\AppBaseController;
use Flash;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\View\View;
use Response;

class VilleImageController extends AppBaseController
{
    /** @var  VilleImageRepository */
    private $villeImageRepository;

    public function __construct(VilleImageRepository $villeImageRepo)
    {
        $this->villeImageRepository = $villeImageRepo;
    }

    /**
     * Display a listing of the VilleImage.
     *
     * @param VilleImageDataTable $villeImageDataTable
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function index(VilleImageDataTable $villeImageDataTable)
    {
        return $villeImageDataTable->render('ville_images.index');
    }

    /**
     * Show the form for creating a new VilleImage.
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function create()
    {
        return view('ville_images.create');
    }

    /**
     * Store a newly created VilleImage in storage.
     *
     * @param CreateVilleImageRequest $request
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function store(CreateVilleImageRequest $request)
    {
        $input = $request->all();

        $villeImage = $this->villeImageRepository->create($input);

        Flash::success('Ville Image saved successfully.');

        return redirect(route('villeImages.index'));
    }

    /**
     * Display the specified VilleImage.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function show($id)
    {
        $villeImage = $this->villeImageRepository->find($id);

        if (empty($villeImage)) {
            Flash::error('Ville Image not found');

            return redirect(route('villeImages.index'));
        }

        return view('ville_images.show')->with('villeImage', $villeImage);
    }

    /**
     * Show the form for editing the specified VilleImage.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function edit($id)
    {
        $villeImage = $this->villeImageRepository->find($id);

        if (empty($villeImage)) {
            Flash::error('Ville Image not found');

            return redirect(route('villeImages.index'));
        }

        return view('ville_images.edit')->with('villeImage', $villeImage);
    }

    /**
     * Update the specified VilleImage in storage.
     *
     * @param  int              $id
     * @param UpdateVilleImageRequest $request
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function update($id, UpdateVilleImageRequest $request)
    {
        $villeImage = $this->villeImageRepository->find($id);

        if (empty($villeImage)) {
            Flash::error('Ville Image not found');

            return redirect(route('villeImages.index'));
        }

        $villeImage = $this->villeImageRepository->update($request->all(), $id);

        Flash::success('Ville Image updated successfully.');

        return redirect(route('villeImages.index'));
    }

    /**
     * Remove the specified VilleImage from storage.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function destroy($id)
    {
        $villeImage = $this->villeImageRepository->find($id);

        if (empty($villeImage)) {
            Flash::error('Ville Image not found');

            return redirect(route('villeImages.index'));
        }

        $this->villeImageRepository->delete($id);

        Flash::success('Ville Image deleted successfully.');

        return redirect(route('villeImages.index'));
    }
}
