<?php

namespace App\Models\Scopes;

use App\Models\Persona;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * Oculta personas (y sus contratos) por número de documento para usuarios
 * específicos, según config('restricciones.documentos_ocultos').
 *
 * Es independiente de AlcanceUsuarioScope a propósito: los
 * withoutGlobalScope(AlcanceUsuarioScope::class) no lo desactivan.
 */
class DocumentosOcultosScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->runningInConsole() || !Auth::hasUser()) {
            return;
        }

        $docs = config('restricciones.documentos_ocultos.' . Auth::id(), []);
        if (empty($docs)) {
            return;
        }

        if ($model instanceof Persona) {
            $builder->whereNotIn($model->qualifyColumn('numero_documento'), $docs);
            return;
        }

        // Subconsulta directa a la tabla para no volver a aplicar scopes de Persona
        $builder->whereNotIn($model->qualifyColumn('persona_id'), fn ($q) => $q
            ->select('id')
            ->from((new Persona)->getTable())
            ->whereIn('numero_documento', $docs));
    }
}
