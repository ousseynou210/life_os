<?php

namespace App\Http\Controllers;

use App\Contracts\DomainAnalyticsServiceInterface;
use App\Contracts\DomainManagementServiceInterface;
use App\Models\Domain;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    public function __construct(
        private readonly DomainAnalyticsServiceInterface $domainAnalytics,
        private readonly DomainManagementServiceInterface $domainManagement,
    ) {
    }

    public function index()
    {
        return redirect()->route('home');
    }

    public function create()
    {
        return redirect()->route('home');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'required|string|max:7',
        ], [
            'name.required' => 'Le nom du domaine est obligatoire.',
            'name.max' => 'Le nom ne peut pas depasser 100 caracteres.',
            'color.required' => 'La couleur est obligatoire.',
        ]);

        $this->domainManagement->createForUser($request->user(), $data);

        return back()->with('success', "Le domaine \"{$data['name']}\" a ete cree.");
    }

    public function show(Domain $domain)
    {
        abort_if($domain->user_id !== auth()->id(), 403);

        return view('domains.show', $this->domainAnalytics->buildShowData($domain));
    }

    public function edit(Domain $domain)
    {
        abort_if($domain->user_id !== auth()->id(), 403);

        return view('domains.edit', compact('domain'));
    }

    public function update(Request $request, Domain $domain): RedirectResponse
    {
        abort_if($domain->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'required|string|max:7',
        ], [
            'name.required' => 'Le nom du domaine est obligatoire.',
            'name.max' => 'Le nom ne peut pas depasser 100 caracteres.',
        ]);

        $updatedDomain = $this->domainManagement->update($domain, $data);

        return back()->with('success', "Le domaine \"{$updatedDomain->name}\" a ete mis a jour.");
    }

    public function destroy(Domain $domain): RedirectResponse
    {
        abort_if($domain->user_id !== auth()->id(), 403);

        $name = $domain->name;

        $this->domainManagement->delete($domain);

        return redirect()->route('home')
            ->with('success', "Le domaine \"{$name}\" et toutes ses donnees ont ete supprimes.");
    }
}
