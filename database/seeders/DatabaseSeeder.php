<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Owner, Room, Tenant, Lease, Payment, Utility, Expense};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Owners - Using Model
        $owner1 = Owner::create([
            'FirstName' => 'Agustin',
            'LastName' => 'Abuhat',
            'ContactNum' => '09171234567',
        ]);

        $owner2 = Owner::create([
            'FirstName' => 'Marites Agnes',
            'LastName' => 'De leon',
            'ContactNum' => '09281234567',
        ]);

        // Rooms
        $room101 = Room::create([
            'RoomNumber' => '101',
            'RoomType' => 'Single',
            'MonthlyRate' => 2500.00,
            'Status' => 'Occupied',
            'OwnerID' => $owner1->OwnerID,
        ]);

        $room102 = Room::create([
            'RoomNumber' => '102',
            'RoomType' => 'Single',
            'MonthlyRate' => 2500.00,
            'Status' => 'Occupied',
            'OwnerID' => $owner1->OwnerID,
        ]);

        $room103 = Room::create([
            'RoomNumber' => '103',
            'RoomType' => 'Double',
            'MonthlyRate' => 3500.00,
            'Status' => 'Available',
            'OwnerID' => $owner1->OwnerID,
        ]);

        $room201 = Room::create([
            'RoomNumber' => '201',
            'RoomType' => 'Single',
            'MonthlyRate' => 2500.00,
            'Status' => 'Occupied',
            'OwnerID' => $owner1->OwnerID,
        ]);

        $room202 = Room::create([
            'RoomNumber' => '202',
            'RoomType' => 'Double',
            'MonthlyRate' => 3500.00,
            'Status' => 'Available',
            'OwnerID' => $owner1->OwnerID,
        ]);

        $room203 = Room::create([
            'RoomNumber' => '203',
            'RoomType' => 'Single',
            'MonthlyRate' => 2500.00,
            'Status' => 'Maintenance',
            'OwnerID' => $owner1->OwnerID,
        ]);

        // Tenants
        $t1 = Tenant::create([
            'FirstName' => 'Ana',
            'LastName' => 'Cruz',
            'ContactNum' => '09123456789',
            'RoomID' => $room101->RoomID,
            'Status' => 'Active',
        ]);

        $t2 = Tenant::create([
            'FirstName' => 'Carlo',
            'LastName' => 'Dela Torre',
            'ContactNum' => '09234567890',
            'RoomID' => $room102->RoomID,
            'Status' => 'Active',
        ]);

        $t3 = Tenant::create([
            'FirstName' => 'Liza',
            'LastName' => 'Mendoza',
            'ContactNum' => '09345678901',
            'RoomID' => $room201->RoomID,
            'Status' => 'Active',
        ]);

        // Leases
        Lease::create([
            'StartDate' => '2024-01-01',
            'EndDate' => '2024-12-31',
            'SecurityDeposit' => 7000.00,
            'Status' => 'Active',
            'TenantID' => $t1->TenantID,
        ]);

        Lease::create([
            'StartDate' => '2024-02-01',
            'EndDate' => '2025-01-31',
            'SecurityDeposit' => 7000.00,
            'Status' => 'Active',
            'TenantID' => $t2->TenantID,
        ]);

        Lease::create([
            'StartDate' => '2024-03-01',
            'EndDate' => '2025-02-28',
            'SecurityDeposit' => 14000.00,
            'Status' => 'Active',
            'TenantID' => $t3->TenantID,
        ]);

        // Payments
        Payment::create(['Amount' => 3500.00, 'Date' => '2024-01-05', 'PaymentMethod' => 'GCash', 'PaymentType' => 'Rent', 'Status' => 'Paid', 'TenantID' => $t1->TenantID]);
        Payment::create(['Amount' => 3500.00, 'Date' => '2024-02-05', 'PaymentMethod' => 'GCash', 'PaymentType' => 'Rent', 'Status' => 'Paid', 'TenantID' => $t1->TenantID]);
        Payment::create(['Amount' => 3500.00, 'Date' => '2024-03-05', 'PaymentMethod' => 'Cash', 'PaymentType' => 'Rent', 'Status' => 'Paid', 'TenantID' => $t1->TenantID]);
        Payment::create(['Amount' => 3500.00, 'Date' => '2024-01-07', 'PaymentMethod' => 'Cash', 'PaymentType' => 'Rent', 'Status' => 'Paid', 'TenantID' => $t2->TenantID]);
        Payment::create(['Amount' => 3500.00, 'Date' => '2024-02-07', 'PaymentMethod' => 'Bank Transfer', 'PaymentType' => 'Rent', 'Status' => 'Paid', 'TenantID' => $t2->TenantID]);
        Payment::create(['Amount' => 7000.00, 'Date' => '2024-03-01', 'PaymentMethod' => 'Bank Transfer', 'PaymentType' => 'Rent', 'Status' => 'Paid', 'TenantID' => $t3->TenantID]);

        // Utilities
        Utility::create([
            'PrevReading' => 100,
            'CurrReading' => 145,
            'Date' => '2024-01-31',
            'BillingPeriod' => 'January 2024',
            'UtilityType' => 'Electricity',
            'RatePerUnit' => 12.50,
            'TotalAmount' => 562.50,
            'RoomID' => $room101->RoomID,
        ]);

        Utility::create([
            'PrevReading' => 145,
            'CurrReading' => 192,
            'Date' => '2024-02-29',
            'BillingPeriod' => 'February 2024',
            'UtilityType' => 'Electricity',
            'RatePerUnit' => 12.50,
            'TotalAmount' => 587.50,
            'RoomID' => $room101->RoomID,
        ]);

        Utility::create([
            'PrevReading' => 200,
            'CurrReading' => 238,
            'Date' => '2024-01-31',
            'BillingPeriod' => 'January 2024',
            'UtilityType' => 'Water',
            'RatePerUnit' => 35.00,
            'TotalAmount' => 1330.00,
            'RoomID' => $room102->RoomID,
        ]);

        // Expenses
        Expense::create([
            'Description' => 'Plumbing repair bathroom',
            'Amount' => 2500.00,
            'ExpenseDate' => '2024-01-15',
            'Category' => 'Repairs',
            'OwnerID' => $owner1->OwnerID,
            'RoomID' => $room101->RoomID,
        ]);

        Expense::create([
            'Description' => 'New door lock installation',
            'Amount' => 850.00,
            'ExpenseDate' => '2024-02-10',
            'Category' => 'Maintenance',
            'OwnerID' => $owner1->OwnerID,
            'RoomID' => $room102->RoomID,
        ]);

        Expense::create([
            'Description' => 'Cleaning supplies',
            'Amount' => 450.00,
            'ExpenseDate' => '2024-02-20',
            'Category' => 'Supplies',
            'OwnerID' => $owner1->OwnerID,
            'RoomID' => null,
        ]);

        Expense::create([
            'Description' => 'Internet bill March',
            'Amount' => 1800.00,
            'ExpenseDate' => '2024-03-01',
            'Category' => 'Utilities',
            'OwnerID' => $owner1->OwnerID,
            'RoomID' => null,
        ]);
    }
}