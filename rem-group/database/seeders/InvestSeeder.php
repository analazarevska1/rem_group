<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryPerformance;
use App\Models\InvestmentPlan;
use App\Models\PlanAllocation;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InvestSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::updateOrCreate(['email' => 'admin@rem.mk'], [
            'name' => 'Admin REM',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_visible' => false,
        ]);

        $marko = User::updateOrCreate(['email' => 'marko.demo@rem.mk'], [
            'name' => 'Марко Николовски (Демо)',
            'password' => Hash::make('password'),
            'role' => 'investor',
            'is_visible' => true,
        ]);

        User::updateOrCreate(['email' => 'demo.b@rem.mk'], [
            'name' => 'Инвеститор Б (Анонимен)',
            'password' => Hash::make('password'),
            'role' => 'investor',
            'is_visible' => false,
        ]);

        User::updateOrCreate(['email' => 'elena.demo@rem.mk'], [
            'name' => 'Elena Todorova (Demo)',
            'password' => Hash::make('password'),
            'role' => 'investor',
            'is_visible' => false,
        ]);

        // Categories
        $categories = [
            ['key' => 'rental_acquisition', 'name_mk' => 'Купување за издавање и препродажба', 'name_en' => 'Property Acquisition for Rental and Resale'],
            ['key' => 'renovation',         'name_mk' => 'Купување за реновирање',              'name_en' => 'Property Acquisition for Renovation'],
            ['key' => 'equities',           'name_mk' => 'Акции',                               'name_en' => 'Equities'],
            ['key' => 'businesses',         'name_mk' => 'Деловни субјекти',                    'name_en' => 'Businesses'],
            ['key' => 'construction',       'name_mk' => 'Изградба',                            'name_en' => 'Construction'],
            ['key' => 'furnishing',         'name_mk' => 'Опремување стан за кирија',           'name_en' => 'Apartment Furnishing and Rental'],
        ];

        $cats = [];
        foreach ($categories as $data) {
            $cats[$data['key']] = Category::updateOrCreate(['key' => $data['key']], $data);
        }

        // Clear tables that might have partial data from previous run
        PlanAllocation::query()->delete();
        InvestmentPlan::query()->delete();
        ProjectUpdate::query()->delete();
        Project::query()->delete();
        CategoryPerformance::query()->delete();

        // Category performance (2020–2024)
        $perfData = [
            'rental_acquisition' => [2020 => [5.2, 'historical'], 2021 => [6.1, 'historical'], 2022 => [7.4, 'historical'], 2023 => [6.8, 'historical'], 2024 => [5.5, 'simulated']],
            'renovation'         => [2020 => [8.1, 'historical'], 2021 => [9.3, 'historical'], 2022 => [10.2, 'historical'], 2023 => [8.7, 'historical'], 2024 => [9.0, 'simulated']],
            'equities'           => [2020 => [3.5, 'historical'], 2021 => [12.4, 'historical'], 2022 => [-2.1, 'historical'], 2023 => [7.6, 'historical'], 2024 => [6.0, 'simulated']],
            'businesses'         => [2020 => [4.8, 'historical'], 2021 => [5.6, 'historical'], 2022 => [6.0, 'historical'], 2023 => [5.2, 'historical'], 2024 => [5.5, 'simulated']],
            'construction'       => [2020 => [9.5, 'historical'], 2021 => [11.0, 'historical'], 2022 => [12.3, 'historical'], 2023 => [10.8, 'historical'], 2024 => [11.0, 'simulated']],
            'furnishing'         => [2020 => [6.0, 'historical'], 2021 => [6.8, 'historical'], 2022 => [7.2, 'historical'], 2023 => [7.5, 'historical'], 2024 => [7.0, 'simulated']],
        ];

        foreach ($perfData as $key => $years) {
            foreach ($years as $year => [$pct, $type]) {
                CategoryPerformance::create([
                    'category_id' => $cats[$key]->id,
                    'year' => $year,
                    'return_percent' => $pct,
                    'figure_type' => $type,
                ]);
            }
        }

        // Projects (~10, mix active/completed)
        $projects = [
            [
                'category_id' => $cats['rental_acquisition']->id,
                'title_mk' => 'Скопје Центар – Апартман А (Демо)',
                'title_en' => 'Skopje Centre – Apartment A (Demo)',
                'location' => 'Скопје, Центар',
                'status' => 'active',
                'invested_amount' => 85000.00,
                'target_value' => 95000.00,
                'target_return_percent' => 5.80,
                'progress_percent' => 68.00,
                'description_mk' => 'Двособен стан во центарот на Скопје, наменет за долгорочно издавање. Целосно реновиран во 2023 година. Ова е демо проект со симулирани бројки.',
                'description_en' => 'Two-bedroom apartment in central Skopje, intended for long-term rental. Fully renovated in 2023. This is a demo project with simulated figures.',
            ],
            [
                'category_id' => $cats['rental_acquisition']->id,
                'title_mk' => 'Аеродром – Студио Б (Демо)',
                'title_en' => 'Aerodrom – Studio B (Demo)',
                'location' => 'Скопје, Аеродром',
                'status' => 'active',
                'invested_amount' => 42000.00,
                'target_value' => 48000.00,
                'target_return_percent' => 5.20,
                'progress_percent' => 45.00,
                'description_mk' => 'Студио стан во населбата Аеродром, популарна локација за студентски кирии. Демо проект.',
                'description_en' => 'Studio apartment in Aerodrom neighbourhood, popular location for student rentals. Demo project.',
            ],
            [
                'category_id' => $cats['renovation']->id,
                'title_mk' => 'Карпош – Стан за реновирање В (Демо)',
                'title_en' => 'Karposh – Renovation Flat C (Demo)',
                'location' => 'Скопје, Карпош',
                'status' => 'active',
                'invested_amount' => 56000.00,
                'target_value' => 72000.00,
                'target_return_percent' => 9.50,
                'progress_percent' => 30.00,
                'description_mk' => 'Трособен стан во Карпош со потенцијал за целосно реновирање и препродажба. Демо проект.',
                'description_en' => 'Three-bedroom apartment in Karposh with full renovation and resale potential. Demo project.',
            ],
            [
                'category_id' => $cats['renovation']->id,
                'title_mk' => 'Гази Баба – Куќа за реновирање (Демо)',
                'title_en' => 'Gazi Baba – Renovation House (Demo)',
                'location' => 'Скопје, Гази Баба',
                'status' => 'completed',
                'invested_amount' => 95000.00,
                'target_value' => 118000.00,
                'target_return_percent' => 10.20,
                'progress_percent' => 100.00,
                'description_mk' => 'Индивидуална куќа реновирана и продадена во 2023 година. Демо проект со историски бројки.',
                'description_en' => 'Detached house renovated and sold in 2023. Demo project with historical figures.',
            ],
            [
                'category_id' => $cats['construction']->id,
                'title_mk' => 'Нов Буњаковец – Зграда Д (Демо)',
                'title_en' => 'Nov Bunjakovec – Building D (Demo)',
                'location' => 'Скопје, Буњаковец',
                'status' => 'active',
                'invested_amount' => 320000.00,
                'target_value' => 410000.00,
                'target_return_percent' => 12.00,
                'progress_percent' => 55.00,
                'description_mk' => 'Нова жилишна зграда во изградба, 12 станови. Планирана предаја Q2 2026. Демо проект.',
                'description_en' => 'New residential building under construction, 12 units. Planned handover Q2 2026. Demo project.',
            ],
            [
                'category_id' => $cats['construction']->id,
                'title_mk' => 'Охрид – Вила Е (Демо)',
                'title_en' => 'Ohrid – Villa E (Demo)',
                'location' => 'Охрид, Лагадин',
                'status' => 'active',
                'invested_amount' => 175000.00,
                'target_value' => 220000.00,
                'target_return_percent' => 11.50,
                'progress_percent' => 40.00,
                'description_mk' => 'Луксузна вила покрај Охридско Езеро, наменета за краткорочен туристички закуп. Демо проект.',
                'description_en' => 'Luxury villa by Lake Ohrid, intended for short-term tourist rental. Demo project.',
            ],
            [
                'category_id' => $cats['equities']->id,
                'title_mk' => 'Портфолио Акции Ж (Демо)',
                'title_en' => 'Equities Portfolio F (Demo)',
                'location' => 'Скопје',
                'status' => 'active',
                'invested_amount' => 50000.00,
                'target_value' => 56000.00,
                'target_return_percent' => 6.00,
                'progress_percent' => 60.00,
                'description_mk' => 'Диверзифицирано портфолио на акции на македонската берза. Демо проект.',
                'description_en' => 'Diversified portfolio of shares on the Macedonian Stock Exchange. Demo project.',
            ],
            [
                'category_id' => $cats['businesses']->id,
                'title_mk' => 'Деловен Простор З (Демо)',
                'title_en' => 'Business Premises G (Demo)',
                'location' => 'Скопје, Автокоманда',
                'status' => 'active',
                'invested_amount' => 68000.00,
                'target_value' => 78000.00,
                'target_return_percent' => 5.50,
                'progress_percent' => 50.00,
                'description_mk' => 'Деловен простор во Автокоманда, издаван на долгорочен закуп. Демо проект.',
                'description_en' => 'Business premises in Avtokoman, leased long-term. Demo project.',
            ],
            [
                'category_id' => $cats['furnishing']->id,
                'title_mk' => 'Скопје – Опремен Стан И (Демо)',
                'title_en' => 'Skopje – Furnished Apartment H (Demo)',
                'location' => 'Скопје, Центар',
                'status' => 'completed',
                'invested_amount' => 38000.00,
                'target_value' => 44000.00,
                'target_return_percent' => 7.20,
                'progress_percent' => 100.00,
                'description_mk' => 'Целосно опремен стан во центар, краткорочен закуп преку Airbnb. Завршен во 2023. Демо.',
                'description_en' => 'Fully furnished central apartment, short-term rental via Airbnb. Completed 2023. Demo.',
            ],
            [
                'category_id' => $cats['rental_acquisition']->id,
                'title_mk' => 'Тетово – Стан Ј (Демо)',
                'title_en' => 'Tetovo – Apartment J (Demo)',
                'location' => 'Тетово',
                'status' => 'completed',
                'invested_amount' => 32000.00,
                'target_value' => 36500.00,
                'target_return_percent' => 5.10,
                'progress_percent' => 100.00,
                'description_mk' => 'Двособен стан во Тетово, издаван и продаден во 2022 година. Демо проект.',
                'description_en' => 'Two-bedroom apartment in Tetovo, rented and sold in 2022. Demo project.',
            ],
        ];

        $createdProjects = [];
        foreach ($projects as $data) {
            $createdProjects[] = Project::create($data);
        }

        // Project updates for first few projects
        ProjectUpdate::create([
            'project_id' => $createdProjects[0]->id,
            'date' => '2024-11-15',
            'text_mk' => 'Пронајден закупец, договор потпишан за 12 месеци. Месечна кирија 450 EUR. (Демо)',
            'text_en' => 'Tenant found, 12-month contract signed. Monthly rent EUR 450. (Demo)',
        ]);
        ProjectUpdate::create([
            'project_id' => $createdProjects[0]->id,
            'date' => '2024-09-01',
            'text_mk' => 'Завршени ситни поправки, станот спремен за издавање. (Демо)',
            'text_en' => 'Minor repairs completed, apartment ready for rental. (Demo)',
        ]);
        ProjectUpdate::create([
            'project_id' => $createdProjects[2]->id,
            'date' => '2024-10-20',
            'text_mk' => 'Добиена градежна дозвола за реновирање. Работите почнуваат ноември. (Демо)',
            'text_en' => 'Renovation permit received. Works starting November. (Demo)',
        ]);
        ProjectUpdate::create([
            'project_id' => $createdProjects[4]->id,
            'date' => '2024-12-01',
            'text_mk' => 'Завршени основи, монтажа на скелиња во тек. Напредок 55%. (Демо)',
            'text_en' => 'Foundations complete, scaffolding installation ongoing. Progress 55%. (Demo)',
        ]);
        ProjectUpdate::create([
            'project_id' => $createdProjects[4]->id,
            'date' => '2024-08-15',
            'text_mk' => 'Почнати земјани работи, сите дозволи добиени. (Демо)',
            'text_en' => 'Earthworks started, all permits obtained. (Demo)',
        ]);

        // Investment plan for Marko (confirmed, 100% allocated)
        $plan = InvestmentPlan::create([
            'user_id' => $marko->id,
            'total_capital' => 150000.00,
            'status' => 'confirmed',
            'confirmed_at' => now()->subDays(10),
        ]);

        $allocations = [
            ['category_id' => $cats['rental_acquisition']->id, 'percent' => 30.00],
            ['category_id' => $cats['renovation']->id,         'percent' => 25.00],
            ['category_id' => $cats['construction']->id,       'percent' => 20.00],
            ['category_id' => $cats['equities']->id,           'percent' => 10.00],
            ['category_id' => $cats['businesses']->id,         'percent' => 10.00],
            ['category_id' => $cats['furnishing']->id,         'percent' => 5.00],
        ];

        foreach ($allocations as $alloc) {
            PlanAllocation::create(array_merge($alloc, ['investment_plan_id' => $plan->id]));
        }
    }
}
