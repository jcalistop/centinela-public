<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Http\Middleware\Concerns\LimitsInputKeyBytes;
use App\Http\Middleware\ConvertEmptyStringsToNull;
use App\Http\Middleware\TrimStrings;
use App\Support\Validation\BoundedExponentValidator;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Http\Middleware\TransformsRequest;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LaravelBackportMitigationsTest extends TestCase
{
    #[DataProvider('transformMiddlewareProvider')]
    public function test_middleware_rechaza_claves_json_amplificadas(string $middlewareClass): void
    {
        $this->expectException(PostTooLargeException::class);

        (new $middlewareClass)->handle($this->amplifiedRequest(), fn () => null);
    }

    public function test_request_con_claves_json_amplificadas_responde_413(): void
    {
        $response = $this->call(
            'POST',
            '/csp-report',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            $this->amplifiedRequest()->getContent()
        );

        $response->assertStatus(413);
    }

    public function test_kernel_usa_los_middleware_mitigados(): void
    {
        $kernel = $this->app->make(Kernel::class);

        $this->assertTrue($kernel->hasMiddleware(TrimStrings::class));
        $this->assertTrue($kernel->hasMiddleware(ConvertEmptyStringsToNull::class));
    }

    public function test_middleware_conserva_la_transformacion_normal(): void
    {
        $request = new Request([
            'nombre' => '  Ana  ',
            'password' => '  secreto  ',
            'vacio' => '',
            'anidado' => ['valor' => ' x ', 'numero' => 3],
        ]);

        (new TrimStrings)->handle($request, fn () => null);
        (new ConvertEmptyStringsToNull)->handle($request, fn () => null);

        $this->assertSame([
            'nombre' => 'Ana',
            'password' => '  secreto  ',
            'vacio' => null,
            'anidado' => ['valor' => 'x', 'numero' => 3],
        ], $request->query->all());
    }

    public function test_limite_de_claves_se_reinicia_al_reutilizar_el_middleware(): void
    {
        $middleware = new class extends TransformsRequest
        {
            use LimitsInputKeyBytes;

            public function limitTo(int $bytes): void
            {
                $this->maxKeyBytes = $bytes;
            }
        };
        $middleware->limitTo(10);

        $middleware->handle(new Request(['1234567890' => 'a']), fn () => null);
        $middleware->handle(new Request(['1234567890' => 'a']), fn () => null);

        $this->expectException(PostTooLargeException::class);

        $middleware->handle(new Request(['12345678901' => 'a']), fn () => null);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    #[DataProvider('extremeExponentProvider')]
    public function test_validacion_rechaza_exponentes_extremos(array $data, string $rule): void
    {
        $validator = Validator::make($data, ['foo' => ['numeric', $rule]]);

        $this->assertInstanceOf(BoundedExponentValidator::class, $validator);
        $this->assertFalse($validator->passes());
    }

    /**
     * @param  array<string, mixed>  $data
     */
    #[DataProvider('validNumericProvider')]
    public function test_validacion_acepta_numeros_normales(array $data, string $rule): void
    {
        $this->assertTrue(Validator::make($data, ['foo' => ['numeric', $rule]])->passes());
    }

    /**
     * @return array<string, array{class-string}>
     */
    public static function transformMiddlewareProvider(): array
    {
        return [
            'trim' => [TrimStrings::class],
            'empty to null' => [ConvertEmptyStringsToNull::class],
        ];
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function extremeExponentProvider(): array
    {
        $cases = ['multiple_of' => [['foo' => '1e-100000000'], 'multiple_of:2']];

        foreach (['gt', 'gte', 'lt', 'lte'] as $rule) {
            $cases["{$rule} valor"] = [['foo' => '1e-100000000', 'bar' => 2], "{$rule}:bar"];
            $cases["{$rule} comparado"] = [['foo' => 2, 'bar' => ' 1E+100000000 '], "{$rule}:bar"];
        }

        return $cases;
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function validNumericProvider(): array
    {
        return [
            'multiple_of' => [['foo' => '4'], 'multiple_of:2'],
            'gt' => [['foo' => '3', 'bar' => '2'], 'gt:bar'],
            'gte' => [['foo' => '2e0', 'bar' => '2'], 'gte:bar'],
            'lt' => [['foo' => '1', 'bar' => '2'], 'lt:bar'],
            'lte' => [['foo' => '2', 'bar' => '2'], 'lte:bar'],
            'literal' => [['foo' => '5'], 'gt:2'],
        ];
    }

    private function amplifiedRequest(): Request
    {
        return Request::create('/', 'POST', [], [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            str_repeat('a', 400000) => array_fill(0, 100, ' value '),
        ]));
    }
}
