<?php

namespace Database\Seeders;

use App\Enums\DealEventType;
use App\Enums\DealSource;
use App\Enums\LostReason;
use App\Enums\TaskType;
use App\Enums\UserRole;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\DealEvent;
use App\Models\Note;
use App\Models\Stage;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use Database\Factories\CompanyFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * A small sales department with three months of history, so every screen has something to show.
 */
class DatabaseSeeder extends Seeder
{
    public const HEAD_EMAIL = 'head@example.com';

    public const MANAGER_EMAIL = 'manager@example.com';

    public const PASSWORD = 'password';

    public function run(): void
    {
        mt_srand(2026);

        $stages = $this->stages();
        $users = $this->users();
        $companies = $this->companies($users);
        $this->deals($companies, $stages, $users);
    }

    /**
     * @return Collection<string, Stage>
     */
    private function stages(): Collection
    {
        $rows = [
            'new' => ['Новый лид', 10, 'gray'],
            'qualified' => ['Квалификация', 25, 'info'],
            'negotiation' => ['Переговоры', 50, 'primary'],
            'proposal' => ['Коммерческое предложение', 70, 'warning'],
            'won' => ['Выиграна', 100, 'success'],
            'lost' => ['Проиграна', 0, 'danger'],
        ];

        $sort = 0;

        return collect($rows)->map(function (array $row, string $key) use (&$sort): Stage {
            return Stage::query()->create([
                'name' => $row[0],
                'probability' => $row[1],
                'color' => $row[2],
                'sort' => ++$sort,
                'is_won' => $key === 'won',
                'is_lost' => $key === 'lost',
            ]);
        });
    }

    /**
     * @return Collection<int, User>
     */
    private function users(): Collection
    {
        $people = [
            ['Ольга Миронова', self::HEAD_EMAIL, UserRole::Head],
            ['Дмитрий Карпов', self::MANAGER_EMAIL, UserRole::Manager],
            ['Алина Гарипова', 'alina@example.com', UserRole::Manager],
            ['Сергей Котов', 'sergey@example.com', UserRole::Manager],
        ];

        $password = Hash::make(self::PASSWORD);

        return collect($people)->map(fn (array $person): User => User::query()->create([
            'name' => $person[0],
            'email' => $person[1],
            'role' => $person[2],
            'password' => $password,
            'email_verified_at' => now(),
        ]));
    }

    /**
     * @param  Collection<int, User>  $users
     * @return Collection<int, Company>
     */
    private function companies(Collection $users): Collection
    {
        $managers = $users->reject(fn (User $user): bool => $user->isHead())->values();

        $rows = [
            ['ООО «Северная логистика»', 'Логистика', 'Санкт-Петербург', [['Игорь Белов', 'Коммерческий директор'], ['Марина Лапина', 'Менеджер по закупкам']]],
            ['ООО «ТехноСклад»', 'Оптовая торговля', 'Москва', [['Андрей Фомин', 'Генеральный директор']]],
            ['АО «Волжский завод металлоконструкций»', 'Производство', 'Самара', [['Наталья Егорова', 'Начальник отдела снабжения'], ['Виктор Сазонов', 'Главный инженер']]],
            ['ООО «Клиника Здоровье+»', 'Медицина', 'Казань', [['Елена Сафина', 'Главный врач']]],
            ['ИП Захаров Павел Олегович', 'Розничная торговля', 'Екатеринбург', [['Павел Захаров', 'Владелец']]],
            ['ООО «Учебный центр Перспектива»', 'Образование', 'Новосибирск', [['Ирина Литвинова', 'Директор'], ['Олег Мельник', 'Руководитель IT']]],
            ['ООО «ГрандОтель»', 'Гостиничный бизнес', 'Сочи', [['Кирилл Абрамов', 'Управляющий']]],
            ['ООО «АгроПоле»', 'Сельское хозяйство', 'Краснодар', [['Светлана Руденко', 'Финансовый директор']]],
            ['ООО «ЭкоДом Девелопмент»', 'Строительство', 'Тюмень', [['Роман Ковалёв', 'Директор по развитию'], ['Юлия Орлова', 'Маркетолог']]],
            ['ООО «Фитнес Атлант»', 'Спорт', 'Москва', [['Артём Громов', 'Операционный директор']]],
            ['ООО «Печатный двор»', 'Полиграфия', 'Ярославль', [['Галина Шевченко', 'Владелец']]],
            ['ООО «Автосервис Мотор»', 'Автосервис', 'Нижний Новгород', [['Максим Тарасов', 'Директор']]],
            ['ООО «Кофейня на углу»', 'Общепит', 'Пермь', [['Дарья Волкова', 'Управляющая']]],
            ['ООО «Юридическое бюро Право»', 'Юридические услуги', 'Воронеж', [['Николай Беляев', 'Управляющий партнёр']]],
        ];

        return collect($rows)->values()->map(function (array $row, int $index) use ($managers): Company {
            $owner = $managers[$index % $managers->count()];
            $company = Company::query()->create([
                'name' => $row[0],
                'inn' => str_starts_with($row[0], 'ИП') ? null : CompanyFactory::legalInn(),
                'industry' => $row[1],
                'city' => $row[2],
                'phone' => $this->phone(),
                'email' => 'info@company'.($index + 1).'.example',
                'website' => 'https://company'.($index + 1).'.example',
                'owner_id' => $owner->getKey(),
            ]);

            foreach ($row[3] as $contactIndex => [$name, $position]) {
                Contact::query()->create([
                    'company_id' => $company->getKey(),
                    'name' => $name,
                    'position' => $position,
                    'email' => 'contact'.($contactIndex + 1).'@company'.($index + 1).'.example',
                    'phone' => $this->phone(),
                    'owner_id' => $owner->getKey(),
                ]);
            }

            return $company;
        });
    }

