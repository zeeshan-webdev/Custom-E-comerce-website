# E-Commerce Website

A complete, production-ready e-commerce website built for small businesses. This project provides a clean, responsive online store with a secure admin panel for managing products and orders.

## About This Project

I created this e-commerce website as a comprehensive solution for small business owners who want to establish an online presence without the complexity of large platforms. The site features a customer-friendly shopping experience with a powerful admin backend for easy management.

The project is built using modern web technologies and follows best practices for security, performance, and user experience. It's designed to be easy to deploy and customize for different business needs.

## Key Features

### Customer-Facing Website
- **Home Page**: Clean landing page with featured products
- **Product Catalog**: Browse all available products with search and filtering
- **Product Details**: Detailed product pages with images and descriptions
- **Shopping Cart**: Add, remove, and update items using local storage
- **Checkout Process**: Secure order placement with customer information collection
- **Contact Form**: Allow customers to send inquiries

### Admin Panel
- **Secure Login**: Password-protected admin access
- **Dashboard**: Overview of key metrics and quick actions
- **Product Management**: Add, edit, and delete products with image uploads
- **Order Management**: View and track customer orders
- **Order Details**: See complete order information including customer details and items

## Technologies Used

- **Frontend**: HTML5, CSS3 (custom responsive design), Vanilla JavaScript
- **Backend**: PHP with PDO for database interactions
- **Database**: MySQL with prepared statements for security
- **Security**: Password hashing, session-based authentication, input validation

## Project Structure

```
ecommerce-website/
├── admin/                 # Admin panel files
│   ├── login.php         # Admin login page
│   ├── dashboard.php     # Admin dashboard
│   ├── products.php      # Product management
│   ├── add-product.php   # Add new products
│   ├── edit-product.php  # Edit existing products
│   └── orders.php        # Order management
├── assets/               # Static assets
│   ├── css/
│   │   └── style.css    # Main stylesheet
│   ├── js/
│   │   └── script.js    # JavaScript functionality
│   └── images/          # Product images
├── includes/            # Shared PHP files
│   ├── config.php      # Database and site configuration
│   ├── db.php          # Database connection
│   ├── auth.php        # Admin authentication
│   ├── header.php      # Site header
│   └── footer.php      # Site footer
├── index.php           # Home page
├── shop.php            # Product catalog
├── product.php         # Individual product page
├── cart.php            # Shopping cart
├── checkout.php        # Checkout process
├── contact.php         # Contact form
├── database.sql        # Database schema
└── README.md          # This file
```

## Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) with PHP support

### Database Setup
1. Create a new MySQL database
2. Import the `database.sql` file to create the required tables
3. Update the database credentials in `includes/config.php`

### Configuration
1. Open `includes/config.php`
2. Update the database connection details:
   - `DB_HOST`: Your database host (usually 'localhost')
   - `DB_USER`: Your database username
   - `DB_PASS`: Your database password
   - `DB_NAME`: The name of your database
3. Update `SITE_URL` to match your domain

### Admin Setup
- Default admin username: `admin`
- Default admin password: `admin123`
- **Important**: Change the default password immediately after first login for security

### File Permissions
Ensure the web server has write permissions for the `assets/images/` directory to allow product image uploads.

## Getting Started

1. Upload all files to your web server
2. Set up the database as described above
3. Configure the settings in `includes/config.php`
4. Visit your site URL in a web browser
5. Access the admin panel at `yoursite.com/admin/login.php`

## Usage

### For Customers
- Browse products on the home page or shop page
- Click on products to see detailed information
- Add items to cart and proceed to checkout
- Fill out the checkout form to place orders
- Use the contact form for inquiries

### For Admins
- Log in using the admin credentials
- Use the dashboard to see an overview of your store
- Add new products with images and descriptions
- Edit or delete existing products
- View customer orders and their details

## Security Features

- Password hashing using bcrypt
- Prepared statements to prevent SQL injection
- Session-based authentication for admin access
- Input validation and sanitization
- File upload restrictions for images

## Responsive Design

The website is fully responsive and works well on:
- Desktop computers
- Tablets
- Mobile phones

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Future Improvements

Here are some features that could be added in future versions:

- User registration and login for customers
- Product categories and filtering
- Search functionality
- Product reviews and ratings
- Email notifications for orders
- Payment gateway integration
- Inventory management
- Order status updates
- Analytics and reporting
- Multi-language support

## Troubleshooting

### Common Issues

**Can't connect to database**
- Check your database credentials in `config.php`
- Ensure the database exists and is accessible

**Images not uploading**
- Check file permissions on the `assets/images/` directory
- Ensure the directory is writable by the web server

**Admin login not working**
- Verify the admin user exists in the database
- Check that passwords are hashed correctly

**Pages not loading**
- Ensure PHP is properly installed and configured
- Check for syntax errors in PHP files

## Contributing

This is a personal project, but feel free to use it as a starting point for your own e-commerce site. If you make improvements, consider sharing them with the community.

## License

This project is open source and available under the MIT License.

## Author

Created by a passionate web developer who believes in building practical solutions for real business needs. This project represents months of careful planning and implementation to create something truly useful for small business owners.

---

*Last updated: January 2026*