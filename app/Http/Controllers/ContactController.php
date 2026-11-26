<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    // Listar e pesquisar contatos do usuário logado
    public function index(Request $request)
    {
        // Receber o termo digitado na busca
        $search = $request->input('search');

        // Consultar somente os contatos do usuário logado
        $query = Auth::user()->contacts();

        // Filtrar por nome ou e-mail
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Ordenar do mais recente para o mais antigo
        $contacts = $query->latest()->get();

        return view('contacts.index', compact('contacts', 'search'));
    }

    // Abrir formulário de cadastro
    public function create()
    {
        return view('contacts.create');
    }

    // Salvar novo contato
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'type' => 'required|in:Pessoal,Trabalho,Outros',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Salvar foto, caso tenha sido enviada
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('contacts', 'public');
        }

        // Criar contato vinculado ao usuário logado
        Auth::user()->contacts()->create($validated);

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contato cadastrado com sucesso!');
    }

    // Abrir formulário de edição
    public function edit(Contact $contact)
    {
        // Verificar se o contato pertence ao usuário logado
        if ($contact->user_id !== Auth::id()) {
            abort(403, 'Acesso negado.');
        }

        return view('contacts.edit', compact('contact'));
    }

    // Atualizar contato
    public function update(Request $request, Contact $contact)
    {
        // Verificar segurança
        if ($contact->user_id !== Auth::id()) {
            abort(403, 'Acesso negado.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'type' => 'required|in:Pessoal,Trabalho,Outros',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Verificar se uma nova foto foi enviada
        if ($request->hasFile('photo')) {

            // Guardar o caminho da foto antiga
            $oldPhoto = $contact->photo;

            // Salvar a nova foto
            $validated['photo'] = $request->file('photo')
                ->store('contacts', 'public');

            // Excluir a foto antiga
            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        // Atualizar os dados do contato
        $contact->update($validated);

        return redirect()
            ->route('contacts.index')
            ->with('update', 'Contato atualizado com sucesso!');
    }

    // Excluir contato
    public function destroy(Contact $contact)
    {
        // Verificar se o contato pertence ao usuário logado
        if ($contact->user_id !== Auth::id()) {
            abort(403, 'Acesso negado.');
        }

        // Excluir a foto armazenada, se existir
        if ($contact->photo) {
            Storage::disk('public')->delete($contact->photo);
        }

        // Excluir o contato
        $contact->delete();

        return redirect()
            ->route('contacts.index')
            ->with('delete', 'Contato removido com sucesso!');
    }

    // Exportar agenda em PDF
    public function exportPdf()
    {
        $contacts = Auth::user()
            ->contacts()
            ->latest()
            ->get();

        $pdf = Pdf::loadView('contacts.pdf', compact('contacts'));

        return $pdf->download('minha_agenda.pdf');
    }
}
