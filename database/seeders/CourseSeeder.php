<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $allTags = [
            'Modelaje',
            'Pasarela',
            'Fotografía',
            'Etiqueta',
            'Comercial',
            'Curvy / Plus Size',
            'Videoclips y Medios',
            'Infantil',
            'Alta Costura',
            'Contenido Digital',
        ];

        $courses = [
            [
                'name' => 'Modelaje Pasarela (Runway)',
                'slug' => 'modelaje-pasarela-runway',
                'description' => 'Incluye técnicas de caminata, postura, ritmo, presencia escénica, desfiles de moda y fashion shows.',
                'modality' => 'Presencial',
                'period' => 2025
            ],
            [
                'name' => 'Modelaje Fotográfico',
                'slug' => 'modelaje-fotografico',
                'description' => 'Técnicas de pose, manejo de cámara, iluminación y expresión facial para sesiones fotográficas.',
                'modality' => 'Presencial',
                'period' => 2025
            ],
            [
                'name' => 'Modelaje Comercial',
                'slug' => 'modelaje-comercial',
                'description' => 'Enfocado en publicidad, catálogos, revistas y comerciales para productos o marcas.',
                'modality' => 'Presencial',
                'period' => 2025
            ],
            [
                'name' => 'Modelaje de Alta Costura',
                'slug' => 'modelaje-alta-costura',
                'description' => 'Desfiles de diseñadores de alta moda, manejo de prendas de lujo y estilo refinado.',
                'modality' => 'Presencial',
                'period' => 2025
            ],
            [
                'name' => 'Modelaje Infantil',
                'slug' => 'modelaje-infantil',
                'description' => 'Curso dirigido a niños y niñas con técnicas adaptadas a su edad.',
                'modality' => 'Presencial',
                'period' => 2025
            ],
            [
                'name' => 'Modelaje Curvy o Plus Size',
                'slug' => 'modelaje-curvy-plus-size',
                'description' => 'Empoderamiento y proyección en pasarela para modelos de tallas grandes.',
                'modality' => 'Presencial',
                'period' => 2025
            ],
            [
                'name' => 'Modelaje de Protocolo y Etiqueta',
                'slug' => 'modelaje-protocolo-etiqueta',
                'description' => 'Normas de comportamiento, etiqueta social y presentación en eventos formales.',
                'modality' => 'Presencial',
                'period' => 2025
            ],
            [
                'name' => 'Modelaje para Videoclips y Medios Digitales (Actuación)',
                'slug' => 'modelaje-videoclips-medios-digitales',
                'description' => 'Expresión corporal, actuación básica y presencia frente a cámara para videos musicales y redes.',
                'modality' => 'Presencial',
                'period' => 2025
            ]
        ];

        foreach ($courses as $course) {
            $tags = collect($allTags)->shuffle()->take(rand(3, 6))->values()->all();
            $tagsString = implode(',', $tags);

            Course::create([
                'name' => $course['name'],
                'slug' => $course['slug'],
                'description' => $course['description'],
                'modality' => $course['modality'],
                'period' => $course['period'],
                'total_seats' => 20,
                'available_seats' => 20,
                'start_date' => '2025-07-01',
                'end_date' => '2025-09-01',
                'tags' => $tagsString,
                'is_enabled' => true,
            ]);
        }
    }
}
