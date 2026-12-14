-- Gyan Hub database: sample data
-- Run this once, after 01_create_tables.sql.

INSERT INTO CourseLevel (LevelID, LevelName) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

INSERT INTO ResourceType (TypeID, TypeName) VALUES
(1, 'Notes'),
(2, 'Cheat Sheet'),
(3, 'Exercise'),
(4, 'Video');

-- The same six courses as the $featuredCourses array in Week 2
INSERT INTO Course (CourseID, CourseName, Description, Image, ImageAlt, ModuleCount, LengthWeeks, IsFeatured, LevelID) VALUES
(1, 'HTML5 Fundamentals', 'Learn how to structure web pages using semantic HTML elements, forms, tables and media.', 'images/courses/html.jpg', 'HTML code with div and svg tags on a computer screen', 8, 4, TRUE, 1),
(2, 'CSS Styling & Layouts', 'Style web pages with colours, typography, Flexbox, Grid and media queries.', 'images/courses/css.jpg', 'CSS animation code on a computer screen', 10, 5, FALSE, 1),
(3, 'JavaScript Basics', 'Add interactivity using variables, functions, events and the DOM.', 'images/courses/javascript.jpg', 'Colourful JavaScript code on a dark screen', 12, 6, FALSE, 2),
(4, 'UI / UX Design', 'Understand user-centred design, wireframes, colour theory and accessibility.', 'images/courses/ui-ux-design.jpg', 'Designer sketching app wireframes on a tablet', 6, 3, FALSE, 1),
(5, 'Databases & SQL', 'Design tables, write queries and connect data to web applications.', 'images/courses/databases.jpg', 'MySQL database settings in a code editor', 9, 4, FALSE, 2),
(6, 'Web Hosting & Deployment', 'Upload your websites to a live server using SCP, SSH and Git.', 'images/courses/hosting.jpg', 'Server racks with network cables in a data centre', 5, 2, FALSE, 1);

-- Course 6 (Web Hosting & Deployment) has no resources on purpose,
-- so INNER JOIN and LEFT JOIN give different results.
INSERT INTO Resource (ResourceID, Title, Url, CourseID, TypeID) VALUES
(1, 'HTML Lesson: Learn the Basics', 'media/video/html-basics-lesson.webm', 1, 4),
(2, 'HTML Elements Reference', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element', 1, 2),
(3, 'HTML Practice Exercises', 'https://www.w3schools.com/html/html_exercises.asp', 1, 3),
(4, 'Flexbox Guide', 'https://css-tricks.com/snippets/css/a-guide-to-flexbox/', 2, 2),
(5, 'Grid Guide', 'https://css-tricks.com/complete-guide-css-grid-layout/', 2, 2),
(6, 'CSS Practice Exercises', 'https://www.w3schools.com/css/css_exercises.asp', 2, 3),
(7, 'JavaScript Guide', 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide', 3, 1),
(8, 'JavaScript Practice Exercises', 'https://www.w3schools.com/js/js_exercises.asp', 3, 3),
(9, 'Web Accessibility Notes', 'https://developer.mozilla.org/en-US/docs/Web/Accessibility', 4, 1),
(10, 'SQL Tutorial Notes', 'https://www.w3schools.com/sql/', 5, 1),
(11, 'SQL Practice Exercises', 'https://www.w3schools.com/sql/sql_exercises.asp', 5, 3);
