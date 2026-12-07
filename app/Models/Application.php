<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
  use HasFactory;

  protected $fillable = [
    'application_id',
    'application_type',
    'application_date',
    'clock_in',
    'clock_out',
    'break_start',
    'break_end',
    'reason',
  ];


}
