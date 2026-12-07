<?php

declare(strict_types=1);

namespace Tests\Unit\Actions;

use App\Actions\CreateUserTokenAction;
use App\Enums\TokenAbility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use ReflectionMethod;
use Tests\TestCase;

class CreateUserTokenActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_abilities_parameter_has_no_wildcard_default_and_rejects_empty_list(): void
    {
        $method = new ReflectionMethod(CreateUserTokenAction::class, 'execute');
        $abilitiesParam = $method->getParameters()[2];

        $this->assertSame('abilities', $abilitiesParam->getName());
        $this->assertFalse($abilitiesParam->isOptional(), 'CreateUserTokenAction::execute() no debe permitir wildcard por defecto en $abilities.');

        $user = User::factory()->create();

        $this->expectException(InvalidArgumentException::class);
        app(CreateUserTokenAction::class)->execute($user, 'Token vacío', []);
    }

    public function test_creates_token_with_explicit_abilities(): void
    {
        $user = User::factory()->create();

        $token = app(CreateUserTokenAction::class)->execute(
            user: $user,
            name: 'CLI Sync',
            abilities: [TokenAbility::ContentRead->value],
        );

        $this->assertSame([TokenAbility::ContentRead->value], $token->accessToken->abilities);
    }
}
