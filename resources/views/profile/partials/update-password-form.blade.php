
<section>
    <header>
        <h2 class="text-lg font-bold text-gray-900">
            Segurança da Conta
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Utilize uma senha longa e segura para proteger sua conta.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <!-- Senha atual -->
        <div>
            <x-input-label
                for="update_password_current_password"
                value="Senha Atual"
            />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
                placeholder="Digite sua senha atual"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        <!-- Nova senha -->
        <div>
            <x-input-label
                for="update_password_password"
                value="Nova Senha"
            />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                placeholder="Digite sua nova senha"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Confirmar senha -->
        <div>
            <x-input-label
                for="update_password_password_confirmation"
                value="Confirmar Senha"
            />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                placeholder="Digite novamente sua nova senha"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <!-- Botão -->
        <div class="flex items-center gap-4">
            <button
                type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl shadow-lg transform transition-all duration-300 hover:scale-105 active:scale-95 uppercase text-xs tracking-widest"
            >
                Atualizar Senha
            </button>
        </div>
    </form>
</section>
