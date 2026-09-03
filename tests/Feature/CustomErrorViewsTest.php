<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomErrorViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_404_error_view_renders_properly(): void
    {
        $response = $this->get('/non-existent-corporate-page-12345');

        $response->assertStatus(404);
        $response->assertSee('404');
        $response->assertSee('Página No Encontrada');
        $response->assertSee('Nolascorent');
        $response->assertSee('Incident Audit ID');
        $response->assertSee('██╗  ██╗ █████╗', false);
    }

    public function test_403_error_view_renders_properly(): void
    {
        $view = $this->view('errors.403');

        $view->assertSee('403');
        $view->assertSee('Acceso Denegado');
        $view->assertSee('Access Denied');
        $view->assertSee('Incident Audit ID');
    }

    public function test_500_error_view_renders_properly(): void
    {
        $view = $this->view('errors.500');

        $view->assertSee('500');
        $view->assertSee('Error Interno del Servidor');
        $view->assertSee('Internal Server Error');
    }

    public function test_401_error_view_renders_properly(): void
    {
        $view = $this->view('errors.401');

        $view->assertSee('401');
        $view->assertSee('Autenticación Requerida');
        $view->assertSee('Authentication Required');
    }

    public function test_419_error_view_renders_properly(): void
    {
        $view = $this->view('errors.419');

        $view->assertSee('419');
        $view->assertSee('Sesión de Seguridad Expirada');
        $view->assertSee('Security Session Expired');
    }

    public function test_429_error_view_renders_properly(): void
    {
        $view = $this->view('errors.429');

        $view->assertSee('429');
        $view->assertSee('Límite de Solicitudes Excedido');
        $view->assertSee('Too Many Requests');
    }

    public function test_503_error_view_renders_properly(): void
    {
        $view = $this->view('errors.503');

        $view->assertSee('503');
        $view->assertSee('Plataforma en Mantenimiento');
        $view->assertSee('Scheduled Platform Maintenance');
    }
}
