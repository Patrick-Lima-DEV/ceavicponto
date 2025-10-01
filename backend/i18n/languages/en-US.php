<?php
/**
 * English (US) Translations
 */

return [
    // General
    'app' => [
        'name' => 'Tech-Ponto',
        'description' => 'Electronic Time Clock System',
        'welcome' => 'Welcome to Tech-Ponto'
    ],
    
    // Authentication
    'auth' => [
        'login' => 'Sign In',
        'logout' => 'Sign Out',
        'username' => 'Username',
        'password' => 'Password',
        'pin' => 'PIN',
        'login_success' => 'Login successful',
        'login_failed' => 'Invalid credentials',
        'logout_success' => 'Logout successful',
        'session_expired' => 'Session expired. Please login again.',
        'unauthorized' => 'Unauthorized access'
    ],
    
    // Users
    'users' => [
        'list' => 'User List',
        'add' => 'Add User',
        'edit' => 'Edit User',
        'delete' => 'Delete User',
        'name' => 'Name',
        'email' => 'Email',
        'cpf' => 'CPF',
        'department' => 'Department',
        'status' => 'Status',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'type' => 'Type',
        'admin' => 'Administrator',
        'employee' => 'Employee'
    ],
    
    // Punch Clock
    'punch' => [
        'clock_in' => 'Clock In',
        'lunch_out' => 'Lunch Out',
        'lunch_in' => 'Lunch In',
        'clock_out' => 'Clock Out',
        'success' => 'Time recorded successfully',
        'already_registered' => 'Time already registered',
        'invalid_sequence' => 'Invalid record sequence',
        'time' => 'Time',
        'date' => 'Date',
        'records' => 'Records'
    ],
    
    // Reports
    'reports' => [
        'title' => 'Reports',
        'generate' => 'Generate Report',
        'export' => 'Export',
        'period' => 'Period',
        'from' => 'From',
        'to' => 'To',
        'employee' => 'Employee',
        'all_employees' => 'All Employees',
        'worked_hours' => 'Worked Hours',
        'overtime' => 'Overtime',
        'absences' => 'Absences',
        'total' => 'Total'
    ],
    
    // Departments
    'departments' => [
        'list' => 'Departments',
        'add' => 'Add Department',
        'edit' => 'Edit Department',
        'delete' => 'Delete Department',
        'name' => 'Name',
        'code' => 'Code',
        'description' => 'Description'
    ],
    
    // Backup
    'backup' => [
        'title' => 'Backup & Restore',
        'create' => 'Create Backup',
        'restore' => 'Restore',
        'delete' => 'Delete',
        'list' => 'Available Backups',
        'created' => 'Backup created successfully',
        'restored' => 'Backup restored successfully',
        'deleted' => 'Backup deleted successfully',
        'confirm_restore' => 'Are you sure you want to restore this backup?',
        'confirm_delete' => 'Are you sure you want to delete this backup?'
    ],
    
    // Monitoring
    'monitoring' => [
        'title' => 'System Monitoring',
        'health_check' => 'System Status',
        'metrics' => 'Metrics',
        'operational' => 'Operational',
        'degraded' => 'Degraded',
        'error' => 'Error',
        'database' => 'Database',
        'filesystem' => 'File System',
        'performance' => 'Performance',
        'response_time' => 'Response Time'
    ],
    
    // Messages
    'messages' => [
        'success' => 'Operation completed successfully',
        'error' => 'Error performing operation',
        'confirm' => 'Confirm',
        'cancel' => 'Cancel',
        'save' => 'Save',
        'delete' => 'Delete',
        'edit' => 'Edit',
        'close' => 'Close',
        'search' => 'Search',
        'filter' => 'Filter',
        'loading' => 'Loading...',
        'no_data' => 'No data available',
        'confirm_delete' => 'Are you sure you want to delete?'
    ],
    
    // Validations
    'validation' => [
        'required' => 'This field is required',
        'invalid_email' => 'Invalid email',
        'invalid_cpf' => 'Invalid CPF',
        'invalid_pin' => 'PIN must contain 4 digits',
        'password_min_length' => 'Password must be at least {min} characters',
        'passwords_not_match' => 'Passwords do not match'
    ],
    
    // Days of the week
    'days' => [
        'monday' => 'Monday',
        'tuesday' => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday' => 'Thursday',
        'friday' => 'Friday',
        'saturday' => 'Saturday',
        'sunday' => 'Sunday'
    ],
    
    // Months
    'months' => [
        'january' => 'January',
        'february' => 'February',
        'march' => 'March',
        'april' => 'April',
        'may' => 'May',
        'june' => 'June',
        'july' => 'July',
        'august' => 'August',
        'september' => 'September',
        'october' => 'October',
        'november' => 'November',
        'december' => 'December'
    ]
];
?>
