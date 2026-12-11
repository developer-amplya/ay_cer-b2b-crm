<?php

namespace App\Http\Controllers\Concerns;

use App\Auth\ConexGsbase;

/**
 * Interpretación de la respuesta de gsBase (ws-web) al grabar o borrar.
 *
 * ws-web contesta de tres formas:
 *  - error en el separador: request_gsBase devuelve "-2" y el texto queda en ConexGsbase::$ultimoError;
 *  - {"code": "1", "msg_error": "<error>"}: no grabó;
 *  - {"code": "0", "msg_error": "<aviso>", "id": "..."} o el registro grabado: grabó.
 */
trait RespuestaGsbase
{
    /** gsBase grabó: devuelve un objeto y, si trae "code", es 0 (msg_error sólo es error si code no es 0). */
    protected function esRegistroGrabado($res): bool {
        if (!is_object($res)) {
            return false;
        }
        $code = trim((string) ($res->code ?? '0'));
        return $code === '' || $code === '0';
    }

    /** La respuesta trae el registro (algún campo además de code, msg_error e id). */
    protected function respuestaTraeRegistro($res): bool {
        return is_object($res) && array_diff(array_keys((array) $res), ['code', 'msg_error', 'id']) !== [];
    }

    /** Mensaje de éxito: el que manda gsBase en msg_error cuando code es 0; si no manda ninguno, el nuestro. */
    protected function mensajeExitoGsbase($res, string $porDefecto): string {
        $msg = trim((string) ($res->msg_error ?? ''));
        return $msg !== '' ? $msg : $porDefecto;
    }

    /**
     * Texto de error para el usuario cuando gsBase no graba: su mensaje real (sin la traza
     * interna) en lugar del "-2" con el que request_gsBase avisa de que hubo error.
     */
    protected function mensajeErrorGsbase($resRaw, string $porDefecto): string {
        $res = is_string($resRaw) ? json_decode($resRaw, true) : null;
        if (is_array($res) && trim((string) ($res['msg_error'] ?? '')) !== '') { // {"code": "1", "msg_error": "..."} (sólo llega aquí si no grabó)
            return $porDefecto . ' gsBase: ' . trim((string) $res['msg_error']);
        }
        if ($resRaw === '-2' && ConexGsbase::$ultimoError !== '') {
            return $porDefecto . ' gsBase: ' . ConexGsbase::resumenError(ConexGsbase::$ultimoError);
        }
        return is_string($resRaw) && $resRaw !== '' && $resRaw !== '-2' ? $resRaw : $porDefecto;
    }
}
