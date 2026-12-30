<?php

namespace Tests\Feature;

use App\Support\UserManual\UserManualIndex;
use Tests\TestCase;

class UserManualResolverTest extends TestCase
{
    /**
     * @dataProvider routeMappings
     */
    public function test_route_names_resolve_to_their_manual_pages(string $routeName, string $expectedId): void
    {
        $index = new UserManualIndex;

        $this->assertSame($expectedId, $index->resolveIdForContext($routeName, null));
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function routeMappings(): array
    {
        return [
            'dashboard' => ['voyager.dashboard', 'centinela-dashboard'],
            'dashboard detail' => ['centinela.dashboard.detail', 'centinela-dashboard'],
            'comges index' => ['voyager.compromisos.index', 'comges'],
            'comges indicator' => ['voyager.indicadores-comges.show', 'comges'],
            'comges evaluation' => ['voyager.evaluaciones-comges.edit', 'comges-carga'],
            'comges verification media' => ['voyager.medios-verificacion.create', 'comges-carga'],
            'comges mass results' => ['comges.carga-masiva-resultados.index', 'comges-carga'],
            'comges verification download' => ['descargar-verificables-comges', 'comges-carga'],
            'comges evaluation download' => ['descarga-evaluaciones-comges', 'comges-carga'],
            'comges actions' => ['voyager.acciones.index', 'comges-configuracion'],
            'comges cuts' => ['voyager.cortes-comges.index', 'comges-configuracion'],
            'global cuts' => ['voyager.cortes.index', 'comges-configuracion'],
            'comges sensitivity tables' => ['voyager.tablas-sensibilidad-comges.index', 'comges-configuracion'],
            'comges sensitivity dependencies' => ['voyager.com-sensitivity-dependencies.index', 'comges-configuracion'],
            'comges visualizations' => ['voyager.visualizaciones.index', 'comges-configuracion'],
            'comges indicator settings' => ['voyager.configurar-indicador-comges.index', 'comges-configuracion'],
            'comges indicator type settings' => ['voyager.configurar-tipo-indicador.index', 'comges-configuracion'],
            'comges indicator configure' => ['configurar-indicador-comges.upsert', 'comges-configuracion'],
            'comges enable goal' => ['habilitar-meta-comges', 'comges-configuracion'],
            'metas index' => ['metas.instrument.index', 'metas-consulta'],
            'metas indicator' => ['metas.instrument.indicators.show', 'metas-consulta'],
            'metas performance' => ['metas.instrument.indicators.desempeno', 'metas-consulta'],
            'metas establishment results' => ['metas.instrument.establishment.results', 'metas-consulta'],
            'metas load' => ['metas.instrument.indicador.carga', 'metas-carga'],
            'metas unit' => ['metas.instrument.indicador.showUnit', 'metas-carga'],
            'metas appeal attachment' => ['metas.instrument.appeal.attachment.download', 'metas-carga'],
            'metas configure establishments' => ['metas.instrument.establishments.configure', 'metas-configuracion'],
            'metas configure establishment indicators' => ['metas.instrument.establishments.indicators', 'metas-configuracion'],
            'metas edit indicator' => ['metas.instrument.indicators.edit', 'metas-configuracion'],
            'metas create indicator' => ['metas.instrument.indicators.create', 'metas-configuracion'],
            'establishments' => ['voyager.establecimientos.show', 'establecimientos'],
            'establishments panel' => ['establecimientos.panel', 'establecimientos'],
            'support inbox' => ['centinela.support.index', 'soporte'],
            'support create' => ['centinela.support.create', 'soporte'],
            'support receivers' => ['centinela.support.receivers.index', 'soporte'],
            'users' => ['voyager.users.edit', 'usuarios-roles'],
            'roles' => ['voyager.roles.index', 'usuarios-roles'],
            'years' => ['voyager.year.edit', 'parametrizacion'],
            'indicator scopes' => ['voyager.ambitos-indicadores.index', 'parametrizacion'],
            'metas units' => ['voyager.unidades-metas.index', 'parametrizacion'],
            'indicator types' => ['voyager.instrumentos-evaluacion.index', 'admin-catalogos'],
            'health services' => ['voyager.servicios-de-salud.index', 'admin-catalogos'],
            'service modules' => ['voyager.modulos-por-servicio.index', 'admin-catalogos'],
            'settings' => ['voyager.settings.index', 'configuracion-plataforma'],
            'public panels index' => ['centinela.admin.paneles-publicos', 'paneles-publicos'],
            'public panels edit' => ['centinela.admin.paneles-publicos.edit', 'paneles-publicos'],
            'messaging' => ['centinela.admin.mensajeria', 'mensajeria'],
            'profile' => ['voyager.profile', 'perfil'],
            'documents' => ['voyager.documentos.index', 'documentos'],
            'menu builder' => ['voyager.menus.index', 'herramientas-avanzadas'],
            'bread' => ['voyager.bread.index', 'herramientas-avanzadas'],
            'database tool' => ['voyager.database.index', 'herramientas-avanzadas'],
            'compass' => ['voyager.compass.index', 'herramientas-avanzadas'],
            'media manager' => ['voyager.media.index', 'herramientas-avanzadas'],
            'local instruments' => ['voyager.instrumentos-locales.index', 'herramientas-avanzadas'],
            'instrument tabs' => ['voyager.pestanas-instrumentos.index', 'herramientas-avanzadas'],
            'about' => ['acerca-de.index', 'acerca-de-centinela'],
            'about releases' => ['acerca-de.releases', 'acerca-de-centinela'],
            'adp' => ['adp.instrument.index', 'adp-en-pausa'],
        ];
    }

    public function test_unknown_routes_fall_back_to_general(): void
    {
        $index = new UserManualIndex;

        $this->assertSame('general', $index->resolveIdForContext('ruta.desconocida', null));
        $this->assertSame('general', $index->resolveIdForContext(null, '/admin/ruta-sin-ficha'));
    }

    public function test_about_path_without_a_route_name_resolves_to_about(): void
    {
        $index = new UserManualIndex;

        $this->assertSame(
            'acerca-de-centinela',
            $index->resolveIdForContext(null, '/admin/acerca-de/ciclo'),
        );
    }

    public function test_route_name_is_used_before_the_current_path(): void
    {
        $index = new UserManualIndex;

        $this->assertSame(
            'centinela-dashboard',
            $index->resolveIdForContext('voyager.dashboard', '/admin/compromisos'),
        );
    }
}
