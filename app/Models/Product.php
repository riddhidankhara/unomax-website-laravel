<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
class Product extends Model
{
        use SoftDeletes;
        /* The database table used by the model.
        *
        * @var string
        */
        use  HasRoles;
       protected $table = 'products';

    /**
    * The database primary key value.
    *
    * @var string
    */
    protected $primaryKey = 'id';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'short_description', 'tag_line','sub_tag_line', 'category_id', 'combo_product_ids','long_description', 'tip_size', 'key_features', 'front_image','slug', 'status','meta_title' ,'meta_description','sort_order'];

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }
    
}
