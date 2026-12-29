## DCIT 201 Assignment 2 — OOP Principles in PHP
Name: Sandra Tornyi
Student ID: 22487605
Repository: https://github.com/tornyiandra02-s/dcit201-assignment2-php--22487605-.git

##How to Run

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php



##OUTPUTS 
Q1 Output (php q1-encapsulation/index.php)
Add DCIT 201 (84): true
Add DCIT 203 (72.5): true
Add MATH 223 (58): true
Reject >100: false
Reject duplicate: false
Reject bad code: false
Courses: 3
Average: 71.50
Grade DCIT 201: A
Grade MATH 223: D+
Grade STAT 221: N/A
Caught empty name: Student name cannot be empty.
Caught private $scores access: Cannot access private property StudentRecord::$scores
Caught readonly $studentId mutation: Cannot modify readonly property StudentRecord::$studentId




Q2 Output (php q2-inheritance/index.php)
Fresh Milk 1L (FD-010) - GHS 28.00 | Expires: 2026-11-01
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-15
USB-C Hub (EL-204) - GHS 210.00 | Warranty: 12 months
Pixel 9a (SP-901) - GHS 4800.00 | Warranty: 24 months | Storage: 256GB
Milk expired? Yes
Rice expired? No
After 10% discount: Pixel 9a (SP-901) - GHS 4320.00 | Warranty: 24 months | Storage: 256GB
SmartPhone instanceof Product? Yes
SmartPhone parent class: ElectronicItem




Q3 Output (php q3-polymorphism/index.php)
Amount: GHS 200.00 | Method: MTN MoMo (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 4444 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Caught invalid MoMo phone: Phone number must be 10 digits starting with 0.




Q4 Output (php q4-abstraction/index.php)
--- CSV ---
student,id,score
"Ama Mensah","10987654","88"
"Kwame Boateng","10987655","76"
"Esi Appiah","10987656","92"
Records: 3 | Generated on 2026-12-26
--- Markdown ---
# DCIT 201 Lab 1

| student | id | score |
| --- | --- | --- |
| Ama Mensah | 10987654 | 88 |
| Kwame Boateng | 10987655 | 76 |
| Esi Appiah | 10987656 | 92 |
Records: 3 | Generated on 2026-12-26
Saved CSV: output/lab1.csv
Saved MD: output/lab1.md
Caught abstract instantiation: Cannot instantiate abstract class ReportExporter



##Answers to Questions
Q1: Encapsulation
private vs readonly: private restricts visibility to the declaring class; readonly allows a property to be initialized once and prevents reassignment afterward.

Why $studentId is public readonly and $scores is private: External code can safely read the immutable student ID without mutating it, whereas $scores must remain private so scores are validated, deduplicated, and formatted exclusively through addScore() and getGrade().



Q2: Inheritance
$this->name vs $this->sku: protected properties are accessible in subclasses, while private properties are scoped strictly to Product.

Overriding getSku() in FoodItem: Produces a PHP fatal error (Cannot override final method Product::getSku()) because final blocks subclasses from redefining that method.



Q3: Polymorphism
Dynamic dispatch in checkout(): checkout() accepts PaymentMethod and calls getName() and getFee(), which PHP resolves at runtime per concrete class.

Adding a gift voucher: Add a GiftVoucher implements PaymentMethod class; checkout() and existing payment classes require no changes.



Q4: Abstraction
Why export() is final while formatHeader()/formatRow() are abstract: export() enforces the fixed template-method pipeline (header → rows → footer), while subclasses supply only the format-specific hooks.

Interface vs abstract class vs trait: Exportable defines the public export contract, ReportExporter holds shared state/template logic, and Timestampable reuses the timestamp helper across types without forcing inheritance.


##AI Usage Statement
AI tools were used to draft, explain, and test PHP OOP code for this assignment; all scripts were reviewed and executed locally.