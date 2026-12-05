<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Enums\OrderStage;
use App\Enums\PaymentMethod;
use App\Enums\RevisionStatus;
use App\Enums\Role;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\MaterialPlanner;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Sample data for a mid-sized workshop through 2026. Every account's password is "password".
 */
class DatabaseSeeder extends Seeder
{
    private array $users = [];

    public function run(): void
    {
        mt_srand(2026);
        $this->call(RolesAndPermissionsSeeder::class);

        $this->seedStaff();
        $clients = $this->seedClients();
        $this->seedCatalogue();
        $this->seedOrders($clients);
        $this->restock();
    }

    /**
     * Historic deliveries drew the opening stock down to nothing. Book a goods-received
     * top-up so the store looks like a working one, then re-reserve the open orders.
     * Two lines are left deliberately thin so the low-stock warnings have something to show.
     */
    private function restock(): void
    {
        $planner = app(\App\Services\MaterialPlanner::class);
        $thin = ['Mesh back, black', 'Leather hide, tan'];

        \App\Models\MaterialReservation::whereNull('consumed_at')->delete();
        foreach (Material::all() as $m) {
            $m->update(['stock_qty' => 100000, 'reserved_qty' => 0]);
        }
        $open = \App\Models\Order::open()->get();
        $open->each(fn ($o) => $planner->reserve($o));

        foreach (Material::all() as $m) {
            $buffer = in_array($m->name, $thin, true) ? $m->reorder_level * 0.6 : $m->reorder_level * (2 + mt_rand(0, 20) / 10);
            $m->update(['stock_qty' => round($m->reserved_qty + $buffer, $m->unit === 'pc' || $m->unit === 'pcs' ? 0 : 2)]);
        }
    }

    private function user(string $name, string $email, Role $role, array $extra = []): User
    {
        $u = User::create(['name' => $name, 'email' => $email, 'password' => 'password'] + $extra);
        $u->forceFill(['email_verified_at' => now()])->save();
        $u->assignRole($role->value);

        return $this->users[$email] = $u;
    }

    private function seedStaff(): void
    {
        $this->user('Naledi Okafor', 'admin@apex.test', Role::Admin, ['job_title' => 'Operations manager', 'team' => 'Operations', 'phone' => '+256 772 100 200']);
        $this->user('Brian Tumusiime', 'sales@apex.test', Role::SalesManager, ['job_title' => 'Sales manager', 'team' => 'Corporate accounts', 'phone' => '+256 772 410 118']);
        $this->user('Grace Achieng', 'grace@apex.test', Role::SalesManager, ['job_title' => 'Sales manager', 'team' => 'Hospitality']);
        $this->user('Ivan Kato', 'ivan@apex.test', Role::SalesManager, ['job_title' => 'Sales manager', 'team' => 'Education & public']);
        $this->user('Aisha Nabirye', 'designer@apex.test', Role::Designer, ['job_title' => 'Senior designer', 'team' => 'Design studio']);
        $this->user('Tom Ochieng', 'tom@apex.test', Role::Designer, ['job_title' => 'Designer', 'team' => 'Design studio']);
        $this->user('Joseph Mwangi', 'craftsman@apex.test', Role::Craftsman, ['job_title' => 'Master joiner', 'team' => 'Bench 3 · Joinery']);
        $this->user('Sarah Otim', 'sarah@apex.test', Role::Craftsman, ['job_title' => 'Joiner', 'team' => 'Bench 1 · Joinery']);
        $this->user('Ronald Lubega', 'ronald@apex.test', Role::Craftsman, ['job_title' => 'Metal fabricator', 'team' => 'Bench 2 · Metal']);
        $this->user('Peter Kiggundu', 'peter@apex.test', Role::Craftsman, ['job_title' => 'Upholsterer', 'team' => 'Upholstery']);
        $this->user('David Wasswa', 'david@apex.test', Role::Craftsman, ['job_title' => 'Finisher', 'team' => 'Finishing', 'weekly_capacity_hours' => 40]);
        $this->user('Esther Namata', 'accounts@apex.test', Role::Accountant, ['job_title' => 'Accountant', 'team' => 'Finance']);
    }

