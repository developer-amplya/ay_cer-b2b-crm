<?php

namespace Tests\Support;

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\Challenge;
use AltchaOrg\Altcha\Payload;
use AltchaOrg\Altcha\SolveChallengeOptions;

/**
 * Resuelve en PHP, como haría el widget en el navegador, un reto pedido a /altcha/reto.
 * phpunit.xml baja el coste (ALTCHA_COSTE, ALTCHA_CONTADOR_*) para que sea inmediato.
 */
trait AltchaResuelto
{
    protected function payloadAltcha(): string
    {
        $reto = Challenge::fromArray($this->getJson('/altcha/reto')->assertOk()->json());
        $solucion = (new Altcha())->solveChallenge(new SolveChallengeOptions(challenge: $reto, algorithm: new Pbkdf2()));
        $this->assertNotNull($solucion, 'No se ha podido resolver el reto de Altcha');

        return (new Payload($reto, $solucion))->toBase64();
    }
}
