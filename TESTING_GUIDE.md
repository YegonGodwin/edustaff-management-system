# Testing Guide - Teacher Management System

## 🚀 Quick Start Testing

### 1. Access the System
**URL:** http://localhost/teacher-management-system/public/

### 2. Login Credentials
```
Username: admin
Password: admin123
```

**If login fails:**
Run diagnostic: http://localhost/teacher-management-system/public/setup_admin.php

---

## 📋 Testing Checklist

### A. Authentication & Dashboard
- [ ] **Login**
  - Navigate to login page
  - Enter: username=`admin`, password=`admin123`
  - Click "Sign In"
  - Should redirect to dashboard
  
- [ ] **Dashboard View**
  - Verify 4 stat cards show numbers:
    - Total Teachers
    - Total Schools
    - Active Deployments
    - Pending Deployments
  - Check recent activities feed displays
  - Verify quick action buttons work

- [ ] **Navigation**
  - Verify sidebar menu is visible
  - Check all menu items are present:
    - Dashboard
    - Teachers
    - Schools
    - Deployments
    - Attendance
    - Performance
    - Reports
    - Quick Create section
  - Test mobile menu toggle

---

### B. Teacher Management

#### B1. View Teachers List
- [ ] Click "Teachers" in sidebar
- [ ] Verify teacher list displays (may be empty initially)
- [ ] Test search functionality
- [ ] Test level filter (Primary/Secondary/Tertiary)
- [ ] Test status filter (Active/Inactive)
- [ ] Verify pagination controls

#### B2. Create Teacher
- [ ] Click "Add Teacher" in sidebar or Quick Create
- [ ] Fill in form:
  - First Name: `John`
  - Last Name: `Doe`
  - Email: `john.doe@example.com`
  - Phone: `+254700123456`
  - Date of Birth: `1990-01-15`
  - Gender: `male`
  - Level: `secondary`
  - Subject: `Mathematics`
  - Qualification: `Bachelor of Education`
  - Years of Experience: `5`
  - Status: `active`
- [ ] Click "Create Teacher"
- [ ] Verify success message appears
- [ ] Check teacher appears in list with auto-generated Teacher Number (TCH{YEAR}{NUMBER})

#### B3. Edit Teacher
- [ ] Click "View" on any teacher
- [ ] Click "Edit Teacher" button
- [ ] Update any field (e.g., phone number)
- [ ] Click "Update Teacher"
- [ ] Verify success message
- [ ] Check updated data displays correctly

#### B4. View Teacher Details
- [ ] Click "View" on any teacher
- [ ] Verify all information displays correctly:
  - Personal information
  - Professional details
  - Current deployment status
  - Account information
- [ ] Check action buttons are present

#### B5. Reset Teacher Password
- [ ] On teacher detail page, click "Reset Password"
- [ ] Verify confirmation prompt
- [ ] Confirm reset
- [ ] Check success message with new temporary password

---

### C. School Management

#### C1. View Schools List
- [ ] Click "Schools" in sidebar
- [ ] Verify 15 seeded schools display
- [ ] Test search functionality
- [ ] Test type filter (Primary/Secondary/Tertiary)
- [ ] Test region filter
- [ ] Check capacity and current staff columns

#### C2. Create School
- [ ] Click "Add School" in sidebar or Quick Create
- [ ] Fill in form:
  - Name: `Test High School`
  - Type: `secondary`
  - Region: `Central`
  - District: `Nairobi`
  - Address: `123 School Road`
  - Contact: `+254711222333`
  - Email: `info@testhigh.ac.ke`
  - Teacher Capacity: `15`
- [ ] Click "Create School"
- [ ] Verify success message
- [ ] Check school appears in list with auto-generated School Code (SCH{NUMBER})

#### C3. Edit School
- [ ] Click "View" on any school
- [ ] Click "Edit School" button
- [ ] Update capacity or contact info
- [ ] Click "Update School"
- [ ] Verify changes saved

#### C4. View School Details
- [ ] Click "View" on any school
- [ ] Verify school information displays
- [ ] Check staffing snapshot shows:
  - Capacity
  - Current staff
  - Vacant positions
  - Vacancy percentage
- [ ] Verify active deployments list (if any)

---

### D. Deployment Management

#### D1. View Deployments List
- [ ] Click "Deployments" in sidebar
- [ ] View list of deployments (may be empty initially)
- [ ] Test status filter
- [ ] Test school filter
- [ ] Check status badges display correctly

