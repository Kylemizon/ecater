E-Cater: A Web-Based Catering Service Booking System

E-Cater is a web-based platform designed to simplify the catering service booking process for customers and streamline event, menu, equipment, and booking management for administrators. It provides an automated, user-friendly, and well-organized way to manage bookings, payments, customers, and catering resources.


Features Implemented

Customer Features

User Registration & Login

View Menus, Service Packages, and Event Availability

Book Event / Catering Service

Submit Feedback & Ratings

View Booking History

Admin Features

Admin Login & Dashboard

Manage Bookings (Add, Approve, Update, Cancel, Delete)

Manage Menu, Packages, Events, and Equipment

Assign Employees & Equipment to Events

View and Manage Feedback

Generate Reports

Setup Instructions (Run Locally)
XAMPP / WAMP (Apache + MySQL + PHP)
Web Browser (Chrome, Edge, or Firefox)

| No. | Table Name                 | Description                                                      |
| --- | -------------------------- | ---------------------------------------------------------------- |
| 1   | **user_tbl**               | Stores user account details (customers and admins).              |
| 2   | **booking_tbl**            | Records customer bookings and event information.                 |
| 3   | **event_tbl**              | Contains event types and descriptions (e.g., Wedding, Birthday). |
| 4   | **package_tbl**            | Stores available catering packages.                              |
| 5   | **package_menu_tbl**       | Links packages with menu items.                                  |
| 6   | **menu_tbl**               | Contains menu items (main dishes, appetizers, desserts, drinks). |
| 7   | **event_location_tbl**     | Stores available event venue locations.                          |
| 8   | **event_availability_tbl** | Tracks location availability dates.                              |
| 9   | **equipment_tbl**          | Stores event equipment details and availability.                 |
| 10  | **event_equipment_tbl**    | Records equipment used per booking.                              |
| 11  | **employee_tbl**           | Stores employee information and roles.                           |
| 12  | **event_assignment_tbl**   | Assigns employees to specific bookings.                          |
| 13  | **payment_tbl**            | Records booking payments and payment status.                     |
| 14  | **report_tbl**             | Stores generated reports linked to payments.                     |
| 15  | **feedback_tbl**           | Contains customer feedback and ratings.                          |


Functions and Their Purposes

The script begins with the DOMContentLoaded event, which ensures that all event listeners and elements are fully initialized once the page has finished loading. Within this event, a change listener is attached to the userSelect dropdown. When the user selects the "Others" option, the system immediately triggers addCustomerModal.show(), which opens the Bootstrap modal to allow the user to input new customer details.

The main function responsible for saving a new customer is saveCustomer(). This function validates the input fields and, once the data passes validation, sends the information to the add_user.php backend using the Fetch API. The function is executed when the Save Customer button is clicked, as the button has an event listener: saveCustomerBtn.addEventListener('click', saveCustomer).

After a successful save, the form.reset() function clears all input fields to prepare the modal for any future entries. To provide user feedback, the script uses Swal.fire({...}) from SweetAlert2 to display a friendly success notification, informing the user that the customer has been successfully added.

API Endpoints and Their Descriptions

The system communicates with the backend through the add_user.php API endpoint, which is responsible for saving a new customer record into the database. This endpoint accepts a POST request containing the customer's first name, last name, email address, and mobile number. Once the request is received, the backend processes and validates the data before inserting the new record into the database. After processing, the endpoint returns a JSON response indicating whether the operation was successful or not. If successful, the response includes the newly generated user ID and the full name of the customer, allowing the frontend to automatically update the customer dropdown list. In cases of failure, the endpoint sends back an error message to inform the user about the issue encountered, such as validation problems or duplicate email detection.