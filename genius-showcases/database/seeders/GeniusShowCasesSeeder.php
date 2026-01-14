<?php

namespace Database\Seeders;

use App\Models\{
    Project,
    Feature,
    Milestone,
    Demo,
    OpenQuestion,
    UpdateLog,
    ProjectSection
};
use Illuminate\Database\Seeder;

class GeniusShowCasesSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Project
        $project = Project::create([
            'slug' => 'genius-order',
            'name' => 'Genius Order',
            'tagline' => 'Ecommerce construido como producto en evolución',
            'description' => <<<TEXT
Genius Order es una plataforma de ecommerce pensada para construir un flujo de compra sólido,
operable y escalable desde el primer momento.

El objetivo no es solo vender, sino ofrecer una base técnica clara que permita crecer
en funcionalidades, integraciones y control operativo.
TEXT,
            'status' => 'building',
            'progress' => 38,
            'version' => '0.3.0',
            'visibility' => 'public',
            'contributors' => [
                'juan@genius.dev'
            ],
        ]);

        // 2) Milestones (Hitos)
        Milestone::insert([
            [
                'project_id' => $project->id,
                'title' => 'Checkout funcional (sin pagos)',
                'description' => 'Flujo completo desde carrito hasta confirmación del pedido.',
                'status' => 'in_progress',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'project_id' => $project->id,
                'title' => 'Integración de pagos',
                'description' => 'Primer proveedor de pago integrado con confirmaciones seguras.',
                'status' => 'planned',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'project_id' => $project->id,
                'title' => 'Gestión de pedidos en admin',
                'description' => 'Panel mínimo para gestionar pedidos y estados.',
                'status' => 'planned',
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3) Features
        Feature::insert([
            [
                'project_id' => $project->id,
                'title' => 'Carrito persistente',
                'description' => 'El carrito se mantiene entre sesiones y dispositivos.',
                'status' => 'done',
                'modules' => json_encode(['cart']),
                'impact' => 'Reduce abandono del carrito',
                'is_featured' => true,
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'project_id' => $project->id,
                'title' => 'Checkout paso a paso',
                'description' => 'Checkout dividido en pasos claros con validaciones progresivas.',
                'status' => 'building',
                'modules' => json_encode(['checkout']),
                'impact' => 'Mejora comprensión y reduce errores',
                'is_featured' => true,
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'project_id' => $project->id,
                'title' => 'Panel de pedidos (admin)',
                'description' => 'Vista simple para revisar pedidos y cambiar estados.',
                'status' => 'planned',
                'modules' => json_encode(['admin']),
                'impact' => 'Facilita la operación diaria',
                'is_featured' => false,
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4) Demos
        Demo::insert([
            [
                'project_id' => $project->id,
                'type' => 'video',
                'title' => 'Flujo de carrito',
                'url' => 'https://example.com/demo-carrito',
                'description' => 'Añadir productos, modificar cantidades y persistencia.',
                'status' => 'published',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'project_id' => $project->id,
                'type' => 'video',
                'title' => 'Checkout inicial',
                'url' => 'https://example.com/demo-checkout',
                'description' => 'Primer flujo del checkout sin pagos reales.',
                'status' => 'draft',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 5) Open Questions (Debate)
        OpenQuestion::insert([
            [
                'project_id' => $project->id,
                'question' => '¿Reservar stock en carrito o solo en pago confirmado?',
                'context' => 'Busco equilibrio entre evitar overselling y no bloquear stock innecesariamente.',
                'status' => 'open',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'project_id' => $project->id,
                'question' => '¿Checkout en un solo paso o multi-step?',
                'context' => 'Evaluando fricción vs control de validaciones.',
                'status' => 'open',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 6) Update Logs
        UpdateLog::insert([
            [
                'project_id' => $project->id,
                'type' => 'progress',
                'title' => 'Avance en carrito y persistencia',
                'content' => 'Se completa el flujo básico del carrito con persistencia.',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'project_id' => $project->id,
                'type' => 'decision',
                'title' => 'Separar checkout en pasos',
                'content' => 'Se decide implementar checkout multi-step para mejorar UX.',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
        ]);

        // 7) Project Sections (Infra / Arquitectura)
        ProjectSection::insert([
            [
                'project_id' => $project->id,
                'key' => 'infra',
                'title' => 'Infraestructura',
                'format' => 'markdown',
                'content' => <<<MD
**Stack actual:**
- Laravel (backend)
- Vue (frontend)
- MySQL
- Redis (previsto)
- VPS Linux + Nginx

**Entornos:**
- Local
- Staging (previsto)
- Producción (previsto)
MD,
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
