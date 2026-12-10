-- Workshop 3 Full Stack - SQL Queries
-- ======================================

-- 1. CREATE TABLES
-- ======================================

CREATE TABLE workshop_3_Student (
    std_id INT PRIMARY KEY,
    std_name VARCHAR(50) NOT NULL,
    std_pass VARCHAR(255) NOT NULL,
    std_address VARCHAR(255) NOT NULL,
    std_phone_no VARCHAR(10) NOT NULL
);

CREATE TABLE workshop_3_Category (
    cat_id INT PRIMARY KEY,
    cat_level VARCHAR(12) NOT NULL
);

CREATE TABLE workshop_3_Resource (
    res_id INT PRIMARY KEY,
    img_src VARCHAR(255),
    img_alt VARCHAR(50) NOT NULL,
    card_type VARCHAR(12) NOT NULL
);

CREATE TABLE workshop_3_Course (
    c_id INT PRIMARY KEY,
    c_title VARCHAR(100) NOT NULL,
    c_readMore VARCHAR(255),
    c_question VARCHAR(255) NOT NULL,
    c_description TEXT NOT NULL,
    c_length INT NOT NULL,
    cat_id INT NOT NULL,
    res_id INT NOT NULL,
    CONSTRAINT cat_id FOREIGN KEY (cat_id) REFERENCES workshop_3_Category(cat_id),
    CONSTRAINT res_id FOREIGN KEY (res_id) REFERENCES workshop_3_Resource(res_id)
);

CREATE TABLE workshop_3_Enrollment (
    e_id INT PRIMARY KEY,
    std_id INT NOT NULL,
    c_id INT NOT NULL,
    CONSTRAINT c_id FOREIGN KEY (c_id) REFERENCES workshop_3_Course(c_id),
    CONSTRAINT std_id FOREIGN KEY (std_id) REFERENCES workshop_3_Student(std_id)
);

-- 2. INSERT DATA
-- ======================================

INSERT INTO workshop_3_Student (std_id, std_name, std_pass, std_address, std_phone_no)
VALUES
(1,"Suman Rai","sumanpass321","Putalisadak, Kathmandu","9841237890"),
(2,"Nischal Gurung","mypassword1","Baneshwor, Kathmandu","9803456721"),
(3,"Priya Thapa","987654321","Lalitpur, Kathmandu","9815567432");

INSERT INTO workshop_3_Category (cat_id, cat_level)
VALUES
(1, "Beginner"),
(2, "Intermediate");

INSERT INTO workshop_3_Resource (res_id, img_src, img_alt, card_type)
VALUES
(1,"https://miro.medium.com/v2/resize:fit:828/format:webp/0*yQiGbHGxV0tkoBEN.png","PHP/MYSQL logo","card feature"),
(2,"https://static.vecteezy.com/system/resources/thumbnails/048/332/159/small/java-programming-language-java-logo-free-png.png","Java logo","card"),
(3,"https://play-lh.googleusercontent.com/EeM4Z61eHH6VQaYVHcRcI7iaGesub_18ao64sxKg87_UMsU8-kQV2y2kn6As8YlQQZwtbw-UlqfCIqIjuic","HTML5/CSS3 logo","card"),
(4,"https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c3/Python-logo-notext.svg/384px-Python-logo-notext.svg.png","Python logo","card"),
(5,"https://cdn.iconscout.com/icons2/233/PNG/512/Unity_logo_26208.png","Unity logo","card");

INSERT INTO workshop_3_Course (c_id, c_title, c_readMore, c_question, c_description, c_length, cat_id, res_id)
VALUES
(1,"PHP / MYSQL","#","Want to become a backend developer?","Learn the fundamentals of PHP and MYSQL and build dynamic, database-driven websites from scratch.",3,2,1),
(2,"Java","#","Want to build an android app?","A beginner-friendly course covering Java basics needed to start developing your own android applications.",4,2,2),
(3,"HTML5 / CSS3","#","Want to design a website?","Learn how to structure and style modern websites using HTML5 and CSS3, and build a fully responsive layout.",7,1,3),
(4,"Python","#","Want to work with data?","Start with Python fundamentals and move on to using the Numpy library to build simple data analysis models.",12,1,4),
(5,"Unity","#","Want to build a game?","A complete guide to designing and building your own game using the Unity engine.",7,2,5);

INSERT INTO workshop_3_Enrollment (e_id, std_id, c_id)
VALUES
(1,1,1),
(2,1,3),
(3,2,2),
(4,3,4);

-- 3. INNER JOIN
-- ======================================

SELECT s.std_name, c.c_title
FROM workshop_3_Student s
INNER JOIN workshop_3_Enrollment e ON s.std_id = e.std_id
INNER JOIN workshop_3_Course c ON e.c_id = c.c_id;

-- 4. LEFT JOIN
-- ======================================

SELECT c.c_title, s.std_name
FROM workshop_3_Course c
LEFT JOIN workshop_3_Enrollment e ON c.c_id = e.c_id
LEFT JOIN workshop_3_Student s ON e.std_id = s.std_id;

-- 5. VIEW OF INNER JOIN
-- ======================================

CREATE VIEW workshop_3_student_course_enrollments AS
SELECT s.std_name, c.c_title
FROM workshop_3_Student s
INNER JOIN workshop_3_Enrollment e ON s.std_id = e.std_id
INNER JOIN workshop_3_Course c ON e.c_id = c.c_id;

-- 6. GROUP BY OF LEFT JOIN
-- ======================================

SELECT c.c_title, COUNT(e.e_id) AS total_enrolled
FROM workshop_3_Course c
LEFT JOIN workshop_3_Enrollment e ON c.c_id = e.c_id
GROUP BY c.c_id, c.c_title;

-- 7. CTE - Students enrolled in more than 1 course
-- ======================================

WITH EnrollmentCounts AS (
    SELECT c_id, COUNT(*) AS total_enrolled
    FROM workshop_3_Enrollment
    GROUP BY c_id
)
SELECT c.c_title, ec.total_enrolled
FROM workshop_3_Course c
INNER JOIN EnrollmentCounts ec ON c.c_id = ec.c_id
WHERE ec.total_enrolled > 1;
