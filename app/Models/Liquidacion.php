<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Liquidacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'lote_id',
        'cosecha_id',
        'total_ventas',
        'total_kilos',
        'utilidad',
        'ganancia_padre',
        'ganancia_socio',
        'fecha_calculo',    
    ];

    // Las posibles relaciones (includes) que se pueden cargar
    // a través de query parameters en la API
    protected $allowIncluded = [

    ];

    // Los campos por los que se puede filtrar la consulta
    protected $allowFilter = [
        'total_ventas',
        'total_kilos',
        'utilidad',
        'ganancia_padre',
        'ganancia_socio',
        'fecha_calculo', 
    ];

    // Los campos por los que se puede ordenar la consulta
    protected $allowSort = [
        'total_ventas',
        'total_kilos',
        'utilidad',
        'ganancia_padre',
        'ganancia_socio',
        'fecha_calculo', 
    ];

    // CARDINALIDAD //

    public function lotes()
    {
        return $this->belongsTo(Lote::class);
    }

    public function cosechas()
    {
        return $this->belongsTo(Cosecha::class);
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
