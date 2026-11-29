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
                'phone' => '(713) 555-3204',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@zenithwake.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-3204',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'flights@zenithwake.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-3204',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Zenithwake Space Broker',
            'company_phone' => '(713) 555-3204',
            'company_email' => 'hello@zenithwake.example',
            'whatsapp' => '17135553204',
            'service_area' => 'Houston, Greater Houston & U.S. space tourism corridors',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Zenith Brief', 'sku' => 'ZW-BRIEF', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Provider Match Desk', 'sku' => 'ZW-PROV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Flight Stack', 'sku' => 'ZW-FLIGHT', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 950, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'ZW-KIT', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'ZW-XFER', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 310, 'stock_qty' => 999],
            ['name' => 'Space Credit Pack', 'sku' => 'ZW-ZEN', 'category' => 'supplies', 'unit_cost' => 36, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Private Broker Add-On', 'sku' => 'ZW-PRIV', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Flight-Week Support Day', 'sku' => 'ZW-SUP', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 250, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(713) 555-3901', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '1200 Smith St'],
            ['name' => 'Evan Brooks', 'email' => 'evan@gulfcoastorbit.example', 'phone' => '(713) 555-3910', 'company' => 'Gulf Coast Orbit Collective', 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77478', 'address' => '100 Town Center Blvd'],
            ['name' => 'Maya Quinn', 'email' => 'ops@spacecityserve.example', 'phone' => '(713) 555-3999', 'company' => 'Space City Serve Collective', 'city' => 'The Woodlands', 'state' => 'TX', 'zip' => '77380', 'address' => '200 Lake Woodlands Dr'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(713) 555-3188', 'company' => null, 'city' => 'Katy', 'state' => 'TX', 'zip' => '77494', 'address' => '222 Franz Rd'],
            ['name' => 'Avery Ng', 'email' => 'avery@zenithwakenet.example', 'phone' => '(713) 555-3177', 'company' => 'Zenithwake Network', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77056', 'address' => '300 Post Oak Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 14, 'quoted_amount' => 1200],
            ['customer' => 1, 'title' => 'Provider - Gulf Coast Orbit', 'service_type' => 'provider', 'status' => 'in_progress', 'sq_ft' => 16, 'quoted_amount' => 2800],
            ['customer' => 2, 'title' => 'Flight - Space City Serve', 'service_type' => 'flight', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 950],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Transfer - Zenithwake Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 310, 'final_amount' => 310],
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
                    'notes' => 'Seeded demo job for Zenithwake ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Provider - Gulf Coast Orbit'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'provider',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Zenith Briefs Need Provider Windows on Day One',
                'excerpt' => 'A vague mission class creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
                'body' => "Zenithwake keeps flight holds and kit counts on one Houston board.",
            ],
            [
                'title' => 'Flight Stacks Fail Without Quieter Backups',
                'excerpt' => 'A pin alone is not a space tourism plan.',
                'cover' => 'https://images.unsplash.com/photo-1436491867336-4411176ae2e2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Flight jobs attach schedule notes before deposits lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose gear counts.',
                'cover' => 'https://images.unsplash.com/photo-1540962351504-03099fad2af1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per flight.",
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
            ['category' => 'issues', 'title' => 'Provider cancelled after training nights locked', 'body' => "Open the provider desk, hold training days, then update the brief with alternate operators."],
            ['category' => 'issues', 'title' => 'Kit short mid-program', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First space tourism brief checklist', 'body' => "1. List mission class and dates.
2. Note medical preferences.
3. Share training windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last pad day', 'body' => "Brief.
Provider match.
Flight stack.
Kit routing.
Transfer logistics.
Flight-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create flight briefs.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: flights, inventory, invoices, scheduling.
Staff: booking status and client updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-program', 'body' => "Reconcile issued packs against open flights, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
