<?php

namespace Hexatex\LaravelUser\Tests\Unit\User;

use Hexatex\LaravelUser\User\User;
use Hexatex\LaravelUser\Factories\UserFactory;
use Hexatex\LaravelUser\Tests\TestCase;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
use \Mockery;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function testUserTableExists()
    {
        // Act & Assert
        $this->assertTrue(Schema::hasTable('users'));
    }

    public function testUserTableExistsWithCorrectColumns()
    {
        // Act
        $tableColumns = Schema::getColumnListing('users');

        // Assert
        $expectedColumns = [
            'id',
            'name',
            'email',
            'email_verified_at',
            'password',
            'remember_token',
            'created_at',
            'updated_at',
        ];

        foreach ($expectedColumns as $column) {
            $this->assertContains($column, $tableColumns);
        }
    }

    public function testFillableAttributes()
    {
        // Arrange
        $user = new User();

        // Act
        $fillableAttributes = $user->getFillable();

        // Assert
        $expectedFillable = [
            'name',
            'email',
        ];
        $this->assertEquals($expectedFillable, $fillableAttributes);
    }

    public function testHiddenAttributes()
    {
        // Arrange
        $user = new User();

        // Act
        $hiddenAttributes = $user->getHidden();

        // Assert
        $expectedHidden = [
            'password',
            'remember_token',
        ];
        $this->assertEquals($expectedHidden, $hiddenAttributes);
    }

    public function testCastsAttributes()
    {
        // Arrange
        $user = new User();

        // Act
        $castsAttributes = $user->getCasts();

        // Assert
        $expectedCasts = [
            'email_verified_at' => 'datetime',
        ];
        $this->assertEquals($expectedCasts, $castsAttributes);
    }

    public function testCreateUser()
    {
        // Arrange
        $fill = [
            'name' => 'test-name',
            'email' => 'test-email@test.test',
        ];
        $user = $this->makeUser($fill);

        // Act
        $user->save();

        // Assert
        $this->assertNotNull($user);
        $this->assertEquals('test-name', $user->name);
        $this->assertEquals('test-email@test.test', $user->email);
        $this->assertInstanceOf(User::class, $user);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function testUpdateUser()
    {
        // Arrange
        $fill = [
            'name' => 'test-name',
            'email' => 'test-email@test.test',
        ];
        $user = $this->makeUser($fill);
        $user->save();

        $updatedData = [
            'name' => 'updated-test-name',
            'email' => 'updated-test-email@test.test',
        ];

        // Act
        $user->update($updatedData);

        // Assert
        $this->assertEquals('updated-test-name', $user->name);
        $this->assertEquals('updated-test-email@test.test', $user->email);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function testDeleteUser()
    {
        // Arrange
        $fill = [
            'name' => 'test-name',
            'email' => 'test-email@test.test',
        ];
        $user = $this->makeUser($fill);
        $user->save();

        // Act
        $user->delete();

        // Assert
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /*
     * Protected Methods
     */
    protected function makeUser(array $fill = [])
    {
        $user = new User($fill);
        $user->email_verified_at = Carbon::yesterday();
        $user->password = 'test-password';
        $user->remember_token = 'test-remember_token';

        return $user;
    }
}
