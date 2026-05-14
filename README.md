# 🏢 Boarding House Management System

A complete, production-ready Laravel system for managing boarding house operations.

## ✨ What's Included

✅ **Full CRUD Operations**
- Rooms (Single & Double types, ₱2,500 & ₱3,500/mo)
- Tenants (with automatic room status management)
- Lease Agreements (with auto-expiration)
- Payment Records (Rent, Deposit, Utility, Other)
- Utility Readings (Electricity, Water, Internet with auto-calculations)
- Expense Tracking (Repairs, Maintenance, Utilities, Supplies)

✅ **Database Features**
- 5 intelligent triggers for data consistency
- 5 reporting views for analytics
- Relational integrity with foreign keys
- Transaction support

✅ **Modern UI**
- Dark theme with amber accents
- Responsive design (desktop, tablet, mobile)
- Real-time filtering and search
- Beautiful dashboards with statistics
- Interactive data tables with pagination

✅ **Business Logic**
- Auto room status updates when tenants added/removed
- Automatic utility charge calculations
- Lease expiration monitoring
- Payment status tracking
- Comprehensive reporting

## 🚀 Quick Start

### 1. Setup
```bash
# Clone or copy files into your Laravel project
cd your-laravel-project

# Configure .env with MySQL credentials
# DB_DATABASE=boarding_house_db
# DB_USERNAME=root
# DB_PASSWORD=

composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

### 2. Access
Open browser: **http://127.0.0.1:8000**

### 3. Explore
- **Dashboard**: Overview with key statistics
- **Rooms**: Manage all properties (Single/Double types)
- **Tenants**: Complete tenant registry
- **Leases**: Lease agreement management
- **Payments**: Payment recording and tracking
- **Utilities**: Meter readings and charges
- **Expenses**: Business expense tracking

## 📊 Key Features

### Dashboard
- 8 stat cards showing key metrics
- Room occupancy overview
- Monthly revenue tracking
- Recent payments list
- Expense breakdown
- Lease expiration alerts

### Rooms (Single: ₱2,500 | Double: ₱3,500)
- Card-based view with status indicators
- View/Edit/Delete operations
- Show active tenants per room
- Track utilities and expenses

### Tenants
- Full tenant information
- Room assignment with auto-status update
- Payment history per tenant
- Lease information
- Status tracking (Active/Inactive/Moved Out)

### Payments
- Record different payment types
- Track payment methods (Cash, GCash, Bank Transfer, Maya)
- Status management (Paid/Pending/Overdue)
- Filter by status and type
- Monthly revenue summaries

### Utilities
- Auto-calculate consumption charges
- Support for 3 utility types
- Monthly billing periods
- Per-room consumption tracking
- Customizable rates

### Expenses
- Categorized expense tracking
- Link to specific rooms
- Monthly summaries
- Category-wise breakdown

## 🎨 Design Features

- **Color Theme**: Dark background (#0d0f14) with amber accent (#f59e0b)
- **Typography**: Professional sans-serif (Sora font)
- **Responsiveness**: Mobile-first approach
- **Interactions**: Smooth transitions, hover effects
- **Accessibility**: Clear labels, proper contrast

## 📁 File Structure

```
app/
├── Models/
│   ├── Owner.php
│   ├── Room.php
│   ├── Tenant.php
│   ├── Lease.php
│   ├── Payment.php
│   ├── Utility.php
│   └── Expense.php
├── Http/Controllers/
│   ├── DashboardController.php
│   ├── RoomController.php
│   ├── TenantController.php
│   ├── LeaseController.php
│   ├── PaymentController.php
│   ├── UtilityController.php
│   └── ExpenseController.php
database/
├── migrations/
│   └── 2024_01_01_000000_create_boarding_house_tables.php
└── seeders/
    └── DatabaseSeeder.php
resources/views/
├── layouts/
│   └── app.blade.php (Master layout with sidebar)
├── dashboard/
│   └── index.blade.php
├── rooms/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── tenants/
├── leases/
├── payments/
├── utilities/
└── expenses/
```

## 🔧 Technologies

- **Framework**: Laravel 10+
- **Database**: MySQL 8.0+
- **Frontend**: Blade Templates + CSS3
- **Authentication**: Ready for integration
- **PHP**: 8.1+

## 💡 Database Intelligence

### Triggers (Auto-executed)
1. `after_tenant_insert` - Room becomes "Occupied"
2. `after_tenant_update` - Room reverts to "Available" when tenant moves out
3. `before_utility_insert` - Calculate total charge
4. `before_utility_update` - Recalculate charge on edit
5. `before_lease_update` - Auto-expire old leases

### Views (For Reporting)
1. `view_tenant_details` - Complete tenant snapshot
2. `view_monthly_revenue` - Revenue breakdowns
3. `view_room_occupancy` - Room status overview
4. `view_utility_summary` - Consumption tracking
5. `view_expense_summary` - Expense analysis

## 📈 Sample Data Included

- **2 Owners**: Maria Santos, Jose Reyes
- **6 Rooms**: Mix of Single & Double types
- **3 Tenants**: All assigned and active
- **Leases**: All tenants have active leases
- **Payments**: 6 payment records across months
- **Utilities**: Electricity and water readings
- **Expenses**: Sample repairs, maintenance, utilities

## 🔐 Business Rules

1. **Rooms**: Auto-status updates (Available ↔ Occupied)
2. **Tenants**: One active lease per tenant
3. **Payments**: Track multiple payment types per tenant
4. **Utilities**: Auto-calculate monthly charges
5. **Expenses**: Independent tracking with optional room link

## 📝 Common Tasks

| Task | Location |
|------|----------|
| Add new room | Rooms → Add Room |
| Register tenant | Tenants → Add Tenant |
| Create lease | Leases → New Lease |
| Record payment | Payments → Record Payment |
| Record utility reading | Utilities → Record Reading |
| Track expense | Expenses → Record Expense |

## ⚡ Performance Tips

- All queries optimized with eager loading
- Database indexes on foreign keys
- Pagination on all list views (15 items/page)
- View-based reporting for complex queries

## 📱 Browser Support

- Chrome/Chromium (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)

## 🐛 Known Considerations

- Requires MySQL strict mode for triggers
- Full database reset on `php artisan migrate:refresh`
- No user authentication in base system (ready for integration)

## 📄 For Complete Setup Instructions

See **SETUP_GUIDE.md** in the project root for detailed installation steps, troubleshooting, and advanced configuration.

---

**Status**: Production Ready ✅  
**Version**: 1.0.0  
**Last Updated**: May 2026

Built with ❤️ for boarding house management.