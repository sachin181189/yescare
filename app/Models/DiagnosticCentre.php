<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class DiagnosticCentre extends Authenticatable
{
    protected $table = 'diagnostic_centre';

    protected $guarded = [];
}