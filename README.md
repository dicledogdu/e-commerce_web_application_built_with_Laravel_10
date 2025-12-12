# E-Commerce Platform

A full-featured e-commerce web application built with Laravel 10, featuring both customer-facing store and admin panel for managing products, orders, and inventory.

## Features

### Customer Features
- 🛍️ Product browsing with categories and subcategories
- 🔍 Product search and filtering
- 🛒 Shopping cart functionality
- 💳 Secure checkout process
- 👤 User authentication and registration
- 📦 Order tracking and history
- 📍 Multiple shipping addresses
- 📱 Responsive design for mobile and desktop

### Admin Features
- 📊 Dashboard with sales analytics
- 📦 Product management (CRUD operations)
- 🏷️ Category and brand management
- 🖼️ Image upload and management
- 📋 Order management and status updates
- 👥 Customer management
- 🌍 Country management for shipping

## Technologies Used

- **Framework:** Laravel 10.x
- **PHP:** 8.1+
- **Database:** MySQL
- **Frontend:** Blade Templates, CSS, JavaScript
- **Image Processing:** Intervention Image
- **Shopping Cart:** hardevine/shoppingcart
- **Authentication:** Laravel Sanctum

## Requirements

- PHP >= 8.1
- Composer
- MySQL >= 5.7 or MariaDB
- Node.js & NPM (for asset compilation)
- Apache/Nginx web server

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd proje-adi
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install NPM dependencies**
   ```bash
   npm install
   ```

4. **Create environment file**
   ```bash
   copy .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Configure database**
   
   Edit `.env` file and set your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Seed the database (optional)**
   ```bash
   php artisan db:seed
   ```

9. **Create storage link**
   ```bash
   php artisan storage:link
   ```

10. **Compile assets**
    ```bash
    npm run dev
    ```

11. **Start the development server**
    ```bash
    php artisan serve
    ```

The application will be available at `http://localhost:8000`

## Configuration

### File Permissions

Ensure the following directories are writable:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chmod -R 775 public/uploads
chmod -R 775 public/temp
```

### Admin Access

To create an admin user, you can use the database seeder or manually create a user with role = 2 in the users table.

## Project Structure

```
├── app/
│   ├── Http/Controllers/    # Application controllers
│   ├── Models/              # Eloquent models
│   ├── Helpers/             # Helper functions
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Database migrations
│   ├── seeders/            # Database seeders
│   └── factories/          # Model factories
├── public/
│   ├── admin-assets/       # Admin panel assets
│   ├── front-assets/       # Frontend assets
│   └── uploads/            # User uploaded files
├── resources/
│   ├── views/              # Blade templates
│   ├── css/                # CSS files
│   └── js/                 # JavaScript files
└── routes/
    ├── web.php             # Web routes
    └── api.php             # API routes
```

## Key Models

- **Product:** Product management with images and variants
- **Category/SubCategory:** Product categorization
- **Brand:** Product brands
- **Order:** Customer orders
- **OrderItem:** Individual order items
- **User:** Customer and admin users
- **CustomerAddress:** Shipping addresses

## Usage

### Customer Portal
- Browse products at `/`
- View product details at `/product/{slug}`
- Add items to cart at `/cart`
- Complete checkout at `/checkout`
- Register/Login at `/account/register` or `/account/login`

### Admin Panel
- Access admin dashboard at `/admin/dashboard`
- Manage products, categories, orders, and customers
- Upload and manage product images
- Track order status and fulfillment

## Testing

Run the test suite:
```bash
php artisan test
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, please open an issue in the GitHub repository.
