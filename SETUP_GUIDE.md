# 🏢 Boarding House Management System - Setup Guide

## Overview
A complete Laravel-based boarding house management system with:
- ✅ Full CRUD operations for Rooms, Tenants, Leases, Payments, Utilities, and Expenses
- ✅ Database triggers for automatic room status updates
- ✅ Database views for reporting
- ✅ Modern, elegant dark-theme UI with real-time functionality
- ✅ Beautiful dashboard with statistics and charts
- ✅ Professional form validation and error handling

---

## 📋 Prerequisites

- **PHP**: 8.1 or higher
- **Composer**: Latest version
- **MySQL**: 8.0 or higher
- **Node.js & NPM**: For Laravel asset compilation (optional)

---

## 🚀 Installation Steps

### 1. Create a New Laravel Project
```bash
# If you don't have one already
composer create-project laravel/laravel boarding-house
cd boarding-house
```

### 2. Copy Files
Copy all files from this package into your Laravel project:
- `database/migrations/` → Copy migration file
- `database/seeders/` → Copy DatabaseSeeder.php
- `app/Models/` → Copy all model files
- `app/Http/Controllers/` → Copy all controller files
- `resources/views/` → Copy all view files
- `routes/web.php` → Replace routes file

### 3. Configure Database
Update `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=boarding_house_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Install Dependencies
```bash
composer install
php artisan key:generate
```

### 5. Run Migrations & Seed Database
```bash
# Create tables with triggers and views
php artisan migrate

