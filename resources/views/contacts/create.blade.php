
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('🆕 Novo Contato') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">

        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-2xl rounded-3xl p-8 border border-gray-100">

                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-800">
                        Informações do contato
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Preencha os dados abaixo para adicionar um novo contato à sua agenda.
                    </p>
                </div>

                <form action="{{ route('contacts.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="space-y-6">

                        <!-- Nome -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Nome Completo
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition-all"
                                placeholder="Nome do contato..."
                                required
                            >

                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telefone e Categoria -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Telefone
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3"
                                    placeholder="(00) 00000-0000"
                                    required
                                >

                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Categoria
                                </label>

                                <select
                                    name="type"
                                    class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3"
                                    required
                                >
                                    <option value="Pessoal" {{ old('type') == 'Pessoal' ? 'selected' : '' }}>
                                        Pessoal 🏠
                                    </option>

                                    <option value="Trabalho" {{ old('type') == 'Trabalho' ? 'selected' : '' }}>
                                        Trabalho 💼
                                    </option>

                                    <option value="Outros" {{ old('type') == 'Outros' ? 'selected' : '' }}>
                                        Outros 📍
                                    </option>
                                </select>

                                @error('type')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- E-mail -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                E-mail (Opcional)
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3"
                                placeholder="contato@email.com"
                            >

                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Foto -->
                        <div>
                            <label for="photo" class="block text-sm font-bold text-gray-700 mb-2">
                                Foto do contato (Opcional)
                            </label>

                            <input
                                type="file"
                                name="photo"
                                id="photo"
                                accept="image/jpeg,image/png,image/webp"
                                class="w-full rounded-xl border border-gray-200 shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            <p class="text-xs text-gray-500 mt-2">
                                Formatos permitidos: JPG, JPEG, PNG ou WEBP. Tamanho máximo: 2 MB.
                            </p>

                            @error('photo')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Observações -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Notas Rápidas
                            </label>

                            <textarea
                                name="notes"
                                rows="4"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Alguma observação importante?"
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Botões -->
                    <div class="mt-10 flex flex-col-reverse sm:flex-row items-center justify-between gap-4">

                        <a href="{{ route('contacts.index') }}"
                           class="text-gray-400 hover:text-gray-600 font-bold transition-colors">
                            ⬅️ Voltar
                        </a>

                        <button
                            type="submit"
                            class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-10 rounded-2xl shadow-lg transform transition-all duration-300 hover:scale-105 active:scale-95"
                        >
                            Salvar Contato
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
