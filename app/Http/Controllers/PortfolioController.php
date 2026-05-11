<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function index()
    {
        $personalInfo = [
            'nombre' => 'Juan Manuel Delgado Alfaro',
            'titulo' => 'Ingeniero de Sistemas | Analista de Datos',
            'ubicacion' => 'Chimbote, Perú',
            'telefono' => '920076568',
            'email' => 'jdelgadoal@cip.org.pe',
            'linkedin' => 'linkedin.com/in/jmdelgado0612',
            'cip' => '388379 (Habilitado)',
            'resumen' => 'Ingeniero de Sistemas titulado, colegiado y habilitado, con más de 4 años de experiencia en análisis de datos, gestión de información y digitalización de procesos en el sector público y privado.'
        ];
        
        $experiencias = [
            [
                'cargo' => 'Jefe (E) de Seguridad Ciudadana',
                'empresa' => 'Municipalidad Distrital de Santa',
                'fecha' => 'Ene 2026 – Mar 2026',
                'responsabilidades' => [
                    'Supervisé la gestión operativa y análisis de información del área de seguridad ciudadana',
                    'Coordiné acciones interinstitucionales para el control de incidencias',
                    'Implementé herramientas digitales para el monitoreo de actividades'
                ],
                'logros' => [
                    'Optimicé el registro de incidencias mejorando la disponibilidad de información',
                    'Fortalecí el control operativo mediante el uso de reportes estructurados'
                ]
            ],
            [
                'cargo' => 'Asistente Administrativo',
                'empresa' => 'Municipalidad Distrital de Santa',
                'fecha' => 'Ago 2024 – Ene 2026',
                'responsabilidades' => [
                    'Gestioné bases de datos y registros administrativos',
                    'Elaboré reportes automatizados en Excel',
                    'Apoyé en la digitalización de procesos documentarios'
                ],
                'logros' => [
                    'Automaticé reportes reduciendo tiempos de procesamiento',
                    'Mejoré el acceso a información mediante organización digital estructurada'
                ]
            ],
            [
                'cargo' => 'Asistente Técnico',
                'empresa' => 'Municipalidad Distrital de Santa',
                'fecha' => 'Ene 2023 – Jul 2024',
                'responsabilidades' => [
                    'Brindé soporte técnico y mantenimiento preventivo',
                    'Gestioné incidencias técnicas y soporte a usuarios',
                    'Apoyé en el uso de sistemas internos'
                ],
                'logros' => [
                    'Reduje fallas técnicas mediante mantenimiento preventivo continuo',
                    'Mejoré la operatividad de equipos institucionales'
                ]
            ],
            [
                'cargo' => 'Analista de Datos',
                'empresa' => 'Grupo ZEVAOT Inversiones S.A.C.',
                'fecha' => 'Dic 2021 – Dic 2022',
                'responsabilidades' => [
                    'Analicé y procesé datos para la toma de decisiones',
                    'Elaboré dashboards y reportes en Excel',
                    'Realicé limpieza y validación de datos'
                ],
                'logros' => [
                    'Optimicé reportes reduciendo tiempos de análisis',
                    'Mejoré la calidad de datos para decisiones empresariales'
                ]
            ]
        ];
        
        // Nuevas habilidades organizadas por categorías
        $habilidades = [
            'ofimatica' => [
                'titulo' => 'Suite Microsoft Office',
                'icono' => 'fas fa-file-alt',
                'items' => [
                    ['nombre' => 'Microsoft Excel', 'nivel' => 'Intermedio', 'porcentaje' => 70, 'icono' => 'fas fa-table', 'color' => 'text-green-600'],
                    ['nombre' => 'Microsoft Word', 'nivel' => 'Intermedio', 'porcentaje' => 65, 'icono' => 'fas fa-file-word', 'color' => 'text-blue-600'],
                    ['nombre' => 'Microsoft PowerPoint', 'nivel' => 'Intermedio', 'porcentaje' => 65, 'icono' => 'fas fa-chalkboard', 'color' => 'text-red-600']
                ]
            ],
            'diagramacion' => [
                'titulo' => 'Diagramación y Documentación',
                'icono' => 'fas fa-project-diagram',
                'items' => [
                    ['nombre' => 'Microsoft Visio', 'nivel' => 'Básico-Intermedio', 'porcentaje' => 55, 'icono' => 'fas fa-draw-polygon', 'color' => 'text-purple-600'],
                    ['nombre' => 'Power BI', 'nivel' => 'Intermedio', 'porcentaje' => 70, 'icono' => 'fas fa-chart-line', 'color' => 'text-yellow-600']
                ]
            ],
            'edicion' => [
                'titulo' => 'Edición y Multimedia',
                'icono' => 'fas fa-video',
                'items' => [
                    ['nombre' => 'Adobe Photoshop', 'nivel' => 'Básico', 'porcentaje' => 40, 'icono' => 'fas fa-paint-brush', 'color' => 'text-blue-500'],
                    ['nombre' => 'Filmora X', 'nivel' => 'Intermedio', 'porcentaje' => 65, 'icono' => 'fas fa-film', 'color' => 'text-pink-600']
                ]
            ],
            'editores' => [
                'titulo' => 'Editores de Código',
                'icono' => 'fas fa-code',
                'items' => [
                    ['nombre' => 'Sublime Text 3', 'nivel' => 'Intermedio', 'porcentaje' => 60, 'icono' => 'fas fa-code', 'color' => 'text-orange-600'],
                    ['nombre' => 'Visual Studio Code', 'nivel' => 'Intermedio', 'porcentaje' => 75, 'icono' => 'fas fa-laptop-code', 'color' => 'text-blue-600'],
                    ['nombre' => 'NetBeans', 'nivel' => 'Intermedio', 'porcentaje' => 65, 'icono' => 'fab fa-java', 'color' => 'text-red-600']
                ]
            ],
            'basedatos' => [
                'titulo' => 'Gestores de Base de Datos',
                'icono' => 'fas fa-database',
                'items' => [
                    ['nombre' => 'SQL Server 2014', 'nivel' => 'Intermedio', 'porcentaje' => 70, 'icono' => 'fas fa-database', 'color' => 'text-red-700'],
                    ['nombre' => 'MySQL (XAMPP)', 'nivel' => 'Intermedio', 'porcentaje' => 70, 'icono' => 'fas fa-database', 'color' => 'text-blue-600'],
                    ['nombre' => 'Oracle v11', 'nivel' => 'Intermedio', 'porcentaje' => 65, 'icono' => 'fas fa-database', 'color' => 'text-red-600']
                ]
            ]
        ];
        
        $proyectos = [
            [
                'titulo' => 'Sistema de Gestión de Incidencias',
                'desc' => 'Plataforma web completa para registro, seguimiento y reporte de incidencias municipales con dashboards en tiempo real.',
                'tecnologias' => ['Laravel', 'MySQL', 'Bootstrap', 'JavaScript', 'Chart.js'],
                'logros' => 'Reducción del 60% en tiempos de respuesta',
                'imagen' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&h=600&fit=crop',
                'url' => '#'
            ],
            [
                'titulo' => 'Dashboard de Análisis Municipal',
                'desc' => 'Sistema de Business Intelligence para visualización de datos y toma de decisiones estratégicas.',
                'tecnologias' => ['Power BI', 'SQL Server', 'DAX', 'Python'],
                'logros' => '40% mejora en eficiencia operativa',
                'imagen' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&h=600&fit=crop',
                'url' => '#'
            ],
            [
                'titulo' => 'Portal de Transparencia Digital',
                'desc' => 'Plataforma de gestión documental y acceso a información pública con búsqueda avanzada.',
                'tecnologias' => ['PHP', 'MySQL', 'Tailwind CSS', 'Alpine.js'],
                'logros' => '100% digitalización de procesos',
                'imagen' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&h=600&fit=crop',
                'url' => '#'
            ]
        ];
        
        $certificaciones = [
            [
                'nombre' => 'Desarrollo Front-End',
                'fecha_inicio' => '01/03/2026',
                'fecha_fin' => '06/04/2026',
                'horas' => 30,
                'icono' => 'fab fa-html5',
                'color' => 'text-orange-600'
            ],
            [
                'nombre' => 'Desarrollo Back-End',
                'fecha_inicio' => '01/03/2026',
                'fecha_fin' => '06/04/2026',
                'horas' => 30,
                'icono' => 'fab fa-php',
                'color' => 'text-blue-600'
            ],
            [
                'nombre' => 'Introducción a POWER BI',
                'fecha_inicio' => '06/04/2026',
                'fecha_fin' => '06/04/2026',
                'horas' => 3,
                'icono' => 'fas fa-chart-line',
                'color' => 'text-yellow-600'
            ],
            [
                'nombre' => 'Word Intermedio',
                'fecha_inicio' => '06/04/2026',
                'fecha_fin' => '06/04/2026',
                'horas' => 15,
                'icono' => 'fas fa-file-word',
                'color' => 'text-blue-500'
            ],
            [
                'nombre' => 'Excel Intermedio',
                'fecha_inicio' => '06/04/2026',
                'fecha_fin' => '06/04/2026',
                'horas' => 20,
                'icono' => 'fas fa-file-excel',
                'color' => 'text-green-600'
            ],
            [
                'nombre' => 'PowerPoint Intermedio',
                'fecha_inicio' => '06/04/2026',
                'fecha_fin' => '06/04/2026',
                'horas' => 13,
                'icono' => 'fas fa-chalkboard',
                'color' => 'text-red-600'
            ],
            [
                'nombre' => 'Ofimática Aplicada a la Educación',
                'fecha_inicio' => '01/11/2022',
                'fecha_fin' => '16/12/2022',
                'horas' => 120,
                'icono' => 'fas fa-laptop-code',
                'color' => 'text-purple-600'
            ]
        ];
        
        $educacion = 'Ingeniero de Sistemas - Universidad Católica Los Ángeles de Chimbote';
        
        return view('portfolio.index', compact('personalInfo', 'experiencias', 'habilidades', 'proyectos', 'certificaciones', 'educacion'));
    }
}