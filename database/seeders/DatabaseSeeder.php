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
                'phone' => '(608) 555-0414',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@loomlightcraft.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(608) 555-0414',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@loomlightcraft.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(608) 555-0414',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Loomlight Craft Co',
            'company_phone' => '(608) 555-0414',
            'company_email' => 'hello@loomlightcraft.example',
            'whatsapp' => '16085550414',
            'service_area' => 'Madison, Middleton, Fitchburg & Dane County',
            'tax_rate' => '5.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Workshop Seat — Standard', 'sku' => 'CH-CLS', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Beginner Crochet Kit', 'sku' => 'CH-KIT', 'category' => 'inventory', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 40],
            ['name' => 'Merino Yarn Skein', 'sku' => 'CH-YRN', 'category' => 'inventory', 'unit_cost' => 7, 'unit_price' => 18, 'stock_qty' => 200],
            ['name' => 'Makerspace Hour', 'sku' => 'CH-MSP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 999],
            ['name' => 'Party Craft Night — Per Guest', 'sku' => 'CH-PTY', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Embroidery Hoop Pack', 'sku' => 'CH-EMP', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Framing Guidance Session', 'sku' => 'CH-FRM', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Needle Set — Assorted', 'sku' => 'CH-NDL', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 9, 'stock_qty' => 120],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Morse', 'email' => 'lila@example.com', 'phone' => '(608) 555-4701', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '53703', 'address' => '100 State St'],
            ['name' => 'Ben Ortiz', 'email' => 'ben@capitolmakers.example', 'phone' => '(608) 555-4710', 'company' => 'Capitol Makers Club', 'city' => 'Madison', 'state' => 'WI', 'zip' => '53703', 'address' => '200 E Washington'],
            ['name' => 'Hannah Berg', 'email' => 'events@middletonarts.org', 'phone' => '(608) 555-4799', 'company' => 'Middleton Arts League', 'city' => 'Middleton', 'state' => 'WI', 'zip' => '53562', 'address' => '7500 Hubbard Ave'],
            ['name' => 'Owen Price', 'email' => 'owen.price@example.com', 'phone' => '(608) 555-4488', 'company' => null, 'city' => 'Fitchburg', 'state' => 'WI', 'zip' => '53711', 'address' => '5500 Lacy Rd'],
            ['name' => 'Sofia Kim', 'email' => 'sofia@danecountyptas.example', 'phone' => '(608) 555-4477', 'company' => 'Dane County PTA Crafts', 'city' => 'Madison', 'state' => 'WI', 'zip' => '53715', 'address' => '500 W Washington'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Workshop seats — Morse intro crochet', 'service_type' => 'workshop', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 45],
            ['customer' => 1, 'title' => 'Kit build — Capitol Makers Club', 'service_type' => 'kits', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Party night — Middleton Arts', 'service_type' => 'party', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 576],
            ['customer' => 3, 'title' => 'Yarn restock — Price blanket', 'service_type' => 'yarn', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 144, 'final_amount' => 144],
            ['customer' => 4, 'title' => 'Makerspace block — PTA Crafts', 'service_type' => 'makerspace', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 132, 'final_amount' => 132],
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
                    'notes' => 'Seeded demo job for Loomlight ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2) : 0,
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
            ['title' => 'Intro crochet — Lila Morse'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(20, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Party craft night — Middleton Arts'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'party',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(20, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Dye Lots Are Not Optional',
                'excerpt' => 'Matching skeins save projects.',
                'cover' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Loomlight tracks lot numbers on yarn inventory so leftover balls still match.",
            ],
            [
                'title' => 'Workshop Seats Without Ghost Guests',
                'excerpt' => 'Capacity and kits reserve together.',
                'cover' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Class appointments pull materials so the table is ready when students arrive.",
            ],
            [
                'title' => 'Party Craft Nights That Stay Stocked',
                'excerpt' => 'Private kits need inventory holds.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "Party bookings reserve seats, kits, and cleanup windows in one job.",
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
            ['category' => 'issues', 'title' => 'Class overbooked beyond table capacity', 'body' => "1. Check appointment count.
2. Move extras to waitlist.
3. Adjust capacity.
4. Message guests on WhatsApp."],
            ['category' => 'issues', 'title' => 'Kit missing a component', 'body' => "Rebuild from supplies inventory, adjust stock_qty, and note the shortage on the kit SKU."],
            ['category' => 'guides', 'title' => 'Choosing yarn for your first scarf', 'body' => "1. Pick fiber.
2. Match dye lot.
3. Confirm needle size.
4. Buy a spare skein.
5. Ask about classes."],
            ['category' => 'guides', 'title' => 'From first visit to workshop regular', 'body' => "Browse.
Buy kit.
Book class.
Reserve makerspace.
Join party nights."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create class/order jobs.
3. Schedule workshops.
4. Track yarn and kit stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: class and counter updates."],
            ['category' => 'troubleshoot', 'title' => 'Makerspace rental missing tool checklist', 'body' => "Open the rental job, attach the tool list, and require deposit before key handoff."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
