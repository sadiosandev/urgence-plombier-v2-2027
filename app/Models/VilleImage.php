<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @SWG\Definition(
 *      definition="VilleImage",
 *      required={"img_alt", "ville_id"},
 *      @SWG\Property(
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @SWG\Property(
 *          property="path",
 *          description="path",
 *          type="string"
 *      ),
 *      @SWG\Property(
 *          property="img_alt",
 *          description="img_alt",
 *          type="string"
 *      ),
 *      @SWG\Property(
 *          property="ville_id",
 *          description="ville_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @SWG\Property(
 *          property="created_at",
 *          description="created_at",
 *          type="string",
 *          format="date-time"
 *      ),
 *      @SWG\Property(
 *          property="updated_at",
 *          description="updated_at",
 *          type="string",
 *          format="date-time"
 *      )
 * )
 */
class VilleImage extends Model
{
    use SoftDeletes;

    public $table = 'ville_images';
    

    protected $dates = ['deleted_at'];



    public $fillable = [
        'path',
        'img_alt',
        'ville_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'path' => 'string',
        'img_alt' => 'string',
        'ville_id' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'img_alt' => 'required',
        'ville_id' => 'required'
    ];

    public function ville()
    {
        return $this->hasMany(Ville::class);
    }
}