    private function seedClients(): array
    {
        $rows = [
            ['Kololo Towers Ltd', 'Moses Ouma', 'Facilities manager', 'Plot 9 Lugard Road, Kololo'],
            ['Nile Crest Hotel', 'Ruth Akello', 'General manager', 'Plot 3 Speke Road, Kampala'],
            ['Bugolobi Tech Hub', 'Daniel Ssali', 'Operations lead', 'Plot 21 Luthuli Avenue, Bugolobi'],
            ['Lakeside Academy', 'Mary Nantongo', 'Bursar', 'Plot 6 Lakeside Road, Munyonyo'],
            ['Acacia Roast Café', 'Kevin Mugabi', 'Owner', 'Acacia Mall, Kisementi'],
            ['Kiira Brewing Co.', 'Patience Auma', 'Procurement officer', 'Plot 88 Jinja Road'],
            ['Entebbe Civic Centre', 'Samuel Okello', 'Town clerk', 'Kampala Road, Entebbe'],
            ['Hillview High School', 'Rose Kyomugisha', 'Head teacher', 'Hillview, Mukono'],
            ['The Terrace Grill', 'Allan Byaruhanga', 'Owner', 'Plot 2 Kyadondo Road, Nakasero'],
            ['Lugogo Dental Clinic', 'Dr. Irene Nakato', 'Practice manager', 'Lugogo Bypass'],
            ['Kato & Mugisha Advocates', 'Joan Mugisha', 'Managing partner', 'Plot 14 Kampala Road'],
            ['Kololo Courts Residences', 'Henry Wamala', 'Property manager', 'Plot 40 Upper Kololo Terrace'],
            ['Mbarara Regional Hospital', 'Dr. Paul Tumwine', 'Administrator', 'Mbarara'],
            ['Jinja Riverside Lodge', 'Agnes Kisakye', 'Owner', 'Bujagali Road, Jinja'],
            ['Kisementi Co-working', 'Felix Mutebi', 'Community manager', 'Kisementi, Kololo'],
            ['Pearl Insurance Ltd', 'Lydia Babirye', 'Admin manager', 'Plot 7 Parliament Avenue'],
        ];
        $clients = [];
        foreach ($rows as $i => [$name, $contact, $role, $addr]) {
            $slug = strtolower(preg_replace('/[^a-z]+/i', '', explode(' ', $name)[0]));
            $clients[] = Client::create([
                'name' => $name, 'contact_name' => $contact, 'contact_role' => $role, 'address' => $addr,
                'email' => "info@{$slug}.example", 'phone' => '+256 7'.mt_rand(50, 79).' '.mt_rand(100, 999).' '.mt_rand(100, 999),
                'tin' => '100'.mt_rand(1, 9).'-'.mt_rand(100, 999).'-'.mt_rand(100, 999),
                'created_at' => CarbonImmutable::parse('2025-06-01')->addDays($i * 9),
            ]);
        }
        // Portal login for the first client
        $this->user('Moses Ouma', 'client@apex.test', Role::Client, ['client_id' => $clients[0]->id, 'job_title' => 'Facilities manager']);

        return $clients;
    }

