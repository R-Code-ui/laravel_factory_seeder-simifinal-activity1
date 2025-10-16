<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class employees extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeesFactory> */
    use HasFactory;

    protected $fillable = ['department_id', 'name', 'salary', 'vehicle_id'];

    public function department(){
        return $this->belongsTo(departments::class);
    }

    public function vehicle(){
        return $this->belongsTo(vehicles::class);
    }
}
