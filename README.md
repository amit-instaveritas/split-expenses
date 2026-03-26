# Split Expense Manager - Laravel Clean Architecture Application

A complete Laravel application for managing and splitting expenses with friends and family. Built with clean architecture principles supporting both API-first (for mobile apps) and Blade-based web UI using shared business logic.

## 🏗️ Architecture

The application follows **clean architecture** patterns:

```
Controllers (API/Web)
    ↓
Services (Business Logic) ← Shared by both API and Web
    ↓
Repositories (Data Access)
    ↓
Models (Database)
```

**Key Features:**
- **Shared Services**: Both API and Web controllers use the same service layer
- **Repository Pattern**: Data access abstraction
- **Policy-based Authorization**: Fine-grained permission control
- **Form Requests**: Input validation
- **API Resources**: Consistent API responses
- **Docker Setup**: Production-ready container configuration

## 🚀 Quick Start

### Prerequisites
- Docker & Docker Compose
- Git

### Installation

1. **Clone and navigate to project:**
```bash
cd split-expense-manager
```

2. **Build and start Docker containers:**
```bash
docker compose up -d
```

3. **Install dependencies (inside container):**
```bash
docker compose exec app composer install
```

4. **Generate app key:**
```bash
docker compose exec app php artisan key:generate
```

5. **Run migrations:**
```bash
docker compose exec app php artisan migrate
```

6. **Seed demo data:**
```bash
docker compose exec app php artisan db:seed
```

7. **Access the application:**
- **Web**: http://localhost
- **API**: http://localhost/api/v1

### Demo Credentials
```
Email: john@example.com
Password: password
```

## 📁 Project Structure

```
split-expense-manager/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/V1/        # API controllers (JSON responses)
│   │   │   └── Web/           # Web controllers (Blade views)
│   │   ├── Requests/          # Form validation
│   │   ├── Resources/         # API response formatting
│   │   └── Middleware/
│   ├── Models/                # Eloquent models
│   ├── Repositories/          # Data access layer
│   │   └── Contracts/         # Repository interfaces
│   ├── Services/              # Business logic (SHARED)
│   ├── Policies/              # Authorization policies
│   ├── Traits/                # Reusable logic
│   └── Providers/             # Service providers
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Demo data
├── resources/
│   └── views/                 # Blade templates
├── routes/
│   ├── api.php                # API routes (/api/v1)
│   └── web.php                # Web routes
├── docker/
│   ├── nginx/default.conf     # Nginx configuration
│   └── php/php.ini            # PHP configuration
├── Dockerfile                 # Container configuration
├── docker-compose.yml         # Multi-container setup
└── .env.example              # Environment template
```

## 🔐 Authentication

### Web (Session-based)
- Login: `/login`
- Register: `/register`
- Middleware: `auth` (web guard)

### API (Token-based with Sanctum)
- Register: `POST /api/v1/register`
- Login: `POST /api/v1/login`
- Middleware: `auth:sanctum` (API guard)

## 📦 Core Modules

### 1. **Users**
- User registration and authentication
- Profile management
- Token management (Sanctum)

### 2. **Groups**
- Create/manage expense groups
- Add members with role-based permissions
- Admin control over group settings

### 3. **Expenses**
- Add expenses with equal or custom splits
- Track who paid and who owes
- Edit/delete with permission checks
- Soft deletes for data preservation

### 4. **Settlements**
- Record payment settlements
- Simplify complex debts
- Track settlement history

### 5. **Activity Logs**
- Log all group activities
- Expense creation/updates
- Member additions
- Searchable activity feed

## 🛣️ API Endpoints

### Authentication
```
POST   /api/v1/register           # Register new user
POST   /api/v1/login              # Login user
GET    /api/v1/me                 # Get current user
POST   /api/v1/logout             # Logout user
```

### Groups
```
GET    /api/v1/groups             # List user's groups
POST   /api/v1/groups             # Create new group
GET    /api/v1/groups/{id}        # Get group details
POST   /api/v1/groups/{id}/members # Add member to group
```

### Expenses
```
GET    /api/v1/groups/{id}/expenses      # Get group expenses
POST   /api/v1/expenses                  # Create expense
PATCH  /api/v1/expenses/{id}             # Update expense
DELETE /api/v1/expenses/{id}             # Delete expense
```

### Balances & Settlements
```
GET    /api/v1/groups/{id}/balances      # Calculate group balances
GET    /api/v1/groups/{id}/settlements   # Get settlements
POST   /api/v1/settlements                # Create settlement
```

## 🖥️ Web Routes

### Authentication
```
GET   /login          # Login page
GET   /register       # Register page
```

### Dashboard & Groups
```
GET   /dashboard      # User dashboard
GET   /groups         # List groups
GET   /groups/create  # Create group form
POST  /groups         # Store group
GET   /groups/{id}    # View group
```

