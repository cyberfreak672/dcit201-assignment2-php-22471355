
# DCIT 201 Assignment 2 – Object-Oriented Programming Principles in PHP

## Student Information

- Full Name: Keith Annang Gogoh
- Student ID: 22471355
- Institution: University of Ghana
- Department: Computer Science
- Course: DCIT 201 – Programming I
- Academic Year: 2026/2027
- Semester: First Semester

## GitHub Repository

https://github.com/cyberfreak672/dcit201-assignment2-php-22471355

## Introduction

This assignment demonstrates the four main principles of object-oriented programming in PHP: encapsulation, inheritance, polymorphism and abstraction.

Each question has its own folder containing PHP classes and a test program.

## Requirements

- PHP 8.1 or later
- Command-line terminal

The programs were tested using PHP 8.4.29.

## How to Run the Programs

Open a terminal in the root directory of the repository and execute the following commands.

### Question 1 – Encapsulation

```bash
php q1-encapsulation/index.php
```

### Question 2 – Inheritance

```bash
php q2-inheritance/index.php
```

### Question 3 – Polymorphism

```bash
php q3-polymorphism/index.php
```

### Question 4 – Abstraction

```bash
php q4-abstraction/index.php
```

---

## Question 1: Encapsulation – Student Academic Record

This program uses encapsulation to protect student information and academic scores. Validation methods prevent invalid data from being stored.

### Program Output

```text
STUDENT ACADEMIC RECORD
-----------------------
Student ID: 22471355
Student Name: Keith Annang Gogoh
Average before adding scores: 0

ADDING SCORES
Add DCIT 201: true
Add DCIT 203: true
Add DCIT 207: true
Add DCIT 211: true

INVALID SCORE TESTS
Score above 100: false
Negative score: false
Duplicate course: false
Invalid course code: false

ACADEMIC RESULTS
Course count: 4
Average score: 75.25
DCIT 201 | Score: 85 | Grade: A
DCIT 203 | Score: 76 | Grade: B+
DCIT 207 | Score: 68 | Grade: C+
DCIT 211 | Score: 72 | Grade: B
Unknown course grade: N/A

NAME VALIDATION
Trimmed name: [Keith Annang Gogoh]
Exception caught: Name cannot be empty

ENCAPSULATION TESTS
Error caught: Cannot access private property StudentRecord::$scores
Error caught: Cannot modify readonly property StudentRecord::$studentId
Exception caught: Invalid student ID

FINAL RECORD
Student ID: 22471355
Student Name: Keith Annang Gogoh
Course count: 4
Average: 75.25
```

### Difference Between Private and Readonly

The private keyword restricts direct access to a property from outside the class that declares it. The property can still be modified by methods inside that class.

The readonly keyword prevents a property from being reassigned after it has been initialized.

### Why studentId Is Public and Readonly

The student ID is public because other parts of the program may need to read it. It is readonly because a student's identification number should not change after the record has been created.

### Why scores Is Private

The scores property is private to prevent direct modification from outside the StudentRecord class.

Scores must be added through the addScore() method, which validates the course code, checks the score range and prevents duplicate courses. This protects the integrity of the academic record.

---

## Question 2: Inheritance – Campus Shop Products

This program demonstrates inheritance through a Product parent class and the FoodItem, ElectronicItem and SmartPhone subclasses.

The subclasses reuse common properties and methods while adding their own specific features.

### Program Output

```text
CAMPUS SHOP PRODUCTS
--------------------

PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2027-06-30
Fresh Milk (FD-002) - GHS 25.00 | Expiry: 2026-12-20
Wireless Headphones (EL-001) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy A17 (SP-001) - GHS 2500.00 | Warranty: 24 months | Storage: 128 GB

EXPIRY TESTS
Date: 2026-12-28
Rice expired: No
Milk expired: Yes

DISCOUNT TEST
Original price: GHS 2,500.00
After 10% discount:
Samsung Galaxy A17 (SP-001) - GHS 2250.00 | Warranty: 24 months | Storage: 128 GB
Discounted price: GHS 2,250.00

INHERITANCE TESTS
SmartPhone is a Product: true
SmartPhone is an ElectronicItem: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Phone SKU: SP-001

INVALID DISCOUNT TEST
Exception caught: Invalid discount percentage
```

### Why SmartPhone Can Access name but Not sku

The name property is declared as protected in the Product class. Protected properties can be accessed within the parent class and its subclasses.

Since SmartPhone inherits from ElectronicItem, which inherits from Product, SmartPhone can access the name property directly.

However, the sku property is declared as private in Product. Therefore, SmartPhone cannot directly access it. It must use the inherited public getSku() method.

### Attempt to Override a Final Method

The following method was temporarily added to the FoodItem class:

```php
public function getSku(): string
{
    return "TEST-SKU";
}
```

The following error was produced:

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\Keith Gogoh\Desktop\School things\DCIT 201\ASSIGNMENT\OOP Assignment 2\dcit201-assignment2-php-22471355\q2-inheritance\FoodItem.php on line 31
```

### Explanation of the Error

The getSku() method is declared as final in the Product class. A final method can be inherited but cannot be overridden by a subclass.

PHP therefore produces a fatal error when FoodItem attempts to provide another implementation of getSku().

The temporary method was removed after the test, and the program was executed successfully again.

---

## Question 3: Polymorphism – Checkout Payment Methods

This program demonstrates polymorphism using a common PaymentMethod interface and four different payment classes.

The checkout() function processes different payment methods without checking their individual class types.

### Program Output

```text
CHECKOUT PAYMENT SYSTEM
-----------------------

