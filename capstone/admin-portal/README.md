# Admin Portal

## Overview
The Admin Portal is a web application designed for managing youth governance activities. It provides a user-friendly interface for administrators to oversee various aspects of the governance system, including user management, survey management, announcements, and more.

## Project Structure
The project is organized into several directories and files:

- **components/**: Contains reusable components for the admin portal.
  - `AdminHeader.php`: Renders the header of the admin portal.
  - `AdminNavigation.php`: Renders the sidebar navigation.

- **screens/**: Contains the main screens of the application.
  - `ActivityLogs.php`: Displays logs of user and admin activities.
  - `AdminAnnouncement.php`: Allows admins to manage announcements.
  - `AdminBatchReports.php`: View and generate reports based on survey batches.
  - `AdminDashboard.php`: Provides an overview of key metrics and recent activities.
  - `AdminExportsReports.php`: Allows downloading of reports for documentation.
  - `AdminProfile.php`: View and edit admin profile information.
  - `AssignOfficial.php`: Enables assigning officials to SK terms.
  - `ProfileForm.php`: Allows editing of profile details.
  - `SKManagement.php`: Manage SK officials and their details.
  - `SKTerm.php`: Create, activate, and archive SK terms.
  - `StaffManagement.php`: Manage LYDO staff accounts.
  - `SurveyBatches.php`: Manage survey batches and their statuses.
  - `SurveyResponses.php`: View and analyze survey responses.
  - `TermHistory.php`: Displays past SK terms and associated officials.
  - `ValidationLogs.php`: Shows records of manual validations.
  - `ValidationQueue.php`: Monitor pending validations.
  - `VotersListUploads.php`: Upload and manage barangay voter lists.

- **assets/**: Contains static assets for the application.
  - **css/**: Contains stylesheets.
    - `style.css`: CSS styles for the admin portal.
  - **js/**: Contains JavaScript files.
    - `main.js`: JavaScript code for handling interactivity.

- `index.php`: The entry point for the application, including necessary components and routing logic.

## Setup Instructions
1. **Clone the Repository**: 
   ```bash
   git clone <repository-url>
   cd admin-portal
   ```

2. **Install Dependencies**: 
   Ensure you have PHP and a web server (like XAMPP or WAMP) installed.

3. **Configure the Environment**: 
   Update any necessary configuration files to connect to your database.

4. **Run the Application**: 
   Start your web server and navigate to `http://localhost/admin-portal/index.php` in your web browser.

## Usage
- Log in with your admin credentials to access the portal.
- Use the sidebar navigation to access different sections of the portal.
- Manage users, view reports, and handle announcements through the respective screens.

## Contributing
Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.

## License
This project is licensed under the MIT License. See the LICENSE file for details.