<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    // Permite guardar estos datos masivamente
    protected $fillable = ['name', 'description'];

    // Un Curso TIENE MUCHOS Estudiantes
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
