<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

/**
 * Abrir una ficha por su código (?id=) y decidir en el servidor si su formulario
 * da de alta (insertar) o modifica (actualizar), sin depender de lo que quedó en
 * sessionStorage de otra pantalla.
 */
trait AbrirFichaPorId
{
    /** Código pedido en ?id= si es válido (alfanumérico, hasta 12 caracteres); si no, ''. */
    protected function idDeLaPeticion(Request $request): string
    {
        $id = trim((string) $request->input('id', ''));

        return preg_match('/^[A-Za-z0-9]{1,12}$/', $id) ? $id : '';
    }

    /**
     * 'actualizar' si se abre un registro, si se vuelve de grabarlo (marca 'accion' que dejan
     * los métodos de grabar, y que aquí se consume) o si vuelve con su id tras un error de
     * validación; si no, 'insertar'.
     */
    protected function accionInicial(Request $request, string $id): string
    {
        $marca = $request->session()->pull('accion');
        $idAnterior = trim((string) $request->old('id', ''));

        return ($id !== '' || $marca === 'actualizar' || ($idAnterior !== '' && $idAnterior !== '.'))
            ? 'actualizar' : 'insertar';
    }
}
