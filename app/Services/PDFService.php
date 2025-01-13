<?php

namespace App\Services;

use setasign\Fpdi\Fpdi;
class PDFService
{
    public function createPDF($data)
    {
        $pdf = new Fpdi();
        $pdf->AddPage();

        // Encabezado
        $pdf->SetDrawColor(0, 0, 0); // Color negro
        $pdf->SetLineWidth(0.5); // Ancho de línea
        $logoPath = public_path('storage/images/logo-icon.png');
        $pdf->Image($logoPath, 10, 10, 30, 25); // Logo
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetXY(40, 10);
        $pdf->Cell(160, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'TECNOLOGÍAS Y TELECOMUNICACIONES ÓPTICAS S.A.C. | XTURBO'), 1, 0, 'L');
        $pdf->Ln(10);

        $pdf->SetXY(40, 20);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(255, 120, 10); // Fondo naranja
        $pdf->SetTextColor(255, 255, 255); // Letras blancas
        $pdf->Cell(60, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'ORDEN DE INSTALACIÓN :'), 1, 1, 'L', true);

        $pdf->SetXY(40, 15);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(40, 5, 'RUC:', 1, 1, 'L');

        $pdf->SetXY(80, 15);
        $pdf->Cell(30, 5, '20608910248', 1, 1, 'L');

        $pdf->SetXY(110, 15);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(40, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'FECHA DE INSTALACIÓN:'), 1, 1, 'L');
        $pdf->SetXY(160, 15);
        $pdf->Cell(40, 5, $data['fecha_pactada'], 1, 1, 'L');

        $pdf->SetXY(130, 20);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(255, 0, 0); // Color rojo
        $pdf->Cell(30, 5, 'HORARIO:', 1, 1, 'L');

        $pdf->SetXY(160, 20);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(40, 5, $data['hora_pactada'], 1, 1, 'L');
        $pdf->SetFont('Arial', '', 8);

        $pdf->SetXY(40, 25);
        $pdf->Cell(20, 5,iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'DIRECCIÓN:'), 1, 1, 'L');
        $pdf->SetXY(60, 25);
        $pdf->Cell(140, 5,iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'RESID. LOS SAUCES MA. J, KT. 10, LABANDA DE SHILCAYO-SAN MARTÍN-SAN MARTÍN'), 1, 1, 'L');

        $pdf->SetXY(40, 30);
        $pdf->Cell(20, 5,iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'TELÉFONO:'), 1, 1, 'L');
        $pdf->SetXY(60, 30);
        $pdf->Cell(140, 5,iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '941 589 213 - 970 846 943'), 1, 1, 'L');

        $pdf->SetXY(40, 35);
        $pdf->Cell(20, 5,iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'CORREO:'), 1, 1, 'L');
        $pdf->SetXY(60, 35);
        $pdf->Cell(140, 5,iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'VENTAS@XTURBO.PE'), 1, 1, 'L');

        // Línea separadora
        $pdf->SetLineWidth(0.5);
        $pdf->Line(10, 40, 200, 40);

        // Sección 01: Datos del Cliente
        $pdf->SetY(40);
        $this->drawSectionHeaderWhite($pdf, '01.- DATOS DEL CLIENTE', 20,20, 20);

        $pdf->SetFont('Arial', '', 8);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(10, 6, '1.01', 1, 0, 'R', true);
        $pdf->Cell(40, 6, 'NOM. Y APE:', 1, 0, 'L', true);
        $pdf->Cell(60, 6, $data['persona']['nombre_completo'], 1, 0, 'L');
        $pdf->Cell(10, 6, '1.02', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'CID:', 1, 0, 'L', true);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor(255, 0, 0); // Color rojo
        $pdf->Cell(40, 6, $data['cid'], 1, 1, 'L');

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(10, 6, '1.03', 1, 0, 'R', true);
        $pdf->Cell(40, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT','DIRECCIÓN:'), 1, 0, 'L', true);
        $pdf->Cell(60, 6, $data['residencia']['direccion'], 1, 0, 'L');
        $pdf->Cell(10, 6, '1.04', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'DNI/CAR:', 1, 0, 'L', true);
        $pdf->Cell(40, 6, $data['persona']['numero_documento'], 1, 1, 'L');
        $pdf->Cell(10, 6, '1.05', 1, 0, 'R', true);
        $pdf->Cell(30, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'TELÉFONO:'), 1, 0, 'L', true);
        $pdf->Cell(60, 8, $data['persona']['telefonop'].' | '.$data['telefono_add'], 1, 1, 'C');
        // Sección 02: Datos del Servicio
        $this->drawSectionHeader($pdf, '02 - DATOS DEL SERVICIO', 0, 128, 0);
        $pdf->Cell(10, 6, '2.01', 1, 0, 'R', true);
        $pdf->Cell(40, 6, 'PLAN CONTRATADO:', 1, 0, 'L', true);
        $pdf->Cell(60, 6, $data['plan']['nombre'], 1, 0, 'L');

        $pdf->Cell(10, 6, '2.02', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'MONTO:', 1, 0, 'L', true);
        $pdf->Cell(40, 6, $data['plan']['costo'].' SOLES', 1, 1, 'L');
        //------
        $pdf->Cell(10, 6, '2.03', 1, 0, 'R', true);
        $pdf->Cell(40, 6, 'NAP:', 1, 0, 'L', true);
        $pdf->Cell(60, 6, $data['nap']['codigo'], 1, 1, 'L');

        $pdf->SetY($pdf->GetY() - 6); // Mueve el eje Y a la posición anterior
        $pdf->SetX(120); // Ajusta la posición en X para que continúe
        $pdf->Cell(10, 6, '2.04', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'FIBRA A UTILIZAR:', 1, 0, 'L', true);
        $pdf->Cell(40, 6, $data['distancia_nap'] . ' Metros', 1, 1, 'L');

        //-------
        $pdf->Cell(10, 6, '2.05', 1, 0, 'R', true);
        $pdf->Cell(30, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'OBSERVACIÓN :'), 1, 0, 'L', true);
        $pdf->Cell(150, 10, '    ', 1, 1, 'L');


        // Sección 03: Datos de Pago
        $this->drawSectionHeader($pdf, '03 - DATOS DE PAGO', 0, 128, 0);
        $pdf->Cell(10, 6, '3.01', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'TIPO VENTA:', 1, 0, 'L', true);
        $pdf->Cell(25, 6, 'PREPAGO', 1, 0, 'L');

        $pdf->Cell(10, 6, '3.02', 1, 0, 'R', true);
        $pdf->Cell(30, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'MÉTODO PAGO:'), 1, 0, 'L', true);
        $pdf->Cell(30, 6, 'OTROS', 1, 1, 'L');

        $pdf->SetY($pdf->GetY() - 6); // Mueve el eje Y a la posición anterior

        $pdf->SetX(130); // Ajusta la posición en X para que continúe
        $pdf->Cell(10, 6, '3.03', 1, 0, 'R', true);
        $pdf->Cell(30, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'DESTINO:'), 1, 0, 'L', true);
        $pdf->Cell(30, 6, 'OTROS', 1, 1, 'L');
        $pdf->Cell(10, 6, '3.04', 1, 0, 'R', true);
        $pdf->Cell(30, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'OBSERVACIÓN :'), 1, 0, 'L', true);
        $pdf->Cell(150, 10, '    ', 1, 1, 'L');
        // Sección 04: Datos de referencia
        $this->drawSectionHeader($pdf, '04.- DATOS DE REFERENCIA', 255, 165, 0); // Color naranja
        $pdf->SetFillColor(255, 239, 204); // Fondo naranja claro
        $pdf->Cell(10, 6, '3.02', 1, 0, 'R', true);
        $pdf->Cell(85, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'DOMICILIO DEL CLIENTE:'), 1, 0, 'L', true);
        $pdf->Cell(10, 6, '3.02', 1, 0, 'R', true);
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Cell(85, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'TENDIDO F.O. REFENENCIAL: '. $data['zona']['nombre']). ' - '. $data['zona']['sigla'], 1, 0, 'L', true);
        $pdf->Ln(6);
        $pdf->SetFont('Arial', 'B', 8);
        // Definimos la celda donde irá la imagen
        $pdf->Cell(95, 50, '', 1, 1, 'L'); // Celda para la imagen
        $y = $pdf->GetY() - 50; // Obtiene la posición Y actual menos el alto de la celda
        $x = $pdf->GetX() - 95; // Retrocede para obtener el inicio de la celda
        $pdf->Image(public_path('storage/' . $data['residencia']['uri_foto_fachada']), $x + 97, $y + 2, 91, 46); // Ajusta posición y tamaño de la imagen
        // Celda vacía al lado derecho
        $pdf->SetY($y); // Posición Y igual a la de la imagen
        $pdf->SetX(105);
        $pdf->Cell(95, 50, '', 1, 1, 'L');
        $pdf->Ln(3);
        // Sección 05: Servicio Realizado
        $this->drawSectionHeader($pdf, '05 - SERVICIO REALIZADO', 255, 165, 0); // Color naranja
        $pdf->SetFillColor(255, 239, 204); // Color de celda
        $pdf->Cell(10, 6, '5.01', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'INICIO INSTAL.:', 1, 0, 'L', true);
        $pdf->Cell(30, 6, '', 1, 0, 'L');
        $pdf->Cell(10, 6, '5.02', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'FIN INSTAL.:', 1, 0, 'L', true);
        $pdf->Cell(30, 6, '', 1, 0, 'L');
        $pdf->Cell(20, 6, 'CUADRILLA:', 1, 0, 'L', true);
        $pdf->Cell(30, 6, '________ PERSONAS', 1, 1, 'L');
        $pdf->Cell(10, 6, '5.04', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'FIBRA USADA:', 1, 0, 'L', true);
        $pdf->Cell(30, 6, '_______ MTS', 1, 0, 'L');
        $pdf->Cell(10, 6, '5.05', 1, 0, 'R', true);
        $pdf->Cell(30, 6, 'TEST SUBIDA:', 1, 0, 'L', true);
        $pdf->Cell(30, 6, '_______ MBPS', 1, 0, 'L');
        $pdf->Cell(25, 6, 'TEST BAJADA:', 1, 0, 'L', true);
        $pdf->Cell(25, 6, '_______ MBPS', 1, 1, 'L');
        // Observación del Técnico
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(50, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'OBSERVACIÓN DEL TÉCNICO:'), 1, 0, 'L', true);
        $pdf->Cell(140, 10, '', 1, 1, 'L'); // Espacio vacío
        //---------------------
        // Observación del Cliente
        $pdf->Cell(50, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'OBSERVACIÓN DEL CLIENTE'), 1, 0, 'L', true);
        //$this->drawSectionHeader($pdf, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'OBSERVACIÓN DEL CLIENTE'), 255, 165, 0);
        $pdf->Cell(140,10, '', 1, 1, 'L'); // Espacio grande vacío
        //---------------------
        // Sección 04: Datos de referencia
        $this->drawSectionHeaderWhite($pdf, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '06.-CONDICIONES DE LA INSTALACIÓN'), 92, 10, 51); //COLOR MARRON
        $pdf->SetFont('Arial', '', 6);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->MultiCell(190, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
            "* El cliente deberá portar su DNI a la presente instalación, de no estar, podrá recepcionar un habitante de la vivienda siempre y cuando muestre el DNI del titular del servicio. Este último debe firmar."),1,0,'L',false);
        $pdf->Cell(190, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '**La presente instalación contratada contará con un contrato forzoso de 06 meses, los caules el cliente deberá mantener dicho servicio activo, sin pausas, ni excepciones.'), 1, 0, 'L', true);
        $pdf->SetY(240);
        $pdf->SetX(20);
        $pdf->Cell(80,18, '', 1, 0, 'L');
        $pdf->SetX(110);
        $pdf->Cell(80,18, '', 1, 0, 'L');
        // Firmas
        $pdf->SetY(255);
        $pdf->SetFont('Arial', 'B', 6);
        $pdf->Cell(95, 10, 'RESPONSABLE', 0, 0, 'C');
        $pdf->Cell(95, 10, 'EL CLIENTE', 0, 1, 'C');
        // Firmas
        $pdf->SetY(260);
        $pdf->Cell(95, 10, 'NOMBRE Y APELL.: ______________________________________', 0, 0, 'C');
        $pdf->Cell(95, 10, 'NOMBRE Y APELL.: '.$data['persona']['nombre_completo'], 0, 1, 'C');

        // Firmas
        $pdf->SetY(265);
        $pdf->Cell(95, 10, 'DNI: _____________________', 0, 0, 'C');
        $pdf->Cell(95, 10, 'DNI: '.$data['persona']['numero_documento'], 0, 1, 'C');

        // Agrega una segunda página para elaboracion del contrato
        $pdf->AddPage();
        // Calcular el punto medio de la página
        $pageWidth = $pdf->GetPageWidth();
        $pageHeight = $pdf->GetPageHeight();
        $middleX = $pageWidth / 2;
        $margin = 10; // Margen de 10 mm
        // Dibujar la línea vertical discontinua en el medio de la página
        $pdf->SetDrawColor(255, 120, 10); // Color de la línea (negro)
        $pdf->SetLineWidth(0.5); // Grosor de la línea
        // Longitud de cada segmento de línea y espacio
        $segmentLength = 2; // Longitud de cada segmento de línea
        $spaceLength = 2; // Longitud de cada espacio

        // Dibujar la línea discontinua
        for ($y = $margin; $y < $pageHeight - $margin; $y += $segmentLength + $spaceLength) {
            $pdf->Line($middleX, $y, $middleX, $y + $segmentLength);
        }
        // LOGO y TITULO (lado a lado)
        $pdf->Image($logoPath, 15, 10, 30, 25); // Logo
        $pdf->SetXY(45, 10); // Posiciona el título al lado del logo
        $pdf->SetFillColor(255, 120, 10); // Fondo naranja
        $pdf->SetTextColor(255, 255, 255); // Letras negras
        $pdf->SetDrawColor(255, 120, 10); // Color del borde naranja
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->MultiCell(50, 9, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "CONTRATO DE PRESTACIÓN DEL SERVICIO DE ACCESO A INTERNET FIBRA OPTICA"), 0, 'C', true);

        // $pdf->Image($file, $x, $y, $w, $h, $type, $link);
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 2, 6, 6); // Icono
        $pdf->SetXY(25, $pdf->GetY() + 4);
        // Dibujar fondo redondeado
        $pdf->SetFillColor(220, 220, 220); // Fondo gris
        $pdf->SetDrawColor(220, 220, 220);      // Color del borde gris

        // Texto dentro de la celda
        $pdf->SetXY(21, 40);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '1) ¿QUÉ ESTÁS CONTRATANDO?'), 1, 1, 'L', true);
        // PRIMER BLOQUE: DATOS DE LA EMPRESA
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetX(15);
        // $pdf->MultiCell(float $w, float $h, string $txt, mixed $border = 0, string $align = 'J', bool $fill = false);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "XTURBO (Tecnología y Telecomunicaciones Ópticas SAC) con domicilio en Residencial los Sauces Mz. J Lote. 10 la Banda de Shilcayo - San Martín - San Martín y RUC 20608910248 se compromete a prestarte el servicio de acceso a internet fijo prepago (el servicio). "), 0,'J', false);

        // SEGUNDO BLOQUE: DATOS DEL ABONADO
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 3, 6, 6); // Icono
        $pdf->SetXY(21, $pdf->GetY() + 4);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '2) DATOS DEL ABONADO'), 0, 1,'L', true);

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 7);

        // Iniciar el MultiCell
        $pdf->SetX(15);
        $pdf->MultiCell(0, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Nombre / Razón social: "), 0, 'L');

        // Escribir el nombre en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['persona']['nombre_completo'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Tipo y número de documento: " . "\n" ));

        // Escribir el número de documento en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['persona']['numero_documento'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Nacionalidad: "."\n"));

        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['persona']['nacionalidad'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Representante legal o apoderado: "."\n"));

        // Escribir el nombre del representante en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['persona']['representante'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Correo para recibir comunicaciones y recibos: ". "\n"));

        // Escribir el correo en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['persona']['email'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Dirección de instalación: ". "\n"));

        // Escribir la dirección en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['residencia']['direccion'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Número de contacto: " . "\n"));

        // Escribir el número de contacto en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['persona']['telefonop']. "\n"));

        // TERCER BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 4, 6, 6); // Icono
        $pdf->SetXY(21, $pdf->GetY() + 5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '3) SERVICIO CONTRATADO'), 0, 1,'L', true);

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 9);

        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Código de cliente:                     "));

        // Escribir el nombre en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetTextColor(255, 0, 0); // Color rojo
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['cid'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Nombre del Plan tarifario:          "));

        // Escribir el número de documento en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'XTURBO '.$data['plan']['nombre'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Costo REGULAR :                    "));

        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['plan']['costo'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Costo PROMOCIONAL:           "));

        // Escribir el nombre del representante en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $data['plan']['costo'] - $data['plan']['descuento'] . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Nombre de la promoción:        "));

        // Escribir el correo en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Alta Nueva (  )    Migración (  )" . "\n"));

        // CUARTO BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 4, 6, 6); // Icono
        $pdf->SetXY(21, $pdf->GetY() + 5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '4) ¿QUÉ DEBES SABER DE TU PLAN?'), 0, 1,'L', true);

        $pdf->SetTextColor(0, 0, 0);

        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Renta fija:                  "));

        // Escribir el nombre en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'Mensual (X)      ' ));
        $pdf->SetFont('Arial', '', 7);
        $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Anual ( )" . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Pago por :          "));

        // Escribir el nombre en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'Adelantado (X)      ' ));
        $pdf->SetFont('Arial', '', 7);
        $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "vencido ( )" . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Costo por reconexión:           "));

        // Escribir el nombre del representante en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '        '. "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "último dia de pago:        "));

        // Escribir el correo en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "30 de cada mes" . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Permanencía:        "));

        // Escribir el correo en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Si , 06 meses (X)    "));
        $pdf->SetFont('Arial', '', 7);
        $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "   No ( )" . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Tarifa de instlacion :        "."Al contado ( ) :        " .$data['costo_adicional'] . "\n"));

        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'Financiado ( )     ________'));
        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', '', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'En cuotas :    ________'. "\n"));
        $pdf->SetX(15);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "Detalle de la instalación: Se realizará sin costo siempre que el cliente mantenga el servicio por un plazo de al menos (06) meses, caso contrario el cliente deberá abonar el monto de s/ 250.00 por concepto de compensación. ". "\n"), 0,'J', false);

        // QUINTO BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 4, 6, 6); // Icono
        $pdf->SetXY(21, $pdf->GetY() + 5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '5) ¿QUÉ INCLUYE TU PLAN?'), 0, 1,'L', true);

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Velocidad de Internet fijo : ". "\n"));
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "La velocidad mínima garantizada es el 70% de la velocidad máxima" ));
        // SEXTO BLOQUE: DATOS DEL SERVICIO
        //$pdf->SetXY(112, 30);
        $pdf->Image('storage/images/icono-contrato.png', 116, 10, 6, 6); // Icono
        $pdf->SetXY(122, 11);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '6) INSTALACIÓN DEL SER VICIO'), 0, 1,'L', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetXY(116, 15);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• El servicio de instalación se realizará en el plazo máximo de 24 horas desde la preventa, previa coordinación con el titular contartante."), 0,'J', false);
        $pdf->SetXY(116, 25);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• De no realizarse la instalación el día y hora pactados con XTURBO, por problemas ajenos a ella, se establecerá un nuevo plazo de 2 días hábiles."), 0,'J', false);
        $pdf->SetXY(116, 40);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Si no se logra instalar el servicio en el plazo antes indicado, no se procede con la formalización del contrato, XTURBO te devolverá cualquier importe pagado previamente en un plazo máximo de 30 días hábiles."), 0,'J', false);
        // SETIMO BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 116, 60, 6, 6); // Icono
        $pdf->SetXY(122, 61);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '7) RECIBO Y PAGO DEL SERVICIO'), 0, 1,'L', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetXY(116, 67);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Tu recibo incluye la facturación de: a) cargo fijo según tu plan tarifario contratado, b) consumos adicionales y/o c) servicios adicionales y equipos adquiridos, de ser el caso. "), 0,'J', false);
        $pdf->SetXY(116, 82);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Tus recibos serán enviados mensualmente al correo indicado en el numeral 2. En caso no lo hayas registrado, se remitirá mediante WhatsApp al número de contacto."), 0,'J', false);
        $pdf->SetXY(116, 97);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Debe efectuar los pagos que correspondan por la prestación del servicio, hasta la fecha de vencimiento indicada en el recibo."), 0,'J', false);
        $pdf->SetXY(116, 107);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• En el primer recibo, se podrá incluir el monto proporcional de los días que usaste el servicio hasta el cierre de tu primer ciclo de facturación. "), 0,'J', false);
        $pdf->SetXY(116, 117);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Si no pagas a tiempo tu recibo o realizas un pago parcial, XTURBO podría cobrar intereses y tu servicio será suspendido, en cuyo caso podrías pagar un monto por reconexión. "), 0,'J', false);
        // OCTAVO BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 116, 133, 6, 6); // Icono
        $pdf->SetXY(122, 134);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '8) DERECHOS Y OBLIGACIONES'), 0, 1,'L', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetXY(116, 140);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Eres responsable por el uso del servicio. No puedes comercializar, ni revender a otro tu servicio, ni usarlo indebidamente."), 0,'J', false);
        $pdf->SetXY(116, 150);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Si se detecta que empleas el servicio para fines ilícitos o presentaste información falsa, XTURBO podrá limitar el ancho de banda a 1kbps, como también suspender el servicio y/o terminar este contrato."), 0,'J', false);
        $pdf->SetXY(116, 165);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• XTURBO podrá deshabilitar las conexiones adicionales indebidas o requerir la contratación de las mismas. Debes permitir al personal de XTURBO, el ingreso a tu domicilio la instalación, verificación o reparación del servicio, así como el retiro de los equipos."), 0,'J', false);
        $pdf->SetXY(116, 185);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Debes conservar los equipos que instale la empresa, sin realizar, cambios, reubicaciones o disponer de los bienes y/o infraestructura de propiedad de XTURBO. Para cualquier cambio o reubicación comunícate con XTURBO."), 0,'J', false);
        $pdf->SetXY(116, 205);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Recuerda que asumes el pago de los daños o pérdidas que ocasiones los equipos y/o infraestructura de propiedad XTURBO instalada en tu domicilio."), 0,'J', false);
        // NOVENO BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 116, 219, 6, 6); // Icono
        $pdf->SetXY(122, 220);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '9) MODIFICACIONES DEL CONTRATO'), 0, 1,'L', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 7);

        $pdf->SetXY(116, 227);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• XTURBO sólo podrá modificar este contrato por: a) Aumento o reducción de las tarifas; b) Aumento de beneficios como datos, velocidad y/u otros servicios adicionales y equipos adquiridos, de ser el caso."), 0,'J', false);

        $pdf->SetXY(116, 247);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Previo al aumento de tarifas, XTURBO te remitirá una comunicación (carta, SMS, audio u otros)."), 0,'J', false);
        $pdf->SetXY(116, 257);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Por el aumento de tarifas, podrás solicitar la terminación de este contrato sin pago de penalidades, ni cobros similares, aún en caso te encuentres dentro del plazo forzoso."), 0,'J', false);
        // Agrega una segunda página para elaboracion del contrato
        $pdf->AddPage();
        // Calcular el punto medio de la página
        $pageWidth = $pdf->GetPageWidth();
        $pageHeight = $pdf->GetPageHeight();
        $middleX = $pageWidth / 2;
        $margin = 10; // Margen de 10 mm
        // Dibujar la línea vertical discontinua en el medio de la página
        $pdf->SetDrawColor(255, 120, 10); // Color de la línea (negro)
        $pdf->SetLineWidth(0.5); // Grosor de la línea
        // Longitud de cada segmento de línea y espacio
        $segmentLength = 2; // Longitud de cada segmento de línea
        $spaceLength = 2; // Longitud de cada espacio

        // Dibujar la línea discontinua
        for ($y = $margin; $y < $pageHeight - $margin; $y += $segmentLength + $spaceLength) {
            $pdf->Line($middleX, $y, $middleX, $y + $segmentLength);
        }

        // DECIMO BLOQUE: baja del servicio
        // $pdf->Image($file, $x, $y, $w, $h, $type, $link);
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 2, 6, 6); // Icono
        $pdf->SetXY(25, $pdf->GetY() + 4);
        // Dibujar fondo redondeado
        $pdf->SetFillColor(220, 220, 220); // Fondo gris
        $pdf->SetDrawColor(220, 220, 220);      // Color del borde gris
        // Texto dentro de la celda
        $pdf->SetXY(21, 13);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '10) BAJA DE TU SERVICIO'), 1, 1, 'L', true);
        // DECIMO PRIMER BLOQUE: DATOS DE LA EMPRESA
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetX(15);
        // $pdf->MultiCell(float $w, float $h, string $txt, mixed $border = 0, string $align = 'J', bool $fill = false);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "• Si deseas dar por terminado este contrato, puedes solicitarlo a XTURBO y la baja se ejecutará en un plazo máximo de 5 días hábiles. También podrás indicar la fecha en la cual requieres la ejecución de la baja, con 1 mes de anticipación.  "), 0,'J', false);
        // DECIMO PRIMER BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 4, 6, 6); // Icono
        $pdf->SetXY(21, $pdf->GetY() + 5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '11) COMUNICATE CON XTURBO'), 0, 1,'L', true);

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "CANALES TELEFÓNICOS Y WHATSAPP: " . "\n"));
        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "SOPORTE TÉCNICO:"));
        // Escribir el número de documento en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '               941000409' . "\n"));
        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "ATENSION AL CLIENTE: "));
        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "         941589213" . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "PAGOS:                 "));

        // Escribir el nombre del representante en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "                    970846943" . "\n"));

        // Volver a texto normal
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "CORREO ELECTRÓNICO: "));

        // Escribir el correo en negrita
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "      VENTAS@XTURBO.PE" . "\n"));

        // DECIMO SEGUNDO BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 4, 6, 6); // Icono
        $pdf->SetXY(21, $pdf->GetY() + 5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '12) USO DE DATOS PERSONALES'), 0, 1,'L', true);

        $pdf->SetTextColor(0, 0, 0);
        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "XTURBO realiza el tratamiento de tus datos personales para la ejecución y prestación del servicio. Para ello, debe informarte sobre las condiciones para el tratamiento de tus datos personales y debe solicitar tu consentimiento para enviarte información comercial, publicidad u otra finalidad. ". "\n"), 0,'J', false);

        // DECIMO TERCER BLOQUE: DATOS DEL SERVICIO
        $pdf->Image('storage/images/icono-contrato.png', 15, $pdf->GetY() + 4, 6, 6); // Icono
        $pdf->SetXY(21, $pdf->GetY() + 5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 120, 10);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', '13) ACEPTACIÓN DEL CONTRATO'), 0, 1,'L', true);

        $pdf->SetTextColor(0, 0, 0);
        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(15);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "La aceptación de este contrato se realizará con la firma manuscrita del presente documento o mediante otro tipo de firma digital en la versión digital del presente contrato. ". "\n"), 0,'J', false);

        $pdf->SetFont('Arial', 'B', 7);
        // Get current date components
        $day = date('d');
        $year = date('Y');
        $month_num = date('n'); // 1-12 for month number
        // Array of Spanish month names
        $months = array( 1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril', 5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto', 9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre' );
        // Get Spanish month name
        $spanish_month = $months[$month_num];
        // Format the date string
        $formatted_date = "                         Firmado el : " . $day . " de " . $spanish_month . " de " . $year . "\n";
        // Write to PDF
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $formatted_date. "\n"));

        //linea de firma horizontal
        $pdf->SetLineWidth(0.3);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->Line(60, 159, 95, 159);

        // $pdf->Image($file, $x, $y, $w, $h, $type, $link);
        // Encabezado
        $pdf->SetDrawColor(0, 0, 0); // Color negro
        $pdf->SetLineWidth(0.5); // Ancho de línea
        $firma = public_path('storage/images/firma-contrato.png');
        $pdf->Image($firma, 20, 150, 30, 15); // Logo

        $pdf->SetXY(70, 161);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "ABONADO" . "\n"));

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFillColor(255, 120, 10); // Fondo naranja
        $pdf->SetXY(16, 170);
        $pdf->Cell(73, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'ANEXO - CONTENIDO ADICIONAL'. "\n"), 0, 1,'L', true);

        // Escribir la nacionalidad en negrita
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetX(15);
        $pdf->Write(5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'PRECESIÓN.-'. "\n"));
        $pdf->SetX(15);
        $pdf->MultiCell(80, 5, iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
        "XTURBO podrá ceder o traspasar en forma total o parcial los derechos u obligaciones del presente Contrato y demás documentos contractuales suscritos por ti, lo cual aceptas de manera anticipada. En caso de producirse la cesión por parte de XTURBO en virtud de lo dispuesto en la presente cláusula, XTURBO te informará de este hecho. " . "\n"), 0,'J', false);

        // Guardar PDF
        $fileName = 'instalacion-' . $data['cid'] . '.pdf';
        $filePath = storage_path('app/public/' . $fileName);
        $pdf->Output($filePath, 'F');

        return $filePath;
    }
    private function drawSectionHeader($pdf, $title, $r, $g, $b)
    {
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor($r, $g, $b);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(190, 6, $title, 1, 1, 'L', true);
        $pdf->SetTextColor(0, 0, 0);
    }
    private function drawSectionHeaderWhite($pdf, $title, $r, $g, $b)
    {
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor($r, $g, $b);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(190, 6, $title, 1, 1, 'L', true);
        $pdf->SetTextColor(0, 0, 0);
    }
}
