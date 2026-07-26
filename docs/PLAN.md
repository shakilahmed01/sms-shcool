# School Management System — Project Plan

## Goal

Build a complete single-school management system with Laravel (Blade + Tailwind), role-based access, and academic-session-aware data.

## Stack

- Laravel 13 / PHP 8.3+ (plan originally targeted Laravel 12; project bootstrapped on Laravel 13, all required packages verified compatible)
- MySQL
- Laravel Breeze (Blade)
- Spatie Laravel Permission
- barryvdh/laravel-dompdf
- maatwebsite/excel
- Tailwind CSS

## Architecture rules (never break these)

1. All academic data is scoped to `academic_session_id`.
2. Students connect to classes/sections only through `student_enrollments` — never store class permanently on the student row alone.
3. Thin controllers; business logic in `app/Services`.
4. Validation in Form Requests; authorization in Policies + Spatie middleware.
5. Use Enums for statuses.
6. Money columns: `decimal(10,2)`.
7. Foreign keys with `constrained()` + useful indexes.
8. Soft deletes where records must be recoverable (students, invoices, payments).
9. Feature test for every new endpoint/critical business rule.
10. Only one academic session may have `is_current = true`.

## Roles

- `super_admin`
- `admin`
- `teacher`
- `student`
- `parent`
- `accountant`

## Permission groups

- academic.* (sessions, classes, sections, subjects)
- students.* / teachers.* / parents.*
- admissions.*
- attendance.*
- timetable.*
- exams.* / results.*
- fees.* / payments.*
- notices.*
- reports.*
- settings.*

---

## Build order (do one session at a time)

### Session 1 — Auth, roles, permissions, settings

- Install Breeze + Spatie
- Seed roles/permissions + default admin
- Protect route groups
- Basic school settings table (name, logo, address, phone, email)
- Test: teacher cannot access admin routes

### Session 2 — Academic foundation

Tables:

- `academic_sessions` (name, start_date, end_date, is_current)
- `classes` (name, numeric_order)
- `sections` (name)
- `class_sections` (class_id, section_id, session_id, capacity)
- `subjects` (name, code, type)
- `class_subjects` (class_id, subject_id, session_id, full_marks, pass_marks)

CRUD + Blade UI for admin. Enforce single current session in `AcademicSessionService`.

### Session 3 — People + enrollments

Tables:

- `teachers` (user_id, employee_no, phone, join_date, status)
- `students` (user_id nullable, admission_no unique, first_name, last_name, dob, gender, blood_group, address, photo, status)
- `parents` (user_id, phone, occupation, address)
- `student_parent` (student_id, parent_id, relation)
- `student_enrollments` (student_id, session_id, class_id, section_id, roll_no, status)

Business rules:

- Unique admission_no
- Unique roll_no per class+section+session
- Parent can link to multiple students

### Session 4 — Admissions

Tables:

- `admissions` (application_no, student data snapshot, applied_class_id, session_id, status: pending/approved/rejected, reviewed_by, notes)

Flow:

1. Create application
2. Admin approves
3. Create student + enrollment + generate admission_no

Service: `AdmissionService`

### Session 5 — Attendance

Table:

- `attendances` (enrollment_id, date, status: present/absent/late/excused, marked_by, remarks)

Rules:

- Unique `(enrollment_id, date)`
- Teacher marks only assigned classes (later via assignments)
- Reports: daily / monthly / student-wise

### Session 6 — Timetable

Tables:

- `periods` (name, start_time, end_time, sort_order)
- `timetables` (session_id, class_id, section_id, day_of_week, period_id, subject_id, teacher_id, room nullable)

Rules in `TimetableService`:

- No teacher double-booking same day+period
- No class/section double-booking same day+period

### Session 7 — Exams & results

Tables:

- `exams` (session_id, name, start_date, end_date, status)
- `exam_schedules` (exam_id, class_id, subject_id, exam_date, start_time, end_time, full_marks, pass_marks)
- `marks` (exam_schedule_id, enrollment_id, marks_obtained, grade nullable, remarks)
- `grades` (name, min_mark, max_mark, remark) OR grade scale config

Rules:

- marks_obtained <= full_marks
- Publish results permission-gated
- Generate report card PDF

### Session 8 — Fees & payments

Tables:

- `fee_types` (name, description, is_recurring)
- `fee_structures` (session_id, class_id, fee_type_id, amount, due_day optional)
- `invoices` (invoice_no unique, enrollment_id, session_id, total, paid, due, status, due_date)
- `invoice_items` (invoice_id, fee_type_id, amount, description)
- `payments` (invoice_id, amount, method, transaction_ref, received_by, paid_at, remarks)

Rules in `FeeService`:

- Generate invoices from fee structures for a class/session
- Allow partial payments
- Payment cannot exceed remaining due
- Update invoice paid/due/status automatically
- PDF receipt

### Session 9 — Notices + role dashboards

Tables:

- `notices` (title, body, published_at, created_by, audience: all/role/class)
- `notice_recipients` (notice_id, role nullable, class_id nullable)

Dashboards:

- Admin: admissions pending, fee collected today, attendance %, upcoming exams
- Teacher: my classes, timetable today, pending attendance
- Student/Parent: fees due, results, notices, attendance summary
- Accountant: dues, collections, defaulters

### Session 10 — Reports & exports

- Student list by class/section (Excel/PDF)
- Attendance register
- Fee collection daily/monthly
- Fee defaulters
- Marksheets / report cards
- Admission register

### Later (post-MVP)

- Library, transport, hostel, inventory, payroll, certificates, online admission portal, SMS/email alerts

---

## MVP definition (must work before expanding)

1. Admin creates session/classes/subjects
2. Add students & teachers + enrollments
3. Mark attendance
4. Collect fees + receipt
5. Enter exam marks + print report card
6. Role-based dashboards

---

## Folder conventions

```
app/
  Enums/
  Models/
  Services/
    AcademicSessionService.php
    AdmissionService.php
    AttendanceService.php
    TimetableService.php
    ExamService.php
    FeeService.php
  Http/
    Controllers/
    Requests/
    Resources/
  Policies/
database/
  migrations/
  seeders/
  factories/
tests/Feature/
docs/PLAN.md
```

---

## Prompt template for each Cursor agent session

Use this pattern every time:

> Read docs/PLAN.md and existing related models/migrations. Implement [SESSION NAME] exactly as specified. Follow architecture rules. Create migrations, models, relationships, Form Requests, Policies, Service class, controllers, Blade views, routes, seeders/factories. Run migrations and php artisan test. Fix all failures before finishing. Do not start the next module.

---

## Critical business rules checklist

- [ ] Only one current academic session
- [ ] Enrollment required before attendance/fees/exams
- [ ] Unique admission numbers
- [ ] Unique roll numbers per class+section+session
- [ ] Attendance unique per enrollment+date
- [ ] Timetable conflict checks (teacher + class)
- [ ] Marks cannot exceed full marks
- [ ] Payment cannot exceed invoice due
- [ ] Parents only see linked children
- [ ] Teachers only access assigned classes (when assignments exist)
- [ ] Soft deletes + audit-sensitive fee/result changes logged where possible

---

## Suggested seed data for demos

- 1 current session (e.g. 2026-2027)
- Classes 1–10, sections A/B
- 8–10 subjects
- 1 admin, 2 teachers, 20 students, 10 parents
- Sample fee structures for class 6–10
- 1 midterm exam with schedules

---

## Done criteria per module

A module is done only when:

1. Migrations run cleanly
2. CRUD/workflows work in browser
3. Permissions enforced
4. Feature tests pass
5. Changes committed (`feat: <module-name>`)
