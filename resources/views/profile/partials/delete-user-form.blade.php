
<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-red-600">
            Excluir Conta
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Uma vez excluída, sua conta e todos os seus contatos serão removidos permanentemente.
            Essa ação não poderá ser desfeita.
        </p>
    </header>

    <!-- Botão que abre o modal -->
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        Excluir Minha Conta
    </x-danger-button>

    <!-- Modal de confirmação -->
    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable
    >
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-gray-900">
                Tem certeza de que deseja excluir sua conta?
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Todos os seus dados e contatos serão removidos permanentemente.
                Digite sua senha para confirmar a exclusão da conta.
            </p>

            <!-- Senha de confirmação -->
            <div class="mt-6">
                <x-input-label
                    for="password"
                    value="Senha"
                    class="sr-only"
                />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="Digite sua senha"
                />

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"
                />
            </div>

            <!-- Botões do modal -->
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancelar
                </x-secondary-button>

                <x-danger-button>
                    Confirmar Exclusão
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
