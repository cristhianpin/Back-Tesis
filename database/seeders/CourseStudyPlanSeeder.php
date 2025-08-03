<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseStudyPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseStudyPlanSeeder extends Seeder
{
    public function run(): void
    {
        $slugsWithModules = [
            'modelaje-pasarela-runway' => [
                ['1.1. Técnicas de caminata', 'Aprende a caminar correctamente sobre pasarela.'],
                ['1.2. Postura, ritmo y presencia escénica', 'Control corporal, proyección escénica y elegancia.'],
                ['1.3. Desfiles de moda y fashion shows', 'Simulaciones reales de shows profesionales.']
            ],
            'modelaje-fotografico' => [
                ['1.1. Posado frente a cámara', 'Cómo posar con confianza y naturalidad.'],
                ['1.2. Uso de iluminación', 'Aplicación práctica de luz en estudio.'],
                ['1.3. Expresión facial y corporal', 'Desarrollo expresivo en sesión de fotos.']
            ],
            'modelaje-comercial' => [
                ['1.1. Introducción al modelaje publicitario', 'Conceptos clave para campañas.'],
                ['1.2. Comunicación visual', 'Impacto del lenguaje corporal en publicidad.'],
                ['1.3. Simulación de campañas', 'Prácticas con productos reales.']
            ],
            'modelaje-alta-costura' => [
                ['1.1. Historia de la alta costura', 'Comprender la moda de lujo.'],
                ['1.2. Manejo de prendas delicadas', 'Pasarela con piezas de diseñador.'],
                ['1.3. Protocolo de pasarela de lujo', 'Etiqueta, porte y técnicas avanzadas.']
            ],
            'modelaje-infantil' => [
                ['1.1. Expresión corporal infantil', 'Juegos de confianza y postura.'],
                ['1.2. Comportamiento en pasarela', 'Pasarela para edades tempranas.'],
                ['1.3. Participación en eventos', 'Simulación de desfiles escolares.']
            ],
            'modelaje-curvy-plus-size' => [
                ['1.1. Imagen positiva y autoestima', 'Aceptación y proyección del cuerpo.'],
                ['1.2. Técnicas de pasarela curvy', 'Adaptación de poses y movimientos.'],
                ['1.3. Castings para modelos plus size', 'Preparación profesional del portafolio.']
            ],
            'modelaje-protocolo-etiqueta' => [
                ['1.1. Protocolo social', 'Normas básicas en eventos formales.'],
                ['1.2. Comportamiento y presentación', 'Imagen, trato y actitud profesional.'],
                ['1.3. Etiqueta de pasarela y backstage', 'Convivencia y presencia escénica.']
            ],
            'modelaje-videoclips-medios-digitales' => [
                ['1.1. Expresión frente a cámara', 'Comunicación no verbal para video.'],
                ['1.2. Actuación básica', 'Improvisación y emoción corporal.'],
                ['1.3. Coreografía y ritmo', 'Movimiento escénico para redes y clips.']
            ]
        ];

        foreach ($slugsWithModules as $slug => $modules) {
            $course = Course::where('slug', $slug)->first();

            if (!$course) continue;

            foreach ($modules as $i => [$title, $description]) {
                CourseStudyPlan::create([
                    'id' => Str::uuid(),
                    'course_id' => $course->id,
                    'title' => $title,
                    'description' => $description,
                    'order' => $i + 1,
                    'created_by' => Str::uuid(),
                    'updated_by' => Str::uuid(),
                    'is_enabled' => true
                ]);
            }
        }
    }
}
