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
                'phone' => '(410) 555-0174',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@keelwrightmarine.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(410) 555-0174',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'yard@keelwrightmarine.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(410) 555-0174',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keelwright Marine Repair',
            'company_phone' => '(410) 555-0174',
            'company_email' => 'hello@keelwrightmarine.example',
            'whatsapp' => '14105550174',
            'service_area' => 'Annapolis, Baltimore, Eastport & Chesapeake Bay',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Gelcoat Repair Kit', 'sku' => 'KW-GC-01', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 125, 'stock_qty' => 28],
            ['name' => 'Fiberglass Cloth Pack', 'sku' => 'KW-FG-01', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Marine Epoxy Quart', 'sku' => 'KW-EP-1', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 68, 'stock_qty' => 36],
            ['name' => 'Bottom Paint Gallon', 'sku' => 'KW-BP-1', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 145, 'stock_qty' => 22],
            ['name' => 'Yard Labor Hour', 'sku' => 'KW-LAB-H', 'category' => 'labor', 'unit_cost' => 0, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Haul-Out Slot', 'sku' => 'KW-HO-1', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Winterization Package', 'sku' => 'KW-WIN-1', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 289, 'stock_qty' => 999],
            ['name' => 'Through-Hull Seal Kit', 'sku' => 'KW-TH-1', 'category' => 'parts', 'unit_cost' => 16, 'unit_price' => 48, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Whitfield', 'email' => 'dana@eastportmarina.com', 'phone' => '(410) 555-2201', 'company' => 'Eastport Marina', 'city' => 'Annapolis', 'state' => 'MD', 'zip' => '21403', 'address' => '707 Second St'],
            ['name' => 'Marcus Chen', 'email' => 'marcus.chen@example.com', 'phone' => '(410) 555-2210', 'company' => null, 'city' => 'Annapolis', 'state' => 'MD', 'zip' => '21401', 'address' => '18 Market Space'],
            ['name' => 'Priya Shah', 'email' => 'ops@baylinebrokerage.com', 'phone' => '(443) 555-2299', 'company' => 'Bayline Brokerage', 'city' => 'Baltimore', 'state' => 'MD', 'zip' => '21224', 'address' => '2809 Boston St'],
            ['name' => 'Owen Blake', 'email' => 'owen.blake@example.com', 'phone' => '(410) 555-2188', 'company' => null, 'city' => 'Edgewater', 'state' => 'MD', 'zip' => '21037', 'address' => '10 Pier One Rd'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@chesapeakecharters.com', 'phone' => '(410) 555-2177', 'company' => 'Chesapeake Charters', 'city' => 'Annapolis', 'state' => 'MD', 'zip' => '21403', 'address' => '301 Fourth St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Fiberglass blister repair — Eastport 32', 'service_type' => 'fiberglass', 'status' => 'scheduled', 'sq_ft' => 32, 'quoted_amount' => 4800],
            ['customer' => 1, 'title' => 'Mechanical cooling rebuild — Chen 28', 'service_type' => 'mechanical', 'status' => 'in_progress', 'sq_ft' => 28, 'quoted_amount' => 2650],
            ['customer' => 2, 'title' => 'Haul-out + bottom paint — Bayline listing', 'service_type' => 'haulout', 'status' => 'quoted', 'sq_ft' => 36, 'quoted_amount' => 3200],
            ['customer' => 3, 'title' => 'Through-hull rebed — Blake runabout', 'service_type' => 'throughhull', 'status' => 'completed', 'sq_ft' => 22, 'quoted_amount' => 980, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Winterization fleet — Chesapeake Charters', 'service_type' => 'winterize', 'status' => 'invoiced', 'sq_ft' => 120, 'quoted_amount' => 4200, 'final_amount' => 4150],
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
                    'notes' => 'Seeded demo job for Keelwright ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Yard estimate — Eastport 32'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'survey',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Cooling follow-up — Chen 28'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'repair',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Osmosis vs Cosmetic Blisters on Chesapeake Hulls',
                'excerpt' => 'When gelcoat stars mean moisture — and when they do not.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Keelwright moisture-meters and opens suspect laminates so Annapolis owners do not pay for full barrier coats when a fairing patch would do.",
            ],
            [
                'title' => 'Haul-Out Timing Before Bay Freeze',
                'excerpt' => 'Bottom paint windows and travel-lift bookings fill fast.',
                'cover' => 'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule wash, barrier, and antifoul together so splash dates survive holiday yard congestion.",
            ],
            [
                'title' => 'Through-Hulls: Rebed Before They Weep',
                'excerpt' => 'Hose clamps and bedding compounds are cheaper than bilge drama.',
                'cover' => 'https://images.unsplash.com/photo-1468413253725-0d5181091126?auto=format&fit=crop&w=1200&q=80',
                'body' => "A quick haul for seacock service beats discovering a drip offshore on a Saturday.",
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
            ['category' => 'issues', 'title' => 'Soft deck around a stanchion base', 'body' => "1. Probe core for wetness.
2. Open and dry.
3. Rebuild with epoxy and cloth.
4. Rebed hardware with proper sealant."],
            ['category' => 'issues', 'title' => 'Engine overheats after idle in the creek', 'body' => "Check raw-water intake, impeller, and heat exchanger. Keelwright baselines cooling before quoting a powerhead."],
            ['category' => 'guides', 'title' => 'Pre-haul checklist for Annapolis captains', 'body' => "Remove personal gear. Note thru-hull locations. Share last haul date. Confirm bottom paint preference."],
            ['category' => 'guides', 'title' => 'How Keelwright stages a fiberglass repair', 'body' => "Survey → moisture map → open → dry → laminate → fair → gelcoat → document."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a repair job.
3. Schedule yard appointments.
4. Track parts inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: yard-facing records."],
            ['category' => 'troubleshoot', 'title' => 'Parts stock shows zero but bins are full', 'body' => "Check open jobs still holding reserved kits. Return unused parts on completed projects."],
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
