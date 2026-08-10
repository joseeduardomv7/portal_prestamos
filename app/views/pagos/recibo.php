<?php

$nombreCliente = trim(
    ($recibo['cliente_nombre'] ?? '') . ' ' .
        ($recibo['cliente_paterno'] ?? '') . ' ' .
        ($recibo['cliente_materno'] ?? '')
);

$nombreUsuario = trim(
    ($recibo['usuario_nombre'] ?? '') . ' ' .
        ($recibo['usuario_paterno'] ?? '') . ' ' .
        ($recibo['usuario_materno'] ?? '')
);

if ($nombreUsuario === '') {
    $nombreUsuario = 'No disponible';
}

$fechaPago = !empty($recibo['fecha_pago_real'])
    ? date('d/m/Y', strtotime($recibo['fecha_pago_real']))
    : 'No disponible';

$fechaInicio = !empty($recibo['fecha_inicio'])
    ? date('d/m/Y', strtotime($recibo['fecha_inicio']))
    : 'No disponible';

$numeroPago = (int)($recibo['numero_pago'] ?? 1);
$totalPagos = (int)($recibo['no_pagos'] ?? 0);

$saldoAnterior = (float)($recibo['saldo_anterior'] ?? 0);
$saldoActual = (float)($recibo['saldo'] ?? 0);
$montoPago = (float)($recibo['monto_pagado'] ?? 0);

$fechaVencimiento = !empty($recibo['fecha_vencimiento'])
    ? date('d/m/Y', strtotime($recibo['fecha_vencimiento']))
    : 'No disponible';

$diasAtraso = (int)($recibo['dias_atraso'] ?? 0);
$montoMora = (float)($recibo['monto_mora'] ?? 0);

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>
        Recibo de Pago #<?= (int)$recibo['pago_id'] ?>
    </title>

    <style>
        @page {
            size: letter;
            margin: 20px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
            margin: 0;
            padding: 0;
        }

        .recibo {
            width: 100%;
            border: 1px solid #cccccc;
            padding: 14px;
        }

        .encabezado {
            width: 100%;
            border-bottom: 2px solid #01197d;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .encabezado-tabla {
            width: 100%;
            border-collapse: collapse;
        }

        .logo {
            width: 70px;
            max-height: 55px;
            margin-bottom: 2px;
        }

        .institucion {
            font-size: 16px;
            font-weight: bold;
            color: #01197d;
        }

        .subtitulo {
            font-size: 9px;
            margin-top: 2px;
        }

        .titulo {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: #01197d;
        }

        .folio {
            text-align: right;
            margin-top: 4px;
            font-size: 9px;
        }

        .seccion {
            margin-top: 9px;
            margin-bottom: 4px;
            padding: 5px 7px;
            background-color: #add503;
            font-size: 9px;
            font-weight: bold;
            color: #000000;
        }

        .datos {
            width: 100%;
            border-collapse: collapse;
        }

        .datos td {
            border: 1px solid #dddddd;
            padding: 4px 6px;
            line-height: 1.2;
        }

        .etiqueta {
            width: 32%;
            font-weight: bold;
            background-color: #f3f3f3;
        }

        .monto-principal {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .monto-principal td {
            border: 1px solid #dddddd;
            padding: 6px 8px;
        }

        .monto {
            font-size: 13px;
            font-weight: bold;
            text-align: right;
        }

        .saldo {
            font-size: 11px;
            font-weight: bold;
            text-align: right;
        }

        .estado-pagado {
            color: #198754;
            font-weight: bold;
            text-transform: uppercase;
        }

        .firma {
            margin-top: 22px;
            width: 100%;
            border-collapse: collapse;
        }

        .firma td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
            padding: 5px 20px;
        }

        .linea-firma {
            border-top: 1px solid #222222;
            padding-top: 5px;
            font-size: 9px;
        }

        .pie {
            margin-top: 12px;
            padding-top: 6px;
            border-top: 1px solid #dddddd;
            text-align: center;
            font-size: 7px;
            color: #666666;
        }
    </style>

</head>