    private function seedCatalogue(): void
    {
        $m = fn ($sku, $name, $unit, $stock, $reorder, $cost) => Material::create(compact('sku', 'name', 'unit') + ['stock_qty' => $stock, 'reorder_level' => $reorder, 'unit_cost' => $cost]);
        $mat = [
            'walnut' => $m('VEN-WAL-06', 'Walnut veneer, 0.6 mm', 'm²', 160, 30, 62000),
            'oak' => $m('VEN-OAK-06', 'Oak veneer, 0.6 mm', 'm²', 140, 30, 48000),
            'mdf18' => $m('MDF-18', 'MDF 18 mm, 2440 × 1220', 'sheet', 240, 40, 98000),
            'mdf25' => $m('MDF-25', 'MDF 25 mm, 2440 × 1220', 'sheet', 90, 20, 132000),
            'mahogany' => $m('TIM-MAH', 'Mahogany, kiln-dried', 'm³', 9, 2, 3400000),
            'pine' => $m('TIM-PIN', 'Pine, planed', 'm³', 14, 3, 1100000),
            'steel_ws' => $m('STL-WS4', 'Steel frame, white, 4-seat', 'pc', 18, 4, 680000),
            'steel_leg' => $m('STL-LEG', 'Steel desk leg, black', 'pc', 120, 24, 85000),
            'mesh' => $m('MSH-BLK', 'Mesh back, black', 'pc', 40, 10, 140000),
            'chairbase' => $m('BAS-ALU', 'Chair base, polished aluminium', 'pc', 46, 10, 210000),
            'gaslift' => $m('GAS-LFT', 'Gas lift cylinder', 'pc', 90, 20, 45000),
            'wool' => $m('FAB-WOL', 'Wool fabric, charcoal', 'm', 120, 25, 78000),
            'leather' => $m('FAB-LTH', 'Leather hide, tan', 'm²', 36, 10, 190000),
            'foam' => $m('FOM-HD', 'HD foam 50 mm', 'sheet', 60, 15, 120000),
            'lacquer' => $m('FIN-LAC', 'PU lacquer, matte', 'litre', 140, 30, 52000),
            'glass' => $m('GLS-10', 'Tempered glass 10 mm', 'm²', 22, 6, 260000),
            'hinge' => $m('HW-HNG', 'Soft-close hinge', 'pc', 400, 80, 9000),
            'cable' => $m('HW-CBL', 'Cable port, flush', 'pc', 45, 10, 95000),
        ];

        $cat = collect(['Office seating' => 'Task, meeting and lounge chairs', 'Desks & workstations' => 'Desks, benches and workstations',
            'Boardroom' => 'Boardroom tables, credenzas and AV units', 'Hospitality' => 'Banquettes, bar counters and restaurant seating',
            'Joinery & shelving' => 'Shelving, reception desks and fitted joinery', 'Education' => 'Classroom and library furniture'])
            ->map(fn ($d, $n) => ProductCategory::create(['name' => $n, 'description' => $d]));

        $p = function ($c, $code, $name, $desc, $price, $hours, array $bom) use ($cat, $mat) {
            $prod = Product::create(['product_category_id' => $cat[$c]->id, 'code' => $code, 'name' => $name, 'description' => $desc, 'base_price' => $price, 'bench_hours' => $hours]);
            $prod->materials()->sync(collect($bom)->mapWithKeys(fn ($q, $k) => [$mat[$k]->id => ['qty_per_unit' => $q]])->all());
        };
        $p('Office seating', 'CH-021', 'Task chair, mesh', 'Black mesh, adjustable arms', 700000, 1.5, ['mesh' => 1, 'chairbase' => 1, 'gaslift' => 1, 'foam' => 0.25]);
        $p('Office seating', 'CH-014', 'Boardroom chair', 'Wool upholstery, polished aluminium base', 1850000, 4, ['chairbase' => 1, 'gaslift' => 1, 'wool' => 2.1, 'foam' => 0.5]);
        $p('Office seating', 'CH-030', 'Lounge armchair', 'Tan leather, solid walnut frame', 3200000, 9, ['leather' => 3.5, 'foam' => 1, 'walnut' => 0.8, 'lacquer' => 0.4]);
        $p('Desks & workstations', 'WS-04', 'Workstation bench, 4-seat', 'Oak veneer, white steel frame', 4300000, 18, ['oak' => 5.2, 'mdf25' => 2, 'steel_ws' => 1, 'lacquer' => 1]);
        $p('Desks & workstations', 'DK-180', 'Executive desk, 1.8 m', 'Walnut veneer, leather inlay', 6900000, 22, ['walnut' => 4.5, 'mdf25' => 2, 'leather' => 0.6, 'lacquer' => 1.2, 'cable' => 1]);
        $p('Desks & workstations', 'DK-140', 'Office desk, 1.4 m', 'Oak veneer, black steel legs', 1650000, 6, ['oak' => 2.4, 'mdf25' => 1, 'steel_leg' => 4, 'lacquer' => 0.5]);
        $p('Boardroom', 'TB-54', 'Boardroom table, 5.4 m', 'Walnut veneer, solid edge, 3 cable ports', 31500000, 96, ['walnut' => 22, 'mdf25' => 9, 'lacquer' => 6, 'cable' => 3]);
        $p('Boardroom', 'TB-32', 'Meeting table, 3.2 m', 'Oak veneer, steel base', 9800000, 34, ['oak' => 9, 'mdf25' => 4, 'steel_leg' => 4, 'lacquer' => 2.5, 'cable' => 1]);
        $p('Boardroom', 'CR-20', 'Credenza with AV bay', 'Walnut, ventilated rear panel', 7100000, 28, ['walnut' => 8, 'mdf18' => 5, 'hinge' => 6, 'lacquer' => 2]);
        $p('Hospitality', 'BQ-RUN', 'Banquette run, per 2 m', 'Upholstered, mahogany plinth', 4600000, 14, ['mahogany' => 0.12, 'foam' => 2, 'leather' => 4, 'mdf18' => 2]);
        $p('Hospitality', 'BR-CTR', 'Bar counter, per metre', 'Mahogany top, fluted front', 3900000, 16, ['mahogany' => 0.15, 'mdf18' => 1.5, 'lacquer' => 1]);
        $p('Hospitality', 'ST-BAR', 'Bar stool', 'Steel frame, leather seat', 650000, 2, ['steel_leg' => 1, 'leather' => 0.4, 'foam' => 0.1]);
        $p('Joinery & shelving', 'SH-BAY', 'Library shelving bay, 900 mm', 'Oak veneer on 25 mm MDF, 5 shelves', 2320000, 4.5, ['oak' => 3, 'mdf25' => 1.5, 'lacquer' => 0.6]);
        $p('Joinery & shelving', 'RC-DSK', 'Reception desk', 'Walnut veneer, curved front', 21750000, 40, ['walnut' => 14, 'mdf18' => 8, 'glass' => 1.2, 'lacquer' => 3, 'cable' => 2]);
        $p('Joinery & shelving', 'CB-KIT', 'Kitchenette cabinetry, per metre', 'Laminate carcass, soft-close', 2400000, 8, ['mdf18' => 2, 'hinge' => 4, 'lacquer' => 0.6]);
        $p('Education', 'CL-DSK', 'Classroom desk, single', 'Pine top, steel frame', 370000, 0.6, ['pine' => 0.02, 'steel_leg' => 1]);
        $p('Education', 'CL-CHR', 'Classroom chair', 'Pine seat and back', 180000, 0.4, ['pine' => 0.012]);
    }