    /**
     * @param  Collection<int, Company>  $companies
     * @param  Collection<string, Stage>  $stages
     * @param  Collection<int, User>  $users
     */
    private function deals(Collection $companies, Collection $stages, Collection $users): void
    {
        $titles = [
            'Внедрение CRM для отдела продаж', 'Интернет-магазин на Laravel', 'Личный кабинет клиента', 'Интеграция с 1С',
            'Telegram-бот для записи', 'Мобильное приложение для курьеров', 'Автоматизация складского учёта', 'Портал для дилеров',
            'Система онлайн-бронирования', 'Перенос сайта на новый сервер', 'Сопровождение и доработки', 'Аудит производительности',
            'Отчёты для руководства', 'Электронный документооборот', 'Интеграция с маркетплейсами', 'Программа лояльности',
        ];

        $today = CarbonImmutable::now()->startOfDay();
        $head = $users->first(fn (User $user): bool => $user->isHead());
        $plan = ['new' => 6, 'qualified' => 5, 'negotiation' => 5, 'proposal' => 4, 'won' => 12, 'lost' => 6];
        $dealNumber = 0;

        foreach ($plan as $stageKey => $count) {
            $stage = $stages[$stageKey];

            for ($position = 0; $position < $count; $position++) {
                $company = $companies[$dealNumber % $companies->count()];
                $isClosed = $stage->isClosed();
                $daysAgo = match (true) {
                    ! $isClosed => mt_rand(1, 30),
                    $position < 2 => mt_rand(10, 18),
                    default => mt_rand(20, 95),
                };
                $createdAt = $today->subDays($daysAgo)->setTime(mt_rand(9, 18), mt_rand(0, 59));
                $closedAt = $isClosed ? $createdAt->addDays(mt_rand(7, 25))->min($today->subDay()->setTime(17, 0)) : null;

                $deal = Deal::query()->create([
                    'title' => $titles[$dealNumber % count($titles)],
                    'company_id' => $company->getKey(),
                    'contact_id' => $company->contacts()->value('id'),
                    'stage_id' => $stage->getKey(),
                    'owner_id' => $company->owner_id,
                    'amount' => mt_rand(6, 90) * 10_000,
                    'source' => DealSource::cases()[mt_rand(0, count(DealSource::cases()) - 1)],
                    'expected_close_on' => $closedAt ?? $today->addDays(mt_rand(-5, 45)),
                    'lost_reason' => $stage->is_lost ? LostReason::cases()[mt_rand(0, count(LostReason::cases()) - 1)] : null,
                    'position' => $position,
                ]);

                $deal->forceFill(['created_at' => $createdAt, 'updated_at' => $closedAt ?? $createdAt, 'closed_at' => $closedAt])->saveQuietly();
                $deal->events()->update(['created_at' => $createdAt, 'user_id' => $company->owner_id]);

                // The deal was created straight in its final stage, so replay the moves it made to get there.
                $openKeys = ['new', 'qualified', 'negotiation', 'proposal'];
                $reached = $isClosed ? $openKeys : array_slice($openKeys, 0, (int) array_search($stageKey, $openKeys, true) + 1);
                $end = $closedAt ?? CarbonImmutable::now()->subHours(2);
                $step = intdiv(max(1, $end->getTimestamp() - $createdAt->getTimestamp()), count($reached) + 1);

                for ($move = 1; $move < count($reached); $move++) {
                    DealEvent::query()->create([
                        'deal_id' => $deal->getKey(),
                        'user_id' => $company->owner_id,
                        'type' => DealEventType::StageChanged,
                        'data' => ['from' => $stages[$reached[$move - 1]]->name, 'to' => $stages[$reached[$move]]->name],
                        'created_at' => $createdAt->addSeconds($step * $move),
                    ]);
                }

                if ($closedAt !== null) {
                    DealEvent::query()->create([
                        'deal_id' => $deal->getKey(),
                        'user_id' => $company->owner_id,
                        'type' => $stage->is_won ? DealEventType::Won : DealEventType::Lost,
                        'data' => array_filter(['from' => $stages['proposal']->name, 'to' => $stage->name, 'reason' => $deal->lost_reason?->getLabel()]),
                        'created_at' => $closedAt,
                    ]);
                }

                $this->notesAndTasks($deal, $createdAt, $today, $closedAt, $head, $createdAt->addSeconds(intdiv($step, 2)), $end->subHour());
                $dealNumber++;
            }
        }
    }

