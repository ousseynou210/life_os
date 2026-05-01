<?php

namespace Database\Seeders;

use App\Models\Domain;
use App\Models\Goal;
use App\Models\Note;
use App\Models\ScheduleSlot;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@lifeos.local'],
            [
                'name'     => 'Moi',
                'password' => Hash::make('password'),
            ]
        );

        $month = now()->format('Y-m');
        $today = now()->toDateString();

        $domains = [
            [
                'name'        => 'Études / Formation',
                'color'       => '#7F77DD',
                'order_index' => 0,
                'goal' => [
                    'title'   => 'Terminer le module React avancé',
                    'target'  => 100,
                    'current' => 35,
                    'unit'    => '%',
                ],
                'tasks' => [
                    [
                        'title'     => 'Lire la doc officielle hooks',
                        'type'      => 'ponctuelle',
                        'task_date' => $today,
                    ],
                    [
                        'title'            => 'Faire les exercices chapitre 4',
                        'type'             => 'recurrente',
                        'recurrence_days'  => ['lundi', 'mercredi', 'vendredi'],
                    ],
                ],
            ],
            [
                'name'        => 'Projets perso',
                'color'       => '#1D9E75',
                'order_index' => 1,
                'goal' => [
                    'title'   => 'Lancer la v1 de Life OS',
                    'target'  => 100,
                    'current' => 60,
                    'unit'    => '%',
                ],
                'tasks' => [
                    [
                        'title' => 'Implémenter le dashboard principal',
                        'type'  => 'libre',
                    ],
                    [
                        'title'            => 'Faire un commit quotidien',
                        'type'             => 'recurrente',
                        'recurrence_days'  => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'],
                    ],
                    [
                        'title'     => 'Rédiger le README',
                        'type'      => 'ponctuelle',
                        'task_date' => $today,
                    ],
                ],
            ],
            [
                'name'        => 'Sport & Santé',
                'color'       => '#D85A30',
                'order_index' => 2,
                'goal' => [
                    'title'   => 'Courir 50 km ce mois-ci',
                    'target'  => 50,
                    'current' => 18,
                    'unit'    => 'km',
                ],
                'tasks' => [
                    [
                        'title'            => 'Sortie running 5 km',
                        'type'             => 'recurrente',
                        'recurrence_days'  => ['lundi', 'mercredi', 'samedi'],
                    ],
                    [
                        'title'            => 'Séance musculation',
                        'type'             => 'recurrente',
                        'recurrence_days'  => ['mardi', 'jeudi'],
                    ],
                ],
            ],
            [
                'name'        => 'Lecture & Apprentissage',
                'color'       => '#378ADD',
                'order_index' => 3,
                'goal' => [
                    'title'   => 'Lire 2 livres ce mois-ci',
                    'target'  => 2,
                    'current' => 1,
                    'unit'    => 'livres',
                ],
                'tasks' => [
                    [
                        'title'            => 'Lire 30 min avant de dormir',
                        'type'             => 'recurrente',
                        'recurrence_days'  => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'],
                    ],
                    [
                        'title'     => 'Résumer le chapitre lu',
                        'type'      => 'libre',
                    ],
                ],
            ],
            [
                'name'        => 'Vie sociale & Famille',
                'color'       => '#D4537E',
                'order_index' => 4,
                'goal' => [
                    'title'   => 'Appeler la famille 4 fois',
                    'target'  => 4,
                    'current' => 1,
                    'unit'    => 'appels',
                ],
                'tasks' => [
                    [
                        'title'            => 'Appeler parents',
                        'type'             => 'recurrente',
                        'recurrence_days'  => ['dimanche'],
                    ],
                    [
                        'title'     => 'Organiser une sortie entre amis',
                        'type'      => 'ponctuelle',
                        'task_date' => $today,
                    ],
                ],
            ],
            [
                'name'        => 'Finance personnelle',
                'color'       => '#BA7517',
                'order_index' => 5,
                'goal' => [
                    'title'   => 'Épargner 300€ ce mois-ci',
                    'target'  => 300,
                    'current' => 120,
                    'unit'    => '€',
                ],
                'tasks' => [
                    [
                        'title'            => 'Suivre les dépenses du jour',
                        'type'             => 'recurrente',
                        'recurrence_days'  => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'],
                    ],
                    [
                        'title'     => 'Revoir le budget mensuel',
                        'type'      => 'ponctuelle',
                        'task_date' => $today,
                    ],
                    [
                        'title'  => 'Comparer offres épargne',
                        'type'   => 'libre',
                    ],
                ],
            ],
        ];

        foreach ($domains as $domainData) {
            $domain = Domain::create([
                'user_id'     => $user->id,
                'name'        => $domainData['name'],
                'color'       => $domainData['color'],
                'order_index' => $domainData['order_index'],
            ]);

            $goal = Goal::create([
                'user_id'   => $user->id,
                'domain_id' => $domain->id,
                'title'     => $domainData['goal']['title'],
                'target'    => $domainData['goal']['target'],
                'current'   => $domainData['goal']['current'],
                'unit'      => $domainData['goal']['unit'],
                'month'     => $month,
            ]);

            foreach ($domainData['tasks'] as $taskData) {
                Task::create([
                    'user_id'          => $user->id,
                    'goal_id'          => $goal->id,
                    'title'            => $taskData['title'],
                    'type'             => $taskData['type'],
                    'task_date'        => $taskData['task_date'] ?? null,
                    'recurrence_days'  => $taskData['recurrence_days'] ?? null,
                    'completed_today'  => false,
                    'streak'           => 0,
                ]);
            }

            Note::create([
                'user_id'   => $user->id,
                'domain_id' => $domain->id,
                'content'   => null,
            ]);
        }

        // 5 schedule slots réalistes
        $slotsData = [
            [
                'domain_name'      => 'Études / Formation',
                'start_time'       => '08:00',
                'title'            => 'Session d\'étude matinale',
                'duration_minutes' => 90,
                'day_type'         => 'weekday',
            ],
            [
                'domain_name'      => 'Sport & Santé',
                'start_time'       => '07:00',
                'title'            => 'Running / Sport',
                'duration_minutes' => 45,
                'day_type'         => 'all',
            ],
            [
                'domain_name'      => 'Projets perso',
                'start_time'       => '20:00',
                'title'            => 'Développement Life OS',
                'duration_minutes' => 120,
                'day_type'         => 'weekday',
            ],
            [
                'domain_name'      => 'Lecture & Apprentissage',
                'start_time'       => '22:00',
                'title'            => 'Lecture du soir',
                'duration_minutes' => 30,
                'day_type'         => 'all',
            ],
            [
                'domain_name'      => 'Finance personnelle',
                'start_time'       => '19:00',
                'title'            => 'Suivi budget',
                'duration_minutes' => 15,
                'day_type'         => 'weekend',
            ],
        ];

        $domainModels = Domain::where('user_id', $user->id)->get()->keyBy('name');

        foreach ($slotsData as $slot) {
            ScheduleSlot::create([
                'user_id'          => $user->id,
                'domain_id'        => $domainModels[$slot['domain_name']]->id,
                'start_time'       => $slot['start_time'],
                'title'            => $slot['title'],
                'duration_minutes' => $slot['duration_minutes'],
                'day_type'         => $slot['day_type'],
            ]);
        }
    }
}
