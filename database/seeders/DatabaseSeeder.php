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
                'phone' => '(614) 555-0265',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cutgrade.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0265',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@cutgrade.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0265',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cutgrade Excavation',
            'company_phone' => '(614) 555-0265',
            'company_email' => 'hello@cutgrade.example',
            'whatsapp' => '16145550265',
            'service_area' => 'Columbus, Dublin, Westerville & Franklin County',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Excavator Day (mid)', 'sku' => 'MACH-EX-D', 'category' => 'equipment', 'unit_cost' => 650, 'unit_price' => 1200, 'stock_qty' => 6],
            ['name' => 'Dozer Day', 'sku' => 'MACH-DZ-D', 'category' => 'equipment', 'unit_cost' => 580, 'unit_price' => 1100, 'stock_qty' => 4],
            ['name' => 'Dump Truck Haul Load', 'sku' => 'HAUL-LD-1', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Site Clearing Allowance', 'sku' => 'CLR-AL-1', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Laser Grade Kit', 'sku' => 'EQ-LSR-1', 'category' => 'equipment', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 5],
            ['name' => 'Erosion Matting Roll', 'sku' => 'ERO-MT-1', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Site Quote Visit', 'sku' => 'SVC-QT-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Final Grade Pass', 'sku' => 'GRD-FN-1', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 780, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@example.com', 'phone' => '(614) 555-3301', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43222', 'address' => '1100 W Broad'],
            ['name' => 'David Ruiz', 'email' => 'david@sciotobuilds.example', 'phone' => '(614) 555-3310', 'company' => 'Scioto Builds', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5500 Bridge Park'],
            ['name' => 'Amira Cole', 'email' => 'ops@westervillepads.example', 'phone' => '(614) 555-3399', 'company' => 'Westerville Pads', 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '40 W Main'],
            ['name' => 'Tom Nguyen', 'email' => 'tom.nguyen@example.com', 'phone' => '(614) 555-3188', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '200 N High'],
            ['name' => 'Sofia Berg', 'email' => 'sofia@oakpine.example', 'phone' => '(740) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '3000 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Clear + rough grade — Park lot', 'service_type' => 'grade', 'status' => 'scheduled', 'sq_ft' => 18000, 'quoted_amount' => 28500],
            ['customer' => 1, 'title' => 'Mass dig — Scioto Builds pad', 'service_type' => 'mass', 'status' => 'in_progress', 'sq_ft' => 24000, 'quoted_amount' => 62000],
            ['customer' => 2, 'title' => 'Site quote — Westerville Pads', 'service_type' => 'clear', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Drainage swale — High St lot', 'service_type' => 'drain', 'status' => 'completed', 'sq_ft' => 9000, 'quoted_amount' => 12400, 'final_amount' => 12100],
            ['customer' => 4, 'title' => 'Final grade — Grove City', 'service_type' => 'final', 'status' => 'invoiced', 'sq_ft' => 12000, 'quoted_amount' => 7800, 'final_amount' => 7800],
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
                    'notes' => 'Seeded demo job for Cutgrade ERP.',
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
            ['title' => 'Site walk — Park lot'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walk',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Machine day — Scioto pad'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Rough Grade Tolerances Matter to Concrete',
                'excerpt' => 'Pads that are \'close enough\' cost foundation days.',
                'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cutgrade checks elevations before calling the next trade.",
            ],
            [
                'title' => 'Haul Tickets and Spoil: Keeping Sites Honest',
                'excerpt' => 'Mystery piles are budget leaks.',
                'cover' => 'https://images.unsplash.com/photo-1590496793929-36417d311cb4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log loads on the job so GCs see where material went.",
            ],
            [
                'title' => 'Drainage Graded In, Not Added Later',
                'excerpt' => 'Swales belong in the earthwork scope.',
                'cover' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
                'body' => "Positive flow is cheaper than fixing ponding after sod.",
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
            ['category' => 'issues', 'title' => 'Rain delays mid dig', 'body' => "Secure slopes, cover spoil if required, update machine-day log, reschedule with GC."],
            ['category' => 'issues', 'title' => 'Utility mark conflict', 'body' => "Stop dig. Confirm 811 marks. Adjust trench path with GC before continuing."],
            ['category' => 'guides', 'title' => 'GC checklist before excavator day', 'body' => "Confirm stakes. Share utility plans. Clear access. Note dump site. Align weather window."],
            ['category' => 'guides', 'title' => 'From clear to final grade', 'body' => "Clear.
Mass dig.
Rough grade.
Drainage.
Final grade prep."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add GC/customers.
2. Create a site job.
3. Schedule machine days.
4. Track equipment and haul.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, machines, invoices, scheduling.
Staff: field hours and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Machine day shows booked but operator free', 'body' => "Check weather hold flags and job status. Free the calendar slot if cancelled."],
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