    private function notesAndTasks(Deal $deal, CarbonImmutable $createdAt, CarbonImmutable $today, ?CarbonImmutable $closedAt, ?User $head, CarbonImmutable $firstNoteAt, CarbonImmutable $lastNoteAt): void
    {
        $notes = [
            'Созвонились, клиенту важно запуститься до конца квартала.',
            'Отправил презентацию и примеры похожих проектов.',
            'Бюджет согласован с финансовым директором, ждём ТЗ.',
            'Попросили скидку за предоплату, обсудим на встрече.',
        ];

        $this->note($deal, $deal->owner_id, $notes[mt_rand(0, count($notes) - 1)], $firstNoteAt);

        if ($closedAt !== null) {
            Task::query()->create([
                'deal_id' => $deal->getKey(),
                'contact_id' => $deal->contact_id,
                'assignee_id' => $deal->owner_id,
                'type' => TaskType::Call,
                'title' => 'Первый звонок клиенту',
                'due_at' => $createdAt->addDay(),
                'completed_at' => $createdAt->addDay(),
            ]);

            return;
        }

        $tasks = [
            [TaskType::Call, 'Позвонить и уточнить сроки', $today->subDays(mt_rand(1, 3))->setTime(11, 0)],
            [TaskType::Meeting, 'Встреча с командой клиента', $today->setTime(mt_rand(12, 17), 0)],
            [TaskType::Email, 'Отправить коммерческое предложение', $today->addDays(mt_rand(1, 6))->setTime(10, 30)],
            [TaskType::Todo, 'Подготовить договор', $today->addDays(mt_rand(2, 9))->setTime(15, 0)],
        ];

        [$type, $title, $dueAt] = $tasks[mt_rand(0, count($tasks) - 1)];

        Task::query()->create([
            'deal_id' => $deal->getKey(),
            'contact_id' => $deal->contact_id,
            'assignee_id' => $deal->owner_id,
            'type' => $type,
            'title' => $title,
            'due_at' => $dueAt,
        ]);

        if (mt_rand(0, 2) === 0 && $head !== null) {
            $this->note($deal, $head->id, 'Проверьте маржинальность перед отправкой КП.', $lastNoteAt);
        }
    }

    /**
     * Adds a note dated in the past, together with its entry in the deal history.
     */
    private function note(Deal $deal, ?int $authorId, string $body, CarbonImmutable $at): void
    {
        $note = Note::query()->create(['deal_id' => $deal->id, 'author_id' => $authorId, 'body' => $body]);
        $note->forceFill(['created_at' => $at, 'updated_at' => $at])->saveQuietly();

        DealEvent::query()->where('deal_id', $deal->id)->where('type', DealEventType::NoteAdded)
            ->latest('id')->first()?->forceFill(['created_at' => $at])->save();
    }

    private function phone(): string
    {
        return sprintf('+7 9%02d %03d-%02d-%02d', mt_rand(0, 99), mt_rand(0, 999), mt_rand(0, 99), mt_rand(0, 99));
    }
}
