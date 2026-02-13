# Restaurant POS Backend

A Laravel-based REST API backend for a Restaurant Point of Sale (POS) system. This backend provides comprehensive functionality for managing restaurant operations including table management, food menu, order processing, and user authentication.

## 🚀 Features

- **Authentication & Authorization**: Secure user authentication using Laravel Sanctum
- **Table Management**: Create, view, and update table status
- **Food Menu**: Complete CRUD operations for food items
- **Order Management**: Full order lifecycle from creation to payment
- **Order Items**: Add, update, and remove items from orders
- **Real-time Calculations**: Automatic subtotal and total calculations
- **API Documentation**: RESTful API design with proper HTTP methods

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- SQLite (default) or MySQL/PostgreSQL
- Node.js & NPM (for frontend assets)

## 🛠️ Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd restaurant-pos-backend
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   
   The project uses SQLite by default. For other databases, update your `.env` file:
   
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=restaurant_pos
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   ```

## 🏃‍♂️ Running the Application

### Development Server
```bash
# Start the development server with all services
composer run dev

# Or start individual services
php artisan serve
php artisan queue:listen
php artisan pail
npm run dev
```

### Quick Setup Script
```bash
composer run setup
```
This command will:
- Install PHP dependencies
- Copy and configure .env file
- Generate application key
- Run database migrations
- Install and build Node.js dependencies

## 📚 API Documentation

### Authentication Routes
- `POST /api/login` - User login
- `POST /api/logout` - User logout (requires authentication)
- `GET /api/me` - Get current user info (requires authentication)

### Table Management
- `GET /api/tables` - Get all tables (public)
- `GET /api/tables/{table}` - Get specific table (requires authentication)
- `PUT /api/tables/{table}/status` - Update table status (requires authentication)

### Food Menu Management
- `GET /api/foods` - Get all food items (requires authentication)
- `POST /api/foods` - Create new food item (requires authentication)
- `GET /api/foods/{food}` - Get specific food item (requires authentication)
- `PUT /api/foods/{food}` - Update food item (requires authentication)
- `DELETE /api/foods/{food}` - Delete food item (requires authentication)

### Order Management
- `GET /api/orders` - Get all orders (requires authentication)
- `POST /api/orders` - Create new order (requires authentication)
- `GET /api/orders/{order}` - Get specific order (requires authentication)
- `POST /api/orders/{order}/items` - Add item to order (requires authentication)
- `PUT /api/orders/{order}/items/{orderItem}` - Update order item (requires authentication)
- `DELETE /api/orders/{order}/items/{orderItem}` - Remove item from order (requires authentication)
- `POST /api/orders/{order}/close` - Close order (requires authentication)
- `POST /api/orders/{order}/payment` - Process payment (requires authentication)
- `POST /api/orders/{order}/cancel` - Cancel order (requires authentication)

## 🗄️ Database Schema

### Users
- id, name, email, password, timestamps

### Tables
- id, number, capacity, status, timestamps

### Food
- id, name, description, price, category, available, timestamps

### Orders
- id, table_id, user_id, status, total_amount, timestamps

### Order Items
- id, order_id, food_id, quantity, price, subtotal, notes, timestamps

## 🔧 Configuration

### Environment Variables
Key environment variables in `.env`:

```env
APP_NAME="Restaurant POS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

## 🧪 Testing

Run the test suite:
```bash
composer run test
# or
php artisan test
```

## 📝 Available Scripts

- `composer run setup` - Complete project setup
- `composer run dev` - Start development environment
- `composer run test` - Run test suite

## 🏗️ Project Structure

```
app/
├── Http/Controllers/Api/     # API Controllers
├── Models/                    # Eloquent Models
└── Providers/                 # Service Providers

database/
├── factories/                 # Model Factories
├── migrations/                # Database Migrations
└── seeders/                   # Database Seeders

routes/
├── api.php                    # API Routes
├── web.php                    # Web Routes
└── console.php                # Console Routes
```

## 🔐 Security

- Authentication via Laravel Sanctum
- Input validation and sanitization
- CSRF protection
- SQL injection prevention via Eloquent ORM
- Rate limiting capabilities

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📞 Support

For support and questions, please open an issue in the repository.
