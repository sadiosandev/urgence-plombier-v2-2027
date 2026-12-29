<?php

namespace App\Http\Controllers;

use App\DataTables\VilleDataTable;
use App\Http\Requests;
use App\Http\Requests\CreateVilleRequest;
use App\Http\Requests\UpdateVilleRequest;
use App\Repositories\VilleRepository;
use App\Http\Controllers\AppBaseController;
use Flash;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\View\View;
use Response;
use App\Models\Ville;
use App\Models\VilleImage;


class VilleController extends AppBaseController
{
    /** @var  VilleRepository */
    private $villeRepository;

    public function __construct(VilleRepository $villeRepo)
    {
        $this->villeRepository = $villeRepo;
    }

    /**
     * Display a listing of the Ville.
     *
     * @param VilleDataTable $villeDataTable
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function index(VilleDataTable $villeDataTable)
    {
        return $villeDataTable->render('villes.index');
    }

    /**
     * Show the form for creating a new Ville.
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function create()
    {
        $villes = Ville::whereIsVille(true)->pluck('ville_name', 'id')->toArray();
        
        return view('villes.create', compact('villes'));
    }

    /**
     * Store a newly created Ville in storage.
     *
     * @param CreateVilleRequest $request
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function store(CreateVilleRequest $request)
    {
        $input = $request->all();

        $request->validate(['images'=>'nullable|array','images.*.file'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:8192']);
        $ville = $this->villeRepository->create($input);

        $imageItems = array_filter($request->images ?? [], fn ($item) => isset($item['file']));

        // dd($imageItems);

        if(count($imageItems) != 0){
            $images = array_values($imageItems);
            for ($i=0; $i < count($images); $i++) { 
                $villeImage = new VilleImage();
                $villeImage->img_alt = $images[$i]['img_alt'] ?? $ville->ville_name;
                $villeImage->ville_id = $ville->id;

                $villeFile = $images[$i]['file'];

                $extension = $villeFile->extension();
                $nameTechnoFile = $villeFile->getClientOriginalName();
                $villeFilename = 'service_image'.uniqid().'.'.$extension;                
                $villeDestinationPathImg = public_path().'/upload/service_image';
                if ($villeFile->move($villeDestinationPathImg, $villeFilename)) {
                    $villeImagePath = '/upload/service_image/'.$villeFilename;
                    $villeImage->path = $villeImagePath;
                    $villeImage->save();
                }
            }
        }

        Flash::success('Ville saved successfully.');

        return redirect(route('villes.index'));
    }

    /**
     * Display the specified Ville.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function show($id)
    {
        $ville = $this->villeRepository->find($id);

        if (empty($ville)) {
            Flash::error('Ville not found');

            return redirect(route('villes.index'));
        }

        return view('villes.show')->with('ville', $ville);
    }

    /**
     * Show the form for editing the specified Ville.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function edit($id)
    {
        $ville = $this->villeRepository->find($id);

        if (empty($ville)) {
            Flash::error('Ville not found');

            return redirect(route('villes.index'));
        }

        $villes = Ville::whereIsVille(true)->where('id', '<>', $id)->pluck('ville_name', 'id')->toArray();
        return view('villes.edit', compact('ville', 'villes'));
    }

    /**
     * Update the specified Ville in storage.
     *
     * @param  int              $id
     * @param UpdateVilleRequest $request
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function update($id, UpdateVilleRequest $request)
    {
        $ville = $this->villeRepository->find($id);

        if (empty($ville)) {
            Flash::error('Ville not found');

            return redirect(route('villes.index'));
        }

        $ville = $this->villeRepository->update($request->all(), $id);

        Flash::success('Ville updated successfully.');

        return redirect(route('villes.index'));
    }

    /**
     * Remove the specified Ville from storage.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function destroy($id)
    {
        $ville = $this->villeRepository->find($id);

        if (empty($ville)) {
            Flash::error('Ville not found');

            return redirect(route('villes.index'));
        }

        $this->villeRepository->delete($id);

        Flash::success('Ville deleted successfully.');

        return redirect(route('villes.index'));
    }
}
