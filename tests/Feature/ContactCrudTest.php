<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_open_the_edit_form(): void
    {
        $user = User::factory()->create(['active' => true]);
        $contact = $user->contacts()->create([
            'name' => 'Ana Silva',
            'phone' => '(11) 99999-1111',
            'email' => 'ana@example.com',
            'type' => 'Pessoal',
            'notes' => 'Contato pessoal',
        ]);

        $response = $this->actingAs($user)->get(route('contacts.edit', $contact));

        $response
            ->assertOk()
            ->assertSee('Ana Silva')
            ->assertSee('ana@example.com');
    }

    public function test_owner_can_update_a_contact(): void
    {
        $user = User::factory()->create(['active' => true]);
        $contact = $user->contacts()->create([
            'name' => 'Ana Silva',
            'phone' => '(11) 99999-1111',
            'email' => 'ana@example.com',
            'type' => 'Pessoal',
            'notes' => 'Antes',
        ]);

        $response = $this->actingAs($user)->patch(route('contacts.update', $contact), [
            'name' => 'Ana Souza',
            'phone' => '(11) 98888-2222',
            'email' => 'ana.souza@example.com',
            'type' => 'Trabalho',
            'notes' => 'Atualizada',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('contacts.index'))
            ->assertSessionHas('update', 'Contato atualizado com sucesso!');

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'Ana Souza',
            'phone' => '(11) 98888-2222',
            'email' => 'ana.souza@example.com',
            'type' => 'Trabalho',
            'notes' => 'Atualizada',
        ]);
    }

    public function test_owner_can_delete_a_contact(): void
    {
        $user = User::factory()->create(['active' => true]);
        $contact = $user->contacts()->create([
            'name' => 'Ana Silva',
            'phone' => '(11) 99999-1111',
            'email' => 'ana@example.com',
            'type' => 'Pessoal',
        ]);

        $response = $this->actingAs($user)->delete(route('contacts.destroy', $contact));

        $response
            ->assertRedirect(route('contacts.index'))
            ->assertSessionHas('delete', 'Contato removido com sucesso!');

        $this->assertModelMissing($contact);
    }

    public function test_user_cannot_edit_another_users_contact(): void
    {
        $owner = User::factory()->create(['active' => true]);
        $otherUser = User::factory()->create(['active' => true]);
        $contact = $owner->contacts()->create([
            'name' => 'Contato Privado',
            'phone' => '(11) 97777-1111',
            'email' => 'privado@example.com',
            'type' => 'Pessoal',
        ]);

        $editResponse = $this->actingAs($otherUser)->get(route('contacts.edit', $contact));
        $updateResponse = $this->actingAs($otherUser)->patch(route('contacts.update', $contact), [
            'name' => 'Alterado indevidamente',
            'phone' => '(11) 90000-0000',
            'email' => 'alterado@example.com',
            'type' => 'Outros',
            'notes' => null,
        ]);
        $deleteResponse = $this->actingAs($otherUser)->delete(route('contacts.destroy', $contact));

        $editResponse->assertForbidden();
        $updateResponse->assertForbidden();
        $deleteResponse->assertForbidden();
        $this->assertModelExists($contact);
        $this->assertSame('Contato Privado', $contact->fresh()->name);
    }
}
