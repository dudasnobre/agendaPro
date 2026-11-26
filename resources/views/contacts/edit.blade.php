
<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                ✏️ Editar Contato
            </h2>

            <a href="{{ route('contacts.index') }}"
               class="text-sm font-semibold text-gray-500 hover:text-indigo-600 transition-colors">
                ← Minha Agenda
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">

        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow-2xl rounded-3xl p-6 sm:p-8 border border-gray-100">

                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-800">
                        Editar informações
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Atualize os dados do contato e clique em salvar.
                    </p>
                </div>

                <form action="{{ route('contacts.update', $contact->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PATCH')

                    <div class="space-y-6">

                        <!-- Foto atual e nova foto -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-3">
                                Foto do contato
                            </label>

                            <div class="flex items-center gap-4 mb-4">

                                @if($contact->photo)
                                    <img
                                        src="{{ asset('storage/' . $contact->photo) }}"
                                        alt="Foto de {{ $contact->name }}"
                                        class="w-20 h-20 rounded-2xl object-cover shadow-md"
                                    >
                                @else
                                    <div class="w-20 h-20 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-3xl">
                                        {{ strtoupper(substr($contact->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div>
                                    <p class="text-sm font-semibold text-gray-700">
                                        Foto atual
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        Selecione outra imagem para substituí-la.
                                    </p>
                                </div>

                            </div>

                            <input
                                type="file"
                                name="photo"
                                id="photo"
                                accept="image/jpeg,image/png,image/webp"
                                class="w-full rounded-xl border border-gray-200 p-3 text-sm text-gray-600 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            <p class="text-xs text-gray-400 mt-2">
                                Formatos permitidos: JPG, JPEG, PNG e WEBP. Máximo: 2 MB.
                            </p>

                            @error('photo')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nome -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">
                                Nome Completo
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $contact->name) }}"
                                class="w-full rounded-xl border border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 px-4"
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
                                <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">
                                    Telefone
                                </label>

                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $contact->phone) }}"
                                    class="w-full rounded-xl border border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 px-4"
                                    placeholder="(00) 00000-0000"
                                    required
                                >

                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="type" class="block text-sm font-bold text-gray-700 mb-2">
                                    Categoria
                                </label>

                                <select
                                    id="type"
                                    name="type"
                                    class="w-full rounded-xl border border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 px-4"
                                    required
                                >
                                    <option value="Pessoal" {{ old('type', $contact->type) == 'Pessoal' ? 'selected' : '' }}>
                                        Pessoal 🏠
                                    </option>

                                    <option value="Trabalho" {{ old('type', $contact->type) == 'Trabalho' ? 'selected' : '' }}>
                                        Trabalho 💼
                                    </option>

                                    <option value="Outros" {{ old('type', $contact->type) == 'Outros' ? 'selected' : '' }}>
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
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                                E-mail
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $contact->email) }}"
                                class="w-full rounded-xl border border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 px-4"
                                placeholder="contato@email.com"
                            >

                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Observações -->
                        <div>
                            <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">
                                Notas Rápidas
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="4"
                                class="w-full rounded-xl border border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 px-4"
                                placeholder="Alguma observação importante?"
                            >{{ old('notes', $contact->notes) }}</textarea>

                            @error('notes')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Botões -->
                    <div class="mt-10 pt-6 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-center justify-between gap-4">

                        <a
                            href="{{ route('contacts.index') }}"
                            class="w-full sm:w-auto text-center text-gray-500 hover:text-gray-800 font-bold py-3 px-6 rounded-xl transition-colors"
                        >
                            ← Cancelar
                        </a>

                        <button
                            type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold py-4 px-10 rounded-2xl shadow-lg transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer"
                        >
                            💾 Atualizar Contato
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