#### D2. Create Deployment
**Prerequisites:** At least one teacher and one school must exist

- [ ] Click "New Deployment" in sidebar or Quick Create
- [ ] Fill in form:
  - Select a teacher from dropdown
  - Select a school from dropdown
  - Start Date: Select today's date or future date
  - End Date: (Optional) Select future date
  - Status: `pending`
- [ ] Click "Create Deployment"
- [ ] Verify success message
- [ ] Check deployment appears in list

#### D3. Approve Deployment
- [ ] Find a deployment with "Pending" status
- [ ] Click "View" button
- [ ] Click "Approve" button
- [ ] Verify status changes to "Approved"
- [ ] Check success message displays

#### D4. Update Deployment Status
- [ ] On deployment detail page
- [ ] Click "Update Status" button
- [ ] Select new status (e.g., "Active")
- [ ] Confirm update
- [ ] Verify status badge updates

#### D5. View Deployment History
- [ ] On teacher detail page
- [ ] Check "Deployment History" section
- [ ] Verify all deployments for that teacher display
- [ ] Check status and date information

---

### E. Attendance Management

#### E1. View Attendance Dashboard
- [ ] Click "Attendance" in sidebar
- [ ] Verify attendance overview displays
- [ ] Check today's date is highlighted
- [ ] View summary statistics

#### E2. Mark Daily Attendance
**Prerequisites:** At least one active deployment must exist

- [ ] On attendance page, click "Mark Attendance"
- [ ] Select date (default: today)
- [ ] For each teacher listed:
  - Select status (Present/Absent/Late/Sick Leave/Annual Leave/Official Duty/Unpaid Leave)
  - If Present or Late, enter time-in
  - Optionally enter time-out
  - Add notes if needed
- [ ] Click "Save Attendance"
- [ ] Verify success message
- [ ] Check attendance records appear in history

#### E3. View Attendance History
- [ ] Click "View History" or "Attendance History"
- [ ] Test date range filter:
  - From: Select start date
  - To: Select end date
  - Click "Filter"
- [ ] Test status filter
- [ ] Verify records display correctly with:
  - Date
  - Teacher name
  - Status badge (color-coded)
  - Time in/out
  - Notes

#### E4. View Teacher Attendance Statistics
- [ ] Click on any teacher's attendance link
- [ ] Verify statistics show:
  - Total days
  - Present days
  - Absent days
  - Late arrivals
  - Leave days
  - Attendance rate percentage
- [ ] Check monthly calendar view displays

---

### F. Performance Management

#### F1. View Performance Dashboard
- [ ] Click "Performance" in sidebar
- [ ] View list of evaluations (may be empty initially)
- [ ] Check system statistics display:
  - Average rating
  - Excellent performers
  - Good performers
  - Below average

#### F2. Create Performance Evaluation
**Prerequisites:** At least one teacher must exist

- [ ] Click "Create Evaluation" button
- [ ] Fill in form:
  - Select teacher
  - Select evaluation date (default: today)
  - Rate Teaching Quality: `4` (0-5 scale)
  - Rate Professionalism: `5`
  - Rate Innovation & Creativity: `4`
  - Rate Collaboration: `4`
  - Overall Rating: Leave blank for auto-calculation OR enter manual rating
  - Comments/Feedback: `Excellent performance this quarter`
- [ ] Click "Create Evaluation"
- [ ] Verify success message
- [ ] Check evaluation appears in list

#### F3. View Evaluation Details
- [ ] Click "View" on any evaluation
- [ ] Verify all criteria display correctly
- [ ] Check overall rating badge shows with color:
  - Green: 4.5-5.0
  - Blue: 3.5-4.4
  - Yellow: 2.5-3.4
  - Red: Below 2.5
- [ ] Check teacher and evaluator information

#### F4. View Teacher Performance History
- [ ] Click on teacher's performance history link
- [ ] Verify all evaluations for teacher display
- [ ] Check performance trend (if multiple evaluations)
- [ ] Verify chronological ordering

---

### G. Reports & Analytics

#### G1. Reports Dashboard
- [ ] Click "Reports" in sidebar
- [ ] Verify 6 report cards display:
  - Teacher Reports
  - School Reports
  - Deployment Reports
  - Attendance Reports
  - Performance Reports
  - System Analytics
