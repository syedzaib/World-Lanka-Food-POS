# Warehouse POS System - Testing Guide

## Pre-Testing Setup

### 1. Run Migrations
```bash
php artisan migrate
```

This will create:
- `inventory_alerts` table
- `transfers` table with `slip` column
- `stock_logs` table (pre-existing, now used)

### 2. Seed Test Data (Optional)
```bash
php artisan tinker
```

Create test products:
```php
$p1 = \App\Models\Product::create(['name' => 'Widget A', 'sku' => 'SKU001', 'retail_price' => 100, 'wholesale_price' => 80, 'thakubin_price' => 100]);
$p2 = \App\Models\Product::create(['name' => 'Widget B', 'sku' => 'SKU002', 'retail_price' => 200, 'wholesale_price' => 150, 'thakubin_price' => 200]);

// Create warehouse stock
\App\Models\WarehouseInventory::create(['product_id' => 1, 'quantity' => 100, 'low_stock_threshold' => 10]);
\App\Models\WarehouseInventory::create(['product_id' => 2, 'quantity' => 50, 'low_stock_threshold' => 5]);

// Create shop stock
\App\Models\ShopInventory::create(['product_id' => 1, 'quantity' => 20, 'low_stock_threshold' => 5]);
\App\Models\ShopInventory::create(['product_id' => 2, 'quantity' => 10, 'low_stock_threshold' => 2]);
```

---

## Test Scenarios

### 1. **Warehouse → Shop Transfer**
**Endpoint**: Filament Admin Panel → Transfers Resource

**Steps**:
1. Create a new transfer with:
   - Product: Widget A
   - Quantity: 10
2. Verify:
   - Warehouse inventory decreases by 10 (100 → 90)
   - Shop inventory increases by 10 (20 → 30)
   - `stock_logs` entries created for both with `source_type='transfer'`
   - Transfer record has `slip` JSON with transfer details

**Download Slip**:
- GET `/transfer-slips/{transfer_id}/download` → PDF with signature section

---

### 2. **Sales - Retail Mode**
**Endpoint**: Filament Admin Panel → Sales Resource → Create

**Form Fields**:
- Sale Type: **Retail**
- Payment Method: Shows **Cash, Card** only
- Items:
  - Product: Widget A
  - Qty: 5
  - Price: Auto-fills to 100 (retail_price)
- Submit

**Verify**:
- Shop inventory: Widget A 30 → 25
- Sale record created with `type='retail'`, `payment_method='cash'`
- `stock_logs` entry with `source_type='sale'`

---

### 3. **Sales - Wholesale Mode with Credit**
**Form Fields**:
- Sale Type: **Wholesale**
- Payment Method: **Credit** (shows after type change)
- Credit Name: "ABC Company" (appears because wholesale+credit)
- Items:
  - Product: Widget B
  - Qty: 2
  - Price: Auto-fills to 150 (wholesale_price)
- Submit

**Verify**:
- Shop inventory: Widget B 10 → 8
- Sale record: `type='wholesale'`, `payment_method='credit'`, `credit_name='ABC Company'`
- Try submitting **without** credit name → validation error appears

---

### 4. **Sales - Thakubin Mode**
**Form Fields**:
- Sale Type: **Thakubin**
- Payment Method: Shows **Online Paid, Bank Transfer, COD**
- Select: **COD**
- Items: Widget A, Qty 3, Price 100
- Submit

**Verify**:
- Shop inventory decreases
- Sale record: `type='thakubin'`, `payment_method='cod'`

---

### 5. **Low Stock Alerts**
**Manual Test**:
```bash
php artisan inventory:check-low-stock
```

**Steps**:
1. Update warehouse inventory: `UPDATE warehouse_inventories SET quantity = 5 WHERE product_id = 1;`
2. Run command above
3. Check `inventory_alerts` table → new active alert created
4. Filament Notifications panel shows alert for admin users
5. Increase inventory back: `UPDATE warehouse_inventories SET quantity = 100 WHERE product_id = 1;`
6. Run command again → alert auto-resolved

**Auto-Scheduled**:
- Command runs hourly if Laravel scheduler is running (`php artisan schedule:run` via cron)