### Expenses
```
GET   /groups/{id}/expenses        # List expenses
GET   /expenses/create             # Create expense form
POST  /expenses                    # Store expense
GET   /expenses/{id}/edit          # Edit expense form
PATCH /expenses/{id}               # Update expense
DELETE /expenses/{id}              # Delete expense
```

## 📊 Database Schema

### Key Tables
- `users` - User accounts
- `groups` - Expense groups
- `group_members` - Group memberships with roles/permissions
- `expenses` - Expense records
- `expense_splits` - How expenses are split among users
- `settlements` - Payments made to settle debts
- `activity_logs` - Group activity audit trail

## 🔑 Authorization

### User Roles
- **Admin**: Full control of group, all permissions
- **Member**: Limited control based on permissions

### Permissions
- `can_add_expense` - Can create expenses
- `can_edit_expense` - Can edit expenses
- `can_delete_expense` - Can delete expenses

## 💼 Services (Business Logic)

The `app/Services` directory contains the core business logic:

### AuthService
- User registration and authentication
- Token management
- Session/token revocation

### GroupService
- Group CRUD operations
- Member management
- Permission checking

### ExpenseService
- Expense creation with automatic splitting
- Equal or custom split calculation
- Expense updates and deletion

### BalanceService
- Calculate user balances per group
- Simplify complex debt graphs
- Optimize settlement transactions

### SettlementService
- Record payment settlements
- Track settlement history
- Query settlements between users

### ActivityService
- Log all group activities
- Retrieve activity history
- Audit trail functionality

## 🧪 Testing

### Run Database Migrations (Fresh Install)
```bash
docker compose exec app php artisan migrate:fresh --seed
```

### Test API
```bash
# Register
curl -X POST http://localhost/api/v1/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password"
  }'

# Login
curl -X POST http://localhost/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password"
  }'

# Get current user (replace TOKEN)
curl -X GET http://localhost/api/v1/me \
  -H "Authorization: Bearer TOKEN"

# Get groups
curl -X GET http://localhost/api/v1/groups \
  -H "Authorization: Bearer TOKEN"
```

## 🔧 Configuration

### Environment Variables
Copy `.env.example` to `.env`:
```bash
cp .env.example .env
docker compose exec app php artisan key:generate
```

**Important variables:**
```
APP_DEBUG=true              # Enable debug mode
DB_HOST=db                  # Docker MySQL host
REDIS_HOST=redis            # Docker Redis host
```

## 📝 API Response Format

All API responses follow a standard format:

```json
{
  "success": true,
  "data": {},
  "message": "Success message"
}
```

Errors:
```json
{
  "success": false,
  "data": null,
  "message": "Error description"
}
```

## 🚧 Docker Commands

```bash
# Start containers
docker compose up -d

# Stop containers
docker compose down

# View logs
docker compose logs -f app

# Run artisan commands
docker compose exec app php artisan [command]

# Access MySQL
docker compose exec db mysql -u split_user -p split_expense

# Access Redis
docker compose exec redis redis-cli
```

## 🔄 Workflow Example

### 1. User Creates Group
```
User → Web Form → GroupController → GroupService → Database
                          ↓
                    Create group
                    Add creator as admin
                    Log activity
```

### 2. API Create Expense
```
API Client → API Controller → Form Request → ExpenseService → Database
                                                    ↓
                                            Create expense
                                            Create splits
                                            Log activity
                                            Calculate balances
```

### 3. Both Controllers Use Same Service
```
Web Controller       API Controller
        ↓                   ↓
        └─→ ExpenseService ←─┘
              (Business Logic)
```

## 🎯 Design Principles

✅ **DRY (Don't Repeat Yourself)**: Services are reused by both API and Web controllers
✅ **SOLID**: Single Responsibility, proper separation of concerns
✅ **Clean Code**: Easy to read, test, and maintain
✅ **Scalable**: Add new features without modifying existing code
✅ **Production Ready**: Docker, security, error handling

## 📚 Key Files to Review

1. **Services**: `app/Services/*.php` - Core business logic
2. **Controllers**: `app/Http/Controllers/{Api,Web}/*.php` - Request handlers
3. **Routes**: `routes/{api,web}.php` - Endpoint definitions
4. **Models**: `app/Models/*.php` - Database entities
5. **Migrations**: `database/migrations/*.php` - Database schema

## 🔐 Security Features

- ✅ Authentication (Sanctum for API, Session for Web)
- ✅ Authorization (Policies and Permissions)
- ✅ Input Validation (Form Requests)
- ✅ CSRF Protection
- ✅ SQL Injection Prevention (Eloquent)
- ✅ XSS Protection (Blade escaping)
- ✅ Password Hashing (bcrypt)

## 📞 Support

For questions or issues:
1. Check the database migrations
2. Review the service layer implementation
3. Check policy authorization
4. Review form request validation

## 📄 License

MIT License - Free for personal and commercial use

---

**Built with ❤️ using Laravel 11, PHP 8.3, and Docker**
