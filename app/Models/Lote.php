<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lote extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',      
        'tipo',        
        'porcentyaje_padre',            
        'porcentyaje_socio',       
    ];

    // Las posibles relaciones (includes) que se pueden cargar
    // a través de query parameters en la API
    protected $allowIncluded = [

    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'nombre',
        'tipo',
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'nombre',      
        'tipo',
    ];

    // CARDINALIDAD //

    public function produccion()
    {
        return $this->hasMany(Produccion::class);
    }

    public function gasto()
    {
        return $this->hasMany(Gasto::class);
    }

    public function venta()
    {
        return $this->hasMany(Venta::class);
    }

    public function liquidacion()
    {
        return $this->hasMany(liquidacion::class);
    }
    
    // SCOPES //

    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }

        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }

        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }

    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(request('sort'))) {
            return;
        }

        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);

        foreach ($sortFields as $sortField) {
            $direction = 'asc';

            if (substr($sortField, 0, 1) == '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }

            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {
            $perPage = intval(request('perPage'));

            if ($perPage) {
                return $query->paginate($perPage);
            }
        }

        return $query->get();
    }
}
