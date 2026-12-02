<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['category', 'name', 'price', 'description', 'image', 'tryton_product_id'];
}