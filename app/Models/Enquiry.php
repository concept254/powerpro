<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = ['reference', 'type', 'status', 'user_id', 'name', 'email', 'phone', 'company', 'location', 'subject', 'message', 'total', 'admin_notes'];

    protected $casts = [];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'won' => 'Won', 'closed' => 'Closed'];

    public const TYPES = ['quote' => 'Quote request', 'whatsapp' => 'WhatsApp order', 'contact' => 'Contact message'];

    public function items()
    {
        return $this->hasMany(EnquiryItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
