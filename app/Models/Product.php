<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id','name','slug','brand','short_description','description','price','old_price','image','stock','is_featured'];
    protected $casts = ['price'=>'decimal:2','old_price'=>'decimal:2','is_featured'=>'boolean'];
    public function category() { return $this->belongsTo(Category::class); }
}
