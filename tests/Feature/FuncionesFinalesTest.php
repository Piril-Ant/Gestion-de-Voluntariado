<?php

namespace Tests\Feature;

use App\Mail\PostulacionActualizada;
use App\Models\Constancia;
use App\Models\Convocatoria;
use App\Models\PerfilOng;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FuncionesFinalesTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol): User
    {
        return User::factory()->create(['rol' => $rol]);
    }

    private function convocatoria(string $actividad = 'Limpieza de Parque'): Convocatoria
    {
        return Convocatoria::crear([
            'actividad' => $actividad,
            'ong' => 'Huanuco Verde',
            'descripcion' => null,
            'fecha' => '2027-01-10',
            'ubicacion' => 'Huanuco',
            'cupos' => 10,
        ]);
    }

    private function postulacion(User $voluntario, Convocatoria $convocatoria, string $estado): Postulacion
    {
        return Postulacion::forceCreate([
            'user_id' => $voluntario->id,
            'convocatoria_id' => $convocatoria->id,
            'estado' => $estado,
        ]);
    }

    public function test_coordinador_actualiza_convocatoria(): void
    {
        $convocatoria = $this->convocatoria();

        $this->actingAs($this->usuario('coordinador'))
            ->put(route('convocatoria.actualizar', $convocatoria), [
                'actividad' => 'Limpieza de Rio',
                'ong' => 'Huanuco Verde',
                'fecha' => '2027-02-01',
                'ubicacion' => 'Amarilis',
                'cupos' => 25,
            ])
            ->assertRedirect(route('convocatoria'));

        $this->assertDatabaseHas('convocatorias', ['id' => $convocatoria->id, 'actividad' => 'Limpieza de Rio', 'cupos' => 25]);
    }

    public function test_actualizar_con_campos_vacios_muestra_errores(): void
    {
        $convocatoria = $this->convocatoria();

        $this->actingAs($this->usuario('coordinador'))
            ->put(route('convocatoria.actualizar', $convocatoria), ['actividad' => ''])
            ->assertSessionHasErrors(['actividad', 'ong', 'fecha', 'ubicacion', 'cupos']);
    }

    public function test_coordinador_elimina_convocatoria_sin_aprobadas(): void
    {
        $convocatoria = $this->convocatoria();

        $this->actingAs($this->usuario('coordinador'))
            ->delete(route('convocatoria.eliminar', $convocatoria))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('convocatorias', ['id' => $convocatoria->id]);
    }

    public function test_no_se_elimina_convocatoria_con_postulaciones_aprobadas(): void
    {
        $convocatoria = $this->convocatoria();
        $this->postulacion($this->usuario('voluntario'), $convocatoria, 'aprobada');

        $this->actingAs($this->usuario('coordinador'))
            ->delete(route('convocatoria.eliminar', $convocatoria))
            ->assertSessionHasErrors('eliminar');

        $this->assertDatabaseHas('convocatorias', ['id' => $convocatoria->id]);
    }

    public function test_voluntario_no_accede_a_editar_convocatorias(): void
    {
        $convocatoria = $this->convocatoria();

        $this->actingAs($this->usuario('voluntario'))
            ->get(route('convocatoria.editar', $convocatoria))
            ->assertForbidden();
    }

    public function test_busqueda_filtra_por_texto(): void
    {
        $this->convocatoria('Limpieza de Parque');
        $this->convocatoria('Campana Medica');

        $this->actingAs($this->usuario('coordinador'))
            ->get(route('convocatoria', ['buscar' => 'Parque']))
            ->assertOk()
            ->assertSee('Limpieza de Parque')
            ->assertDontSee('Campana Medica');
    }

    public function test_cambiar_estado_envia_correo_al_voluntario(): void
    {
        Mail::fake();

        $postulacion = $this->postulacion($this->usuario('voluntario'), $this->convocatoria(), 'pendiente');

        $this->actingAs($this->usuario('coordinador'))
            ->patch(route('postulaciones.estado', $postulacion), ['estado' => 'aprobada'])
            ->assertSessionHas('status');

        Mail::assertSent(PostulacionActualizada::class);
    }

    public function test_coordinador_guarda_perfil_de_ong(): void
    {
        $coordinador = $this->usuario('coordinador');

        $this->actingAs($coordinador)
            ->post(route('ong.guardar'), [
                'nombre' => 'Huanuco Verde',
                'descripcion' => 'Cuidado del ambiente',
                'contacto' => 'contacto@huanucoverde.test',
                'sitio_web' => 'https://huanucoverde.test',
            ])
            ->assertSessionHas('status');

        $this->assertNotNull(PerfilOng::deUsuario($coordinador->id));
    }

    public function test_perfil_de_ong_rechaza_url_invalida(): void
    {
        $this->actingAs($this->usuario('coordinador'))
            ->post(route('ong.guardar'), [
                'nombre' => 'Huanuco Verde',
                'descripcion' => 'Cuidado del ambiente',
                'contacto' => 'contacto@huanucoverde.test',
                'sitio_web' => 'no-es-una-url',
            ])
            ->assertSessionHasErrors('sitio_web');
    }

    public function test_constancia_pdf_solo_para_su_dueno(): void
    {
        $dueno = $this->usuario('voluntario');
        $postulacion = $this->postulacion($dueno, $this->convocatoria(), 'aprobada');

        $constancia = Constancia::forceCreate([
            'postulacion_id' => $postulacion->id,
            'codigo' => 'CONST-00001-2026',
            'horas' => 4,
            'emitida_en' => '2026-12-02',
        ]);

        $this->actingAs($dueno)
            ->get(route('constancias.pdf', $constancia))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($this->usuario('voluntario'))
            ->get(route('constancias.pdf', $constancia))
            ->assertForbidden();
    }
}
