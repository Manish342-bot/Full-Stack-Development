-- Gyan Hub database: queries
-- Run these one at a time in the SQL tab of phpMyAdmin.

-- 1. Check the data
SELECT * FROM CourseLevel;
SELECT * FROM ResourceType;
SELECT * FROM Course;
SELECT * FROM Resource;

-- 2. INNER JOIN: every resource with its course and type
-- Web Hosting & Deployment is missing here because it has no resources.
SELECT r.Title, c.CourseName, t.TypeName
FROM Resource r
INNER JOIN Course c ON r.CourseID = c.CourseID
INNER JOIN ResourceType t ON r.TypeID = t.TypeID
ORDER BY c.CourseID, r.ResourceID;

-- 3. LEFT JOIN: every course, even one without resources
-- Web Hosting & Deployment appears with NULL as its resource title.
SELECT c.CourseName, r.Title
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
ORDER BY c.CourseID, r.ResourceID;

-- 4. LEFT JOIN: only the courses that still need resources
SELECT c.CourseName
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
WHERE r.ResourceID IS NULL;

-- 5. View: saves a useful JOIN under a name (create it once)
CREATE VIEW course_resources AS
SELECT c.CourseName, l.LevelName, r.Title AS ResourceTitle, t.TypeName, r.Url
FROM Course c
INNER JOIN CourseLevel l ON c.LevelID = l.LevelID
INNER JOIN Resource r ON c.CourseID = r.CourseID
INNER JOIN ResourceType t ON r.TypeID = t.TypeID;

-- Use the view like a normal table
SELECT * FROM course_resources;

SELECT CourseName, ResourceTitle
FROM course_resources
WHERE LevelName = 'Beginner';

-- 6. COUNT and GROUP BY: how many resources does each course have?
-- COUNT(r.ResourceID) ignores NULL, so a course without resources shows 0.
SELECT c.CourseName, COUNT(r.ResourceID) AS ResourceCount
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.CourseName
ORDER BY ResourceCount DESC, c.CourseName;

-- 7. COUNT, SUM and AVG: courses and study time at each level
SELECT l.LevelName,
       COUNT(*) AS CourseCount,
       SUM(c.LengthWeeks) AS TotalWeeks,
       AVG(c.LengthWeeks) AS AverageWeeks
FROM CourseLevel l
INNER JOIN Course c ON l.LevelID = c.LevelID
GROUP BY l.LevelID, l.LevelName;

-- 8. CTE: which courses have more resources than the average course?
-- ResourceCounts is a temporary result that the main query reads from.
WITH ResourceCounts AS (
    SELECT c.CourseID, c.CourseName, COUNT(r.ResourceID) AS ResourceCount
    FROM Course c
    LEFT JOIN Resource r ON c.CourseID = r.CourseID
    GROUP BY c.CourseID, c.CourseName
)
SELECT CourseName, ResourceCount
FROM ResourceCounts
WHERE ResourceCount > (SELECT AVG(ResourceCount) FROM ResourceCounts)
ORDER BY CourseName;
