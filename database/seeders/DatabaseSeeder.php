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
                'phone' => '(617) 555-0965',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cardiorahf.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0965',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@cardiorahf.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0965',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cardiora Heart Failure Clinic',
            'company_phone' => '(617) 555-0965',
            'company_email' => 'hello@cardioraHF.example',
            'whatsapp' => '16175550965',
            'service_area' => 'Boston, Cambridge, Quincy & MetroWest',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'GDMT Titration Clinic', 'sku' => 'CR-GDM', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Remote Weight Monitoring', 'sku' => 'CR-REM', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'IV Diuretic Infusion Day', 'sku' => 'CR-INF', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 640, 'stock_qty' => 999],
            ['name' => 'Device Clinic Handoff', 'sku' => 'CR-DEV', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Advanced HF Referral', 'sku' => 'CR-ADV', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Caregiver Education Visit', 'sku' => 'CR-EDU', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Remote Scale Kit', 'sku' => 'CR-SCL', 'category' => 'supplies', 'unit_cost' => 38, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Infusion Supply Pack', 'sku' => 'CR-KIT', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Cho', 'email' => 'helen@example.com', 'phone' => '(617) 555-7701', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02111', 'address' => '200 Kneeland St'],
            ['name' => 'Paul Rivera', 'email' => 'ops@metrowestcard.example', 'phone' => '(617) 555-7710', 'company' => 'MetroWest Cardiology', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '100 Technology Sq'],
            ['name' => 'Grace Kim', 'email' => 'grace@quincyprimary.org', 'phone' => '(617) 555-7799', 'company' => 'Quincy Primary Care', 'city' => 'Quincy', 'state' => 'MA', 'zip' => '02169', 'address' => '114 Whitwell St'],
            ['name' => 'Owen Blake', 'email' => 'owen.blake@example.com', 'phone' => '(781) 555-4188', 'company' => null, 'city' => 'Newton', 'state' => 'MA', 'zip' => '02458', 'address' => '2014 Washington St'],
            ['name' => 'Nadia Hassan', 'email' => 'nadia@harborhf.example', 'phone' => '(617) 555-4177', 'company' => 'Harbor HF Network', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02210', 'address' => '500 Northern Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'GDMT titration — Cho', 'service_type' => 'gdmt', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 320],
            ['customer' => 1, 'title' => 'Remote weights — MetroWest Card', 'service_type' => 'remote', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 89],
            ['customer' => 2, 'title' => 'Infusion day — Quincy Primary', 'service_type' => 'infusion', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 640],
            ['customer' => 3, 'title' => 'Device handoff — Blake', 'service_type' => 'device', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 280, 'final_amount' => 280],
            ['customer' => 4, 'title' => 'Advanced referral — Harbor HF', 'service_type' => 'advanced', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 780, 'final_amount' => 780],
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
                    'notes' => 'Seeded demo job for Cardiora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'GDMT visit — Cho'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Infusion day — Quincy Primary'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'infusion',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'GDMT Titration Boards Patients Can Follow',
                'excerpt' => 'Med steps need one case file.',
                'cover' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d9601?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cardiora stores titration clocks on the HF job before the next visit.",
            ],
            [
                'title' => 'Remote Weights Without Alert Chaos',
                'excerpt' => 'Scale alerts belong next to the nurse board.',
                'cover' => 'https://images.unsplash.com/photo-1573497019940-c28a57d18df1?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish thresholds beside the invoice so teams are not guessing.",
            ],
            [
                'title' => 'Infusion Days That Actually Start On Time',
                'excerpt' => 'Vial kits need shared ETAs.',
                'cover' => 'https://images.unsplash.com/photo-1504439905071-c0f33ab9a19e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Infusion slots barcode packs on one board.",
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
            ['category' => 'issues', 'title' => 'Weight alert without nurse slot', 'body' => "1. Pause alert.
2. Confirm nurse coverage.
3. Offer same-day call or clinic.
4. Note on HF case."],
            ['category' => 'issues', 'title' => 'Infusion kit stock low', 'body' => "Check open infusion days still holding kits. Restock after count. Adjust inventory."],
            ['category' => 'guides', 'title' => 'First HF clinic visit checklist', 'body' => "1. Bring medication list.
2. Note recent weights.
3. Arrive 15 minutes early.
4. List device IDs if any."],
            ['category' => 'guides', 'title' => 'From referral to infusion day', 'body' => "Referral.
Titration.
Remote monitoring.
Infusion as needed.
Device handoff.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create HF cases.
3. Schedule titration/infusions.
4. Track scales and infusion kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Infusion day double-booked', 'body' => "Check appointment board for overlapping infusion windows. Move non-urgent visits."],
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
