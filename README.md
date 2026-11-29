# STACK 2026 · Semifinal Proposal
## UniTrace: A Digital-First Academic Service Tracker
- **Team:** Sitimol
- **Case:** Case 1: Smarter Campus and Learning
- **Members:**
  - Najwarizqa Aryandri (Leader & Backend)
  - Nur Waely Qistina (Frontend)
  - Salsabiila Dwike Sevtuari (UI/UX)
  - Aura Sayyidatul Midroh (QA Tester & DevOps)

---

## 1. Project and Team Identity
UniTrace is a web application that helps students follow their academic administration requests. Every request gets one tracking number, so a student can see the current status, the unit handling it, the waiting time, and the reason when the request is delayed.

| Item | Detail |
| :--- | :--- |
| **Project title** | UniTrace: A Digital-First Academic Service Tracker |
| **Team name** | Sitimol |
| **Selected case** | Case 1: Smarter Campus and Learning |
| **Pilot scope** | Two services (study plan change and active-student letter) in one reference faculty, as a simulation scope for designing the flow and early validation. No formal agreement with any faculty has been made yet. |

| Member | Role | Main responsibility |
| :--- | :--- | :--- |
| **Najwarizqa Aryandri** | Team Leader & Backend | Coordinates the team, assigns tasks, makes sure each development stage follows the plan, and builds backend logic, database schema, and workflow/request handling. |
| **Nur Waely Qistina** | Frontend | Builds responsive user interfaces with Blade templates and CSS/JS connected to backend routes and views. |
| **Salsabiila Dwike Sevtuari** | UI/UX | Designs user flows, wireframes, and interactive prototype screens in Figma with clear status and requirement feedback. |
| **Aura Sayyidatul Midroh** | QA Tester & DevOps | Runs functional/usability test scenarios, tracks bugs, and manages repository workflows, environment setup, and deployment/test runs. |

---

## 2. Problem and User Analysis

### 2.1 Problem context
Students often struggle to know how their academic requests are progressing, for example an active-student letter or a study plan change. A request can pass through several parties, but the student does not always know which stage it is in. Unclear requirements can also lead to requests being returned because documents are incomplete.

As a result, students visit or message staff to ask for updates, and academic staff spend time answering the same status questions again and again. Studies at Indonesian universities show that the accuracy of information and the completion of requests remain a concern in academic services [1], and that automatic notification is a user need for digital campus systems [2].

### 2.2 Target users
The primary users are undergraduate students at East Java universities who submit academic administration requests. Staff, advisors, and program heads who process requests appear in the system as roles. At this stage these roles are simulated through role-based access, status queues, and test scenarios, so the prototype can be tested end to end without integration into any campus internal system.

| User | Who | Main need | Current problem |
| :--- | :--- | :--- | :--- |
| **Student (primary)** | Undergraduate student in East Java who submits an academic request | Know the requirements, see the current stage and the reason for a delay | Repeated visits and messages; cannot tell why a request is stuck |
| **Academic staff (simulated role)** | Staff who check documents and forward requests | One request queue; fewer repeated status questions | Requests arrive through many channels |
| **Advisor and program head (simulated role)** | Lecturers who approve or sign certain requests | See only requests waiting for them | Requests arrive late or without context |

### 2.3 Supporting evidence
The team ran an online survey on 9–10 November 2026 using Google Forms and convenience sampling. Of 82 respondents, 56 had submitted at least one academic administration request.

| Finding | Count | Share | Base |
| :--- | :--- | :--- | :--- |
| Had to follow up on the request on their own | 41 | 73% | 56 who had submitted a request |
| Contacted the academic office to learn the progress | 37 | 66% | 56 who had submitted a request |
| Struggled to know the current status | 35 | 63% | 56 who had submitted a request |
| Need one integrated platform | 76 | 93% | All 82 respondents |

The results point to a need for a tracking platform for academic services. However, the sample is small and not random, so the figures give only an early picture of user needs.

### 2.4 Existing alternatives and their limits
| Alternative | What it does | Limit for our users |
| :--- | :--- | :--- |
| **In-person submission and asking staff** | Requests by paper or message | No central progress information |
| **SOSIOCARE, a web-based student administration service at one university department [3]** | Web-based student administration requests | Focused on the process within one department |
| **Academic service dashboard at Universitas Dinamika [4]** | Monitors academic service performance | More oriented to internal monitoring |
| **Existing campus academic information systems** | Store academic data and study plans | Do not necessarily show the progress of cross-unit service requests |

The gap UniTrace addresses is the lack of a student-facing tracking view that shows the journey of one request across units, together with the reason for any delay.