- [ ] Check card descriptions and icons

#### G2. Teacher Report
- [ ] Click "Generate Report" on Teachers card
- [ ] Test filters:
  - Level: Select `secondary`
  - Subject: Enter `Mathematics`
  - Status: Select `active`
  - Click "Apply Filters"
- [ ] Verify filtered results display
- [ ] Click "Export CSV" button
- [ ] Verify CSV file downloads
- [ ] Open CSV and check data format

#### G3. School Report
- [ ] Click on Schools report
- [ ] Test filters:
  - Type: Select `secondary`
  - Region: Enter `Central`
  - Click "Apply Filters"
- [ ] Verify results with:
  - School codes
  - Capacity information
  - Vacancy rate (color-coded)
- [ ] Export to CSV and verify

#### G4. Deployment Report
- [ ] Click on Deployments report
- [ ] Test filters:
  - Status: Select `active`
  - Start Date From: Select past date
  - Start Date To: Select today
  - Click "Apply Filters"
- [ ] Verify deployment data displays
- [ ] Check duration calculations
- [ ] Export to CSV

#### G5. Attendance Report
- [ ] Click on Attendance report
- [ ] **Required:** Select date range (required filters)
  - Date From: Select start date
  - Date To: Select end date
  - Click "Apply Filters"
- [ ] Verify summary statistics appear:
  - Present count
  - Absent count
  - Late count
  - On Leave count
- [ ] Check attendance records table
- [ ] Test status filter
- [ ] Export to CSV

#### G6. Performance Report
- [ ] Click on Performance report
- [ ] **Required:** Select date range
  - Date From: Select start date
  - Date To: Select end date
  - Click "Apply Filters"
- [ ] Verify summary statistics:
  - Average rating
  - Excellent (5.0) count
  - Good (4.0+) count
  - Below Average (1-2) count
- [ ] Check evaluation records
- [ ] Test minimum rating filter
- [ ] Export to CSV

#### G7. System Analytics
- [ ] Click on Analytics report
- [ ] Verify overview statistics display:
  - Total teachers and active count
  - Total schools and capacity
  - Active deployments
  - Vacancy rate
- [ ] Check "Teachers by Level" chart
  - Verify distribution and percentages
- [ ] Check "Schools by Type" chart
  - Verify distribution and percentages
- [ ] Review "Recent Performance Ratings" (last 30 days)
- [ ] Review "Attendance Overview" (last 30 days)
- [ ] Check "Schools Needing Attention" list
  - Should show schools with high vacancy rates (>40%)

---

### H. Teacher Portal (Bonus Feature)

#### H1. Access Teacher Portal
- [ ] Click "Teacher Portal" in sidebar
- [ ] Verify portal interface loads
- [ ] Check different sidebar menu:
  - My Dashboard
  - My Posting
  - My Profile
  - Leave Requests
  - Transfer Requests
  - Performance

#### H2. View Teacher Dashboard
- [ ] Check summary cards
- [ ] Verify current posting displays
- [ ] Check recent activities

#### H3. View My Posting
- [ ] Click "My Posting"
- [ ] Verify current deployment displays
- [ ] Check school information
- [ ] View deployment timeline

#### H4. Submit Leave Request
- [ ] Click "Leave Requests"
- [ ] Click "New Leave Request"
- [ ] Fill in form:
  - Type: Select leave type
  - Start Date: Select date
  - End Date: Select date
  - Reason: Enter reason
- [ ] Submit request
- [ ] Verify appears in list with "Pending" status

#### H5. Submit Transfer Request
- [ ] Click "Transfer Requests"
- [ ] Click "New Transfer Request"
- [ ] Fill in form:
  - Preferred School: Select from dropdown
  - Reason: Enter detailed reason
- [ ] Submit request
- [ ] Check request appears in list

#### H6. View Performance Evaluations
- [ ] Click "Performance"
- [ ] Verify all evaluations display
- [ ] Check ratings and feedback
- [ ] View performance trend

---

### I. Account Management

#### I1. Change Password
- [ ] Click user dropdown (top-right)
- [ ] Select "Change Password"
- [ ] Enter:
  - Current Password: `admin123`
  - New Password: `NewPassword123`
  - Confirm Password: `NewPassword123`
- [ ] Click "Change Password"
- [ ] Verify success message
- [ ] Logout
- [ ] Login with new password
- [ ] **Important:** Change back to `admin123` for continued testing

