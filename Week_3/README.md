# Gyan Hub – Database Design (Week 3)

The database for the Gyan Hub student learning platform. It stores the courses from the Week 2 PHP array and the learning resources for each course. It is not connected to PHP yet; that comes in Week 4.

## Files

Run them in this order in phpMyAdmin:

1. `01_create_tables.sql` – creates the four tables
2. `02_insert_data.sql` – adds the sample data
3. `03_queries.sql` – JOINs, a view, GROUP BY and a CTE

## Tables

| Table | Primary key | Foreign keys | Other fields |
|---|---|---|---|
| CourseLevel | LevelID | – | LevelName |
| ResourceType | TypeID | – | TypeName |
| Course | CourseID | LevelID | CourseName, Description, Image, ImageAlt, ModuleCount, LengthWeeks, IsFeatured |
| Resource | ResourceID | CourseID, TypeID | Title, Url |

## Relationships

- One level has many courses.
- One course has many resources.
- One resource type has many resources.

## Normalization

- **1NF:** every column holds one value. The Week 2 `category` array held three values (modules, level, length), so it became three separate columns. Resources are rows in their own table, not columns like Resource1 and Resource2.
- **2NF:** every table has a single-column primary key, so no field can depend on only part of a key.
- **3NF:** level names and type names are stored once in their own tables. Course and Resource only keep the ID.
