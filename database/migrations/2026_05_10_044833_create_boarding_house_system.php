<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Owners
        Schema::create('owners', function (Blueprint $table) {
            $table->id('OwnerID');
            $table->string('FirstName');
            $table->string('LastName');
            $table->string('ContactNum', 20);
            $table->timestamps();
        });

        // Rooms
        Schema::create('rooms', function (Blueprint $table) {
            $table->id('RoomID');
            $table->string('RoomNumber', 20)->unique();
            $table->enum('RoomType', ['Single', 'Double']);
            $table->decimal('MonthlyRate', 10, 2);
            $table->enum('Status', ['Available', 'Occupied', 'Maintenance'])->default('Available');
            $table->unsignedBigInteger('OwnerID');
            $table->timestamps();
            $table->foreign('OwnerID')->references('OwnerID')->on('owners')->onDelete('restrict');
        });

        // Tenants
        Schema::create('tenants', function (Blueprint $table) {
            $table->id('TenantID');
            $table->string('FirstName');
            $table->string('LastName');
            $table->string('ContactNum', 20);
            $table->unsignedBigInteger('RoomID');
            $table->enum('Status', ['Active', 'Inactive', 'Moved Out'])->default('Active');
            $table->timestamps();
            $table->foreign('RoomID')->references('RoomID')->on('rooms')->onDelete('restrict');
        });

        // Leases
        Schema::create('leases', function (Blueprint $table) {
            $table->id('LeaseID');
            $table->date('StartDate');
            $table->date('EndDate');
            $table->decimal('SecurityDeposit', 10, 2);
            $table->enum('Status', ['Active', 'Expired', 'Terminated'])->default('Active');
            $table->unsignedBigInteger('TenantID')->unique();
            $table->timestamps();
            $table->foreign('TenantID')->references('TenantID')->on('tenants')->onDelete('cascade');
        });

        // Payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id('PaymentID');
            $table->decimal('Amount', 10, 2);
            $table->date('Date');
            $table->enum('PaymentMethod', ['Cash', 'Bank Transfer', 'GCash', 'Maya']);
            $table->enum('PaymentType', ['Rent', 'Deposit', 'Utility', 'Other'])->default('Rent');
            $table->enum('Status', ['Paid', 'Pending', 'Overdue'])->default('Paid');
            $table->text('Notes')->nullable();
            $table->unsignedBigInteger('TenantID');
            $table->timestamps();
            $table->foreign('TenantID')->references('TenantID')->on('tenants')->onDelete('restrict');
        });

        // Utilities
        Schema::create('utilities', function (Blueprint $table) {
            $table->id('UtilityID');
            $table->decimal('PrevReading', 10, 2);
            $table->decimal('CurrReading', 10, 2);
            $table->date('Date');
            $table->string('BillingPeriod', 50);
            $table->enum('UtilityType', ['Electricity', 'Water', 'Internet'])->default('Electricity');
            $table->decimal('RatePerUnit', 10, 2)->default(0);
            $table->decimal('TotalAmount', 10, 2)->default(0);
            $table->unsignedBigInteger('RoomID');
            $table->timestamps();
            $table->foreign('RoomID')->references('RoomID')->on('rooms')->onDelete('restrict');
        });

        // Expenses
        Schema::create('expenses', function (Blueprint $table) {
            $table->id('ExpenseID');
            $table->string('Description');
            $table->decimal('Amount', 10, 2);
            $table->date('ExpenseDate');
            $table->enum('Category', ['Repairs', 'Utilities', 'Supplies', 'Maintenance', 'Other']);
            $table->text('Notes')->nullable();
            $table->unsignedBigInteger('OwnerID');
            $table->unsignedBigInteger('RoomID')->nullable();
            $table->timestamps();
            $table->foreign('OwnerID')->references('OwnerID')->on('owners')->onDelete('restrict');
            $table->foreign('RoomID')->references('RoomID')->on('rooms')->onDelete('set null');
        });

        // =====================
        // DATABASE TRIGGERS
        // =====================

        // Trigger: Auto-update Room status when tenant is added
        DB::unprepared("
            CREATE TRIGGER after_tenant_insert
            AFTER INSERT ON tenants
            FOR EACH ROW
            BEGIN
                UPDATE rooms SET Status = 'Occupied' WHERE RoomID = NEW.RoomID;
            END
        ");

        // Trigger: Auto-update Room status when tenant is removed/moved out
        DB::unprepared("
            CREATE TRIGGER after_tenant_update
            AFTER UPDATE ON tenants
            FOR EACH ROW
            BEGIN
                IF NEW.Status = 'Moved Out' OR NEW.Status = 'Inactive' THEN
                    IF (SELECT COUNT(*) FROM tenants WHERE RoomID = NEW.RoomID AND Status = 'Active' AND TenantID != NEW.TenantID) = 0 THEN
                        UPDATE rooms SET Status = 'Available' WHERE RoomID = NEW.RoomID;
                    END IF;
                END IF;
            END
        ");

        // Trigger: Auto-calculate utility total amount on insert
        DB::unprepared("
            CREATE TRIGGER before_utility_insert
            BEFORE INSERT ON utilities
            FOR EACH ROW
            BEGIN
                SET NEW.TotalAmount = (NEW.CurrReading - NEW.PrevReading) * NEW.RatePerUnit;
            END
        ");

        // Trigger: Auto-calculate utility total amount on update
        DB::unprepared("
            CREATE TRIGGER before_utility_update
            BEFORE UPDATE ON utilities
            FOR EACH ROW
            BEGIN
                SET NEW.TotalAmount = (NEW.CurrReading - NEW.PrevReading) * NEW.RatePerUnit;
            END
        ");

        // Trigger: Auto-expire leases when EndDate passes
        DB::unprepared("
            CREATE TRIGGER before_lease_update
            BEFORE UPDATE ON leases
            FOR EACH ROW
            BEGIN
                IF NEW.EndDate < CURDATE() AND NEW.Status = 'Active' THEN
                    SET NEW.Status = 'Expired';
                END IF;
            END
        ");

        // =====================
        // DATABASE VIEWS
        // =====================

        // View: Tenant with room and lease info
        DB::unprepared("
            CREATE VIEW view_tenant_details AS
            SELECT
                t.TenantID,
                CONCAT(t.FirstName, ' ', t.LastName) AS TenantName,
                t.ContactNum,
                t.Status AS TenantStatus,
                r.RoomID,
                r.RoomNumber,
                r.RoomType,
                r.MonthlyRate,
                l.LeaseID,
                l.StartDate,
                l.EndDate,
                l.SecurityDeposit,
                l.Status AS LeaseStatus,
                CONCAT(o.FirstName, ' ', o.LastName) AS OwnerName
            FROM tenants t
            JOIN rooms r ON t.RoomID = r.RoomID
            LEFT JOIN leases l ON t.TenantID = l.TenantID
            JOIN owners o ON r.OwnerID = o.OwnerID
        ");

        // View: Monthly revenue summary
        DB::unprepared("
            CREATE VIEW view_monthly_revenue AS
            SELECT
                DATE_FORMAT(Date, '%Y-%m') AS Month,
                SUM(Amount) AS TotalRevenue,
                COUNT(*) AS PaymentCount,
                SUM(CASE WHEN PaymentType = 'Rent' THEN Amount ELSE 0 END) AS RentRevenue,
                SUM(CASE WHEN PaymentType = 'Deposit' THEN Amount ELSE 0 END) AS DepositRevenue,
                SUM(CASE WHEN PaymentType = 'Utility' THEN Amount ELSE 0 END) AS UtilityRevenue
            FROM payments
            WHERE Status = 'Paid'
            GROUP BY DATE_FORMAT(Date, '%Y-%m')
            ORDER BY Month DESC
        ");

        // View: Room occupancy overview
        DB::unprepared("
            CREATE VIEW view_room_occupancy AS
            SELECT
                r.RoomID,
                r.RoomNumber,
                r.RoomType,
                r.MonthlyRate,
                r.Status,
                COUNT(t.TenantID) AS TenantCount,
                CONCAT(o.FirstName, ' ', o.LastName) AS OwnerName,
                COALESCE(SUM(p.Amount), 0) AS TotalPaid
            FROM rooms r
            LEFT JOIN tenants t ON r.RoomID = t.RoomID AND t.Status = 'Active'
            LEFT JOIN owners o ON r.OwnerID = o.OwnerID
            LEFT JOIN payments p ON t.TenantID = p.TenantID AND p.Status = 'Paid'
            GROUP BY r.RoomID, r.RoomNumber, r.RoomType, r.MonthlyRate, r.Status, o.FirstName, o.LastName
        ");

        // View: Utility consumption per room
        DB::unprepared("
            CREATE VIEW view_utility_summary AS
            SELECT
                u.RoomID,
                r.RoomNumber,
                u.UtilityType,
                u.BillingPeriod,
                (u.CurrReading - u.PrevReading) AS Consumption,
                u.RatePerUnit,
                u.TotalAmount,
                u.Date
            FROM utilities u
            JOIN rooms r ON u.RoomID = r.RoomID
            ORDER BY u.Date DESC
        ");

        // View: Expense summary by category
        DB::unprepared("
            CREATE VIEW view_expense_summary AS
            SELECT
                e.Category,
                COUNT(*) AS ExpenseCount,
                SUM(e.Amount) AS TotalAmount,
                DATE_FORMAT(e.ExpenseDate, '%Y-%m') AS Month,
                CONCAT(o.FirstName, ' ', o.LastName) AS RecordedBy
            FROM expenses e
            JOIN owners o ON e.OwnerID = o.OwnerID
            GROUP BY e.Category, DATE_FORMAT(e.ExpenseDate, '%Y-%m'), o.FirstName, o.LastName
            ORDER BY Month DESC, TotalAmount DESC
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS after_tenant_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS after_tenant_update");
        DB::unprepared("DROP TRIGGER IF EXISTS before_utility_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS before_utility_update");
        DB::unprepared("DROP TRIGGER IF EXISTS before_lease_update");
        DB::unprepared("DROP VIEW IF EXISTS view_tenant_details");
        DB::unprepared("DROP VIEW IF EXISTS view_monthly_revenue");
        DB::unprepared("DROP VIEW IF EXISTS view_room_occupancy");
        DB::unprepared("DROP VIEW IF EXISTS view_utility_summary");
        DB::unprepared("DROP VIEW IF EXISTS view_expense_summary");

        Schema::dropIfExists('expenses');
        Schema::dropIfExists('utilities');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('leases');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('owners');
    }
};