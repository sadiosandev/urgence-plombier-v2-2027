<?php

namespace App\Repositories;

use App\Models\Ville;
use App\Repositories\BaseRepository;

/**
 * Class VilleRepository
 * @package App\Repositories
 * @version November 1, 2021, 2:32 pm UTC
*/

class VilleRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'ville_name',
        'link_label',
        'slug',
        'is_ville',
        'parent',
        'metatags',
        'metadescription',
        'is_plomberie',
        'is_serrurerie'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Ville::class;
    }
}