---

## 3. Proposed Solution

### 3.1 Value offered
UniTrace helps students know three things: which requirements to prepare, where their request is now, and why it is delayed. For staff, the system gives a request queue per unit, so the process is better organized and repeated status questions can be reduced.

### 3.2 Scope of Version 1
| Included (V1) | Not included (later versions) |
| :--- | :--- |
| Two services in one reference faculty: study plan change and active-student letter | More faculties and other services |
| Web application with student, staff, advisor, and program head roles (staff-side roles simulated at this stage) | Native mobile application |
| Requirement checklist, online form, document upload, one tracking number | Integration with the campus academic information system |
| Configurable cross-unit workflow with a responsible party and target time per stage | AI features |
| Email notification (planned for the phase after the competition prototype) | WhatsApp or push notification |
| Hybrid steps that still record offline processes | Digital signature certification |

### 3.3 Main user journey
1. **Choose a service.** The student selects a service and reads the requirements and estimated processing time.
2. **Submit the request.** The student fills in the form, uploads documents, and receives a tracking number.
3. **Document check.** Staff check completeness. If something is missing, the request is put on hold with a reason.
4. **Forwarded across units.** The request moves to the next unit or party according to the service workflow.
5. **Follow progress.** The student sees the stage, the party processing it, the waiting time, and the reason for any delay.
6. **Receive the result.** The student gets the result digitally, or pickup instructions if the service still needs an offline step.

### 3.4 Distinguishing features
- **Reason for delay:** every request that is put on hold or returned must carry a reason the student can see.
- **Cross-unit workflow:** one request can pass through several units according to the service procedure.
- **No-code configuration:** an admin can set stages, responsible parties, and target times in the system.
- **Queue by waiting time:** a unit can see which requests have waited longest and which have passed the target.
- **Hybrid process:** offline steps can still be recorded and monitored.
- **Clear requirements:** a checklist and sample documents reduce incomplete submissions.

---

## 4. Technical Design

### 4.1 Request status flow
The flow has four main stages and one on-hold status. A request moves through the stages defined for each service. The processing unit can put a request on hold by giving a reason, so the student knows why it has not moved forward.

> The proposed request flow contains four processing stages and one on-hold status.

### 4.2 Core features
| Feature | Student | Staff and advisors | Admin | Target phase |
| :--- | :--- | :--- | :--- | :--- |
| **Service catalog with requirement checklist** | View | View | Edit | Phase 1 |
| **Request form and document upload** | Submit | View | Configure fields | Phase 1 |
| **Tracking timeline** | Own requests | Assigned requests | All requests | Phase 1 |
| **Unit work queue** | - | Process | View all | Phase 2 |
| **Hold or return a request with a reason** | Receives information | Perform | Manage reasons | Phase 2 |
| **Basic workflow editor** | - | - | Set stages and target times | Phase 2 |
| **Email notification** | Receives | Receives new requests | Configure | Phase 3 |
| **Waiting-time and processing-time report** | - | Own unit | All units | Phase 3 |

### 4.3 Architecture
UniTrace uses a three-layer web architecture so development and maintenance stay structured.
- **Presentation:** Laravel Blade with responsive CSS for desktop and mobile screens.
- **Application:** Laravel currently handles email-based sign-in, session management, and protected routes. Request workflows, notifications, and reports remain planned.
- **Data:** PostgreSQL hosted by Supabase, managed through Laravel migrations. The academic request workflow is still under development.

A workflow engine for stage transitions, responsible parties, waiting time, and status history is planned.

### 4.4 Main data entities
| Entity | Main fields |
| :--- | :--- |
| **User** | Name, student/staff ID, email, role, unit |
| **Service** | Service name, requirements, form fields, service type |
| **WorkflowStage** | Service, order, stage name, responsible party, target time |
| **Request** | Tracking number, student, service, status, submission time |
| **RequestDocument** | Request, file location, document type, upload time |
| **StatusLog** | Request, stage, action, reason, actor, time |
| **HoldReason** | Reason label and related stage |

