# Project plan

## Goal

Build a small record-management system for tracking medical equipment calibration dates and results.

## Included work

- Dashboard summary of calibration status.
- Equipment record create, read, update, and delete pages.
- Search and a due-within-30-days filter.
- Validation of required fields, unique asset / serial number, and date rules.
- Admin sign-in, payment status tracking, manual payment confirmation, and printable receipts.
- Responsive Blade and plain CSS interface with restrained status colors.

## Data model

One `calibration_records` row represents one instrument. It stores the equipment name, unique asset or serial number, department, last and next calibration dates, result, responsible technician, optional remarks, service fee in INR, payment status, optional receipt number, optional payment confirmation time, and timestamps. Admin accounts are stored in `users`.

## Due status rule

- `next_due_date` before today: Overdue.
- `next_due_date` from today through 30 days from today: Due Soon.
- Later than 30 days from today: Not Due.

## Screen map

| Screen | Main content |
| --- | --- |
| Overview | Photo header, four summary cards, next due list |
| Equipment records | Search, due filter, paginated table, row actions |
| Add record | Validated equipment and calibration form |
| Edit record | Same form with saved values |
| Admin sign-in | Email and password login |
| Admin overview | Pending/paid counts and confirmed INR total |
| Payment register | Search, filter, manually confirm payment, open receipt |
| Receipt | Online receipt and browser Print / Save as PDF |
