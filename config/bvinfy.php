<?php
/*
 | BVINFY configuration: modules, fields, roles, icons.
 | Field spec  =>  'Label|type|flags|options'
 |   type : text, email, number, money, date, textarea, select, ref:table.column
 |   flags: r = required, l = show in list, x = sensitive (salary etc.)
 |   options (select) : comma separated
 | Add a new resource here and it automatically gets a table, CRUD pages,
 | menu entry, search, CSV export and audit logging.
 */
return [
    'name' => 'OfficeManager',
    'currency' => '₹',

    'groups' => [
        'home' => ['title' => 'Home', 'icon' => 'home'],
        'hrm'  => ['title' => 'HRM',  'icon' => 'users'],
        'crm'  => ['title' => 'CRM',  'icon' => 'target'],
        'erp'  => ['title' => 'ERP',  'icon' => 'cube'],
    ],

    // Which module groups each role can open. 'admin' = user/audit administration.
    'roles' => [
        'Super Admin'        => ['hrm', 'crm', 'erp', 'admin'],
        'Business Admin'     => ['hrm', 'crm', 'erp'],
        'HR Manager'         => ['hrm'],
        'Department Manager' => ['hrm'],
        'Employee'           => [],
        'Sales Executive'    => ['crm'],
        'Finance'            => ['erp'],
        'Inventory Staff'    => ['erp'],
        'Support Staff'      => ['crm'],
        'Auditor'            => ['hrm', 'crm', 'erp'], // read-only
    ],
    'sensitive_roles' => ['Super Admin', 'Business Admin', 'HR Manager', 'Finance'],

    'resources' => [
        // ───────── HRM ─────────
        'departments' => ['group' => 'hrm', 'title' => 'Departments', 'icon' => 'briefcase', 'fields' => [
            'name' => 'Department|text|rl', 'head' => 'Head of department|text|l', 'location' => 'Location|text|l',
            'status' => 'Status|select|rl|Active,Inactive']],
        'designations' => ['group' => 'hrm', 'title' => 'Designations', 'icon' => 'tag', 'fields' => [
            'title' => 'Designation|text|rl', 'level' => 'Level|select|l|Junior,Mid,Senior,Lead,Manager',
            'department' => 'Department|ref:departments.name|l']],
        'employees' => ['group' => 'hrm', 'title' => 'Employees', 'icon' => 'users', 'fields' => [
            'employee_code' => 'Employee code|text|rl', 'full_name' => 'Full name|text|rl', 'work_email' => 'Work email|email|rl',
            'phone' => 'Phone|text|l', 'job_title' => 'Job title|text|l', 'department' => 'Department|ref:departments.name|l',
            'employment_type' => 'Employment type|select||Full-time,Part-time,Contract,Intern',
            'status' => 'Status|select|rl|Active,Probation,On leave,Resigned',
            'manager' => 'Reporting manager|ref:employees.full_name|', 'joining_date' => 'Joining date|date|l',
            'salary' => 'Monthly salary|money|x', 'bank_account' => 'Bank account|text|x',
            'bank_name' => 'Bank name|text|x', 'pan' => 'PAN|text|x', 'uan' => 'UAN|text|x',
            'pf_number' => 'PF number|text|x', 'esi_number' => 'ESI number|text|x', 'location' => 'Work location (city)|text|',
            'address' => 'Address|textarea|', 'emergency_contact' => 'Emergency contact|text|']],
        'attendance' => ['group' => 'hrm', 'title' => 'Attendance', 'icon' => 'clock', 'fields' => [
            'employee' => 'Employee|ref:employees.full_name|rl', 'date' => 'Date|date|rl', 'check_in' => 'Check-in|text|l',
            'check_out' => 'Check-out|text|l', 'status' => 'Status|select|rl|Present,Absent,Half-day,Weekly off,Holiday,Leave,Late']],
        'leave_requests' => ['group' => 'hrm', 'title' => 'Leave requests', 'icon' => 'calendar', 'open' => true, 'fields' => [
            'employee' => 'Employee|ref:employees.full_name|rl', 'leave_type' => 'Leave type|select|rl|CL,SL,EL,RH,LWP',
            'from_date' => 'From|date|rl', 'to_date' => 'To|date|rl', 'days' => 'Days|number|l', 'reason' => 'Reason|textarea|',
            'status' => 'Status|select|rl|Pending,Approved,Rejected,Returned,Cancelled']],
        'holidays' => ['group' => 'hrm', 'title' => 'Holidays', 'icon' => 'calendar', 'fields' => [
            'name' => 'Holiday|text|rl', 'date' => 'Date|date|rl', 'type' => 'Type|select|l|National,Regional,Company']],
        'shifts' => ['group' => 'hrm', 'title' => 'Shifts', 'icon' => 'clock', 'fields' => [
            'name' => 'Shift name|text|rl', 'start_time' => 'Start|text|l', 'end_time' => 'End|text|l',
            'grace_minutes' => 'Grace (min)|number|l', 'status' => 'Status|select|l|Active,Inactive']],
        'payroll' => ['group' => 'hrm', 'title' => 'Payroll', 'icon' => 'dollar', 'sensitive' => true, 'fields' => [
            'period' => 'Period (YYYY-MM)|text|rxl', 'employee' => 'Employee|ref:employees.full_name|rxl', 'basic' => 'Basic|money|xl',
            'hra' => 'House rent allowance (HRA)|money|x', 'special_allowance' => 'Special allowance|money|x',
            'conveyance' => 'Conveyance allowance|money|x', 'medical' => 'Medical allowance|money|x',
            'bonus' => 'Bonus / incentive|money|x', 'other_earnings' => 'Other earnings|money|x',
            'allowances' => 'Total allowances (auto when itemised)|money|x',
            'pf' => 'Provident fund (PF)|money|x', 'esi' => 'Employee state insurance (ESI)|money|x',
            'pt' => 'Professional tax (PT)|money|x', 'tds' => 'Income tax (TDS)|money|x',
            'loan_recovery' => 'Loan / advance recovery|money|x', 'other_deductions' => 'Other deductions|money|x',
            'deductions' => 'Total deductions (auto when itemised)|money|x', 'net_pay' => 'Net pay (auto)|money|xl',
            'status' => 'Status|select|rxl|Draft,Reviewed,Approved,Paid',
            'working_days' => 'Total working days|number|x', 'days_present' => 'Days present|number|x', 'paid_leave' => 'Paid leave|number|x',
            'lop_days' => 'LOP days|number|x', 'days_paid' => 'Days paid|number|x',
            'payment_mode' => 'Mode of payment|select|x|Bank Transfer,Cheque,Cash',
            'employer_pf' => 'Employer PF|money|x', 'employer_esi' => 'Employer ESI|money|x', 'gratuity' => 'Gratuity provision|money|x']],
        'candidates' => ['group' => 'hrm', 'title' => 'Recruitment', 'icon' => 'user', 'fields' => [
            'full_name' => 'Candidate|text|rl', 'position' => 'Position|text|l', 'source' => 'Source|select|l|Website,Referral,LinkedIn,Agency',
            'stage' => 'Stage|select|rl|Applied,Screening,Interview,Offer,Hired,Rejected', 'email' => 'Email|email|',
            'phone' => 'Phone|text|', 'interview_date' => 'Interview date|date|l']],
        'trainings' => ['group' => 'hrm', 'title' => 'Training', 'icon' => 'file', 'fields' => [
            'title' => 'Course|text|rl', 'trainer' => 'Trainer|text|l', 'start_date' => 'Start date|date|l',
            'status' => 'Status|select|rl|Planned,Ongoing,Completed']],

        // ───────── CRM ─────────
        'leads' => ['group' => 'crm', 'title' => 'Leads', 'icon' => 'target', 'fields' => [
            'name' => 'Lead name|text|rl', 'company' => 'Company|text|l', 'email' => 'Email|email|', 'phone' => 'Phone|text|',
            'source' => 'Source|select|l|Website,Referral,Cold call,Social media,Event',
            'status' => 'Status|select|rl|New,Contacted,Qualified,Proposal,Won,Lost', 'priority' => 'Priority|select|l|Low,Medium,High',
            'owner' => 'Owner|text|l', 'value' => 'Est. value|money|l', 'next_followup' => 'Next follow-up|date|', 'notes' => 'Notes|textarea|']],
        'contacts' => ['group' => 'crm', 'title' => 'Customers', 'icon' => 'users', 'fields' => [
            'company' => 'Company|text|rl', 'contact_name' => 'Contact person|text|l', 'email' => 'Email|email|l', 'phone' => 'Phone|text|l',
            'industry' => 'Industry|text|', 'category' => 'Category|select|l|Prospect,Customer,Partner',
            'status' => 'Status|select|l|Active,Inactive', 'owner' => 'Account owner|text|', 'address' => 'Address|textarea|']],
        'opportunities' => ['group' => 'crm', 'title' => 'Opportunities', 'icon' => 'chart', 'fields' => [
            'title' => 'Opportunity|text|rl', 'customer' => 'Customer|ref:contacts.company|l', 'value' => 'Value|money|rl',
            'stage' => 'Stage|select|rl|Qualification,Proposal,Negotiation,Won,Lost', 'probability' => 'Probability %|number|l',
            'close_date' => 'Expected close|date|l', 'owner' => 'Owner|text|l']],
        'activities' => ['group' => 'crm', 'title' => 'Activities', 'icon' => 'calendar', 'fields' => [
            'type' => 'Type|select|rl|Call,Email,Meeting,Demo,Task', 'subject' => 'Subject|text|rl', 'related' => 'Related to|text|l',
            'owner' => 'Owner|text|l', 'due_date' => 'Due date|date|l', 'status' => 'Status|select|rl|Planned,Done,Overdue']],
        'quotations' => ['group' => 'crm', 'title' => 'Quotations', 'icon' => 'file', 'fields' => [
            'number' => 'Quotation no.|text|rl', 'customer' => 'Customer|ref:contacts.company|rl', 'amount' => 'Amount|money|rl',
            'valid_until' => 'Valid until|date|l', 'status' => 'Status|select|rl|Draft,Sent,Accepted,Rejected,Expired']],
        'tickets' => ['group' => 'crm', 'title' => 'Support tickets', 'icon' => 'shield', 'fields' => [
            'subject' => 'Subject|text|rl', 'customer' => 'Customer|ref:contacts.company|l', 'category' => 'Category|select|l|Billing,Technical,General,Feature request',
            'priority' => 'Priority|select|rl|Low,Medium,High,Urgent', 'status' => 'Status|select|rl|New,Open,In Progress,Waiting,Resolved,Closed',
            'owner' => 'Assigned to|text|l', 'due_date' => 'Due date|date|l']],
        'campaigns' => ['group' => 'crm', 'title' => 'Campaigns', 'icon' => 'mail', 'fields' => [
            'name' => 'Campaign|text|rl', 'channel' => 'Channel|select|l|Email,SMS,WhatsApp', 'segment' => 'Segment|text|l',
            'start_date' => 'Start date|date|l', 'status' => 'Status|select|rl|Draft,Scheduled,Running,Completed']],

        // ───────── ERP ─────────
        'products' => ['group' => 'erp', 'title' => 'Products & services', 'icon' => 'box', 'fields' => [
            'sku' => 'SKU|text|rl', 'name' => 'Name|text|rl', 'category' => 'Category|text|l', 'unit' => 'Unit|select||Pcs,Kg,Box,Hour,Service',
            'price' => 'Selling price|money|l', 'cost' => 'Purchase cost|money|', 'stock' => 'Stock|number|l', 'reorder_level' => 'Reorder level|number|l',
            'status' => 'Status|select|l|Active,Inactive']],
        'stock_movements' => ['group' => 'erp', 'title' => 'Stock movements', 'icon' => 'truck', 'fields' => [
            'product' => 'Product|ref:products.name|rl', 'type' => 'Type|select|rl|Receipt,Issue,Return,Transfer,Adjustment',
            'quantity' => 'Quantity|number|rl', 'date' => 'Date|date|l', 'warehouse' => 'Warehouse|text|l']],
        'suppliers' => ['group' => 'erp', 'title' => 'Suppliers', 'icon' => 'truck', 'fields' => [
            'name' => 'Supplier|text|rl', 'contact_name' => 'Contact|text|l', 'email' => 'Email|email|l', 'phone' => 'Phone|text|l',
            'category' => 'Category|text|', 'payment_terms' => 'Payment terms|select|l|Net 15,Net 30,Net 45,Advance', 'status' => 'Status|select|l|Active,Inactive']],
        'purchase_orders' => ['group' => 'erp', 'title' => 'Purchase orders', 'icon' => 'cart', 'fields' => [
            'number' => 'PO number|text|rl', 'supplier' => 'Supplier|ref:suppliers.name|rl', 'amount' => 'Amount|money|rl',
            'order_date' => 'Order date|date|l', 'expected_date' => 'Expected|date|l', 'status' => 'Status|select|rl|Draft,Approved,Ordered,Received,Cancelled']],
        'sales_orders' => ['group' => 'erp', 'title' => 'Sales orders', 'icon' => 'cart', 'fields' => [
            'number' => 'Order number|text|rl', 'customer' => 'Customer|ref:contacts.company|rl', 'amount' => 'Amount|money|rl',
            'order_date' => 'Order date|date|l', 'delivery_date' => 'Delivery|date|l', 'status' => 'Status|select|rl|Draft,Confirmed,Dispatched,Delivered,Cancelled']],
        'invoices' => ['group' => 'erp', 'title' => 'Invoices', 'icon' => 'file', 'fields' => [
            'number' => 'Invoice no.|text|rl', 'customer' => 'Customer|ref:contacts.company|rl', 'amount' => 'Amount|money|rl',
            'issue_date' => 'Issue date|date|rl', 'due_date' => 'Due date|date|l', 'status' => 'Status|select|rl|Draft,Issued,Partially Paid,Paid,Overdue,Cancelled']],
        'payments' => ['group' => 'erp', 'title' => 'Payments', 'icon' => 'dollar', 'fields' => [
            'reference' => 'Reference|text|rl', 'invoice' => 'Invoice|ref:invoices.number|l', 'amount' => 'Amount|money|rl',
            'paid_on' => 'Paid on|date|l', 'method' => 'Method|select|l|Bank transfer,UPI,Card,Cash,Cheque']],
        'expenses' => ['group' => 'erp', 'title' => 'Expenses', 'icon' => 'dollar', 'open' => true, 'fields' => [
            'title' => 'Expense|text|rl', 'category' => 'Category|select|l|Travel,Office,Software,Marketing,Utilities,Other',
            'amount' => 'Amount|money|rl', 'spent_on' => 'Date|date|rl', 'employee' => 'Claimed by|ref:employees.full_name|l',
            'status' => 'Status|select|rl|Pending,Approved,Rejected,Paid']],
        'projects' => ['group' => 'erp', 'title' => 'Projects', 'icon' => 'briefcase', 'fields' => [
            'name' => 'Project|text|rl', 'client' => 'Client|ref:contacts.company|l', 'owner' => 'Owner|text|l', 'budget' => 'Budget|money|l',
            'start_date' => 'Start|date|', 'end_date' => 'End|date|', 'status' => 'Status|select|rl|Planned,Active,On hold,Completed']],
        'assets' => ['group' => 'erp', 'title' => 'Fixed assets', 'icon' => 'shield', 'fields' => [
            'asset_code' => 'Asset ID|text|rl', 'name' => 'Asset|text|rl', 'category' => 'Category|text|l', 'assigned_to' => 'Assigned to|ref:employees.full_name|l',
            'purchase_date' => 'Purchase date|date|', 'cost' => 'Cost|money|l', 'status' => 'Status|select|rl|In use,In stock,Maintenance,Retired']],
        'documents' => ['group' => 'erp', 'title' => 'Documents & contracts', 'icon' => 'folder', 'fields' => [
            'title' => 'Title|text|rl', 'category' => 'Category|select|l|Contract,Policy,Agreement,Employee doc,Purchase', 'owner' => 'Owner|text|l',
            'version' => 'Version|text|l', 'expiry_date' => 'Expiry date|date|l', 'access' => 'Access|select|l|Public,Internal,Restricted']],

        // ───────── Shared work centre (home group) ─────────
        'tasks' => ['group' => 'home', 'title' => 'Tasks', 'icon' => 'list', 'open' => true, 'fields' => [
            'title' => 'Task|text|rl', 'assignee' => 'Assignee|text|l', 'due_date' => 'Due date|date|l',
            'priority' => 'Priority|select|l|Low,Medium,High', 'status' => 'Status|select|rl|To do,In progress,Done']],
        'approvals' => ['group' => 'home', 'title' => 'Approvals', 'icon' => 'check', 'open' => true, 'fields' => [
            'type' => 'Type|select|rl|Leave,Expense,Purchase,Discount', 'subject' => 'Subject|text|rl', 'requested_by' => 'Requested by|text|l',
            'requested_on' => 'Requested on|date|l', 'status' => 'Status|select|rl|Pending,Approved,Rejected']],
    ],

    'icons' => [
        'dot' => '<circle cx="12" cy="12" r="3"/>',
        'home' => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.6 0 4.5 1.8 4.5 4.5"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/>',
        'cube' => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/>',
        'box' => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.5"/>',
        'chart' => '<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'file' => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 13h6M9 17h6"/>',
        'cart' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h11L21 7H6"/>',
        'dollar' => '<circle cx="12" cy="12" r="9"/><path d="M15 9.5C14.5 8.5 13.5 8 12 8c-1.7 0-3 .8-3 2s1.3 1.7 3 2 3 .8 3 2-1.3 2-3 2c-1.5 0-2.5-.5-3-1.5M12 6v2M12 16v2"/>',
        'truck' => '<rect x="2" y="6" width="12" height="10"/><path d="M14 9h4l4 4v3h-8"/><circle cx="7" cy="18" r="1.8"/><circle cx="18" cy="18" r="1.8"/>',
        'tag' => '<path d="M3 12V3h9l9 9-9 9z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V4h6v3M3 13h18"/>',
        'bell' => '<path d="M6 17V11a6 6 0 0 1 12 0v6l2 2H4z"/><path d="M10 21h4"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'folder' => '<path d="M3 6h7l2 2h9v11H3z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'list' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
        'chevron' => '<path d="M9 6l6 6-6 6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
        'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
        'eye' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'download' => '<path d="M12 4v11M7 11l5 5 5-5M4 20h16"/>',
        'logout' => '<path d="M10 4H4v16h6M16 8l4 4-4 4M20 12H9"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'lock' => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
    ],
];
