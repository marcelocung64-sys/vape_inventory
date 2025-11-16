# Project Structure

## File Structure Overview

```
vape_inventory/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Login, logout, create member
│   │   │   ├── MemberController.php        # Member dashboard
│   │   │   ├── InventoryController.php     # Inventory dashboard
│   │   │   └── RoleManagementController.php # Create account level (Level 1)
│   │   └── Middleware/
│   │       ├── CheckRole.php                # Check user role level
│   │       ├── RedirectBasedOnRole.php     # Redirect based on role
│   │       └── BlockMemberFromInventory.php # Block members from inventory
│   └── Models/
│       ├── User.php                         # User model with role methods
│       ├── Store.php                        # Store model
│       └── Transaction.php                  # Transaction model
├── bootstrap/
│   └── app.php                              # Middleware registration
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php    # Users table
│   │   ├── 2024_01_01_000001_create_stores_table.php   # Stores table
│   │   └── 2024_01_01_000002_create_transactions_table.php # Transactions table
│   └── seeders/
│       ├── DatabaseSeeder.php               # Main seeder
│       └── UserSeeder.php                   # Default users seeder
├── public/
│   └── images/
│       ├── login 1.jpg                       # Login background (user upload)
│       └── login 2.jpg                       # Reference image (optional)
├── resources/
│   ├── css/
│   │   └── app.css                          # TailwindCSS imports
│   ├── js/
│   │   └── app.js                           # JavaScript
│   └── views/
│       ├── auth/
│       │   └── login.blade.php              # Login page with create member
│       ├── member/
│       │   └── dashboard.blade.php           # Member dashboard
│       ├── inventory/
│       │   └── dashboard.blade.php          # Inventory dashboard
│       ├── role/
│       │   └── create-account.blade.php     # Create account form (standalone)
│       └── layouts/
│           └── app.blade.php                # Base layout
├── routes/
│   └── web.php                              # All routes
├── README.md                                 # Main documentation
├── SETUP_INSTRUCTIONS.md                    # Setup guide
└── PROJECT_STRUCTURE.md                     # This file
```

## Key Files Description

### Controllers

1. **AuthController.php**
   - `showLogin()` - Display login form
   - `login()` - Handle login authentication
   - `logout()` - Handle logout
   - `createMember()` - Create new member account (Level 4)

2. **MemberController.php**
   - `dashboard()` - Display member dashboard

3. **InventoryController.php**
   - `dashboard()` - Display inventory dashboard

4. **RoleManagementController.php**
   - `createAccountForm()` - Display create account form
   - `createAccount()` - Handle account creation (Level 1 only)

### Middleware

1. **CheckRole.php**
   - Validates user role level
   - Usage: `middleware('role:1,2,3')`

2. **BlockMemberFromInventory.php**
   - Blocks Level 4 (Member) from accessing inventory pages
   - Usage: `middleware('block.member')`

3. **RedirectBasedOnRole.php**
   - Redirects users based on their role after login
   - Currently not used in routes (handled in AuthController)

### Models

1. **User.php**
   - Methods: `isCompany()`, `isManager()`, `isVaporista()`, `isMember()`
   - Casts: `assigned_stores` as array, booleans

2. **Store.php**
   - Basic store information

3. **Transaction.php**
   - Future: Purchase, sale, expense transactions

### Views

1. **auth/login.blade.php**
   - Full-screen background with vape shop image
   - Semi-transparent blur card
   - Toggle between login and create member forms
   - Responsive design

2. **member/dashboard.blade.php**
   - Points display (placeholder)
   - Account information
   - Logout button

3. **inventory/dashboard.blade.php**
   - Create Account Level button (Level 1 only)
   - Modal form for creating accounts
   - Dynamic form based on selected role level

### Routes

- `/` → Redirect to login
- `/login` → Login page
- `/create-member` → Create member (POST)
- `/logout` → Logout (POST)
- `/member/dashboard` → Member dashboard (Level 4)
- `/inventory/dashboard` → Inventory dashboard (Level 1,2,3)
- `/role/create-account` → Create account form (Level 1)

## Database Schema

### users
- `id` (primary key)
- `username` (unique)
- `password` (hashed)
- `phone` (nullable)
- `role_level` (1-4)
- `assigned_stores` (JSON, nullable)
- `can_delete` (boolean)
- `can_view_report` (boolean)
- `can_create_member` (boolean)
- `can_create_promo` (boolean)
- `timestamps`

### stores
- `id` (primary key)
- `name`
- `address` (nullable)
- `phone` (nullable)
- `is_active` (boolean)
- `timestamps`

### transactions
- `id` (primary key)
- `store_id` (foreign key, nullable)
- `user_id` (foreign key)
- `type` (purchase/sale/expense)
- `amount` (decimal)
- `description` (nullable)
- `items` (JSON, nullable)
- `timestamps`

## Role Permissions Matrix

| Feature | Level 1 (Company) | Level 2 (Manager) | Level 3 (Vaporista) | Level 4 (Member) |
|---------|-------------------|-------------------|---------------------|------------------|
| Access Inventory | ✅ | ✅ | ✅ | ❌ |
| Access Member Dashboard | ❌ | ❌ | ❌ | ✅ |
| Create Account Level | ✅ | ❌ | ❌ | ❌ |
| Create Store | ✅ | ❌ | ❌ | ❌ |
| Input Purchase | ✅ | ✅ | ❌ | ❌ |
| Input Sale | ✅ | ✅ | ✅ | ❌ |
| Input Expense | ✅ | ✅ | ❌ | ❌ |
| View Report | ✅ | Conditional | ❌ | ❌ |
| ACC Delete | ✅ | ✅ | ❌ | ❌ |
| ACC Promo | ✅ | ✅ | ❌ | ❌ |
| Create Member | ✅ | ❌ | ❌ | ❌ (via form) |

## Next Development Phase

1. Store Management (CRUD)
2. Inventory Management
   - Product management
   - Stock tracking
   - Purchase input
   - Sale input
   - Expense input
3. Reporting System
4. Points System for Members
5. Promo Management
6. ACC System (Approve/Reject)

