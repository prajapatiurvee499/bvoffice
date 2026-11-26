# OfficeManager – what changed

## After copying these files, run (once)
```
composer update dompdf/dompdf        # adds the PDF library for salary-slip downloads
php artisan migrate                  # companies, inquiries, salary-slip columns, rebrand
```
(If you skip the composer step, the "Salary slip" button still works: it opens a printable
page and the browser's "Save as PDF" is used. After the composer step it downloads a real PDF.)

## 1. Name
BVINFY -> **OfficeManager** on the website, login page, dashboard and page titles
(logo letter B -> O). Content already stored in the database is updated by a migration.

## 2. Multi-company
* **Users form** has *Company name*, *Company logo (optional)*, plus optional address and GSTIN/CIN
  (used on the salary-slip header). Typing an existing company name re-uses that company.
* The signed-in user's **company logo + name** show on the dashboard card and the left sidebar.
* **Platform admin** = a *Super Admin user with no company*. Their sidebar has a **Company
  drop-down** (All companies / each company) – every page, KPI, report, search and export then
  shows only that company (or everything). Only they see *Website inquiries* and *Website content*.
* Everyone else (including a Super Admin that has a company) only ever sees their own company.
  A platform admin must pick a company in the drop-down before adding records.
* Existing data and demo users are moved into a default company "OfficeManager Pvt. Ltd."
  (admin@bvinfy.com stays the platform admin). Login details are unchanged.

## 3. Inquiries table
Website contact form -> new `inquiries` table (name, email, phone, company, message, status, ip).
Platform admin: Admin -> *Website inquiries* (change status / delete). The enquiry is still
also created as a CRM lead, exactly as before.

## 4. Salary slip (HRM -> Payroll)
* Download button on each payroll row and on the payroll detail page.
* Header (company name, logo, address, GSTIN/CIN) comes from the employee's company.
* Employee block auto-fills from the Employee record (new optional employee fields: bank name,
  PAN, UAN, PF number, ESI number, work location).
* Payroll form has the itemised earnings/deductions, attendance days, payment mode and employer
  contributions from your template. When itemised amounts are filled, *Total allowances*,
  *Total deductions* and *Net pay* are calculated automatically. Older payroll rows without
  itemised amounts still work (their totals appear under "Other Earnings/Deductions").
* Net salary is also written in words (Indian style: lakh / crore).

## 5. Email
Front-end contact email is now **bvinfy@gmail.com**.
