<?php

namespace App\Services;

/**
 * Cliente con el que trabaja el comercial en el B2B (Mis pedidos, Stock), guardado en la sesión.
 * Solo se fija si es de la cartera del vendedor (a_listacli_web con su código); el administrador, cualquiera.
 */
class ClienteActivo
{
    private const CLAVE = 'b2b_cliente';

    public function __construct(private B2bGsbase $gsbase, private AmbitoVendedor $ambito)
    {
    }

    /** @return array{codigo: string, nombre: string}|null */
    public function actual(): ?array
    {
        $c = session(self::CLAVE);

        return is_array($c) && ($c['codigo'] ?? '') !== '' ? $c : null;
    }

    /** @return list<array{codigo: string, nombre: string}> Clientes que puede elegir el usuario. */
    public function cartera(): array
    {
        return $this->gsbase->clientes($this->ambito->vendedor());
    }

    public function fijar(string $codigo): bool
    {
        foreach ($this->cartera() as $cliente) {
            if ($cliente['codigo'] === $codigo) {
                session([self::CLAVE => $cliente]);

                return true;
            }
        }

        return false;
    }

    public function quitar(): void
    {
        session()->forget(self::CLAVE);
    }
}
