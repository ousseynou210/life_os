<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $domains = Domain::withCount(['goals', 'scheduleSlots', 'tasks'])
            ->where('user_id', $user->id)
            ->orderBy('order_index')
            ->get();

        return view('settings.index', compact('user', 'domains'));
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255',
                        \Illuminate\Validation\Rule::unique('users')->ignore($user->id)],
        ], [
            'name.required'  => 'Le nom est obligatoire.',
            'name.max'       => 'Le nom ne peut pas dépasser 255 caractères.',
            'email.required' => "L'adresse email est obligatoire.",
            'email.email'    => "L'adresse email n'est pas valide.",
            'email.unique'   => 'Cette adresse email est déjà utilisée par un autre compte.',
        ]);

        $user->fill($data)->save();

        return back()->with('success', 'Informations du compte mises à jour.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required'         => 'Le mot de passe actuel est obligatoire.',
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.required'                 => 'Le nouveau mot de passe est obligatoire.',
            'password.confirmed'                => 'Les mots de passe ne correspondent pas.',
            'password.min'                      => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success_password', 'Mot de passe mis à jour avec succès.');
    }

    public function resetStreak(): RedirectResponse
    {
        $user         = auth()->user();
        $user->streak = 0;
        $user->save();

        return back()->with('success', 'Streak réinitialisé à 0.');
    }

    public function resetTasksToday(): RedirectResponse
    {
        $count = Task::where('user_id', auth()->id())
            ->where('completed_today', true)
            ->count();

        Task::where('user_id', auth()->id())
            ->update(['completed_today' => false]);

        return back()->with('success', "{$count} tâche(s) du jour réinitialisée(s).");
    }
}
