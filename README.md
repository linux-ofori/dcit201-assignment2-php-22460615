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