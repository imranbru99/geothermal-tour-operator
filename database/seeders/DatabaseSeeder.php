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
                'phone' => '(775) 555-3501',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fumarift.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(775) 555-3501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tours@fumarift.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(775) 555-3501',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fumarift Geothermal Circuits',
            'company_phone' => '(775) 555-3501',
            'company_email' => 'hello@fumarift.example',
            'whatsapp' => '17755553501',
            'service_area' => 'Reno, Northern Nevada & U.S. geothermal tour corridors',
            'tax_rate' => '8.265',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Steam Brief', 'sku' => 'FR-BRIEF', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 265, 'stock_qty' => 999],
            ['name' => 'Vent Match Desk', 'sku' => 'FR-VENT', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 475, 'stock_qty' => 999],
            ['name' => 'Field Stack', 'sku' => 'FR-FIELD', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'FR-KIT', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'FR-XFER', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Geothermal Credit Pack', 'sku' => 'FR-STEAM', 'category' => 'supplies', 'unit_cost' => 54, 'unit_price' => 0, 'stock_qty' => 34],
            ['name' => 'Private Guide Add-On', 'sku' => 'FR-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'FR-SUP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(775) 555-3901', 'company' => null, 'city' => 'Reno', 'state' => 'NV', 'zip' => '89501', 'address' => '100 N Virginia St'],
            ['name' => 'Evan Brooks', 'email' => 'evan@steamboatvent.example', 'phone' => '(775) 555-3910', 'company' => 'Steamboat Vent Collective', 'city' => 'Sparks', 'state' => 'NV', 'zip' => '89431', 'address' => '100 Victorian Ave'],
            ['name' => 'Maya Quinn', 'email' => 'ops@carsonserve.example', 'phone' => '(775) 555-3999', 'company' => 'Carson Serve Collective', 'city' => 'Carson City', 'state' => 'NV', 'zip' => '89701', 'address' => '200 N Carson St'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(775) 555-3188', 'company' => null, 'city' => 'Incline Village', 'state' => 'NV', 'zip' => '89451', 'address' => '222 Village Blvd'],
            ['name' => 'Avery Ng', 'email' => 'avery@fumariftnet.example', 'phone' => '(775) 555-3177', 'company' => 'Fumarift Network', 'city' => 'Reno', 'state' => 'NV', 'zip' => '89502', 'address' => '300 E 2nd St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 265],
            ['customer' => 1, 'title' => 'Vent - Steamboat Vent', 'service_type' => 'vent', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 475],
            ['customer' => 2, 'title' => 'Field - Carson Serve', 'service_type' => 'field', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 210],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 90, 'final_amount' => 90],
            ['customer' => 4, 'title' => 'Transfer - Fumarift Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 155, 'final_amount' => 155],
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
                    'notes' => 'Seeded demo job for Fumarift ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.265/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.265/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.265/100), 2) : 0,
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
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Vent - Steamboat Vent'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'vent',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Steam Briefs Need Vent Windows on Day One',
                'excerpt' => 'A vague field list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fumarift keeps field holds and kit counts on one Reno board.",
            ],
            [
                'title' => 'Field Stacks Fail Without Access Backups',
                'excerpt' => 'A pin alone is not a geothermal plan.',
                'cover' => 'https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1200&q=80',
                'body' => "Field jobs attach viewing notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose gear counts.',
                'cover' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per tour.",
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
            ['category' => 'issues', 'title' => 'Vent access cancelled after field days locked', 'body' => "Open the vent desk, hold field days, then update the tour with alternate overlooks."],
            ['category' => 'issues', 'title' => 'Kit short mid-circuit', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First geothermal brief checklist', 'body' => "1. List fields and dates.
2. Note vent preferences.
3. Share heat windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last fumarole evening', 'body' => "Brief.
Vent match.
Field stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create geothermal tours.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-tour', 'body' => "Reconcile issued packs against open tours, restock, and pause add-ons until counts match."],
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
