<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
use Cviebrock\EloquentSluggable\SluggableScopeHelpers;

/**
 * @SWG\Definition(
 *      definition="Ville",
 *      required={"ville_name", "link_label", "is_ville", "metadescription"},
 *      @SWG\Property(
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @SWG\Property(
 *          property="ville_name",
 *          description="ville_name",
 *          type="string"
 *      ),
 *      @SWG\Property(
 *          property="link_label",
 *          description="link_label",
 *          type="string"
 *      ),
 *      @SWG\Property(
 *          property="slug",
 *          description="slug",
 *          type="string"
 *      ),
 *      @SWG\Property(
 *          property="is_ville",
 *          description="is_ville",
 *          type="boolean"
 *      ),
 *      @SWG\Property(
 *          property="parent",
 *          description="parent",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @SWG\Property(
 *          property="metatags",
 *          description="metatags",
 *          type="string"
 *      ),
 *      @SWG\Property(
 *          property="metadescription",
 *          description="metadescription",
 *          type="string"
 *      ),
 *      @SWG\Property(
 *          property="is_plomberie",
 *          description="is_plomberie",
 *          type="boolean"
 *      ),
 *      @SWG\Property(
 *          property="is_serrurerie",
 *          description="is_serrurerie",
 *          type="boolean"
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
class Ville extends Model
{
    use SoftDeletes;
    use Sluggable;
    use SluggableScopeHelpers;

    public $table = 'villes';
    

    protected $dates = ['deleted_at'];



    public $fillable = [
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
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'ville_name' => 'string',
        'link_label' => 'string',
        'slug' => 'string',
        'is_ville' => 'boolean',
        'parent' => 'integer',
        'metatags' => 'string',
        'metadescription' => 'string',
        'is_plomberie' => 'boolean',
        'is_serrurerie' => 'boolean'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'ville_name' => 'required',
        'link_label' => 'required',
        'is_ville' => 'required'
    ];

    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'link_label'
            ]
        ];
    }

    public function parent(){
        return $this->hasMany(Ville::class,'parent');
    }

    public function child(){
        return $this->belongsTo(Ville::class,'parent');
    }

    public function ville_images()
    {
        return $this->hasMany(VilleImage::class);
    }
}
