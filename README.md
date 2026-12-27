# dcit201-assignment2-php-22460615
Ofori Linux Obrimpong - 22460615
https://github.com/linux-ofori/dcit201-assignment2-php-22460615.git

Qustion 1: Encapsulation
Output of inex.php
STUDENT RECORD TEST

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing rejected scores:
bool(false)
bool(false)
bool(false)

Student average:
Average: 85.00

Student grades:
DCIT 201: A
DCIT 203: B+
DCIT 205: A
DCIT 207: N/A

Testing empty name:
Empty name rejected: Name cannot be empty.

Testing private scores:
Cannot access scores: Cannot access private property StudentRecord::$scores

Testing readonly student ID:
Cannot change readonly student ID: Cannot modify readonly property StudentRecord::$studentId

ANSWER TO README:
The private property can only be accessed directly from the class where it is declared whiles the readonly can be accessed outside the class when it is public.


QUESTION 2- INHERITANCE
COPY OF OUTPUT:
===== PRODUCT INHERITANCE TEST =====

PRODUCT SUMMARIES:
Fresh Milk (FD-001) - GHS 35.00 | Expiry Date: 2026-12-20
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expiry Date: 2027-06-15
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (EL-002) - GHS 6,500.00 | Warranty: 12 months | Storage: 256GB

EXPIRY CHECKS:
Fresh Milk expired? bool(true)
Jasmine Rice expired? bool(false)

SMARTPHONE AFTER DISCOUNT:
Samsung Galaxy (EL-002) - GHS 5,850.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE CHECKS:
Is SmartPhone an instance of Product? bool(true)
Is SmartPhone an instance of ElectronicItem? bool(true)

PARENT CLASS CHECK:
SmartPhone's direct parent class: ElectronicItem
ElectronicItem's parent class: Product


ANSWER TO README QUESTION:
The name variable is declared protected so it can be accessed by the class it was declared and its parent class. On the other hand, the sku is declared private so can only be accessed directly inside the product class.

Q3: POLYMORPHISM
COPY OF OUTPUT:
PAYMENT CHECKOUT
Amount: GHS 200.00 | Payment Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Payment Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Payment Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Payment Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

INVALID MOBILE MONEY TEST
Invalid mobile money number rejected: Phone number must contain 10 digits and start with 0.


ANSWER TO README QUESTION
Checkout() does not change because each class has its own implementation of getName and getFee.
To support a new payment method you would have to create a new class for that method that implements the PaymentMethod interface.
Changes will not be made to the existing payment classes and the payment method interface.

Q4: ABSTRACTION
COPY OF OUTPUT
CSV EXPORT
Name,Student ID,Score
John Mensah,12345678,85
Mary Owusu,23456789,92
Peter Asare,34567890,78
Number of records: 3
Generated on 2026-12-27

      MARKDOWN EXPORT
# Student Scores Report

| Name | Student ID | Score |
| --- | --- | --- |
| John Mensah | 12345678 | 85 |
| Mary Owusu | 23456789 | 92 |
| Peter Asare | 34567890 | 78 |
Number of records: 3
Generated on 2026-12-27

      SAVING REPORTS
CSV file saved to: output/student_scores.csv
Markdown file saved to: output/student_scores.md

      ABSTRACT CLASS TEST
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter

ANSWER TO README QUESTION
Export() is declared final to prevent subclasses from overriding or changing this process.Format row and header are abstract because different exporters need different formatting methods.

Interface, Abstract class and traits cannot be instantiated.
Interface is used with the keyword implements. the abstract class uses extends. The trait uses the keyword use.
