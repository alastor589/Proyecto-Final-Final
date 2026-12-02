<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            ['name' => 'Carla Consuelo Balanzar Ponce', 'email' => 'carla@pixu.com'],
            ['name' => 'Cesar Orlando Bautista Castillo', 'email' => 'cesar@pixu.com'],
            ['name' => 'Jocelyn Crisostomo Gonzalez', 'email' => 'jocelyn@pixu.com'],
        ];

        foreach ($admins as $admin) {
            User::create([
                'name' => $admin['name'],
                'email' => $admin['email'],
                'password' => Hash::make('pixu2026'),
                'role' => 'admin',
            ]);
        }

        $services = [
            ['category' => 'Diseño y Desarrollo Web', 'name' => 'Sitio Web Informativo', 'price' => 6500, 'description' => 'Creación de sitio web profesional con interfaz y diseño que cumple con UIX, adaptado a celular, tablet y computadora.', 'image' => 'imagenes/web.jpg'],
            ['category' => 'Diseño y Desarrollo Web', 'name' => 'Tienda en Línea', 'price' => 14000, 'description' => 'Catálogo de productos, carrito de compras y pagos en línea para que tu negocio venda las 24 horas.', 'image' => 'imagenes/web.jpg'],
            ['category' => 'Diseño y Desarrollo Web', 'name' => 'Diseño UI/UX y Prototipo', 'price' => 4500, 'description' => 'Diseño de la interfaz y la experiencia de usuario de tu sitio o sistema, con prototipo para validar antes de programar.', 'image' => 'imagenes/web.jpg'],
            ['category' => 'Diseño y Desarrollo Web', 'name' => 'Digitalización de Procesos', 'price' => 8500, 'description' => 'Convertimos formularios, solicitudes y trámites de tu negocio en flujos digitales fáciles de usar y de consultar.', 'image' => 'imagenes/web.jpg'],
            ['category' => 'Cableado y Redes', 'name' => 'Cableado Estructurado de Oficina', 'price' => 7500, 'description' => 'Instalación de cableado de red con la garantía de una buena conectividad, ordenado, etiquetado y listo para trabajar.', 'image' => 'imagenes/redes.jpg'],
            ['category' => 'Cableado y Redes', 'name' => 'Red WiFi Empresarial', 'price' => 4800, 'description' => 'Configuración de red inalámbrica con buena cobertura y acceso organizado para tu equipo y tus visitas.', 'image' => 'imagenes/redes.jpg'],
            ['category' => 'Cableado y Redes', 'name' => 'Rack y Organización de Cableado', 'price' => 5500, 'description' => 'Montaje y orden de tu cuarto de comunicaciones: rack, patch panel y cableado limpio para facilitar el mantenimiento.', 'image' => 'imagenes/redes.jpg'],
            ['category' => 'Cableado y Redes', 'name' => 'Diagnóstico de Red', 'price' => 2500, 'description' => 'Revisamos el estado de tu red, detectamos fallas de conectividad y te entregamos recomendaciones claras.', 'image' => 'imagenes/redes.jpg'],
            ['category' => 'Software para Oficinas', 'name' => 'Sistema de Gestión de Clientes', 'price' => 12000, 'description' => 'Registra y consulta empresas, contactos, teléfonos y correos en un solo sistema, con altas, cambios y bajas.', 'image' => 'imagenes/software.jpg'],
            ['category' => 'Software para Oficinas', 'name' => 'Control de Inventario de Equipos', 'price' => 9500, 'description' => 'Lleva el control de los equipos y recursos de tu oficina para saber qué tienes, dónde está y quién lo usa.', 'image' => 'imagenes/software.jpg'],
            ['category' => 'Software para Oficinas', 'name' => 'Contratos y Facturación', 'price' => 11000, 'description' => 'Automatiza el seguimiento de contratos de soporte y la facturación para tener tu administración al día.', 'image' => 'imagenes/software.jpg'],
            ['category' => 'Software para Oficinas', 'name' => 'Sistema a la Medida', 'price' => 18000, 'description' => 'Sistema de gestión diseñado para automatizar los procesos diarios de tu oficina según tus necesidades.', 'image' => 'imagenes/software.jpg'],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }
    }
}