<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientList extends Model
{
  use HasFactory;

  protected $table = "tm_contact_lists";
  protected $fillable = [
    'name',  'email',  'subject',  'message', 'phone'
  ];

  public function getWhatsAppLinkAttribute()
  {
    return $this->phone ? 'https://api.whatsapp.com/send?phone=' . (substr($this->phone, 0, 2) == "62" ? $this->phone : ('62' . substr($this->phone, 1))) . '&text=' . rawurlencode('Halo, ' . $this->name) : null;
  }

  public function getWhatsAppWithTagAttribute()
  {
    return $this->phone ? '<a href="' . $this->whatsAppLink . '" target="_blank">' . $this->phone . '</a>' : null;
  }
}
