<?php

namespace App\Repositories;

use App\Models\VilleImage;
use App\Repositories\BaseRepository;

/**
 * Class VilleImageRepository
 * @package App\Repositories
 * @version November 1, 2021, 2:33 pm UTC
*/

class VilleImageRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'path',
        'img_alt',
        'ville_id'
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
        return VilleImage::class;
    }
}
