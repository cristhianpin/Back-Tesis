<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de Matrícula</title>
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
        .bold {
            font-weight: bold;
        }
        .mt-20 {
            margin-top: 20px;
        }
        .mt-40 {
            margin-top: 40px;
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

<h4 class="mt-20">CERTIFICADO DE MATRÍCULA</h4>

<p>Por la presente, se certifica que:</p>

<p><span class="bold">Nombre completo del alumno(a):</span> {{ $enrollment->userDetail->first_name }} {{ $enrollment->userDetail->last_name }}</p>
<p><span class="bold">Fecha de nacimiento:</span> {{ \Carbon\Carbon::parse($enrollment->userDetail->birth_date)->format('d/m/Y') }}</p>
<p><span class="bold">Cédula o pasaporte:</span> {{ $enrollment->userDetail->id_number ?? 'N/A' }}</p>
<p><span class="bold">Dirección de residencia:</span> {{ $enrollment->userDetail->address ?? '-' }}</p>

<p class="mt-20">Se encuentra legalmente matriculado(a) en el Curso:</p>

<p><span class="bold">Curso:</span> {{ $enrollment->course->name }}</p>
<p><span class="bold">Duración:</span> {{ \Carbon\Carbon::parse($enrollment->course->start_date)->format('d/m/Y') }} hasta {{ \Carbon\Carbon::parse($enrollment->course->end_date)->format('d/m/Y') }}</p>
<p><span class="bold">Modalidad:</span> {{ $enrollment->course->modality }}</p>

<p class="mt-20"><span class="bold">Detalles del plan de estudios</span></p>
<ul>
    @foreach($enrollment->course->studyPlans as $plan)
        <li><strong>{{ $plan->title }}</strong>: {{ $plan->description }}</li>
    @endforeach
</ul>

<p class="mt-40">
    La inscripción incluye uniformes, fichas, material de trabajo y acceso a talleres prácticos (pasarela, pose fotográfica, expresión corporal, make-up, casting).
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
