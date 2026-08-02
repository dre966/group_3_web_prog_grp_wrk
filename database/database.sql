CREATE DATABASE grp_wrk;
USE grp_wrk;
CREATE TABLE users(
    u_id INT PRIMARY KEY AUTO_INCREMENT,
    f_name VARCHAR(100) not null,
    l_name VARCHAR(100) not null,
    email VARCHAR(100) not null UNIQUE,
    password VARCHAR(250) not null
    role ENUM("admin", "student") not null
);

CREATE TABLE rooms(
    r_id VARCHAR(10) PRIMARY KEY,
    capacuty INT NOT NULL,
    bedding_status VARCHAR(30) NOT NULL,
    rate DECIMAL(10,2) NOT NULL
);


CREATE TABLE BOOKINGS (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    u_id INT NOT NULL,
    r_id VARCHAR(10) NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE,
    FOREIGN KEY (u_id) REFERENCES users(u_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (r_id) REFERENCES rooms(r_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);