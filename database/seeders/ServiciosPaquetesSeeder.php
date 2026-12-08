<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServiciosPaquetesSeeder extends Seeder
{
    public function run(): void
    {
        // Categorías
        $categorias = [];
        $datosCategorias = [
            'Diseño'        => 'Diseño y planificación de jardines.',
            'Mantenimiento' => 'Cuidado periódico de jardines y áreas verdes.',
            'Instalación'   => 'Instalación de césped, riego y plantas.',
        ];

        foreach ($datosCategorias as $nombre => $descripcion) {
            $categorias[$nombre] = Categoria::firstOrCreate(
                ['nombre' => $nombre],
                ['descripcion' => $descripcion]
            );
        }

        // Servicios: [nombre, categoría, descripción, precio, duración en minutos]
        $datosServicios = [
            ['Diseño de jardines',      'Diseño',        'Proyectos a medida según el espacio y tu estilo.',     2500, 240],
            ['Paisajismo',              'Diseño',        'Plantas, piedras y zonas de descanso.',                 3000, 300],
            ['Mantenimiento general',   'Mantenimiento', 'Poda, riego, control de maleza y limpieza periódica.',   800, 120],
            ['Poda de árboles',         'Mantenimiento', 'Poda segura y retiro de residuos.',                      1200, 180],
            ['Instalación de césped',   'Instalación',   'Preparación del terreno y siembra de grama natural.',    1800, 240],
            ['Sistemas de riego',       'Instalación',   'Instalación y reparación de riego eficiente.',           2200, 180],
        ];

        $servicios = [];
        foreach ($datosServicios as [$nombre, $categoria, $descripcion, $precio, $duracion]) {
            $servicios[$nombre] = Servicio::updateOrCreate(
                ['nombre' => $nombre],
                [
                    'categoria_id'      => $categorias[$categoria]->id,
                    'descripcion'       => $descripcion,
                    'precio'            => $precio,
                    'duracion_estimada' => $duracion,
                    'estado'            => 'activo',
                ]
            );
        }

        // Paquetes: [nombre, descripción, precio, servicios incluidos]
        $datosPaquetes = [
            ['Básico', 'Mantenimiento mensual de jardines pequeños.', 1200, [
                'Mantenimiento general',
            ]],
            ['Premium', 'Mantenimiento, poda y riego para hogares.', 3500, [
                'Mantenimiento general', 'Poda de árboles', 'Sistemas de riego',
            ]],
            ['Empresarial', 'Cuidado integral para empresas e instituciones.', 8000, [
                'Diseño de jardines', 'Paisajismo', 'Mantenimiento general', 'Poda de árboles',
            ]],
        ];

        foreach ($datosPaquetes as [$nombre, $descripcion, $precio, $incluidos]) {
            $paquete = Paquete::updateOrCreate(
                ['nombre' => $nombre],
                [
                    'descripcion' => $descripcion,
                    'precio'      => $precio,
                    'estado'      => 'activo',
                ]
            );

            $paquete->servicios()->sync(
                array_map(fn ($n) => $servicios[$n]->id, $incluidos)
            );
        }
    }
}