---

### 6. **Reports**

#### Sales Report
- **URL**: `/reports/sales`
- **Test**: Filter by date range, sale type (Retail/Wholesale/Thakubin), payment method
- **Verify**: List shows matching sales, pagination works

#### Fast-Moving Products
- **URL**: `/reports/fast-moving-products?days=30&limit=10`
- **Test**: See top-sold products in last 30 days
- **Verify**: Qty sold and revenue calculated

#### Profit & Loss
- **URL**: `/reports/profit-loss`
- **Test**: Date range filters
- **Verify**: KPI cards show revenue, cost (60% margin), profit; sales by type and inventory movement tables

#### Employee Activity
- **URL**: `/reports/employee-activity`
- **Test**: Filter by date range
- **Verify**: Employee sales count and revenue totals

#### Payment Methods
- **URL**: `/reports/payment-methods`
- **Test**: See breakdown of all payment methods used
- **Verify**: Transaction counts and totals per method

---

## Files Modified/Added

### New Files:
- `app/Services/ReportingService.php` — All reporting queries
- `app/Http/Controllers/ReportController.php` — Report endpoints
- `app/Http/Controllers/TransferSlipController.php` — Transfer slip download
- `app/Console/Commands/CheckLowStockCommand.php` — Scheduled inventory checks
- `app/Models/InventoryAlert.php` — Alert model
- `database/migrations/2025_12_10_000001_add_slip_to_transfers_table.php`
- `database/migrations/2025_12_10_000002_create_inventory_alerts_table.php`
- `resources/views/transfer-slip.blade.php` — PDF view
- `resources/views/reports/*.blade.php` — 5 report views

### Modified Files:
- `app/Services/SaleService.php` — Added `processCreatedSale()`, stock logging
- `app/Services/TransferService.php` — Added slip persistence, stock logging
- `app/Models/Transfer.php` — Added `slip` fillable & cast
- `app/Models/StockLog.php` — Added `$fillable`
- `app/Filament/Resources/Sales/Pages/CreateSale.php` — Added validation
- `app/Filament/Resources/Sales/Schemas/SaleForm.php` — Retail/Wholesale/Thakubin form
- `app/Filament/Resources/Sales/SaleResource.php` — Updated `afterCreate()`
- `app/Providers/AppServiceProvider.php` — Added scheduler
- `routes/web.php` — Added report & slip routes

---

## Troubleshooting

### Issue: "Unknown class Filament\Forms\Form" in WarehouseInventory.php
**Resolution**: This is pre-existing. The model form() method isn't actually used if you're using Filament Resources. Safe to ignore or remove the method.

### Issue: Notifications not showing
**Solution**: Ensure you're logged in as a user with admin role. Check:
```php
$user = \App\Models\User::find(1);
$user->assignRole('admin'); // if using Spatie permissions
```

### Issue: Migrations fail
**Solution**: Check if tables already exist. If so, adjust migration or rollback:
```bash
php artisan migrate:rollback --step=2
php artisan migrate
```

### Issue: Schedule not running
**Solution**: Ensure cron is set up (for production) or run:
```bash
php artisan schedule:work
```
This simulates cron and runs due tasks.

---

## Success Criteria

✅ **Transfer slip downloads as PDF**
✅ **Sale form shows dynamic payment options per type**
✅ **Credit name required for Wholesale+Credit**
✅ **Inventory decrements from shop on any sale**
✅ **Stock logs track all movements**
✅ **Low-stock alerts trigger and persist**
✅ **All 5 reports load without errors**
✅ **Reports filter by date/type/payment method**

---

## Next Steps (Post-Testing)

1. **Filament Resource Pages**: Add dedicated Report resources in Filament admin (optional, web routes work fine)
2. **Payment Gateway Integration**: Hook up actual bank APIs (mentioned in requirements)
3. **Email/SMS Alerts**: Send notifications to staff emails for low-stock
4. **Feature Flags**: Add settings table to toggle front-end stock visibility, grocery tab visibility
5. **Bill Printing**: Add HTML-to-PDF bill printer (currently only transfer slip has PDF)

---

Good luck with testing! 🚀
