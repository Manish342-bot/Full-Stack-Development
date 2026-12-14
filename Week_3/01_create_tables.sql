-- Gyan Hub database: create the tables
-- Parent tables come first, because a foreign key can only point to a table that already exists.

CREATE TABLE CourseLevel (
    LevelID INT AUTO_INCREMENT,
    LevelName VARCHAR(30) NOT NULL UNIQUE,
    PRIMARY KEY (LevelID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ResourceType (
    TypeID INT AUTO_INCREMENT,
    TypeName VARCHAR(30) NOT NULL UNIQUE,
    PRIMARY KEY (TypeID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- One level has many courses
CREATE TABLE Course (
    CourseID INT AUTO_INCREMENT,
    CourseName VARCHAR(100) NOT NULL,
    Description VARCHAR(255) NOT NULL,
    Image VARCHAR(255) NOT NULL,
    ImageAlt VARCHAR(255) NOT NULL,
    ModuleCount INT NOT NULL,
    LengthWeeks INT NOT NULL,
    IsFeatured BOOLEAN NOT NULL DEFAULT FALSE,
    LevelID INT NOT NULL,
    PRIMARY KEY (CourseID),
    FOREIGN KEY (LevelID) REFERENCES CourseLevel (LevelID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- One course has many resources, and one type has many resources
CREATE TABLE Resource (
    ResourceID INT AUTO_INCREMENT,
    Title VARCHAR(100) NOT NULL,
    Url VARCHAR(255) NOT NULL,
    CourseID INT NOT NULL,
    TypeID INT NOT NULL,
    PRIMARY KEY (ResourceID),
    FOREIGN KEY (CourseID) REFERENCES Course (CourseID),
    FOREIGN KEY (TypeID) REFERENCES ResourceType (TypeID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
