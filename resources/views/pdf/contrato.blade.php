<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contrato de Inscripción</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            float: left;
            width: 100px;
        }
        .institution-info {
            float: right;
            text-align: right;
            font-size: 11px;
        }
        .clear {
            clear: both;
        }
        .title {
            text-align: center;
            margin: 40px 0 10px;
            font-size: 16px;
            font-weight: bold;
        }
        .section-title {
            margin-top: 20px;
            font-weight: bold;
            text-decoration: underline;
        }
        .footer {
            margin-top: 60px;
            font-size: 11px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo">
        <img src="{{ public_path('assets/images/mv_model_img.png') }}" width="90">
    </div>
    <div class="institution-info">
        <p><strong>Dirección:</strong> La Atarazana, Av. La democracia</p>
        <p><strong>Teléfono:</strong> 0958911800</p>
        <p><strong>Email:</strong> mitzy1310@hotmail.com</p>
    </div>
    <div class="clear"></div>
</div>

<div class="title">ACADEMIA “MV MODELS”</div>

<h4 class="mt-20">CONTRATO DE INSCRIPCIÓN</h4>

<p>Este documento, denominado "Contrato", es suscrito entre la ACADEMIA DE MODELAJE, en adelante conocida como "MV MODELS", y el/la representante legal de la estudiante ………………………………………… {{ $enrollment->userDetail->first_name }} {{ $enrollment->userDetail->last_name }} </p>

<p><strong>Cédula de identidad:</strong> ................................</p>
<p><strong>Celular:</strong> ………………………………….</p>

<p class="section-title">Horarios:</p>
<ul>
    <li>La Estudiante se compromete a asistir puntualmente a todas las clases programadas.</li>
    <li>El tiempo de espera máximo permitido será de 15 minutos. Después de este período, se considerará ausencia.</li>
</ul>

<p class="section-title">Tarifas:</p>
<ul>
    <li>Los pagos deben realizarse antes del inicio de cada mes.</li>
    <li>En caso de retraso en los pagos, se aplicará un cargo adicional del 10% sobre la mensualidad.</li>
</ul>

<p class="section-title">Política de reembolso:</p>
<ul>
    <li>No se realizarán reembolsos después de haber comenzado las clases, a menos que la academia cancele la clase.</li>
</ul>

<p class="section-title">Reglas de conducta:</p>
<ul>
    <li>La Estudiante debe mantener un comportamiento respetuoso y profesional en todo momento.</li>
    <li>Violaciones a las normas de conducta pueden resultar en advertencias, suspensiones temporales o expulsión, a discreción de La Academia.</li>
</ul>

<p class="section-title">Políticas de cancelación:</p>
<ul>
    <li>La notificación de cancelación debe realizarse con al menos 48 horas de antelación.</li>
    <li>Las clases canceladas con menos de 48 horas de antelación podrán ser reprogramadas a discreción de La Academia.</li>
</ul>

<p class="section-title">Derechos de imagen:</p>
<ul>
    <li>Se obtendrá consentimiento para el uso de imágenes y grabaciones con fines promocionales.</li>
</ul>

<p class="section-title">Requisitos de vestimenta:</p>
<ul>
    <li>La Estudiante debe vestir de manera apropiada y profesional para todas las clases y eventos.</li>
    <li>La Estudiante deberá adquirir el uniforme oficial de La Academia y cualquier traje requerido para eventos y presentaciones.</li>
</ul>

<p class="section-title">Responsabilidades del participante:</p>
<ul>
    <li>La Estudiante debe prepararse para las clases, cumplir con las tareas asignadas y participar activamente en todas las actividades programadas.</li>
</ul>

<p class="section-title">Políticas de seguridad:</p>
<ul>
    <li>Se deben seguir todas las medidas de seguridad establecidas por La Academia.</li>
    <li>Violaciones graves a las políticas de seguridad pueden resultar en suspensión o expulsión.</li>
    <li>La participación en el evento de clausura de vacaciones es obligatoria para todos los estudiantes.</li>
</ul>

<p class="section-title">Evento de Clausura y Desactivación de Matrícula:</p>
<ul>
    <li>La participación en el evento de clausura de vacaciones es obligatoria para todos los estudiantes.</li>
    <li>La matrícula será desactivada si un estudiante falta a clases durante al menos dos meses consecutivos sin previo aviso. La readmisión estará sujeta a revisión.</li>
</ul>

<p class="mt-40">Al firmar este Contrato, La Estudiante reconoce haber leído, comprendido y aceptado todas las cláusulas establecidas por La Academia de Modelaje.</p>

<p class="mt-40">
    Firma de La Academia: _________________________ &nbsp;&nbsp; Fecha: ___________________<br><br>
    Firma del Representante: _________________________ &nbsp;&nbsp; Fecha: ___________________
</p>

@php
    \Carbon\Carbon::setLocale('es');
    $fechaEmision = \Carbon\Carbon::now()->translatedFormat('d \d\e F \d\e Y');
@endphp

<p class="footer">
    <strong>Lugar y fecha de emisión:</strong> Guayaquil, a {{ $fechaEmision }}.
</p>

</body>
</html>