PAYMENT METHODS
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer - GCB Bank | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

INVALID MOBILE MONEY TESTS
Exception caught: Invalid mobile money number
Exception caught: Invalid mobile money number

ADDITIONAL NETWORK TESTS
Amount: GHS 200.00 | Method: Telecel Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: AirtelTigo Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
```

### How checkout() Produces Different Results

The checkout() function accepts any object that implements the PaymentMethod interface.

Each payment class provides its own implementation of getName() and getFee(). When checkout() calls these methods, PHP executes the implementation belonging to the particular object supplied.

For example, MobileMoney calculates a fee of 1%, while CardPayment calculates a fee of 2.5%. CashPayment returns zero, and BankTransfer returns a fixed fee of GHS 3.50.

The checkout() function remains unchanged even though the payment objects behave differently.

This is an example of polymorphism.

### Adding a New Payment Method

To support a new payment method such as a gift voucher, a new GiftVoucher class would be created to implement the PaymentMethod interface.

The class would provide its own getName() and getFee() methods according to the requirements of gift voucher payments.

An instance of GiftVoucher could then be added to the payment methods array.

The existing checkout() function and other payment classes would not need to be modified.

---

## Question 4: Abstraction – Report Exporters

This program demonstrates abstraction using an interface, a trait, an abstract class and two concrete exporter classes.

The program generates student score reports in CSV and Markdown formats.

### Program Output

```text
STUDENT REPORT EXPORT SYSTEM
----------------------------

CSV REPORT
Student ID,Name,Score
22471355,Keith Annang Gogoh,85
22471356,Ama Mensah,78
22471357,Kwame Asare,92
Total records: 3
Generated on 2026-12-28

MARKDOWN REPORT
# Student Scores Report

| Student ID | Name | Score |
| --- | --- | --- |
| 22471355 | Keith Annang Gogoh | 85 |
| 22471356 | Ama Mensah | 78 |
| 22471357 | Kwame Asare | 92 |
Total records: 3
Generated on 2026-12-28

SAVING REPORTS
CSV saved to: C:\Users\Keith Gogoh\Desktop\School things\DCIT 201\ASSIGNMENT\OOP Assignment 2\dcit201-assignment2-php-22471355\q4-abstraction/output/student_scores.csv
Markdown saved to: C:\Users\Keith Gogoh\Desktop\School things\DCIT 201\ASSIGNMENT\OOP Assignment 2\dcit201-assignment2-php-22471355\q4-abstraction/output/student_scores.md

ABSTRACTION TEST
Error caught: Cannot instantiate abstract class ReportExporter
```

### Generated Files

The program automatically creates an output folder containing:

- q4-abstraction/output/student_scores.csv
- q4-abstraction/output/student_scores.md

Both generated files are included in the repository.

### Why export() Is Final

The export() method is final because all report exporters must follow the same general process:

1. Generate the report header.
2. Format each data row.
3. Generate the report footer.
4. Combine the results.

Declaring export() as final prevents subclasses from changing this common process.

### Why formatHeader() and formatRow() Are Abstract

The formatHeader() and formatRow() methods are abstract because different report formats require different implementations.

CsvExporter separates values with commas, while MarkdownExporter formats the values using Markdown table syntax.

The abstract methods require each concrete subclass to provide its own formatting implementation.

### Roles of the Interface, Abstract Class and Trait

#### Interface – Exportable

The Exportable interface defines the methods that every exporter must provide.

These methods are export() and getFileExtension(). It establishes a common contract for report exporters.

#### Abstract Class – ReportExporter

The ReportExporter abstract class provides shared properties and functionality for report generation.

It defines the common export process and footer while leaving the header and row formatting to its subclasses.

An abstract class cannot be instantiated directly.

#### Trait – Timestampable

The Timestampable trait provides a reusable stamp() method that generates a timestamp message.

It allows timestamp functionality to be reused without requiring a separate parent class.

---

## Testing and Validation

The four programs were executed using PHP from the command line.

The tests demonstrated successful operations and the handling of invalid operations, including:

- Invalid student identification numbers.
- Invalid scores and duplicate courses.
- Access to private properties.
- Modification of readonly properties.
- Attempts to override final methods.
- Invalid discount percentages.
- Invalid mobile money numbers.
- Attempts to instantiate an abstract class.

The student scores and payment details used in the programs are sample data for testing purposes.

## AI Assistance Declaration

ChatGPT was used during this assignment to explain object-oriented programming concepts, generate and structure PHP code, assist with debugging, provide Git commands and help prepare the documentation.

I executed the programs locally and checked their outputs. AI assistance included code generation and was not limited to explanations.

## Conclusion

This assignment demonstrates the practical application of encapsulation, inheritance, polymorphism and abstraction in PHP.

These principles help protect data, promote code reuse, support flexible program behaviour and reduce unnecessary duplication.
