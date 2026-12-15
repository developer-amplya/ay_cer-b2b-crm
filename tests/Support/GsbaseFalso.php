<?php

namespace Tests\Support;

use App\Auth\miConexionGsbase;

/**
 * Arranca tests/Support/fake_gsbase.php (gsBase falso local) y apunta la conexión
 * de acceso del CRM a él. Para los tests que hacen el login completo.
 */
trait GsbaseFalso
{
    use AltchaResuelto;

    /** @var resource|null */
    private $procesoGsbase = null;

    /** Fichero donde el gsBase falso anota las órdenes recibidas. */
    private ?string $logPeticionesGsbase = null;

    protected function ficheroPeticionesGsbase(): string
    {
        return (string) $this->logPeticionesGsbase;
    }

    protected function arrancarGsbaseFalso(array $escenario): void
    {
        $this->logPeticionesGsbase = tempnam(sys_get_temp_dir(), 'gsbase_');
        $escenario['log_peticiones'] = $this->logPeticionesGsbase;
        $this->procesoGsbase = proc_open(
            [PHP_BINARY, base_path('tests/Support/fake_gsbase.php'), json_encode($escenario)],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $tuberias
        );
        $puerto = (int) trim((string) fgets($tuberias[1]));
        if ($puerto <= 0) { // stderr sólo se lee si no arrancó: si no, bloquea hasta que el proceso termine
            $this->fail('El gsBase falso no arrancó: ' . stream_get_contents($tuberias[2]));
        }

        miConexionGsbase::reiniciar();
        $_SESSION = [];
        config([
            'gsbase.acceso.host' => '127.0.0.1',
            'gsbase.acceso.port' => $puerto,
            'gsbase.acceso.gestora' => 'amplya-gestion',
            'gsbase.acceso.app' => 'gsges_amp',
            'gsbase.acceso.ejercicio' => 'eja',
        ]);
    }

    protected function pararGsbaseFalso(): void
    {
        if (is_resource($this->procesoGsbase)) {
            proc_terminate($this->procesoGsbase);
            proc_close($this->procesoGsbase);
        }
        if ($this->logPeticionesGsbase !== null) {
            @unlink($this->logPeticionesGsbase);
            $this->logPeticionesGsbase = null;
        }
        miConexionGsbase::reiniciar();
        $_SESSION = [];
    }

    protected function loginGsbase(string $usuario = 'usuario.prueba')
    {
        return $this->from('/login')->post('/login', [
            'company'  => 'tilepeak',
            'email'    => $usuario,
            'password' => 'x',
            'altcha'   => $this->payloadAltcha(),
        ]);
    }
}
