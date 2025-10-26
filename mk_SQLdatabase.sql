CREATE DATABASE jobtrackersite;
USE jobtrackersite;
CREATE TABLE users (
    UserID        INT AUTO_INCREMENT,
    Username       VARCHAR(100) NOT NULL,
    HashedPassword VARCHAR(100) NOT NULL,
CONSTRAINT pk_user PRIMARY KEY (UserID)
);

CREATE TABLE application (
	ApplicationID INT AUTO_INCREMENT,
    CompanyName VARCHAR(100) NOT NULL,
    JobTitle VARCHAR(100) NOT NULL,
    Link VARCHAR(150) NOT NULL,
    ApplicationStatus VARCHAR(150),
    DateApplied VARCHAR(20),
CONSTRAINT pk_application PRIMARY KEY (ApplicationID)
);