<body>

    <div class="recibo">

        <div class="encabezado">

            <table class="encabezado-tabla">

                <tr>

                    <td style="width: 55%; vertical-align: middle;">

                        <?php
                        $logoPath = __DIR__ . '/../../../assets/img/logo.png';

                        if (file_exists($logoPath)):
                        ?>

                            <img
                                src="<?= $logoPath ?>"
                                class="logo">

                        <?php endif; ?>

                        <div class="institucion">
                            COLEGIO MUÑOZ
                        </div>

                        <div class="subtitulo">
                            Sistema de Gestión de Préstamos
                        </div>

                    </td>

                    <td style="width: 45%; vertical-align: middle;">

                        <div class="titulo">
                            RECIBO DE PAGO
                        </div>

                        <div class="folio">
                            Folio:
                            <strong>
                                REC-<?= str_pad(
                                        (int)$recibo['pago_id'],
                                        6,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                            </strong>
                        </div>

                        <div class="folio">
                            Fecha:
                            <strong>
                                <?= htmlspecialchars(
                                    $fechaPago,
                                    ENT_QUOTES
                                ) ?>
                            </strong>
                        </div>

                    </td>

                </tr>

            </table>

        </div>

        <div class="seccion">
            DATOS DEL CLIENTE
        </div>

        <table class="datos">

            <tr>

                <td class="etiqueta">
                    Cliente
                </td>

                <td>
                    <?= htmlspecialchars(
                        $nombreCliente,
                        ENT_QUOTES
                    ) ?>
                </td>

                <td class="etiqueta">
                    Clave de grupo
                </td>

                <td>
                    <?= htmlspecialchars(
                        $recibo['cve_grupo'] ?? '',
                        ENT_QUOTES
                    ) ?>
                </td>

            </tr>

            <?php if (!empty($recibo['cliente_telefono'])): ?>

                <tr>

                    <td class="etiqueta">
                        Teléfono
                    </td>

                    <td colspan="3">
                        <?= htmlspecialchars(
                            $recibo['cliente_telefono'],
                            ENT_QUOTES
                        ) ?>
                    </td>

                </tr>

            <?php endif; ?>

        </table>

        <div class="seccion">
            DATOS DEL PRÉSTAMO
        </div>

        <table class="datos">

            <tr>

                <td class="etiqueta">
                    Préstamo
                </td>

                <td>
                    #<?= (int)$recibo['prestamo_id'] ?>
                </td>

                <td class="etiqueta">
                    Fecha de inicio
                </td>

                <td>
                    <?= htmlspecialchars(
                        $fechaInicio,
                        ENT_QUOTES
                    ) ?>
                </td>

            </tr>

            <tr>

                <td class="etiqueta">
                    Monto prestado
                </td>

                <td>
                    $<?= number_format(
                            (float)$recibo['monto_prestado'],
                            2
                        ) ?>
                </td>

                <td class="etiqueta">
                    Interés
                </td>

                <td>
                    <?= number_format(
                        (float)$recibo['interes_porcentaje'],
                        2
                    ) ?> %
                </td>

            </tr>

            <tr>

                <td class="etiqueta">
                    Monto total
                </td>

                <td>
                    $<?= number_format(
                            (float)$recibo['monto_total'],
                            2
                        ) ?>
                </td>

                <td class="etiqueta">
                    Modalidad
                </td>

                <td>
                    <?= htmlspecialchars(
                        ucfirst($recibo['modalidad'] ?? ''),
                        ENT_QUOTES
                    ) ?>
                </td>

            </tr>

        </table>

        <div class="seccion">
            INFORMACIÓN DEL PAGO
        </div>

        <table class="datos">

            <tr>

                <td class="etiqueta">
                    Pago número
                </td>

                <td>
                    <?= $numeroPago ?>

                    <?php if ($totalPagos > 0): ?>
                        de <?= $totalPagos ?>
                    <?php endif; ?>
                </td>

                <td class="etiqueta">
                    Fecha del pago
                </td>

                <td>
                    <?= htmlspecialchars(
                        $fechaPago,
                        ENT_QUOTES
                    ) ?>
                </td>

            </tr>

            <tr>

                <td class="etiqueta">
                    Estado
                </td>

                <td class="estado-pagado">
                    <?= htmlspecialchars(
                        ucfirst($recibo['estado_pago'] ?? ''),
                        ENT_QUOTES
                    ) ?>
                </td>

                <td class="etiqueta">
                    Vencimiento
                </td>

                <td>
                    <?= htmlspecialchars(
                        $fechaVencimiento,
                        ENT_QUOTES
                    ) ?>
                </td>

            </tr>

            <tr>

                <td class="etiqueta">
                    Días de atraso
                </td>

                <td>
                    <?= $diasAtraso ?>
                </td>

                <td class="etiqueta">
                    Penalización por mora
                </td>

                <td>
                    $<?= number_format(
                            $montoMora,
                            2
                        ) ?>
                </td>

            </tr>

        </table>

        <table class="monto-principal">

            <tr>

                <td>
                    <strong>Monto pagado</strong>
                </td>

                <td class="monto">
                    $<?= number_format(
                            $montoPago,
                            2
                        ) ?>
                </td>

                <td>
                    <strong>Saldo anterior</strong>
                </td>

                <td class="saldo">
                    $<?= number_format(
                            $saldoAnterior,
                            2
                        ) ?>
                </td>

                <td>
                    <strong>Saldo restante</strong>
                </td>

                <td class="saldo">
                    $<?= number_format(
                            $saldoActual,
                            2
                        ) ?>
                </td>

            </tr>

        </table>

        <div class="seccion">
            RESPONSABLE
        </div>

        <table class="datos">

            <tr>

                <td class="etiqueta">
                    Usuario
                </td>

                <td>
                    <?= htmlspecialchars(
                        $nombreUsuario,
                        ENT_QUOTES
                    ) ?>
                </td>

                <?php if (!empty($recibo['usuario_clave'])): ?>

                    <td class="etiqueta">
                        Clave de usuario
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $recibo['usuario_clave'],
                            ENT_QUOTES
                        ) ?>
                    </td>

                <?php endif; ?>

            </tr>

        </table>

        <table class="firma">

            <tr>

                <td>

                    <div class="linea-firma">
                        Firma del responsable
                    </div>

                </td>

                <td>

                    <div class="linea-firma">
                        Firma del cliente
                    </div>

                </td>

            </tr>

        </table>

        <div class="pie">

            Este documento es un comprobante del pago registrado
            en el sistema de gestión de préstamos.

        </div>

    </div>

</body>

</html>