#### I2. Logout
- [ ] Click user dropdown (top-right)
- [ ] Click "Sign out"
- [ ] Verify redirect to login page
- [ ] Verify cannot access protected pages without login

---

## 🎯 CSV Export Testing

### Expected CSV Format

#### Teachers Export
```csv
Teacher Number,First Name,Last Name,Email,Phone,Level,Subject,Status,Current School
TCH2026001,John,Doe,john.doe@example.com,+254700123456,secondary,Mathematics,active,Test High School
```

#### Schools Export
```csv
School Code,Name,Type,Region,District,Contact,Email,Capacity,Current Staff,Vacancy Rate
SCH001,Test High School,secondary,Central,Nairobi,+254711222333,info@testhigh.ac.ke,15,5,66.7%
```

#### Deployments Export
```csv
Teacher,Teacher Number,School,School Code,Start Date,End Date,Status,Duration
John Doe,TCH2026001,Test High School,SCH001,2026-01-01,2026-12-31,active,355 days
```

---

## ✅ Success Criteria

### System should:
1. ✅ Display all pages without errors
2. ✅ Save data to database correctly
3. ✅ Show success/error messages appropriately
4. ✅ Apply filters correctly
5. ✅ Generate CSV exports with proper data
6. ✅ Navigate smoothly between pages
7. ✅ Display responsive design on mobile
8. ✅ Handle form validation
9. ✅ Maintain session across pages
10. ✅ Show accurate statistics and counts

---

## 🐛 Common Issues & Solutions

### Issue: Login fails with valid credentials
**Solution:** Run http://localhost/teacher-management-system/public/setup_admin.php

### Issue: "Class not found" error
**Solution:** Run `composer dump-autoload -o`

### Issue: Database connection error
**Solution:** Check `config/database.php` credentials

### Issue: 404 on routes
**Solution:** Verify `.htaccess` exists in public folder

### Issue: No data in reports
**Solution:** Create sample data first (teachers, schools, deployments, etc.)

### Issue: Date range required error on reports
**Solution:** Attendance and Performance reports require date range filters

---

## 📊 Testing Data Recommendations

### Minimum Test Data
- **Teachers:** At least 5 teachers across different levels
- **Schools:** 15 already seeded, add 2-3 more for testing
- **Deployments:** At least 10 deployments with various statuses
- **Attendance:** 2 weeks of daily attendance records
- **Performance:** 5-10 evaluations with varying ratings

### Realistic Scenarios
1. **New Teacher Hire:** Create teacher → Create deployment → Mark attendance
2. **Performance Review:** Create evaluation → View history → Generate report
3. **School Staffing:** View school → Check vacancy → Create deployment
4. **Monthly Report:** Set date range → Generate all reports → Export CSV
5. **Teacher Transfer:** View teacher → Check history → Create transfer request

---

## 🎓 Test Cases Priority

### High Priority (Core Functionality)
1. ✅ Authentication (login/logout)
2. ✅ Create teacher
3. ✅ Create school
4. ✅ Create deployment
5. ✅ Mark attendance
6. ✅ Create evaluation
7. ✅ Generate reports

### Medium Priority (Management)
1. ✅ Edit records
2. ✅ Filter lists
3. ✅ Search functionality
4. ✅ View details
5. ✅ Export CSV

### Low Priority (Nice to Have)
1. ✅ Teacher portal features
2. ✅ System analytics
3. ✅ Performance trends
4. ✅ Vacancy tracking

---

## 📝 Testing Log Template

```
Date: _______________
Tester: _______________

Feature Tested: _______________
Test Result: [ ] Pass  [ ] Fail
Issues Found: _______________
Notes: _______________
```

---

## 🚦 Final Checklist

Before marking system as "Tested":
- [ ] All authentication features work
- [ ] All 7 admin requirements functional
- [ ] All CRUD operations successful
- [ ] All reports generate correctly
- [ ] All CSV exports download properly
- [ ] No PHP errors in browser console
- [ ] No JavaScript errors in console
- [ ] Mobile responsive layout works
- [ ] Session management stable
- [ ] Database integrity maintained

---

**Happy Testing! 🎉**

If you encounter any issues not covered here, check:
1. Browser console for JavaScript errors
2. PHP error logs
3. MySQL error logs
4. Network tab for failed requests