    private function seedOrders(array $clients): void
    {
        $svc = app(OrderService::class);
        $materials = app(MaterialPlanner::class);
        $products = Product::all()->keyBy('code');
        $today = CarbonImmutable::today();
        $sales = [$this->users['sales@apex.test'], $this->users['grace@apex.test'], $this->users['ivan@apex.test']];
        $designers = [$this->users['designer@apex.test'], $this->users['tom@apex.test']];
        $craft = [$this->users['craftsman@apex.test'], $this->users['sarah@apex.test'], $this->users['ronald@apex.test'], $this->users['peter@apex.test'], $this->users['david@apex.test']];
        $admin = $this->users['admin@apex.test'];
        $accounts = $this->users['accounts@apex.test'];

        $drawing = Pdf::loadView('pdf.sample-drawing')->setPaper('a4', 'landscape')->output();
        Storage::disk('local')->deleteDirectory('drawings');

        $templates = [
            ['Executive boardroom set', ['TB-54' => 1, 'CH-014' => 16, 'CR-20' => 1]],
            ['Reception desk, walnut', ['RC-DSK' => 1]],
            ['Task chairs for open plan', ['CH-021' => 40]],
            ['Library shelving, 14 bays', ['SH-BAY' => 14]],
            ['Lounge banquettes', ['BQ-RUN' => 3]],
            ['Partner offices', ['DK-180' => 3, 'CH-030' => 3, 'CB-KIT' => 2]],
            ['Hot-desk benches', ['WS-04' => 6, 'CH-021' => 24]],
            ['Conference table', ['TB-32' => 1, 'CH-021' => 12]],
            ['Classroom desks and chairs', ['CL-DSK' => 120, 'CL-CHR' => 120]],
            ['Bar counter and stools', ['BR-CTR' => 4, 'ST-BAR' => 8]],
            ['Staff room refresh', ['DK-140' => 6, 'CH-021' => 6, 'CB-KIT' => 3]],
            ['Meeting room fit-out', ['TB-32' => 1, 'CH-014' => 10]],
            ['Waiting area seating', ['CH-030' => 6, 'BQ-RUN' => 1]],
            ['Office desks, floor 2', ['DK-140' => 12, 'CH-021' => 12]],
        ];

        // Showcase open orders, timed relative to today so the screens look alive.
        $open = [
            [0, 0, 'Executive boardroom set', OrderStage::QualityCheck, 1, -73, 2, 0.7],
            [1, 1, 'Reception desk, walnut', OrderStage::InProduction, 2, -60, 0, 0.5],
            [2, 2, 'Task chairs for open plan', OrderStage::Ready, 4, -45, 3, 1.0],
            [3, 0, 'Library shelving, 14 bays', OrderStage::InProduction, 5, -50, 1, 0.6],
            [4, 1, 'Lounge banquettes', OrderStage::DesignApproved, 6, -30, 3, 0.5],
            [10, 2, 'Partner offices', OrderStage::InProduction, 7, -40, 0, 0.5],
            [5, 0, 'Hot-desk benches', OrderStage::Design, 46, -6, null, 0.4],
            [6, 1, 'Conference table', OrderStage::Design, 39, -3, null, 0.0],
            [7, 2, 'Classroom desks and chairs', OrderStage::DesignApproved, 25, -12, 2, 0.5],
            [13, 1, 'Waiting area seating', OrderStage::InProduction, 14, -28, 3, 0.5],
            [15, 0, 'Meeting room fit-out', OrderStage::QualityCheck, 9, -35, 4, 1.0],
            [11, 0, 'Staff room refresh', OrderStage::InProduction, 18, -22, 1, 0.5],
            [14, 2, 'Office desks, floor 2', OrderStage::Design, 52, -2, null, 0.0],
            [8, 1, 'Bar counter and stools', OrderStage::DesignApproved, 20, -15, 2, 0.5],
            [12, 2, 'Meeting room fit-out', OrderStage::Ready, 3, -55, 4, 0.8],
        ];

        $specs = [];
        // Historic delivered orders across the year
        $start = CarbonImmutable::parse('2026-01-05');
        for ($d = $start; $d->lt($today->subDays(40)); $d = $d->addDays(mt_rand(1, 3))) {
            if ($d->isWeekend()) {
                continue;
            }
            $tpl = $templates[mt_rand(0, count($templates) - 1)];
            $specs[] = ['client' => mt_rand(0, count($clients) - 1), 'agent' => mt_rand(0, 2), 'title' => $tpl[0], 'items' => $tpl[1],
                'created' => $d->setTime(mt_rand(8, 16), mt_rand(0, 59)), 'stage' => mt_rand(1, 40) === 1 ? OrderStage::Cancelled : OrderStage::Delivered,
                'due' => $d->addDays(mt_rand(21, 40)), 'craft' => mt_rand(0, 4), 'paid' => null];
        }
        foreach ($open as [$c, $a, $title, $stage, $dueIn, $createdAgo, $craftIdx, $paid]) {
            $tpl = collect($templates)->firstWhere(0, $title);
            $specs[] = ['client' => $c, 'agent' => $a, 'title' => $title, 'items' => $tpl[1], 'created' => $today->addDays($createdAgo)->setTime(10, 15),
                'stage' => $stage, 'due' => $today->addDays($dueIn), 'craft' => $craftIdx, 'paid' => $paid];
        }
        usort($specs, fn ($x, $y) => $x['created'] <=> $y['created']);

        foreach ($specs as $s) {
            $this->travel($s['created']);
            $agent = $sales[$s['agent']];
            $items = collect($s['items'])->map(fn ($q, $code) => ['product_id' => $products[$code]->id, 'qty' => $q])->values()->all();
            $client = $clients[$s['client']];
            $order = $svc->create([
                'client_id' => $client->id, 'sales_agent_id' => $agent->id, 'title' => $s['title'], 'due_date' => $s['due'],
                'site_address' => $client->address, 'deposit_percent' => 50, 'balance_terms' => 'On delivery',
                'specification' => "Room and access details confirmed on site visit. Finish to match approved sample.\nDeliver after 6 pm on weekdays.",
                'client_po' => mt_rand(0, 1) ? strtoupper(substr($client->name, 0, 2)).'/PRC/2026/'.mt_rand(100, 400) : null,
            ], $items, $agent);
            $order->forceFill(['created_at' => $s['created'], 'updated_at' => $s['created']])->save();

            $designer = $designers[mt_rand(0, 1)];
            $craftsman = $s['craft'] !== null ? $craft[$s['craft']] : null;
            $order->update(['designer_id' => $designer->id, 'craftsman_id' => $craftsman?->id]);

            // Invoice on day 1–2
            $this->travel($s['created']->addDays(1)->setTime(11, 0));
            $invoice = Invoice::create([
                'number' => \App\Support\Sequence::next('INV', Invoice::class, 'number'), 'order_id' => $order->id, 'client_id' => $order->client_id,
                'issued_at' => $s['created']->addDay(), 'due_at' => $s['due'], 'subtotal' => $order->subtotal, 'vat_amount' => $order->vat_amount,
                'total' => $order->total, 'created_by' => $accounts->id,
            ]);
            $svc->log($order, $accounts, 'invoice', "issued invoice {$invoice->number}", true);

            // Design revisions
            $revCount = mt_rand(1, 3);
            $approvedRev = $s['stage'] === OrderStage::Design ? null : $revCount;
            for ($r = 1; $r <= $revCount; $r++) {
                $when = $s['created']->addDays(2 + $r * 3)->setTime(9, 30);
                if ($when->gt(now()->addMonths(3)) || $when->gt($today)) {
                    break;
                }
                $this->travel($when);
                $letter = chr(64 + $r);
                $path = "drawings/{$order->number}/rev{$letter}.pdf";
                Storage::disk('local')->put($path, $drawing);
                $status = $r === $approvedRev ? RevisionStatus::Approved : ($r < $revCount ? RevisionStatus::ChangesRequested : ($s['stage'] === OrderStage::Design ? RevisionStatus::Pending : RevisionStatus::Approved));
                $order->revisions()->create([
                    'revision' => $letter, 'title' => ['First proposal', 'Revised layout and finishes', 'Final dimensions and cable routing'][$r - 1],
                    'file_path' => $path, 'file_name' => "{$order->number}-rev{$letter}.pdf", 'status' => $status,
                    'uploaded_by' => $designer->id, 'reviewed_by' => $status === RevisionStatus::Pending ? null : $admin->id,
                    'reviewed_at' => $status === RevisionStatus::Pending ? null : $when->addDay(),
                ]);
                $svc->log($order, $designer, 'revision', "uploaded drawing rev {$letter}", true);
            }

            // Walk the order through its stages
            $pipeline = OrderStage::pipeline();
            $target = $s['stage'] === OrderStage::Cancelled ? OrderStage::DesignApproved : $s['stage'];
            $span = max(5, $s['created']->diffInDays(min($s['due'], $today)));
            $steps = array_slice($pipeline, 1, $target->position());
            foreach ($steps as $i => $stage) {
                $when = $s['created']->addDays((int) round($span * ($i + 1) / (count($steps) + 1)))->setTime(16, 0);
                $when = $when->gt($today) ? $today->subDays(count($steps) - $i)->setTime(16, 0) : $when;
                $this->travel($when);
                $actor = match ($stage) {
                    OrderStage::DesignApproved => $designer,
                    OrderStage::Delivered => $agent,
                    default => $craftsman ?? $admin,
                };
                $svc->moveStage($order->refresh(), $stage, $actor);
                if ($stage === OrderStage::InProduction) {
                    $order->update(['production_start' => $when->toDateString(), 'production_end' => $s['due']->subDays(2)->toDateString()]);
                }
            }
            if ($s['stage'] === OrderStage::Cancelled) {
                $this->travel($s['created']->addDays(9));
                $svc->moveStage($order->refresh(), OrderStage::Cancelled, $admin, 'client postponed the project');
                $invoice->update(['status' => InvoiceStatus::Void]);
            }

            // Bench hours
            if ($craftsman && $order->stage->position() >= OrderStage::InProduction->position() && $order->production_start) {
                $done = in_array($order->stage, [OrderStage::Ready, OrderStage::Delivered], true) ? 1.0
                    : ($order->stage === OrderStage::QualityCheck ? 0.92 : mt_rand(30, 80) / 100);
                $hours = $order->bench_hours * $done;
                $days = max(1, \App\Services\CapacityPlanner::workdays($order->production_start, min($today->subDay(), $order->due_date)));
                $per = min(8, max(1, round($hours / $days * 2) / 2));
                for ($d = CarbonImmutable::parse($order->production_start); $hours > 0 && $d->lt($today); $d = $d->addDay()) {
                    if ($d->isWeekend()) {
                        continue;
                    }
                    $h = min($per, $hours);
                    $order->workLogs()->create(['user_id' => $craftsman->id, 'work_date' => $d, 'hours' => $h]);
                    $hours -= $h;
                }
            }

            // Payments: deposit soon after invoice, balance at/after delivery
            if ($s['stage'] !== OrderStage::Cancelled) {
                $deposit = (int) round($order->total * 0.5);
                $paidShare = $s['paid'] ?? (mt_rand(1, 12) === 1 ? 0.5 : (mt_rand(1, 10) === 1 ? 0.8 : 1.0));
                if ($s['paid'] === null && $s['due']->gt($today->subDays(120)) && mt_rand(1, 5) === 1) {
                    $paidShare = 0.5;
                }
                $payDates = [$s['created']->addDays(mt_rand(1, 5))];
                $amounts = $paidShare > 0 ? [$deposit] : [];
                if ($paidShare > 0.5) {
                    $amounts[] = (int) round($order->total * $paidShare) - $deposit;
                    $payDates[] = min($today->subDay(), ($order->delivered_at ? CarbonImmutable::parse($order->delivered_at) : $s['due'])->addDays(mt_rand(0, 12)));
                }
                foreach ($amounts as $k => $amt) {
                    if ($amt <= 0 || $payDates[$k]->gt($today)) {
                        continue;
                    }
                    $this->travel($payDates[$k]->setTime(10, 5));
                    $method = [PaymentMethod::BankTransfer, PaymentMethod::BankTransfer, PaymentMethod::Cheque, PaymentMethod::MobileMoney][mt_rand(0, 3)];
                    $p = $invoice->payments()->create([
                        'receipt_number' => \App\Support\Sequence::next('RCP', Payment::class, 'receipt_number'), 'amount' => $amt, 'method' => $method,
                        'reference' => $method === PaymentMethod::Cheque ? 'Cheque '.mt_rand(100000, 999999) : 'TT'.mt_rand(10000000, 99999999),
                        'paid_at' => $payDates[$k], 'recorded_by' => $accounts->id,
                    ]);
                    $invoice->refreshTotals();
                    $svc->log($order, $accounts, 'payment', 'recorded '.$method->label().' of UGX '.number_format($amt)." ({$p->receipt_number})", true);
                }
            }
        }
        $this->travelBack();
    }

    private function travel(CarbonImmutable $to): void
    {
        \Illuminate\Support\Carbon::setTestNow($to);
        CarbonImmutable::setTestNow($to);
    }

    private function travelBack(): void
    {
        \Illuminate\Support\Carbon::setTestNow();
        CarbonImmutable::setTestNow();
    }
}
