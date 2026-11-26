
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">

            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('📂 Minha Agenda') }}
            </h2>

            <!-- Botões do cabeçalho -->
            <div class="flex flex-wrap justify-center gap-3">

                <!-- Botão Gerar PDF -->
                <a href="{{ route('contacts.pdf') }}"
                   class="inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-full font-bold text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-300 transition-all duration-300 transform hover:scale-105 shadow-lg">

                    📄 Gerar PDF

                </a>

                <!-- Botão Adicionar Contato -->
                <a href="{{ route('contacts.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-full font-bold text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-300 transition-all duration-300 transform hover:scale-105 shadow-lg">

                    <span class="mr-2">+</span> Adicionar Contato

                </a>

            </div>

        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Barra de busca -->
            <div class="mb-8">

                <form action="{{ route('contacts.index') }}" method="GET">

                    <div class="flex flex-col sm:flex-row gap-3">

                        <!-- Campo de pesquisa -->
                        <div class="relative flex-1">

                            <div class="absolute inset-y-0 left-4 flex items-center text-gray-400 pointer-events-none">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />

                                </svg>

                            </div>

                            <input
                                type="text"
                                name="search"
                                value="{{ $search ?? '' }}"
                                placeholder="Buscar por nome ou e-mail..."
                                class="w-full pl-12 pr-4 py-4 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-indigo-500 transition-all duration-300 bg-white"
                            >

                        </div>

                        <!-- Botões de busca -->
                        <div class="flex gap-3">

                            <button
                                type="submit"
                                class="flex-1 sm:flex-none px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-all active:scale-95 shadow-md"
                            >
                                Buscar
                            </button>

                            @if(!empty($search))

                                <a
                                    href="{{ route('contacts.index') }}"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-all"
                                >
                                    Limpar
                                </a>

                            @endif

                        </div>

                    </div>

                </form>

            </div>

            <!-- Cards de contatos -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse($contacts as $contact)

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 group">

                        <div class="p-6">

                            <!-- Foto e informações principais -->
                            <div class="flex items-center mb-6">

                                <div class="w-14 h-14 rounded-2xl overflow-hidden shadow-lg flex-shrink-0 transform group-hover:rotate-3 transition-transform">

                                    @if($contact->photo)

                                        <img
                                            src="{{ asset('storage/' . $contact->photo) }}"
                                            alt="Foto de {{ $contact->name }}"
                                            class="w-full h-full object-cover"
                                        >

                                    @else

                                        <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-2xl">

                                            {{ strtoupper(substr($contact->name, 0, 1)) }}

                                        </div>

                                    @endif

                                </div>

                                <div class="ml-4 min-w-0">

                                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-indigo-600 transition-colors break-words">
                                        {{ $contact->name }}
                                    </h3>

                                    <p class="text-sm text-gray-400 font-medium">
                                        {{ $contact->type }}
                                    </p>

                                </div>

                            </div>

                            <!-- Informações de contato -->
                            <div class="space-y-3 text-gray-600">

                                <div class="flex items-center p-2 rounded-lg group-hover:bg-indigo-50 transition-colors">

                                    <span class="text-xl mr-3">📞</span>

                                    <span class="font-medium break-all">
                                        {{ $contact->phone }}
                                    </span>

                                </div>

                                @if($contact->email)

                                    <div class="flex items-center p-2 rounded-lg group-hover:bg-indigo-50 transition-colors">

                                        <span class="text-xl mr-3">✉️</span>

                                        <span class="font-medium text-sm break-all">
                                            {{ $contact->email }}
                                        </span>

                                    </div>

                                @endif

                                @if($contact->notes)

                                    <div class="flex items-start p-2 rounded-lg group-hover:bg-indigo-50 transition-colors">

                                        <span class="text-xl mr-3">📝</span>

                                        <span class="text-sm break-words">
                                            {{ $contact->notes }}
                                        </span>

                                    </div>

                                @endif

                            </div>

                            <!-- Botões de ações -->
                            <div class="mt-8 flex justify-between items-center border-t border-gray-100 pt-4">

                                <!-- Botão Editar -->
                                <a
                                    href="{{ route('contacts.edit', $contact->id) }}"
                                    title="Editar contato"
                                    class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-900 font-bold text-sm transition-all hover:underline"
                                >
                                    ✏️ Editar Contato
                                </a>

                                <!-- Botão Excluir -->
                                <form
                                    action="{{ route('contacts.destroy', $contact->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Tem certeza que deseja excluir o contato {{ addslashes($contact->name) }}?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        title="Excluir contato"
                                        class="w-10 h-10 flex items-center justify-center rounded-full text-red-500 hover:bg-red-50 hover:text-red-700 transition-all duration-300 cursor-pointer"
                                    >
                                        🗑️
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <!-- Mensagem quando não encontrar contatos -->
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center shadow-sm border-2 border-dashed border-gray-200">

                        <div class="text-6xl mb-4 text-gray-300">
                            🔍
                        </div>

                        @if(!empty($search))

                            <h3 class="text-xl font-bold text-gray-700">
                                Nenhum contato encontrado
                            </h3>

                            <p class="text-gray-500 mt-2">
                                Não encontramos resultados para "{{ $search }}".
                            </p>

                            <a
                                href="{{ route('contacts.index') }}"
                                class="mt-4 inline-block text-indigo-600 font-bold hover:underline"
                            >
                                Ver todos os contatos
                            </a>

                        @else

                            <h3 class="text-xl font-bold text-gray-700">
                                Sua agenda está vazia
                            </h3>

                            <p class="text-gray-500 mt-2">
                                Comece adicionando seu primeiro contato clicando no botão acima.
                            </p>

                            <a
                                href="{{ route('contacts.create') }}"
                                class="inline-block mt-6 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-full transition-all"
                            >
                                + Adicionar primeiro contato
                            </a>

                        @endif

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>