### 4.5 Technologies
| Layer | Technology | Reason |
| :--- | :--- | :--- |
| **Backend** | Laravel (PHP) | Supports authentication, queues, email, and file storage |
| **Database** | PostgreSQL | Suits relational data and status history |
| **Frontend** | Laravel Blade, Tailwind CSS 4, and custom CSS | Responsive web interface |
| **Notification** | Email via SMTP (Phase 3) | Simple way to inform users of status changes |
| **Prototype** | [UniTrace Figma prototype](https://www.figma.com/design/B57katw4qcRZDe30aIJG9i/Prototipe-UniTrace-%E2%80%93-Tim-Sitimol?node-id=1-2&t=ARUA886j55jWASry-1) | Design reference for the flow and screens |
| **Hosting** | Test server for the demo; campus server or low-cost VPS later | Keeps cost low during development and pilot |

### 4.6 Data sources
UniTrace data come from request forms, uploaded documents, and status change history. For the prototype, service requirements and workflow stages are modeled from student input and the team's understanding of the two services; they will be confirmed with a reference faculty before any pilot. The demo uses test data, not real student records. Version 1 uses no external system integration and no AI.

---

## 5. Development Plan

### 5.1 Milestones
The competition sprint runs from 28 November to 16 December 2026. Until 7 December the team builds the core of the system (about half of the planned work); from 8 to 16 December it completes the remaining features and fixes issues. Fuller development and a field pilot come after 16 December.

| Phase | Period | Focus and output | Definition of done |
| :--- | :--- | :--- | :--- |
| **0. Preparation and early validation** | Nov 2026 | Problem definition, student survey (82 respondents), status flow, clickable prototype | Problem validated by survey data; main user flow ready as the design reference |
| **1. Core build (halfway point)** | 28 Nov – 7 Dec 2026 | Final flow and database schema (PostgreSQL) for the 2 services; Laravel project with role-based login, service catalog, request form with document upload, tracking number, and status log | About half of the planned core features run on a test server for at least one service: a student can submit a request and see its status timeline |
| **2. Completion and fixing** | 8 – 16 Dec 2026 | Unit work queue, hold with reasons, basic workflow editor, second service; usability test with students; bug fixing and interface refinement; demo data and demo preparation | End-to-end flow for both services can be demoed with test data, tried by at least 5 students, and the issues found are fixed |
| **3. Refinement and pilot plan** | After 16 Dec 2026 | Email notification (SMTP), waiting-time and processing-time reports, security hardening, exploring a limited pilot in one reference faculty | System ready for a test/cloud server; baseline-versus-pilot metrics ready to measure |

### 5.2 Implemented in the repository
- PostgreSQL connection configured for Supabase; the initial Laravel migrations have been run against the project database.
- Responsive login page based on the Figma prototype, with email/password authentication, a remember-me option, login throttling, and logout.
- Authenticated users are directed to a protected dashboard. Accounts must already exist; login checks email and password but does not restrict the `is_active` field. Registration and password reset are not implemented.
- Service request submission, tracking, and staff workflows are still planned and are not represented as completed features.

### 5.3 Next implementation steps
- Build the request process, forwarding between units, and the tracking timeline.
- Show the workflow editor to demonstrate how service stages are configured.
- Prepare demo data for both services and run an end-to-end simulation.
- Present validation results and the pilot measurement plan.

---

## 6. Validation and Impact

### 6.1 Early validation and software tests
| Test | Method | Result |
| :--- | :--- | :--- |
| **Problem validation** | Online survey, 82 students (56 had submitted a request) | 66% (37 of 56) contacted the academic office to learn progress; 73% (41 of 56) followed up on their own; 93% (76 of 82) need one integrated platform |
| **Login implementation** | Automated feature tests for login, invalid credentials, inactive users, and logout | Passed |
| **Prototype usability** | Students try to find service requirements, submit a request, and explain why a request is on hold | Planned; no usability results are reported yet |

These tests validate the problem and the flow from the student side. Staff-side behavior is simulated at this stage and will be validated in the pilot.

### 6.2 Pilot validation plan (after December)
The team will compare conditions before and after one month of using UniTrace in a reference faculty, if a faculty agrees.

| Indicator | Baseline source | Pilot source | Target |
| :--- | :--- | :--- | :--- |
| **Share of students who contact the office to learn progress** | Survey: 66% | Post-pilot survey | Lower than baseline |
| **Median processing time per service** | Collected at pilot start | UniTrace status log | Measured for both services |
| **Requests returned for missing documents** | Collected at pilot start | On-hold records | Lower than baseline |
| **Student satisfaction** | Survey (1–5 scale) | Post-pilot survey | Higher than baseline |
| **Staff adoption** | Not applicable | Share of pilot requests processed in UniTrace | Above 90% |

The status history lets the system compute processing time and waiting time for each unit from actual data.

### 6.3 Expected benefits
- **Students:** fewer visits and messages to staff, clearer requirements, and an understanding of why a request is delayed.
- **Staff:** one work queue and fewer repeated status questions.
- **Faculty leaders:** visibility of waiting times and stages where requests pile up, to evaluate services.

### 6.4 Risks and mitigation
| Risk | Mitigation |
| :--- | :--- |
| **Staff do not update statuses consistently** | Involve staff from the design stage and make status updates quick to do |
| **Staff-side roles are only simulated now** | Label results as student-side validation; validate staff behavior in the pilot |
| **No faculty agrees to a pilot** | Validate through simulation and student tests first; approach a faculty early and start with one service if needed |
| **Overlap with campus systems** | Limit UniTrace to request tracking, not replacing the academic information system |
| **Students rarely use the system** | Send the tracking link by email and give short usage guidance |
| **Wrong or missing documents** | Provide a checklist, sample documents, and file checks |

### 6.5 Privacy and security
UniTrace handles student identity, request information, and supporting documents. Data handling follows Indonesian Law No. 27 of 2022 on Personal Data Protection [5] through the following measures:
- **Data minimization:** forms ask only for necessary data.
- **Role-based access:** students see only their own requests; staff access requests according to their duties.
- **Audit trail:** status changes and document access are logged.
- **Security:** HTTPS, hashed passwords, and private document storage.
- **Retention:** documents are deleted after a retention period agreed with the faculty before a pilot. The demo uses test data only.

### 6.6 Sustainability
UniTrace can run on a campus server or hosting provided by a faculty. Using Laravel and PostgreSQL keeps licensing cost low, and new services can be added through the workflow editor without rebuilding the system. Sustainability also needs faculty support through a system administrator, documentation, and training for IT staff [3].

---

## 7. References and Declaration

### 7.1 References
- [1] Nasir, M. Aidil, A. H. S. A. Sulfiyani, and A. R. Ekaputri, “Examining academic service quality and student satisfaction through a correlational survey,” *Jurnal Office: Jurnal Pemikiran Ilmiah dan Pendidikan Administrasi Perkantoran*, vol. 12, no. 2, pp. 119–127, 2026. [Online]. Available: https://journal.unm.ac.id/index.php/jo/article/download/15211/9147/58119
- [2] M. Januaripin, W. Winarso, C. Sumarna, and U. Jubaedah, “Digitalisasi layanan administrasi akademik: Evaluasi pengalaman, kendala, dan kebutuhan mahasiswa,” *JAMP: Jurnal Administrasi dan Manajemen Pendidikan*, vol. 8, no. 1, pp. 145–159, 2025. [Online]. Available: https://journal-fip.um.ac.id/index.php/jamp/article/download/5332/2327/13622
- [3] M. Pebrianto, S. S. Pratiwi, S. P. Agustin, Z. M. Putri, and A. N. Cahyaningrum, “Implementation of SOSIOCARE as a website-based student administrative service system to support digital academic service transformation,” *International Journal Software Engineering and Computer Science (IJSECS)*, vol. 6, no. 2, pp. 715–727, 2026, doi: 10.35870/ijsecs.v6i2.7613.
- [4] A. M. Agusta, E. Sutomo, and A. Widana, “Rancang bangun dashboard layanan administrasi akademik di Universitas Dinamika,” *Jurnal Sistem Informasi Universitas Dinamika (JSIKA)*, vol. 11, no. 1, 2022. [Online]. Available: https://garuda.kemdiktisaintek.go.id/documents/detail/2621032
- [5] Republic of Indonesia, Law No. 27 of 2022 on Personal Data Protection, 17 Oct. 2022. [Online]. Available: https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022

### 7.2 Third-party resources
| Resource | Use | License |
| :--- | :--- | :--- |
| **Laravel** | Web framework | MIT |
| **PostgreSQL** | Database | PostgreSQL License (open source) |
| **Figma** | Prototype design | Figma terms |
| **Google Forms** | Survey | Free |

### 7.3 Material AI assistance
The team used Claude (Anthropic) to review the abstract against reviewer feedback, to draft the structure and text of this proposal from the abstract and the team's survey data, to suggest references, and to draft prototype screens. Copilot was used to implement the login interface and authentication flow. All facts, figures, and references were checked by the team, and the final text was edited by the team.

### 7.4 Signed declaration of originality
We declare that this proposal and the UniTrace solution are the original work of Team Sitimol, that all third-party resources and AI assistance are listed above, and that we comply with the STACK 2026 rules.

| Name | Signature | Date |
| :--- | :--- | :--- |
| **Najwarizqa Aryandri** | | |
| **Nur Waely Qistina** | | |
| **Salsabiila Dwike Sevtuari** | | |
| **Aura Sayyidatul Midroh** | | |