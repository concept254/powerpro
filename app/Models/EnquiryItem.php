<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryItem extends Model
{
    protected $fillable = ['enquiry_id', 'product_id', 'name', 'sku', 'price', 'qty'];

    protected $casts = [];
}
