<!doctype html>
<html>

    <head>
        <meta charset="UTF-8" />
        <style>
            @font-face {
                font-family: 'Boo';
                src: url('{{public_path()}}/fonts/booescolar8c.ttf')  format('truetype');
            }

            #barcode {
                font-family: 'Boo', sans-serif;
                font-size: 28px;
            }
        </style>
    </head>

    <body style="padding: 1%; color: #555555; font-family: sans-serif; font-size: 12px">
        <div id="cabecera" style="height: 200px; margin-bottom: 1%">
            <div id="logotipo" style="float: left; width: 30%">
                <img src="" style="width: 100%">
                <p id="barcode">TEST 123753698</p>
            </div>
            <div id="datos" style="float: right; width: 40%; border: 1px solid #555555; font-style: italic; padding: 1%; font-weight: bold">
                <p>PROVEEDOR <span style="font-weight: normal">xxxxxxxxxxxxxx</span></p>
                <p>CIF <span style="font-weight: normal">xxxxxxxxxxxxxxx</span></p>
                <p>DOMICILIO <span style="font-weight: normal">xxxxxxxxxxxxxxx</span></p>
                <p>POBLACIÓN <span style="font-weight: normal">xxxxxxxxxxxxxxx</span></p>
                <div>
                    <p  style="display: inline-block; width: 49%; margin-top: 0">PROVINCIA <span style="font-weight: normal">xxxxxxxxxxxxxxx</span></p>
                    <p style="display: inline-block; width: 49%; text-align: right; margin-top: 0">C.P. <span style="font-weight: normal">12345</span></p>
                </div>
            </div>
        </div>
        <table id="pedido" style="width: 100%; border-bottom: 1px solid #555555; padding: 3% 0 1%">
            <tr>
                <td style="width: 10%; font-weight: bold">PEDIDO Nº:</td>
                <td style="width: 10%">00123</td>
                <td style="width: 10%; font-weight: bold">Referencia:</td>
                <td style="width: 10%">xxxx</td>
                <td style="width: 10%; font-weight: bold">Pedido por:</td>
                <td style="width: 10%">lorem ipsum</td>
                <td style="width: 10%; font-weight: bold">Fecha servir:</td>
                <td style="width: 10%">22/05/1923</td>
                <td style="width: 10%; font-weight: bold">Fecha:</td>
                <td style="width: 10%">25/04/1289</td>
            </tr>
        </table>
        <h4 style="text-align: center; margin: 0; padding: 2%; border-bottom: 1px solid #555555">CÁRNICAS ROIG, S.L.</h4>
        <div id="lineas-pedido" style="height: 250px">
            <table style="width: 100%; text-align: left" cellspacing="0">
                <thead>
                    <tr>
                        <th style="padding: 2% 0; border-bottom: 1px solid #555555; font-style: italic">Referencia</th>
                        <th style="padding: 2% 0; border-bottom: 1px solid #555555; width: 50%; font-style: italic">Descripción Artículo</th>
                        <th style="padding: 2% 0; border-bottom: 1px solid #555555; text-align: right; font-style: italic">Udes.</th>
                        <th style="padding: 2% 0; border-bottom: 1px solid #555555; text-align: right; font-style: italic">Precio</th>
                        <th style="padding: 2% 0; border-bottom: 1px solid #555555; text-align: right; font-style: italic">%Dto.</th>
                        <th style="padding: 2% 0; border-bottom: 1px solid #555555; text-align: right; font-style: italic">Precio Neto</th>
                        <th style="padding: 2% 0; border-bottom: 1px solid #555555; text-align: right; font-style: italic">Importes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: .5% 0">256478</td>
                        <td style="padding: .5% 0">Instalación de sistema de refrigeración</td>
                        <td style="padding: .5% 0; text-align: right">1</td>
                        <td style="padding: .5% 0; text-align: right">1000,23</td>
                        <td style="padding: .5% 0; text-align: right">2 %</td>
                        <td style="padding: .5% 0; text-align: right">987,58</td>
                        <td style="padding: .5% 0; text-align: right">36,21</td>
                    </tr>
                    <tr>
                        <td style="padding: .5% 0">256478</td>
                        <td style="padding: .5% 0">Instalación de sistema de refrigeración</td>
                        <td style="padding: .5% 0; text-align: right">1</td>
                        <td style="padding: .5% 0; text-align: right">1000,23</td>
                        <td style="padding: .5% 0; text-align: right">2 %</td>
                        <td style="padding: .5% 0; text-align: right">987,58</td>
                        <td style="padding: .5% 0; text-align: right">36,21</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <table style="margin: 2% 0; border-bottom: 1px solid #555555; width: 100%" cellspacing="0">
            <thead>
                <tr>
                    <th style="border-bottom: 1px solid #555555; text-align: right">TOTAL</th>
                    <th style="border-bottom: 1px solid #555555; text-align: right">BASE IMPONIBLE</th>
                    <th style="border-bottom: 1px solid #555555; text-align: right">% IVA</th>
                    <th style="border-bottom: 1px solid #555555; text-align: right">Cuota IVA</th>
                    <th style="border-bottom: 1px solid #555555; text-align: right; width: 50%">IMPORTE TOTAL PEDIDO</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: .5% 0; text-align: right">10,500.00 €</td>
                    <td style="padding: .5% 0; text-align: right">10,500.00 €</td>
                    <td style="padding: .5% 0; text-align: right">21.0%</td>
                    <td style="padding: .5% 0; text-align: right">2,205.00 €</td>
                    <td style="padding: .5% 0; text-align: right">12,705.00 €</td>
                </tr>
                <tr>
                    <td style="padding: .5% 0; text-align: right">10,500.00 €</td>
                    <td style="padding: .5% 0; text-align: right">10,500.00 €</td>
                    <td style="padding: .5% 0; text-align: right">21.0%</td>
                    <td style="padding: .5% 0; text-align: right">2,205.00 €</td>
                    <td style="padding: .5% 0; text-align: right">12,705.00 €</td>
                </tr>
                <tr>
                    <td style="padding: .5% 0; text-align: right">10,500.00 €</td>
                    <td style="padding: .5% 0; text-align: right">10,500.00 €</td>
                    <td style="padding: .5% 0; text-align: right">21.0%</td>
                    <td style="padding: .5% 0; text-align: right">2,205.00 €</td>
                    <td style="padding: .5% 0; text-align: right">12,705.00 €</td>
                </tr>
            </tbody>
        </table>
        <p><strong>FORMA DE PAGO: </strong>xxxxxxxxxxxxxxxxxxxx</p>
        <p><strong>OBSERVACIONES: </strong>Expetenda tincidunt in sed, ex partem placerat sea, porro commodo ex eam. His putant aeterno interesset at. Usu ea mundi tincidunt, omnium virtute aliquando ius ex. Ea aperiri sententiae duo. Usu nullam dolorum quaestio ei, sit vidit facilisis ea. Per ne impedit iracundia neglegentur. Consetetur neglegentur eum ut, vis animal legimus inimicus id.</p>
        <table style="font-size: small; width: 100%" cellspacing="20">
            <tr>
                <td colspan="2" style="width: 50%; text-align: right; padding-right: 1%">Calle del Gato Pazcuato, 4</td>
                <td colspan="2" style="width: 50%; padding-left: 1%">46000 Valencia</td>
            </tr>
            <tr>
                <td style="width: 25%; text-align: center">Tfno.: 960789123</td>
                <td style="width: 25%; text-align: center">Fax: 123 456 789</td>
                <td style="width: 25%; text-align: center">www.atcuatrogrupo.es</td>
                <td style="width: 25%; text-align: center">info@contacto.con</td>
            </tr>
        </table>
        <p style="text-align: center"><small>Expetenda tincidunt in sed, ex partem placerat sea, porro commodo ex eam. His putant aeterno interesset at.</small></p>
    </body>

</html>