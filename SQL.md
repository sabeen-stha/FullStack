# Week 3 Workshop

## Task Overview

Continue working on the same **Student Learning Resource Platform** you developed in Weeks 1 and 2.

Week 3 focuses only on **database design, creation and SQL queries**. Do not connect the database to PHP in this workshop.

Make sure to save all the SQL queries you run during this workshop, including CREATE, INSERT and SELECT queries.

---

# 1. Identify Your Project Data
Start by accessing [phpMyAdmin](https://fullstack.heraldcollege.edu.np/phpmyadmin/) on the student server.
- Find the database created for your project using your own name.
- Open your database.
- This is the database where you will create all the tables for this workshop.
- Review the data already used in your Week 2 Student Learning Resource Platform.
### Choose a suitable repeated-content area such as:
- Courses
- Learning resources
- Modules
- Tutorials
- Announcements

| Entity        | Purpose                           |
| ------------- | --------------------------------- |
| Categories    | Store course categories           |
| Courses       | Store course information          |
| Resource      | Stores learning materials         |
| Enrollment    | Stores student course enrollments |
| Announcements | Stores academic announcements     |

### Identify the main entities that should become tables.
- List the fields required for each table.
- Choose a primary key for each table.
- Identify relationships between the tables.
- Decide which fields should be used as foreign keys.
**Example:**
If your project contains Courses and Resources, you could create a Course table and a Resource table. The CourseID in the Resource table can be used as a foreign key to connect each resource to its course.
#### Tables: 
**Table 1: Categories** 

| Field        | Data type    | Key |
| ------------ | ------------ | --- |
| CategoryID   | INT          | PK  |
| CategoryName | varchar(100) |     |
**Table 2: Courses**

| Field         | Data type    | Key |
| ------------- | ------------ | --- |
| CourseID      | INT          | PK  |
| CategoryID    | INT          | FK  |
| CourseName    | varchar(150) |     |
| Description   | Text         |     |
| Level         | varchar(30)  |     |
| DurationWeeks | INT          |     |
| ImageURL      | VarChar(500) |     |
| ImageAlt      | varchar(255) |     |
| CourseURL     | varchar(255) |     |

**Table 3: Resources**

| Field           | Data type    | Key         |
| --------------- | ------------ | ----------- |
| ResourceID      | INT          | PK          |
| CourseID        | INT          | FK,nullable |
| Title           | varchar(150) |             |
| ResourceType    | varchar(50)  |             |
| Description     | Text         |             |
| ResourceURL     | varchar(500) |             |
| PageCount       | INT          | Nullable    |
| DurationMinutes | INT          | N           |
**Table 4: Enrolments**

| Field          | Data type    | Key |
| -------------- | ------------ | --- |
| EnrollmentID   | INT          | PK  |
| StudentName    | varchar(100) |     |
| CourseID       | INT          | FK  |
| EnrollmentDate | Date         |     |
| Status         | varchar(30)  |     |
**Table 5: Announcements**

| Field          | Data type    | Key |
| -------------- | ------------ | --- |
| AnnouncementID | INT          | PK  |
| Title          | varchar(150) |     |
| Description    | Text         |     |
| Category       | varcahr(100) |     |
| PublishedAt    | Datetime     |     |
#### Relationships

| Relationship                      | Type        |
| --------------------------------- | ----------- |
| Categories $\rightarrow$ Courses  | One-to-Many |
| Courses $\rightarrow$ Resources   | One-to-Many |
| Courses $\rightarrow$ Enrollments | One-to-Many |
> Announcement have no foreign key

####  1.4 Primary and foreign keys
- Primary keys uniquely identify each record.
- Foreign keys connect records between related tables.
- **CategoryID** in Courses references Categories.
- **CourseID** in Resources references Courses.
- **CourseID** in Enrollments references Courses.

# 2. Normalize the Database
Review your design using the three normal forms covered in the lecture.
## 2.1 First Normal Form (1NF) – Atomic Values
- Each column should contain a single value.
- Do not store lists such as multiple course names in one column.
- Avoid repeating columns such as Resource1, Resource2 and Resource3.
**Rule:** Each column must contain only one value. Multiple values should not be stored in a single column.
**Incorrect design:**

|CourseID|CourseName|Resources|
|---|---|---|
|1|Python Programming|PDF, Video, Notes|
|2|Machine Learning|Video, Research Paper|
The Resources column contains multiple values, which violates 1NF.
**Solution:**
Move resources into a separate `Resources` table.

|ResourceID|CourseID|Title|ResourceType|
|---|---|---|---|
|1|1|Python Basics|PDF|
|2|1|Python Tutorial|Video|
|3|1|Python Notes|Notes|
|4|2|ML Introduction|Video|
Now each column contains a single value. **1NF satisfied.**
## 2.2 Second Normal Form (2NF) – Whole-Key Dependency
**Rule:** A table must satisfy 1NF, and every non-key attribute must depend on the whole primary key.
Partial dependency occurs when a non-key attribute depends on only part of a composite primary key.
**Example:**

|StudentID|CourseID|StudentName|CourseName|
|---|---|---|---|
|1|101|Ram|Python|
|1|102|Ram|Java|
|2|101|Sita|Python|

The composite primary key is **(StudentID, CourseID)**.
However:
- **StudentName** depends only on **StudentID**.
- **CourseName** depends only on **CourseID**.
Therefore, these attributes do not depend on the complete composite key.
**Solution:**
Separate the information into three tables:
- **Students:** StudentID (PK), StudentName, Email.
- **Courses:** CourseID (PK), CourseName, etc.
- **Enrollments:** EnrollmentID (PK), StudentID (FK), CourseID (FK), EnrollmentDate, Status.
This avoids repeating student and course information in the Enrollments table. **2NF satisfied.**
## 2.3 Third Normal Form (3NF) – No Transitive Dependency
**Rule:** A table must satisfy 2NF, and non-key attributes must not depend on other non-key attributes.
**Example:**

|CourseID|CourseName|CategoryID|CategoryName|
|---|---|---|---|
|1|Python|1|Programming|
|2|Java|1|Programming|
|3|Machine Learning|2|Artificial Intelligence|
Here:
- CourseID determines CategoryID.
- CategoryID determines CategoryName.
Therefore, **CategoryName** indirectly depends on **CourseID** through **CategoryID**. This is a transitive dependency.
**Solution:**
Store category information in a separate **Categories** table and reference it through **CategoryID**.
**Categories table:**

|CategoryID (PK)|CategoryName|
|---|---|
|1|Programming|
|2|Artificial Intelligence|

**Courses table:**

|CourseID (PK)|CategoryID (FK)|CourseName|
|---|---|---|
|1|1|Python|
|2|1|Java|
|3|2|Machine Learning|
**3NF satisfied.**
## Final Normalized Database
After applying normalization, the initial five-table design is refined by adding a separate Students table.
The final database contains six tables:
1. Categories
2. Courses
3. Students
4. Enrollments
5. Resources
6. Announcements
This structure allows students to enrol in multiple courses without repeatedly storing their names and email addresses. It also reduces data duplication and improves data consistency.

# 3. Create the Tables in phpMyAdmin
Create the final normalized database structure in your own project database.
- Create each table based on your final design.
- Add the required fields and suitable data types.
- Set the primary key for each table.
- Add foreign keys where tables are related.
- Make sure foreign-key columns use suitable data types.
## Categories Table:
### SQL
```SQL
CREATE TABLE Categories (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL UNIQUE
);
```
## Output:
![](Screenshot%202026-12-14%20at%208.36.16%20am.png)

## Courses Table:
### SQL
```SQL
CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryID INT NOT NULL,
    CourseName VARCHAR(150) NOT NULL,
    Description TEXT,
    Level VARCHAR(30) NOT NULL,
    DurationWeeks INT NOT NULL,
    ImageURL VARCHAR(500),
    ImageAlt VARCHAR(255),
    CourseURL VARCHAR(500),

    FOREIGN KEY (CategoryID)
    REFERENCES Categories(CategoryID)
);
```
## Output:
![](Screenshot%202026-12-14%20at%208.37.16%20am.png)
## Students Table:
### SQL
```SQL
CREATE TABLE Students (
    StudentID INT AUTO_INCREMENT PRIMARY KEY,
    StudentName VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE
);
```
## Output:
![](Screenshot%202026-12-14%20at%208.38.06%20am.png)
## Enrollments Table:
### SQL
```SQL
CREATE TABLE Categories (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL UNIQUE
);
```
## Output:
![](Screenshot%202026-12-14%20at%208.38.45%20am.png)
## Resources Table:
### SQL
```SQL
CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NULL,
    Title VARCHAR(150) NOT NULL,
    ResourceType VARCHAR(50) NOT NULL,
    Description TEXT,
    ResourceURL VARCHAR(500),
    PageCount INT NULL,
    DurationMinutes INT NULL,

    FOREIGN KEY (CourseID)
    REFERENCES Courses(CourseID)
    ON DELETE SET NULL
);
```
## Output:![](Screenshot%202026-12-14%20at%208.40.25%20am.png)

## Announcements Table:
### SQL
```SQL
CREATE TABLE Announcements (
    AnnouncementID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    Description TEXT,
    Category VARCHAR(100),
    PublishedAt DATETIME NOT NULL
);
```
## Output:
![](Screenshot%202026-12-14%20at%208.41.08%20am.png)

## Entire SQL:
```SQL
CREATE TABLE Categories (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryID INT NOT NULL,
    CourseName VARCHAR(150) NOT NULL,
    Description TEXT,
    Level VARCHAR(30) NOT NULL,
    DurationWeeks INT NOT NULL,
    ImageURL VARCHAR(500),
    ImageAlt VARCHAR(255),
    CourseURL VARCHAR(500),

    FOREIGN KEY (CategoryID)
    REFERENCES Categories(CategoryID)
);

CREATE TABLE Students (
    StudentID INT AUTO_INCREMENT PRIMARY KEY,
    StudentName VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE Enrollments (
    EnrollmentID INT AUTO_INCREMENT PRIMARY KEY,
    StudentID INT NOT NULL,
    CourseID INT NOT NULL,
    EnrollmentDate DATE NOT NULL,
    Status VARCHAR(30) NOT NULL,

    FOREIGN KEY (StudentID)
    REFERENCES Students(StudentID),

    FOREIGN KEY (CourseID)
    REFERENCES Courses(CourseID),

    UNIQUE (StudentID, CourseID)
);

CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NULL,
    Title VARCHAR(150) NOT NULL,
    ResourceType VARCHAR(50) NOT NULL,
    Description TEXT,
    ResourceURL VARCHAR(500),
    PageCount INT NULL,
    DurationMinutes INT NULL,

    FOREIGN KEY (CourseID)
    REFERENCES Courses(CourseID)
    ON DELETE SET NULL
);

CREATE TABLE Announcements (
    AnnouncementID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    Description TEXT,
    Category VARCHAR(100),
    PublishedAt DATETIME NOT NULL
);
```
# 4. Insert Sample Data
Add enough meaningful records to test your database and SQL queries.
- Make sure primary-key values are unique.
- Make sure foreign-key values refer to valid related records.
- Add enough records to demonstrate the relationships between your tables.
- Where appropriate, include a record without a matching related record so you can demonstrate INNER JOIN vs LEFT JOIN.
## Inserting Categories
```SQL
INSERT INTO Categories (CategoryName)
VALUES
('Artificial Intelligence'),
('Programming'),
('Web Technologies'),
('Data Science'),
('Backend & Databases'),
('Security'),
('Design'),
('Cloud & Infrastructure'),
('Mobile Development');
```
### Output![](Screenshot%202026-12-14%20at%208.49.36%20am.png)
## Inserting Courses
```SQL
INSERT INTO Courses (
    CategoryID,
    CourseName,
    Description,
    Level,
    DurationWeeks,
    ImageURL,
    ImageAlt,
    CourseURL
)
VALUES
    (
        1,
        'Machine Learning',
        'Learn machine learning concepts and algorithms.',
        'Intermediate',
        12,
        NULL,
        'Machine Learning Course',
        '#'
    ),
    (
        2,
        'Python Programming',
        'Learn Python programming from the basics.',
        'Beginner',
        6,
        NULL,
        'Python Programming Course',
        '#'
    ),
    (
        3,
        'Web Development',
        'Learn modern web development technologies.',
        'Intermediate',
        10,
        NULL,
        'Web Development Course',
        '#'
    ),
    (
        4,
        'Data Science & Analytics',
        'Explore data analysis and visualization.',
        'Intermediate',
        14,
        NULL,
        'Data Science Course',
        '#'
    ),
    (
        5,
        'Database Management',
        'Understand database design and management.',
        'Beginner',
        5,
        NULL,
        'Database Management Course',
        '#'
    ),
    (
        6,
        'Cybersecurity Fundamentals',
        'Learn the fundamentals of cybersecurity.',
        'Advanced',
        16,
        NULL,
        'Cybersecurity Course',
        '#'
    ),
    (
        7,
        'UI/UX Design',
        'Learn user interface and user experience design.',
        'Beginner',
        4,
        NULL,
        'UI UX Design Course',
        '#'
    ),
    (
        2,
        'Java Object-Oriented Programming',
        'Learn object-oriented programming using Java.',
        'Intermediate',
        8,
        NULL,
        'Java Programming Course',
        '#'
    ),
    (
        8,
        'Cloud Computing & DevOps',
        'Explore cloud computing and DevOps practices.',
        'Advanced',
        15,
        NULL,
        'Cloud Computing Course',
        '#'
    ),
    (
        9,
        'Mobile App Development',
        'Learn mobile application development.',
        'Intermediate',
        9,
        NULL,
        'Mobile App Development Course',
        '#'
    ),
    (
        1,
        'Deep Learning & Neural Networks',
        'Understand deep learning and neural networks.',
        'Advanced',
        13,
        NULL,
        'Deep Learning Course',
        '#'
    );
```
### Output
![](Screenshot%202026-12-14%20at%208.51.58%20am.png)

## Inserting Students
```SQL
INSERT INTO Students (
    StudentName,
    Email
)
VALUES
    ('Ram Sharma', 'ram@example.com'),
    ('Sita Thapa', 'sita@example.com'),
    ('Hari Gurung', 'hari@example.com'),
    ('Anita Karki', 'anita@example.com');
```
### Output
![](Screenshot%202026-12-14%20at%208.50.30%20am.png)

## Inserting Enrollments
```SQL
INSERT INTO Enrollments (
    StudentID,
    CourseID,
    EnrollmentDate,
    Status
)
VALUES
    (1, 2, '2026-11-01', 'Active'),
    (1, 3, '2026-11-03', 'Active'),
    (2, 1, '2026-11-05', 'Active'),
    (2, 8, '2026-11-07', 'Completed'),
    (3, 5, '2026-11-10', 'Active'),
    (4, 7, '2026-11-12', 'Active');
```
### Output
![](Screenshot%202026-12-14%20at%208.52.55%20am.png)
## Inserting Categories
```SQL
INSERT INTO Resources (
    CourseID,
    Title,
    ResourceType,
    Description,
    ResourceURL,
    PageCount,
    DurationMinutes
)
VALUES
    (
        2,
        'Python Basics',
        'PDF',
        'Introduction to Python programming.',
        '#',
        25,
        NULL
    ),
    (
        2,
        'Python Tutorial',
        'Video',
        'Video tutorial covering Python fundamentals.',
        '#',
        NULL,
        35
    ),
    (
        2,
        'Python Programming Notes',
        'Notes',
        'Study notes for Python programming.',
        '#',
        18,
        NULL
    ),
    (
        1,
        'ML Introduction',
        'Video',
        'Introduction to machine learning concepts.',
        '#',
        NULL,
        40
    ),
    (
        1,
        'Machine Learning Research Paper',
        'Research Paper',
        'Research material about machine learning.',
        '#',
        12,
        NULL
    ),
    (
        8,
        'Object-Oriented Programming with Java',
        'Lecture Notes',
        'Lecture notes covering Java OOP concepts.',
        '#',
        18,
        NULL
    ),
    (
        5,
        'Database Fundamentals',
        'PDF',
        'Introduction to database management.',
        '#',
        30,
        NULL
    ),
    (
        NULL,
        'Introduction to Artificial Intelligence',
        'PDF',
        'General learning material about artificial intelligence.',
        '#',
        25,
        NULL
    ),
    (
        NULL,
        'Fundamentals of Computer Networks',
        'Video',
        'General video tutorial about computer networks.',
        '#',
        NULL,
        35
    );
```
### Output
![](Screenshot%202026-12-14%20at%208.53.37%20am.png)
## Inserting Announcements
```SQL
INSERT INTO Announcements (
    Title,
    Description,
    Category,
    PublishedAt
)
VALUES
    (
        'New Python Learning Materials Available',
        'New Python programming learning materials have been added to the platform.',
        'Academic Resources',
        '2026-12-01 09:00:00'
    ),
    (
        'Machine Learning Workshop',
        'An upcoming workshop covering machine learning concepts and applications.',
        'Upcoming Event',
        '2026-12-05 10:00:00'
    ),
    (
        'Updated Academic Resources',
        'The academic resources section has been updated with new learning materials.',
        'Platform Update',
        '2026-12-10 11:00:00'
    );
```
### Output
![](Screenshot%202026-12-14%20at%208.54.09%20am.png)
# 5. Write JOIN Queries
Use JOINs to combine information stored in related tables.
## 5.1 INNER JOIN
- Write at least one INNER JOIN using two or more related tables.
- Select useful fields from the related tables.
- Run the query in phpMyAdmin and check the results.
**Example pattern:**
```
SELECT r.Title, c.CourseName
FROM Resource r
INNER JOIN Course c
ON r.CourseID = c.CourseID;
```
### SQL
```SQL
SELECT
    Resources.Title,
    Resources.ResourceType,
    Courses.CourseName
FROM Resources
INNER JOIN Courses
ON Resources.CourseID = Courses.CourseID;
```
### Output
![](Screenshot%202026-12-14%20at%208.55.32%20am.png)
## 5.2 LEFT JOIN
- Write at least one LEFT JOIN.
- Keep all records from the left table, even when a matching record does not exist.
- Check whether unmatched records produce NULL values on the right side.
- Compare the result with your INNER JOIN.
**Example pattern:**
```
SELECT c.CourseName, r.Title
FROM Course c
LEFT JOIN Resource r
ON c.CourseID = r.CourseID;
```

### SQL
```SQL
SELECT
    Courses.CourseName,
    Resources.Title,
    Resources.ResourceType
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID;
```
### Output
![](Screenshot%202026-12-14%20at%208.56.12%20am.png)

|INNER JOIN|LEFT JOIN|
|---|---|
|Returns matching records only|Returns all left-table records|
|Excludes unmatched courses|Includes unmatched courses|
|General resources without courses are excluded|General resources are not displayed because Courses is the left table|
|Useful for finding existing relationships|Useful for identifying missing relationships|

# 6. Create a View
Create a reusable view from a useful multi-table query.
- Choose one of your useful JOIN queries.
- Create a view with a clear and meaningful name.
- Select only the fields that are useful in the view.
- Run a SELECT query against the view to confirm that it works.
**Example pattern:**
```
CREATE VIEW course_resources AS
SELECT c.CourseName, r.Title
FROM Course c
INNER JOIN Resource r
ON c.CourseID = r.CourseID;
```

### SQL
```SQL
CREATE VIEW CourseResourceView AS
SELECT
    Courses.CourseID,
    Courses.CourseName,
    Resources.ResourceID,
    Resources.Title AS ResourceTitle,
    Resources.ResourceType
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID;

SELECT * FROM CourseResourceView;

SELECT *
FROM CourseResourceView
WHERE CourseName = 'Python Programming';
```
### Output
![](Screenshot%202026-12-14%20at%208.58.55%20am.png)
![](Screenshot%202026-12-14%20at%208.59.37%20am.png)
![](Screenshot%202026-12-14%20at%209.00.04%20am.png)
# 7. Use Aggregation and GROUP BY
Use aggregate functions to summarize your project data.
- Choose a useful question about your project data.
- Use any one of COUNT, SUM, AVG, MIN or MAX as appropriate.
- Use GROUP BY where you need a result for each course, category, module or other group.
- Run the query and check that the result makes sense.
**Example:**
Count the number of resources for each course using COUNT(\*) and GROUP BY CourseID.
### SQL
```SQL
SELECT
    c.CourseID,
    c.CourseName,
    COUNT(r.ResourceID) AS TotalResources,
    AVG(c.DurationWeeks) AS AverageDuration,
    MAX(c.DurationWeeks) AS LongestCourse,
    MIN(c.DurationWeeks) AS ShortestCourse
FROM Courses AS c
LEFT JOIN Resources AS r
    ON c.CourseID = r.CourseID
GROUP BY
    c.CourseID,
    c.CourseName,
    c.DurationWeeks
ORDER BY
    c.CourseID;
```
### Output
![](Screenshot%202026-12-14%20at%209.03.07%20am.png)

# 8. Use a Common Table Expression (CTE)
Use a CTE to structure a query that requires an intermediate result.
- Choose a meaningful question from your own project data.
- Use WITH to create a named intermediate result.
- Use that result in the main query.
- Run the CTE in phpMyAdmin and check the final result.

**Example pattern:**

```
WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS ResourceCount
    FROM Resource
    GROUP BY CourseID
)
SELECT *
FROM ResourceCounts;
```
### SQL
```SQL
WITH ResourceCounts AS (

    SELECT
        CourseID,
        COUNT(*) AS TotalResources
    FROM Resources
    WHERE CourseID IS NOT NULL
    GROUP BY CourseID

)

SELECT
    Courses.CourseName,
    ResourceCounts.TotalResources
FROM ResourceCounts
INNER JOIN Courses
ON ResourceCounts.CourseID = Courses.CourseID
WHERE ResourceCounts.TotalResources > 1;
```
### Output
![](Screenshot%202026-12-14%20at%209.04.53%20am.png)