# Seed with sample data
php artisan db:seed
```

### 6. Compile Assets (if needed)
```bash
npm install
npm run dev
```

### 7. Start Development Server
```bash
php artisan serve
```

Visit: **http://127.0.0.1:8000**

---

## 🔐 Default Credentials
- **Owner**: Maria Santos & Jose Reyes
- **Sample Rooms**: 6 rooms (101-203)
- **Sample Tenants**: 3 active tenants
- **Sample Data**: Payments, utilities, expenses pre-loaded

---

## 📊 Database Structure

### Tables
1. **owners** - Property owners/managers
2. **rooms** - Room listing (Single & Double types)
3. **tenants** - Tenant information
4. **leases** - Lease agreements
5. **payments** - Payment records
6. **utilities** - Utility readings (Electricity, Water, Internet)
7. **expenses** - Business expenses

### Triggers
- `after_tenant_insert` - Auto-update room status to "Occupied"
- `after_tenant_update` - Auto-update room status when tenant moves out
- `before_utility_insert` - Auto-calculate utility total amount
- `before_utility_update` - Auto-calculate utility total amount on edit
- `before_lease_update` - Auto-expire leases when end date passes

### Views
- `view_tenant_details` - Tenant info with room & lease
- `view_monthly_revenue` - Revenue summary by month
- `view_room_occupancy` - Room status and occupancy
- `view_utility_summary` - Consumption tracking
- `view_expense_summary` - Expense breakdown by category

---

## 📱 Features Breakdown

### Dashboard
- **Key Statistics**: Total rooms, active tenants, monthly revenue
- **Payment Status**: Paid, pending, overdue totals
- **Room Occupancy**: Visual overview with status
- **Revenue Trends**: Monthly breakdown
- **Recent Activity**: Latest payments and expenses
- **Lease Alerts**: Leases expiring within 30 days

### Rooms Management
- View all rooms with status filters
- Add/Edit/Delete rooms
- Room type: Single (₱2,500/mo) & Double (₱3,500/mo)
- View tenants and related data per room
- Track utility readings and expenses per room

### Tenants Management
- Complete tenant registry
- Track active status (Active, Inactive, Moved Out)
- View room assignments with automatic status updates
- Payment history per tenant
- Lease information

### Lease Agreements
- Create/manage lease contracts
- Track start & end dates
- Monitor security deposits
- Automatic lease expiration
- Status tracking (Active, Expired, Terminated)

### Payments
- Record rent, deposit, utility, and other payments
- Track payment methods (Cash, Bank Transfer, GCash, Maya)
- Monitor payment status (Paid, Pending, Overdue)
- Payment statistics and totals
- Filter by status and type

### Utilities Management
- Record electricity, water, and internet readings
- Auto-calculate consumption charges
- Monthly billing period tracking
- Consumption summary per room
- Rate customization per utility

### Expense Tracking
- Record business expenses
- Categories: Repairs, Utilities, Supplies, Maintenance, Other
- Link expenses to specific rooms
- Monthly expense summaries
- Category-wise breakdown

---

## 🎨 UI/UX Design Features

### Modern Dark Theme
- Color scheme: Dark background (#0d0f14) with amber accents (#f59e0b)
- Elegant sidebar navigation with collapsible sections
- Responsive grid layouts for all screen sizes
- Smooth transitions and hover effects

### Interactive Elements
- Real-time search and filtering
- Sortable data tables with pagination
- Modal dialogs for confirmations
- Auto-dismissing alerts (4-second timeout)
- Status badges with color coding

### Forms
- Built-in validation with error messages
- Responsive form layouts
- Smart input types (date, number, select)
- Clear field labeling and help text
- Cancel and submit buttons

---

## ⚙️ Core Business Rules Implemented

1. **Tenants & Rooms**: 
   - Each room can house multiple tenants
   - Room status auto-updates to "Occupied" when tenant is added
   - Room reverts to "Available" when last active tenant moves out

2. **Leases & Tenants**:
   - One lease per active tenant
   - Automatic expiration based on end date
   - Lease status tracking

3. **Payments**:
   - Multiple payment records per tenant
   - Status tracking: Paid, Pending, Overdue
   - Categorized by type: Rent, Deposit, Utility, Other

4. **Utilities**:
   - Monthly readings per room
   - Auto-calculation: (Current - Previous) × Rate = Total
   - Support for multiple utility types

5. **Expenses**:
   - Independent tracking of business costs
   - Optional room association for tracking repairs
   - Category-based organization

---

## 🔧 Common Operations

### Add a New Room
1. Dashboard → Rooms → Add Room
2. Fill room number, select type (Single/Double)
3. System auto-sets price based on type
4. Assign owner

### Add a Tenant
1. Dashboard → Tenants → Add Tenant
2. Fill name, contact, select room
3. System auto-updates room status to "Occupied"
4. Create lease (Leases → New Lease)

### Record Payment
1. Payments → Record Payment
2. Select tenant, enter amount, date, type, method
3. Mark as Paid/Pending/Overdue

### Record Utility Reading
1. Utilities → Record Reading
2. Select room, utility type
3. Enter previous and current readings
4. System auto-calculates total amount

---

## 📈 Database Performance

### Indexes (Recommended)
Add these indexes for optimal performance:
```sql
CREATE INDEX idx_tenants_roomid ON tenants(RoomID);
CREATE INDEX idx_payments_tenantid ON payments(TenantID);
CREATE INDEX idx_leases_tenantid ON leases(TenantID);
CREATE INDEX idx_utilities_roomid ON utilities(RoomID);
CREATE INDEX idx_expenses_ownerid ON expenses(OwnerID);
CREATE INDEX idx_payments_date ON payments(Date);
CREATE INDEX idx_expenses_date ON expenses(ExpenseDate);
```

---

## 🐛 Troubleshooting

### Migrations Fail
- Ensure MySQL is running
- Check DB credentials in .env
- Run: `php artisan migrate:refresh` (WARNING: deletes data)

### Views Not Showing
- Verify all view files are in `resources/views/`
- Check file paths match controller `view()` calls
- Clear cache: `php artisan view:clear`

### Triggers Not Working
- Ensure MySQL is set to strict mode: `SET sql_mode='STRICT_TRANS_TABLES';`
- Check trigger syntax in migration
- Verify database user has trigger creation permissions

### CSS/Styling Issues
- All styling is inline in the layout
- No external CSS dependencies
- Clear browser cache if styles don't update

---

## 📞 Support & Future Enhancements

Potential additions:
- ✨ User authentication & role-based access
- 📊 Advanced reporting & PDF exports
- 📱 Mobile app version
- 🔔 SMS/Email notifications
- 📅 Calendar view for important dates
- 🎯 Financial forecasting
- 🔐 Audit logs and user activity tracking

---

## 📄 License
This system is provided as-is for boarding house management.

---

**Version**: 1.0.0  
**Last Updated**: May 2026  
**Framework**: Laravel 10+  
**Database**: MySQL 8.0+

---

### Quick Start Checklist
- [ ] PHP 8.1+ installed
- [ ] MySQL running
- [ ] Composer installed
- [ ] .env configured with DB credentials
- [ ] `composer install` executed
- [ ] `php artisan migrate` completed
- [ ] `php artisan db:seed` ran successfully
- [ ] `php artisan serve` started
- [ ] Access http://127.0.0.1:8000 in browser
