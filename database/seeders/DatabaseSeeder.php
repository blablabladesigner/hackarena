<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Team;
use App\Models\Hackathon;
use App\Models\EvaluationCriteria;
use App\Models\Submission;
use App\Models\Score;
use App\Models\JuryFeedback;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Роли: admin, jury, participant

        // 1 Администратор
        $admin = User::create([
            'name' => 'Организатор',
            'full_name' => 'Иванов Иван Иванович',
            'group_or_organization' => 'Руководитель практики',
            'email' => 'admin@hackarena.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 3 члена жюри
        $jury1 = User::create([
            'name' => 'Жюри 1',
            'full_name' => 'Петрова Анна Сергеевна',
            'group_or_organization' => 'Преподаватель',
            'email' => 'jury1@hackarena.local',
            'password' => Hash::make('password'),
            'role' => 'jury',
        ]);
        $jury2 = User::create([
            'name' => 'Жюри 2',
            'full_name' => 'Сидоров Дмитрий Андреевич',
            'group_or_organization' => 'Преподаватель',
            'email' => 'jury2@hackarena.local',
            'password' => Hash::make('password'),
            'role' => 'jury',
        ]);
        $jury3 = User::create([
            'name' => 'Жюри 3',
            'full_name' => 'Кузнецова Мария Олеговна',
            'group_or_organization' => 'Преподаватель',
            'email' => 'jury3@hackarena.local',
            'password' => Hash::make('password'),
            'role' => 'jury',
        ]);

        // 8 участников -> 2 команды по 4 человека
        $participants = [];
        $names = [
            ['Алексей Смирнов', 'ИС-41'],
            ['Мария Волкова', 'ИС-41'],
            ['Дмитрий Петров', 'ИС-42'],
            ['Елена Васильева', 'ИС-42'],
            ['Артем Морозов', 'ИС-43'],
            ['Ольга Некрасова', 'ИС-43'],
            ['Никита Зверев', 'ИС-44'],
            ['Юлия Романова', 'ИС-44'],
        ];
        foreach ($names as $i => $n) {
            $participants[] = User::create([
                'name' => 'Участник ' . ($i + 1),
                'full_name' => $n[0],
                'group_or_organization' => $n[1],
                'email' => 'user' . ($i + 1) . '@hackarena.local',
                'password' => Hash::make('password'),
                'role' => 'participant',
            ]);
        }

        // Команда 1 (участники 1-4)
        $team1 = Team::create([
            'name' => 'Neural Devs',
            'invite_code' => 'HACK01',
            'captain_id' => $participants[0]->id,
        ]);
        foreach (array_slice($participants, 0, 4) as $p) {
            $p->update(['team_id' => $team1->id]);
        }

        // Команда 2 (участники 5-8)
        $team2 = Team::create([
            'name' => 'Cyber Storm',
            'invite_code' => 'HACK02',
            'captain_id' => $participants[4]->id,
        ]);
        foreach (array_slice($participants, 4, 4) as $p) {
            $p->update(['team_id' => $team2->id]);
        }

        // 2 свободных участника (без команды) для демо создания/вступления
        $free1 = User::create([
            'name' => 'Свободный 1',
            'full_name' => 'Сергей Свободный',
            'group_or_organization' => 'ИС-41',
            'email' => 'free1@hackarena.local',
            'password' => Hash::make('password'),
            'role' => 'participant',
        ]);
        $free2 = User::create([
            'name' => 'Свободный 2',
            'full_name' => 'Наталья Прибылова',
            'group_or_organization' => 'ИС-42',
            'email' => 'free2@hackarena.local',
            'password' => Hash::make('password'),
            'role' => 'participant',
        ]);

        // ---------- Завершённый хакатон (для таблицы и Excel) ----------
        $finished = Hackathon::create([
            'title' => 'HackArena: AI Challenge',
            'description' => 'Решение реальных задач с помощью ИИ.',
            'task_md' => 'Разработать MVP сервиса...',
            'start_time' => Carbon::now()->subDays(20)->setTime(10, 0),
            'end_time'   => Carbon::now()->subDays(13)->setTime(18, 0),
            'max_team_size' => 4,
            'status' => 'finished',
        ]);

        $c1 = EvaluationCriteria::create(['hackathon_id' => $finished->id, 'name' => 'Качество кода', 'max_score' => 10]);
        $c2 = EvaluationCriteria::create(['hackathon_id' => $finished->id, 'name' => 'UI/UX дизайн', 'max_score' => 10]);
        $c3 = EvaluationCriteria::create(['hackathon_id' => $finished->id, 'name' => 'Бизнес-логика', 'max_score' => 10]);

        $sub1 = Submission::create([
            'hackathon_id' => $finished->id, 'team_id' => $team1->id,
            'started_at' => $finished->start_time->copy()->addHours(1),
            'submitted_at' => $finished->end_time->copy()->subDay(),
            'repository_url' => 'https://github.com/team1/ai-challenge',
            'archive_file_path' => 'submissions/sub1.zip',
            'team_comment' => 'Запуск: composer install && php artisan serve',
        ]);
        $sub2 = Submission::create([
            'hackathon_id' => $finished->id, 'team_id' => $team2->id,
            'started_at' => $finished->start_time->copy()->addHours(2),
            'submitted_at' => $finished->end_time->copy()->subHours(2),
            'repository_url' => 'https://github.com/team2/cyberstorm',
            'archive_file_path' => 'submissions/sub2.zip',
            'team_comment' => 'Нужно Node.js 18+',
        ]);

        // Демо-архивы решений, чтобы работало скачивание архивов у жюри
        Storage::disk('public')->makeDirectory('submissions');
        foreach (['sub1' => 'Демо-решение команды Neural Devs.', 'sub2' => 'Демо-решение команды Cyber Storm.'] as $zipName => $zipText) {
            $zip = new \ZipArchive();
            $zipPath = Storage::disk('public')->path('submissions/'.$zipName.'.zip');
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                $zip->addFromString('README.txt', $zipText);
                $zip->close();
            }
        }

        // Оценки жюри (завершённый)
        $juryUsers = [$jury1, $jury2, $jury3];
        $scores1 = [[8, 7, 9], [9, 8, 8], [7, 9, 8]]; // jury x criteria
        $scores2 = [[7, 6, 8], [8, 7, 7], [8, 8, 6]];
        foreach ($juryUsers as $jIdx => $jury) {
            $scores = $jIdx === 0 ? $scores1 : ($jIdx === 1 ? $scores2 : [[9,8,9],[7,9,8],[8,8,9]]);
            foreach ($scores as $cIdx => $row) {
                $sub = $cIdx === 0 ? $sub1 : $sub2;
                Score::create([
                    'submission_id' => $sub->id,
                    'jury_user_id' => $jury->id,
                    'criterion_id' => [$c1, $c2, $c3][$cIdx]->id,
                    'points' => $row[$cIdx],
                ]);
            }
            JuryFeedback::create([
                'submission_id' => $sub1->id,
                'jury_user_id' => $jury->id,
                'comment' => 'Хорошая работа, есть потенциал.',
            ]);
            JuryFeedback::create([
                'submission_id' => $sub2->id,
                'jury_user_id' => $jury->id,
                'comment' => 'Стоит доработать интерфейс.',
            ]);
        }

        // ---------- Активный хакатон (для таймера и сдачи работ) ----------
        $active = Hackathon::create([
            'title' => 'CI/CD проект',
            'description' => 'Автоматизация развёртывания и тестирования.',
            'task_md' => 'Настроить конвейер CI/CD для проекта на Laravel с запуском тестов и сборкой Docker-образа.',
            'start_time' => Carbon::now()->subDay()->setTime(10, 0),
            'end_time'   => Carbon::now()->addDays(4)->setTime(18, 0),
            'max_team_size' => 4,
            'status' => 'in_progress',
        ]);

        EvaluationCriteria::create(['hackathon_id' => $active->id, 'name' => 'Архитектура', 'max_score' => 10]);
        EvaluationCriteria::create(['hackathon_id' => $active->id, 'name' => 'Тесты', 'max_score' => 10]);
        EvaluationCriteria::create(['hackathon_id' => $active->id, 'name' => 'Документация', 'max_score' => 5]);

        // Ещё два хакатона для демонстрации карточек на главной
        foreach ([
            ['Цифровой прорыв', 'Хакатон по цифровым технологиям и продуктам.', Carbon::now()->addDays(5)->setTime(10, 0), Carbon::now()->addDays(12)->setTime(18, 0)],
            ['IT-Olympiad Junior', 'Олимпиада для начинающих разработчиков.', Carbon::now()->addDays(14)->setTime(10, 0), Carbon::now()->addDays(21)->setTime(18, 0)],
        ] as $item) {
            $h = Hackathon::create([
                'title' => $item[0],
                'description' => $item[1],
                'task_md' => 'Задание будет опубликовано ближе к старту.',
                'start_time' => $item[2],
                'end_time'   => $item[3],
                'max_team_size' => 4,
                'status' => 'registration_open',
            ]);
            EvaluationCriteria::create(['hackathon_id' => $h->id, 'name' => 'Качество кода', 'max_score' => 10]);
            EvaluationCriteria::create(['hackathon_id' => $h->id, 'name' => 'UI/UX', 'max_score' => 10]);
        }
    }
}
