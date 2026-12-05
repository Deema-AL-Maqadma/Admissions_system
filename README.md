# Student Admissions Inquiry System

**Course:** Web Programming II (ITCS3316)  
**University:** Al-Aqsa University – Gaza  
**Faculty:** Faculty of Computers & Information Technology  
**Instructor:** Eng. Khaled M Almunirawi  

---

### Project Overview
An Object-Oriented PHP and MySQL web application designed for students to communicate with the Admissions Department regarding academic inquiries, transcript issues, and registration concerns through structured tickets with automated lifecycle tracking.

### Core Features & Architecture
- **Object-Oriented Architecture:** Pure OOP design featuring dedicated domain classes (`Database`, `User`, `Ticket`, `TicketReply`, `Logger`).
- **Secure Authentication:** Password hashing using BCRYPT and PHP session-based access control.
- **Ticket Lifecycle Workflow:** Sequential transition (`Open` -> `In Progress` -> `Closed`).
- **File Logging:** Append-only activity logging to `logs/ticket_activity.log` preserving privacy.
- **Role-based Dashboards:** Dedicated views for Students vs. Admissions Staff.