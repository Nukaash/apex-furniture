<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\Order;
use App\Models\OrderMaterial;
use App\Models\Payment;
use App\Models\ProductionSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Admin
        User::updateOrCreate(
            ['email' => 'admin@apexinteriors.co.ug'],
            ['name' => 'Nukaash Nuur', 'password' => $password, 'role' => 'admin']
        );

        // 2. Staff Accounts (Sales Manager, Designer, 2 Craftsmen, Accountant)
        $salesUser = User::updateOrCreate(
            ['email' => 'sales@apexinteriors.co.ug'],
            ['name' => 'Sarah Namukasa', 'password' => $password, 'role' => 'sales_manager']
        );
        $salesEmp = Employee::updateOrCreate(
            ['employee_code' => 'EMP-001'],
            [
                'user_id' => $salesUser->id,
                'department' => 'Sales & Accounts',
                'specialty' => 'Corporate Fit-Out Contracts',
                'phone' => '+256 772 110001',
                'daily_capacity_hours' => 8.0,
                'hourly_rate' => 25000,
                'status' => 'Active',
            ]
        );

        $designerUser = User::updateOrCreate(
            ['email' => 'designer@apexinteriors.co.ug'],
            ['name' => 'David Mukasa', 'password' => $password, 'role' => 'designer']
        );
        $designerEmp = Employee::updateOrCreate(
            ['employee_code' => 'EMP-002'],
            [
                'user_id' => $designerUser->id,
                'department' => 'Design Studio',
                'specialty' => '3D CAD & Spatial Planning',
                'phone' => '+256 772 110002',
                'daily_capacity_hours' => 8.0,
                'hourly_rate' => 30000,
                'status' => 'Active',
            ]
        );

        $craftsman1User = User::updateOrCreate(
            ['email' => 'craftsman@apexinteriors.co.ug'],
            ['name' => 'Peter Ssemwogerere', 'password' => $password, 'role' => 'craftsman']
        );
        $craftsman1 = Employee::updateOrCreate(
            ['employee_code' => 'EMP-003'],
            [
                'user_id' => $craftsman1User->id,
                'department' => 'Joinery & Woodwork',
                'specialty' => 'Solid Hardwood & Veneer Pressing',
                'phone' => '+256 772 110003',
                'daily_capacity_hours' => 8.0,
                'hourly_rate' => 20000,
                'status' => 'Active',
            ]
        );

        $craftsman2User = User::updateOrCreate(
            ['email' => 'upholstery@apexinteriors.co.ug'],
            ['name' => 'Joseph Ochieng', 'password' => $password, 'role' => 'craftsman']
        );
        $craftsman2 = Employee::updateOrCreate(
            ['employee_code' => 'EMP-005'],
            [
                'user_id' => $craftsman2User->id,
                'department' => 'Upholstery & Finishing',
                'specialty' => 'Executive Leather & Spray Finishing',
                'phone' => '+256 772 110005',
                'daily_capacity_hours' => 8.0,
                'hourly_rate' => 19000,
                'status' => 'Active',
            ]
        );

        $accountantUser = User::updateOrCreate(
            ['email' => 'accounts@apexinteriors.co.ug'],
            ['name' => 'Grace Nabirye', 'password' => $password, 'role' => 'accountant']
        );
        Employee::updateOrCreate(
            ['employee_code' => 'EMP-004'],
            [
                'user_id' => $accountantUser->id,
                'department' => 'Finance & Billing',
                'specialty' => 'Corporate Invoicing & Tax Compliance',
                'phone' => '+256 772 110004',
                'daily_capacity_hours' => 8.0,
                'hourly_rate' => 25000,
                'status' => 'Active',
            ]
        );

        // 3. Corporate Clients
        $client1User = User::updateOrCreate(
            ['email' => 'client@stanbicdemo.co.ug'],
            ['name' => 'Richard Mugisha', 'password' => $password, 'role' => 'client']
        );
        $client1 = Client::updateOrCreate(
            ['client_code' => 'CL-1001'],
            [
                'user_id' => $client1User->id,
                'company_name' => 'Nakasero Corporate Holdings Ltd',
                'industry' => 'Banking & Finance',
                'contact_person' => 'Richard Mugisha',
                'phone' => '+256 701 554433',
                'billing_address' => 'Plot 12 Nakasero Road, Kampala',
                'delivery_address' => 'Crested Towers, Floor 7, Kampala',
                'tax_tin' => '1000458921',
                'credit_limit' => 50000000,
            ]
        );

        $client2User = User::updateOrCreate(
            ['email' => 'procurement@acaciahotel.co.ug'],
            ['name' => 'Brenda Atwine', 'password' => $password, 'role' => 'client']
        );
        $client2 = Client::updateOrCreate(
            ['client_code' => 'CL-1002'],
            [
                'user_id' => $client2User->id,
                'company_name' => 'Acacia Boutique Hotel & Suites',
                'industry' => 'Hospitality & Hotels',
                'contact_person' => 'Brenda Atwine',
                'phone' => '+256 774 889900',
                'billing_address' => 'Plot 8 Kololo Hill Drive, Kampala',
                'delivery_address' => 'Acacia Avenue Wing B, Kampala',
                'tax_tin' => '1000782344',
                'credit_limit' => 80000000,
            ]
        );

        // 4. Product Categories
        $catBoardroom = Category::updateOrCreate(
            ['code' => 'CAT-BRD'],
            [
                'name' => 'Executive Boardroom Tables',
                'description' => 'Custom solid hardwood and veneer conference tables with integrated power modules.',
                'default_lead_days' => 21,
                'base_price' => 6500000,
                'is_active' => true,
            ]
        );
        $catDesks = Category::updateOrCreate(
            ['code' => 'CAT-DSK'],
            [
                'name' => 'Executive Office Desks',
                'description' => 'L-shaped executive workstations with lockable credenzas and cable trays.',
                'default_lead_days' => 14,
                'base_price' => 2800000,
                'is_active' => true,
            ]
        );
        $catReception = Category::updateOrCreate(
            ['code' => 'CAT-RCP'],
            [
                'name' => 'Reception & Lobby Counters',
                'description' => 'Architectural curved reception desks with LED accent lighting and quartz tops.',
                'default_lead_days' => 18,
                'base_price' => 5200000,
                'is_active' => true,
            ]
        );

        // 5. Inventory Materials
        $walnutBoard = Material::updateOrCreate(
            ['sku' => 'MAT-WAL-18'],
            [
                'name' => '18mm American Walnut Veneer MDF',
                'material_type' => 'Timber & Boards',
                'unit' => 'Sheets',
                'quantity_in_stock' => 45,
                'reserved_quantity' => 8,
                'reorder_level' => 10,
                'unit_cost' => 185000,
                'supplier_name' => 'Industrial Area Timber Mart',
            ]
        );
        Material::updateOrCreate(
            ['sku' => 'MAT-HNG-SC'],
            [
                'name' => 'Heavy-Duty Soft-Close Concealed Hinges',
                'material_type' => 'Hardware & Fittings',
                'unit' => 'Pairs',
                'quantity_in_stock' => 6,
                'reserved_quantity' => 2,
                'reorder_level' => 15,
                'unit_cost' => 25000,
                'supplier_name' => 'Kampala Architectural Fittings',
            ]
        );
        Material::updateOrCreate(
            ['sku' => 'MAT-LTH-BRN'],
            [
                'name' => 'Full-Grain Saddle Brown Upholstery Leather',
                'material_type' => 'Fabric & Leather',
                'unit' => 'Meters',
                'quantity_in_stock' => 28,
                'reserved_quantity' => 4,
                'reorder_level' => 8,
                'unit_cost' => 140000,
                'supplier_name' => 'East Africa Interiors Supply',
            ]
        );
        Material::updateOrCreate(
            ['sku' => 'MAT-FIN-PU'],
            [
                'name' => '2K Matte Polyurethane Wood Sealer',
                'material_type' => 'Finishes & Adhesives',
                'unit' => 'Liters',
                'quantity_in_stock' => 5,
                'reserved_quantity' => 1,
                'reorder_level' => 10,
                'unit_cost' => 65000,
                'supplier_name' => 'Sadolin Commercial Coatings',
            ]
        );
        // 6. Custom Orders Across Multiple Pipeline Stages
        $order1 = Order::updateOrCreate(
            ['order_number' => 'ORD-2026-101'],
            [
                'client_id' => $client1->id,
                'category_id' => $catBoardroom->id,
                'sales_manager_id' => $salesEmp->id,
                'designer_id' => $designerEmp->id,
                'craftsman_id' => $craftsman1->id,
                'project_title' => '18-Seater Executive Boardroom Table & Credenza',
                'dimensions' => '5400mm x 1500mm x 760mm',
                'finish_type' => 'Matte American Walnut Veneer',
                'specifications' => 'Flush pop-up power/HDMI boxes every 1.2m, concealed floor cable trunking, chamfered solid walnut edge profile.',
                'revision_number' => 2,
                'revision_notes' => 'Rev 1: Initial CAD layout. Rev 2: Added 2 extra power grommets approved by client.',
                'quantity' => 1,
                'estimated_hours' => 24,
                'unit_price' => 8500000,
                'total_amount' => 8500000,
                'order_date' => now()->subDays(12)->toDateString(),
                'delivery_deadline' => now()->addDays(9)->toDateString(),
                'priority' => 'Corporate SLA',
                'status' => 'In Production',
            ]
        );

        $order2 = Order::updateOrCreate(
            ['order_number' => 'ORD-2026-102'],
            [
                'client_id' => $client2->id,
                'category_id' => $catReception->id,
                'sales_manager_id' => $salesEmp->id,
                'designer_id' => $designerEmp->id,
                'craftsman_id' => $craftsman2->id,
                'project_title' => 'Main Hotel Lobby Curved Reception Desk',
                'dimensions' => '3600mm x 950mm x 1100mm',
                'finish_type' => 'Fluted Oak Slats + White Quartz Top',
                'specifications' => 'Warm 3000K recessed LED toe-kick strip, dual POS workstation bays, lockable luggage storage.',
                'revision_number' => 1,
                'revision_notes' => 'Rev 1: Architectural 3D render submitted for hotel GM sign-off.',
                'quantity' => 1,
                'estimated_hours' => 30,
                'unit_price' => 7200000,
                'total_amount' => 7200000,
                'order_date' => now()->subDays(4)->toDateString(),
                'delivery_deadline' => now()->addDays(16)->toDateString(),
                'priority' => 'Urgent',
                'status' => 'Design Approved',
            ]
        );

        $order3 = Order::updateOrCreate(
            ['order_number' => 'ORD-2026-103'],
            [
                'client_id' => $client1->id,
                'category_id' => $catDesks->id,
                'sales_manager_id' => $salesEmp->id,
                'designer_id' => $designerEmp->id,
                'craftsman_id' => $craftsman1->id,
                'project_title' => 'Branch Managers L-Shaped Executive Desks (x4)',
                'dimensions' => '2200mm x 1800mm x 750mm',
                'finish_type' => 'Natural Mvule Hardwood & Saddle Leather Inlay',
                'specifications' => '4 matching executive desks with 3-drawer mobile pedestals and full-grain leather desk pads.',
                'revision_number' => 1,
                'revision_notes' => 'Rev 1: Final lacquer coat complete; undergoing QC inspection.',
                'quantity' => 4,
                'estimated_hours' => 32,
                'unit_price' => 3100000,
                'total_amount' => 12400000,
                'order_date' => now()->subDays(25)->toDateString(),
                'delivery_deadline' => now()->addDays(3)->toDateString(),
                'priority' => 'Normal',
                'status' => 'Quality Check',
            ]
        );

        $order4 = Order::updateOrCreate(
            ['order_number' => 'ORD-2026-104'],
            [
                'client_id' => $client2->id,
                'category_id' => $catDesks->id,
                'sales_manager_id' => $salesEmp->id,
                'designer_id' => $designerEmp->id,
                'craftsman_id' => $craftsman2->id,
                'project_title' => 'VIP Suite Writing Consoles (x6)',
                'dimensions' => '1500mm x 650mm x 760mm',
                'finish_type' => 'Smoked Ash & Brushed Brass',
                'specifications' => 'Delivered and installed on Floor 3.',
                'revision_number' => 2,
                'revision_notes' => 'Delivered and signed off by client.',
                'quantity' => 6,
                'estimated_hours' => 24,
                'unit_price' => 1950000,
                'total_amount' => 11700000,
                'order_date' => now()->subMonths(2)->toDateString(),
                'delivery_deadline' => now()->subMonths(1)->toDateString(),
                'priority' => 'Normal',
                'status' => 'Delivered',
            ]
        );

        OrderMaterial::firstOrCreate(
            ['order_id' => $order1->id, 'material_id' => $walnutBoard->id],
            ['quantity_required' => 8, 'unit_cost_at_order' => 185000]
        );

        // 7. Production Schedules
        ProductionSchedule::updateOrCreate(
            ['schedule_code' => 'SCH-1001'],
            [
                'order_id' => $order1->id,
                'craftsman_id' => $craftsman1->id,
                'workstation' => 'Bay B - Joinery & Assembly',
                'scheduled_date' => now()->toDateString(),
                'start_time' => '08:00',
                'end_time' => '13:00',
                'allocated_hours' => 5.0,
                'stage_task' => 'Main tabletop core lamination and solid walnut edge banding',
                'status' => 'In Progress',
            ]
        );

        ProductionSchedule::updateOrCreate(
            ['schedule_code' => 'SCH-1002'],
            [
                'order_id' => $order2->id,
                'craftsman_id' => $craftsman2->id,
                'workstation' => 'Bay A - CNC & Cutting',
                'scheduled_date' => now()->addDay()->toDateString(),
                'start_time' => '09:00',
                'end_time' => '15:00',
                'allocated_hours' => 6.0,
                'stage_task' => 'CNC curved rib cutting for hotel reception counter frame',
                'status' => 'Scheduled',
            ]
        );

        // 8. Commercial Invoices & Multi-Month Payments
        $inv1 = Invoice::updateOrCreate(
            ['invoice_number' => 'INV-2026-1001'],
            [
                'order_id' => $order1->id,
                'client_id' => $client1->id,
                'subtotal' => 8500000,
                'tax_amount' => 1530000,
                'total_amount' => 10030000,
                'amount_paid' => 6000000,
                'balance_due' => 4030000,
                'issue_date' => now()->subDays(10)->toDateString(),
                'due_date' => now()->addDays(10)->toDateString(),
                'status' => 'Partially Paid',
            ]
        );

        $inv2 = Invoice::updateOrCreate(
            ['invoice_number' => 'INV-2026-1002'],
            [
                'order_id' => $order3->id,
                'client_id' => $client1->id,
                'subtotal' => 12400000,
                'tax_amount' => 2232000,
                'total_amount' => 14632000,
                'amount_paid' => 0,
                'balance_due' => 14632000,
                'issue_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(14)->toDateString(),
                'status' => 'Unpaid',
            ]
        );

        $inv3 = Invoice::updateOrCreate(
            ['invoice_number' => 'INV-2026-0988'],
            [
                'order_id' => $order4->id,
                'client_id' => $client2->id,
                'subtotal' => 11700000,
                'tax_amount' => 2106000,
                'total_amount' => 13806000,
                'amount_paid' => 13806000,
                'balance_due' => 0,
                'issue_date' => now()->subMonths(2)->toDateString(),
                'due_date' => now()->subMonths(1)->toDateString(),
                'status' => 'Paid',
            ]
        );

        Payment::updateOrCreate(
            ['receipt_number' => 'RCT-2026-1001'],
            [
                'invoice_id' => $inv1->id,
                'client_id' => $client1->id,
                'recorded_by' => $accountantUser->id,
                'amount' => 6000000,
                'payment_stage' => 'Initial Deposit',
                'payment_method' => 'Bank Transfer',
                'reference_no' => 'EFT-8849201',
                'payment_date' => now()->subDays(8)->toDateString(),
            ]
        );

        Payment::updateOrCreate(
            ['receipt_number' => 'RCT-2026-0950'],
            [
                'invoice_id' => $inv3->id,
                'client_id' => $client2->id,
                'recorded_by' => $accountantUser->id,
                'amount' => 8000000,
                'payment_stage' => 'Initial Deposit',
                'payment_method' => 'Bank Transfer',
                'reference_no' => 'EFT-7712044',
                'payment_date' => now()->subMonths(2)->toDateString(),
            ]
        );

        Payment::updateOrCreate(
            ['receipt_number' => 'RCT-2026-0975'],
            [
                'invoice_id' => $inv3->id,
                'client_id' => $client2->id,
                'recorded_by' => $accountantUser->id,
                'amount' => 5806000,
                'payment_stage' => 'Final Balance',
                'payment_method' => 'Cheque',
                'reference_no' => 'CHQ-004192',
                'payment_date' => now()->subMonth()->toDateString(),
            ]
        );
    }
}
