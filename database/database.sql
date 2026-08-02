CREATE DATABASE grp_wrk;
USE grp_wrk;
CREATE TABLE users(
    u_id INT PRIMARY KEY AUTO_INCREMENT,
    f_name VARCHAR(100) not null,
    l_name VARCHAR(100) not null,
    email VARCHAR(100) not null,
    password VARCHAR(250) not null
    role ENUM("admin", "student") not null
);

SELECT * FROM users;



