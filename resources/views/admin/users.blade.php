
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestão de Usuários') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-100">
                                <th class="py-3 px-4" style="text-align: left;">Nome</th>
                                <th class="py-3 px-4" style="text-align: left;">E-mail</th>
                                <th class="py-3 px-4" style="text-align: left;">Status</th>
                                <th class="py-3 px-4 text-center">Ação</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">

                                    <td class="py-3 px-4" style="text-align: left;">
                                        {{ $user->name }}
                                    </td>

                                    <td class="py-3 px-4" style="text-align: left;">
                                        {{ $user->email }}
                                    </td>

                                    <td class="py-3 px-4" style="text-align: left;">
                                        @if($user->active)
                                            <span
                                                class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                                                style="background-color: #dcfce7; color: #15803d;"
                                            >
                                                ATIVO
                                            </span>
                                        @else
                                            <span
                                                class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                                                style="background-color: #fee2e2; color: #b91c1c;"
                                            >
                                                INATIVO
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            @if(!$user->active)
                                                <button
                                                    type="submit"
                                                    class="px-4 py-2 rounded-lg shadow-sm text-white font-semibold bg-blue-600 hover:bg-blue-700 transition-colors"
                                                    onclick="return confirm('Deseja realmente ativar este usuário?')"
                                                >
                                                    Ativar
                                                </button>
                                            @else
                                                <button
                                                    type="submit"
                                                    class="px-4 py-2 rounded-lg shadow-sm text-white font-semibold bg-orange-500 hover:bg-orange-600 transition-colors"
                                                    onclick="return confirm('Deseja realmente desativar este usuário?')"
                                                >
                                                    Desativar
                                                </button>
                                            @endif
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-500">
                                        Nenhum usuário cadastrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
