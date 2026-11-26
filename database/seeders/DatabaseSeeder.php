<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Record;
use App\Models\User;
use App\Support\Modules;
use App\Support\Payslip;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo users: one per role. Password for all: Admin@12345  (change after first login!)
        $demo = [
            'Super Admin' => 'admin@bvinfy.com', 'Business Admin' => 'business@bvinfy.com', 'HR Manager' => 'hr@bvinfy.com',
            'Department Manager' => 'manager@bvinfy.com', 'Employee' => 'employee@bvinfy.com', 'Sales Executive' => 'sales@bvinfy.com',
            'Finance' => 'finance@bvinfy.com', 'Inventory Staff' => 'inventory@bvinfy.com', 'Support Staff' => 'support@bvinfy.com',
            'Auditor' => 'auditor@bvinfy.com',
        ];
        // Demo company. The Super Admin stays company-less (= platform admin who can open every company).
        $company = Company::first() ?? Company::create(['name' => 'OfficeManager Pvt. Ltd.']);
        foreach ($demo as $role => $email) {
            User::updateOrCreate(['email' => $email], [
                'name' => $role . ' User', 'role' => $role, 'password' => 'Admin@12345', 'active' => true,
                'company_id' => $role === 'Super Admin' ? null : $company->id,
            ]);
        }

        // Demo data for every module (skipped when a table already has rows).
        $counts = ['departments' => 6, 'designations' => 8, 'employees' => 28, 'attendance' => 120, 'leads' => 40, 'contacts' => 18,
                   'invoices' => 45, 'expenses' => 30, 'opportunities' => 20, 'products' => 16, 'tasks' => 12, 'approvals' => 9];
        $depts = ['Human Resources', 'Sales', 'Finance', 'Operations', 'Engineering', 'Support'];

        foreach (Modules::all() as $key => $r) {
            if (DB::table($key)->count() > 0) {
                continue;
            }
            $n = $counts[$key] ?? 10;
            for ($i = 0; $i < $n; $i++) {
                $row = [];
                foreach ($r['fields'] as $name => $f) {
                    $row[$name] = $this->value($key, $name, $f, $i, $depts);
                }
                if ($key === 'payroll') {
                    $row = Payslip::totals($row);
                }
                $row['company_id'] = $company->id;
                Record::of($key)->fill($row)->save();
            }
        }
    }

    private function value(string $key, string $name, array $f, int $i, array $depts)
    {
        if ($key === 'departments' && $name === 'name') return $depts[$i % 6];
        if ($key === 'departments' && $name === 'status') return 'Active';
        if ($key === 'products' && $name === 'stock') return random_int(0, 120);
        if ($key === 'products' && $name === 'reorder_level') return random_int(10, 40);
        if ($name === 'status' && $key === 'employees') return fake()->randomElement(['Active', 'Active', 'Active', 'Probation', 'On leave']);
        if ($name === 'status' && $key === 'leads') return fake()->randomElement(['New', 'Contacted', 'Qualified', 'Proposal', 'Won', 'Lost', 'New']);
        if ($name === 'status' && $key === 'attendance') return fake()->randomElement(['Present', 'Present', 'Present', 'Present', 'Absent', 'Late', 'Half-day']);
        if ($name === 'status' && $key === 'invoices') return fake()->randomElement(['Paid', 'Paid', 'Issued', 'Overdue', 'Partially Paid', 'Draft']);
        if ($name === 'status' && $key === 'approvals') return fake()->randomElement(['Pending', 'Pending', 'Approved']);
        if ($name === 'status' && $key === 'tasks') return fake()->randomElement(['To do', 'In progress', 'Done']);

        if ($key === 'employees') {
            if ($name === 'pan') return strtoupper(fake()->bothify('?????####?'));
            if ($name === 'uan') return fake()->numerify('############');
            if ($name === 'pf_number') return strtoupper(fake()->bothify('GJVAP#######'));
            if ($name === 'esi_number') return fake()->numerify('##########');
            if ($name === 'bank_name') return fake()->randomElement(['HDFC Bank', 'State Bank of India', 'ICICI Bank', 'Axis Bank']);
        }
        if ($key === 'payroll') {
            if ($name === 'working_days' || $name === 'days_paid') return 26;
            if ($name === 'days_present') return random_int(22, 26);
            if ($name === 'paid_leave' || $name === 'lop_days') return random_int(0, 2);
        }

        switch ($f['type']) {
            case 'select':
                return fake()->randomElement($f['opts']);
            case 'ref':
                [$t, $c] = explode('.', $f['ref']);
                return DB::table($t)->whereNotNull($c)->inRandomOrder()->value($c);
            case 'date':
                $back = in_array($name, ['issue_date', 'spent_on', 'order_date', 'date', 'paid_on']) ? 150 : 40;
                if ($key === 'attendance') { $back = 14; }
                $future = in_array($name, ['due_date', 'next_followup', 'close_date', 'valid_until', 'expected_date', 'delivery_date', 'expiry_date', 'interview_date', 'end_date']);
                return $future ? now()->addDays(random_int(-5, 45))->toDateString() : now()->subDays(random_int(0, $back))->toDateString();
            case 'money':
                return random_int(40, 4000) * 100;
            case 'number':
                return random_int(1, 30);
            case 'email':
                return fake()->unique()->safeEmail();
            case 'textarea':
                return fake()->sentence(10);
        }
        // text
        if (preg_match('/code|number|sku|reference|asset_code/', $name)) return strtoupper(fake()->bothify('???-####'));
        if (preg_match('/^(company|client|customer)$/', $name)) return fake()->company();
        if ($name === 'name' && in_array($key, ['suppliers'])) return fake()->company();
        if (preg_match('/name|owner|assignee|head|trainer|requested_by|emergency/', $name)) return fake()->name();
        if (preg_match('/phone/', $name)) return fake()->numerify('+91 9#########');
        if (preg_match('/time|check_in|check_out/', $name)) return fake()->randomElement(['09:00', '09:30', '10:00', '18:00', '18:30']);
        if ($name === 'period') return now()->subMonths($i % 6)->format('Y-m');
        if ($name === 'location' || $name === 'warehouse') return fake()->city();
        if ($name === 'category' || $name === 'industry' || $name === 'segment') return fake()->word();
        return ucfirst(fake()->words(3, true));
    }
}
