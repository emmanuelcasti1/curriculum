<?php

$lenguages = ["PHP", "Java", "Python", "C#"];
$frameWorks = ["Spring", ".Net", "Angular", "Laravel"];
$skills = ["Trabajo en equipo", "Responsabilidad", "Entusiasmo por los retos", "Disciplina", "Compromiso", "Aptitud"];
$aboutMe = "Ingeniero de sistemas con experiencia en desarrollo backend, microservicios y análisis
de datos. Especializado en Java, Spring Framework (Security, Boot, Cloud), PHP, Angular y bases de
datos relacionales/no relacionales. Destaco con soluciones escalables y de alta
calidad, con fuertes habilidades en resolución de problemas, trabajo en equipo y
soluciones bajo presión combinando conocimientos e investigación.
";

$name = "Emmanuel Castillo González";

$educacion = [
    ['anio' => '2022 - actualmente', 'institucion' => 'Universidad de Antioquia', 'titulo' => 'Ingeniería de sistemas'],
    ['anio' => '2020', 'institucion' => 'ITESA', 'titulo' => 'Técnico de sistemas'],
    ['anio' => '2020', 'institucion' => 'SENA', 'titulo' => 'Técnico de recursos humanos']
];

$experiencia = [
    [
        'cargo' => 'Desarrollo de aplicación',
        'empresa' => 'Freelancer',
        'periodo' => 'Mayo 2025 - Julio 2025',
        'descripcion' => 'Desarrollo de una arquitectura de microservicios utilizando Eureka Server como servicio de
registro y descubrimiento, facilitando la interacción eficiente entre los servicios. Para el consumo
de APIs, se integró OpenFeign, optimizando la comunicación entre microservicios. En los servicios
de mayor demanda, se utilizó Load Balancer para garantizar escalabilidad y alta disponibilidad.
Para asegurar la resiliencia del sistema frente a posibles fallos de comunicación, se empleó
Resilience4j con Circuit Breaker, permitiendo un manejo efectivo de errores. Como punto de
entrada unificado, se configuró una API Gateway, mejorando la seguridad y simplificando el
acceso a los servicios.
'
    ],
    [
        'cargo' => 'Desarrollador full-stack',
        'empresa' => 'Soluciones de cómputo tech trade',
        'periodo' => 'Enero 2023 - Diciembre 2024',
        'descripcion' => 'Desarrollé aplicaciones a la medida según los requerimientos del cliente, participando en todo el ciclo
de desarrollo de software. Trabajé de forma colaborativa con el equipo para definir las tecnologías más
adecuadas para cada proyecto, generalmente utilizando Spring Boot para el backend y Angular para el
frontend. Me enfoqué en construir soluciones escalables, mantenibles y alineadas con los objetivos del
negocio'
    ]
];
