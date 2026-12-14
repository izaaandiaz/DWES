<?php
declare(strict_types=1);

enum EstadoPedido: string
{
    case PENDIENTE = 'Pendiente de pago';
    case PAGADO = 'Pagado';
    case ENVIADO = 'Enviado';
    case ENTREGADO = 'Entregado';
    case CANCELADO = 'Cancelado';

    public function puedePasarA(EstadoPedido $nuevo): bool
    {
        return in_array($nuevo, match ($this) {
            self::PENDIENTE => [self::PAGADO, self::CANCELADO],
            self::PAGADO => [self::ENVIADO, self::CANCELADO],
            self::ENVIADO => [self::ENTREGADO],
            self::ENTREGADO, self::CANCELADO => [],
        }, true);
    }
}
