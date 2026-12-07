<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationApproval extends Model
{
  use HasFactory;

  protected $fillable = [
    'attendance_id',
    'application_id',
    'approver_id',
    'approver_status',
    'new_clock_in',
    'new_clock_out',
    'approver_comment',
    'approved_at',
  ];

}
