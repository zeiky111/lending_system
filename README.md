# Lending System

## Project Title and Short Description
Lending System - This is a simple web app for borrowing equipment at work or school. Users can look at what's available, ask to borrow stuff, and check on their requests. Admins handle approvals, manage the equipment, and look at reports.

## Features Implemented
- Sign up, log in, and log out for users and admins
- Browse equipment and see what's left
- Ask to borrow items with dates and how many you need
- Admins can say yes or no to requests
- Admins add, change, or remove equipment
- Dashboards with charts showing borrow stats and trends
- Track requests: pending, approved, returned, or declined
- Looks good on phones and computers with Bootstrap
- Uses MySQL for storing data

## Setup Instructions (How to Run Locally)
1. Get XAMPP or something similar that has PHP and MySQL.
2. Put the project files in `c:/xampp/htdocs/lending_system`.
3. Set up the database: Open phpMyAdmin and import `lending_system.sql` into a database called `lending_system`.
4. Fix the database settings: Open `dbcon.php` and put in your MySQL info (usually host=localhost, db=lending_system, user=root, no password).
5. Start Apache and MySQL in XAMPP.
6. Go to `http://localhost/lending_system/index.php` in your browser.
7. To log in as admin: email=zei@gmail.com, password= (look in the users table in the SQL file).

## Database Structure (Table Names and Columns)
- **users**: user_id (number, main key), name (text), email (text), password (text), role (admin or user)
- **equipment**: equipment_id (number, main key), name (text), condition (good/bad/under repair), quantity (number), status (available/borrowed), image (text for pic)
- **borrow_request**: request_id (number, main key), user_id (number, links to users), equipment_id (number, links to equipment), quantity (number), date_requested (date/time), borrow_date (date/time), return_date (date/time), status (pending/approved/returned/overdue/rejected)

## List of PHP Functions and Their Purposes
(This app uses simple PHP files instead of fancy functions. Here's what each main file does:)
- `index.php`: Main page showing what the system is about and links to log in or sign up
- `login.php`: Page for logging in with your email and password
- `signup.php`: Page to create a new account
- `logout.php`: Logs you out and ends your session
- `admin_dashboard.php`: Admin's main page with numbers, lists, and charts
- `user_dashboard.php`: User's page with their stats and recent stuff
- `dbcon.php`: Sets up the connection to the database
- `submit_request.php`: Helps with sending borrow requests (old way)
- API files (see below) do things like submit requests or approve them

## List of API Endpoints and Their Descriptions
- `api/user/submit_request.php` (POST): Lets a user send a new borrow request
- `api/user/view_equipment.php` (GET): Shows the list of equipment you can borrow
- `api/user/view_requests.php` (GET): Shows your past borrow requests
- `api/user/check_status.php` (GET): Checks the status of one request by its ID
- `api/admin/approve_request.php` (GET): Admin says yes to a pending request
- `api/admin/decline_request.php` (GET): Admin says no to a pending request
- `api/admin/return_request.php` (GET): Admin marks a request as returned
- `api/admin/add_equipment.php` (POST): Admin adds new equipment
- `api/admin/edit_equipment.php` (POST): Admin changes equipment info
- `api/admin/delete_equipment.php` (GET): Admin removes equipment
- `api/admin/manage_equipment.php` (GET): Admin sees all equipment to manage
- `api/admin/borrow_equipments.php` (GET): Admin sees all borrow requests
- `api/admin/analytics.php` (GET): Admin looks at reports and charts
