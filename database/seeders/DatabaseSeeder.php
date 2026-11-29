<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(813) 555-0159',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearcurrent.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(813) 555-0159',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'routes@clearcurrent.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(813) 555-0159',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearcurrent Aquatics',
            'company_phone' => '(813) 555-0159',
            'company_email' => 'hello@clearcurrent.example',
            'whatsapp' => '18135550159',
            'service_area' => 'Tampa, St. Petersburg, Clearwater, Brandon & Tampa Bay',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Freshwater Visit', 'sku' => 'AQ-FW', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Reef Visit', 'sku' => 'AQ-REEF', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Water Change 50gal', 'sku' => 'AQ-WC50', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Filter Media Kit', 'sku' => 'SUP-MEDIA', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 60],
            ['name' => 'Test Kit Refill', 'sku' => 'SUP-TEST', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 45],
            ['name' => 'Heater Loaner Unit', 'sku' => 'EQ-HEAT', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 0, 'stock_qty' => 15],
            ['name' => 'Algae Remediation Visit', 'sku' => 'AQ-ALG', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Cycling Support Visit', 'sku' => 'AQ-CYCLE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'phone' => '(813) 555-3301', 'company' => null, 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33602', 'address' => '400 E Jackson St'],
            ['name' => 'Liam Hart', 'email' => 'liam@baylobbies.com', 'phone' => '(813) 555-3310', 'company' => 'Bay Lobbies PM', 'city' => 'St. Petersburg', 'state' => 'FL', 'zip' => '33701', 'address' => '200 Central Ave'],
            ['name' => 'Nora Ellis', 'email' => 'ops@clearwaterhotels.com', 'phone' => '(813) 555-3399', 'company' => 'Clearwater Hotels', 'city' => 'Clearwater', 'state' => 'FL', 'zip' => '33755', 'address' => '500 Cleveland St'],
            ['name' => 'Owen Park', 'email' => 'owen.park@example.com', 'phone' => '(813) 555-3188', 'company' => null, 'city' => 'Brandon', 'state' => 'FL', 'zip' => '33511', 'address' => '1000 W Brandon Blvd'],
            ['name' => 'Chloe Ng', 'email' => 'chloe@harbourview.org', 'phone' => '(813) 555-3177', 'company' => 'Harbour View Realty', 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33606', 'address' => '300 S Hyde Park'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Freshwater monthly — Brooks 75g', 'service_type' => 'fresh', 'status' => 'scheduled', 'sq_ft' => 75, 'quoted_amount' => 95],
            ['customer' => 1, 'title' => 'Reef polish — Bay Lobbies lobby', 'service_type' => 'reef', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 160],
            ['customer' => 2, 'title' => 'Algae remediation — Clearwater', 'service_type' => 'algae', 'status' => 'quoted', 'sq_ft' => 55, 'quoted_amount' => 140],
            ['customer' => 3, 'title' => 'Equipment service — heater swap', 'service_type' => 'equip', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 120, 'final_amount' => 115],
            ['customer' => 4, 'title' => 'New tank cycling — Brandon', 'service_type' => 'cycle', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 270, 'final_amount' => 260],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Clearcurrent ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Route visit — Brooks freshwater'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lobby reef — Bay Lobbies'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'reef',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Glass Polish Alone Is Not Maintenance',
                'excerpt' => 'Pretty front panes hide rising nitrates.',
                'cover' => 'https://images.unsplash.com/photo-1524704654690-b56af26e9bf2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearcurrent logs parameters every visit so Tampa tanks stay stable between appointments.",
            ],
            [
                'title' => 'Reef Visits: Alkalinity Notes Matter',
                'excerpt' => 'Shine without chemistry is temporary.',
                'cover' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document salinity and alkalinity alongside glass and skimmer checks.",
            ],
            [
                'title' => 'Lobby Tanks Need Route Discipline',
                'excerpt' => 'Commercial aquariums fail when visits slip.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP-scheduled routes keep lobby managers from guessing when the next water change lands.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Ammonia spike after weekend', 'body' => "1. Test immediately.
2. Partial water change if indicated.
3. Check filter media.
4. Log values on the tank record and schedule follow-up."],
            ['category' => 'issues', 'title' => 'Heater failed overnight', 'body' => "Install loaner from inventory, note wattage, and invoice replacement parts."],
            ['category' => 'guides', 'title' => 'Homeowner prep before a visit', 'body' => "1. Clear cabinet access.
2. Note recent livestock additions.
3. Share gate codes.
4. Leave salt mix location if applicable."],
            ['category' => 'guides', 'title' => 'From intake to monthly plan', 'body' => "Site survey.
Plan quote.
Route schedule.
Visit logs.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a tank/route job.
3. Schedule visits.
4. Track media kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tanks, inventory, invoices, scheduling.
Staff: route-facing visit records."],
            ['category' => 'troubleshoot', 'title' => 'Media kit stock zero mid-route', 'body' => "Return unused kits from completed jobs. Adjust stock after count. Reorder test refills."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
