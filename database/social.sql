CREATE DATABASE mini_social_media;

USE mini_social_media;

CREATE TABLE Users (
    Id INT IDENTITY(1,1) PRIMARY KEY,
    Username VARCHAR(255) NOT NULL,
    Email VARCHAR(255) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL
);

CREATE TABLE Posts (
    Id INT IDENTITY(1,1) PRIMARY KEY,
    User_id INT NOT NULL,
    Content TEXT NOT NULL,
    Created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (User_id) REFERENCES Users(Id)
);

CREATE TABLE Likes (
    Id INT IDENTITY(1,1) PRIMARY KEY,
    User_id INT NOT NULL,
    Post_id INT NOT NULL,
    FOREIGN KEY (User_id) REFERENCES Users(Id),
    FOREIGN KEY (Post_id) REFERENCES Posts(Id)
);

CREATE TABLE Comments (
    Id INT IDENTITY(1,1) PRIMARY KEY,
    User_id INT NOT NULL,
    Post_id INT NOT NULL,
    Content TEXT NOT NULL,
    Created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (User_id) REFERENCES Users(Id),
    FOREIGN KEY (Post_id) REFERENCES Posts(Id)
);