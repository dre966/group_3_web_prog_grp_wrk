CREATE DATABASE grp_wrk;
USE grp_wrk;
CREATE TABLE users(
    u_id INT PRIMARY KEY AUTO_INCREMENT,
    f_name VARCHAR(100) not null,
    l_name VARCHAR(100) not null,
    email VARCHAR(100) not null UNIQUE,
    password VARCHAR(250) not null,
    role ENUM("admin", "student") not null
);

CREATE TABLE rooms(
    r_id VARCHAR(10) PRIMARY KEY,
    capacity INT NOT NULL,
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

CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    u_id INT NOT NULL,
    r_id VARCHAR(10) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    receipt_path VARCHAR(255) NOT NULL,
    status ENUM("pending", "confirmed", "rejected") NOT NULL DEFAULT "pending",
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (u_id) REFERENCES users(u_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (r_id) REFERENCES rooms(r_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- Sample Records
INSERT INTO users (f_name, l_name, email,password, role) VALUES ("Kweku","Thompson","kthompson50@gmail.com","$2y$10$.8G46nXI/jgyNachwHlObukw.8YYXSo0lPqrxgG5B/BZNMmSQlb9i", "admin");


INSERT INTO rooms (r_id, capacity, bedding_status, rate) VALUES
('D101', 2, 'Partial', 1704.38),
('B102', 1, 'Needs Replacement', 1587.09),
('A103', 1, 'Partial', 1611.3),
('E104', 2, 'Needs Replacement', 628.03),
('E105', 4, 'Needs Replacement', 783.16),
('D106', 4, 'Complete', 1137.83),
('E107', 4, 'Complete', 719.88),
('A108', 3, 'Complete', 1202.09),
('E109', 4, 'Complete', 1485.59),
('A110', 3, 'Needs Replacement', 759.04),
('D111', 4, 'Partial', 857.57),
('E112', 4, 'Complete', 1347.92),
('A113', 2, 'Needs Replacement', 627.26),
('B114', 3, 'Partial', 1111.43),
('C115', 3, 'Partial', 1641.69),
('A116', 2, 'Complete', 1178.75),
('C117', 2, 'Complete', 1413.16),
('B118', 3, 'Partial', 1314.43),
('B119', 4, 'Complete', 1197.38),
('C120', 2, 'Needs Replacement', 746.37),
('A121', 4, 'Complete', 803.1),
('E122', 1, 'Complete', 1131.0),
('C123', 1, 'Needs Replacement', 650.75),
('D124', 3, 'Complete', 1150.01),
('E125', 1, 'Complete', 1427.17),
('E126', 4, 'Needs Replacement', 1731.09),
('B127', 2, 'Partial', 1431.06),
('D128', 4, 'Needs Replacement', 741.86),
('E129', 3, 'Complete', 1627.09),
('A130', 1, 'Needs Replacement', 1755.84),
('E131', 2, 'Complete', 638.76),
('E132', 4, 'Partial', 1288.31),
('C133', 4, 'Partial', 1330.46),
('E134', 2, 'Partial', 737.35),
('A135', 3, 'Needs Replacement', 913.66),
('A136', 4, 'Needs Replacement', 1177.75),
('C137', 1, 'Complete', 713.28),
('E138', 2, 'Partial', 1330.5),
('E139', 2, 'Partial', 724.95),
('C140', 3, 'Needs Replacement', 1669.25),
('D141', 1, 'Partial', 1170.51),
('A142', 1, 'Needs Replacement', 750.93),
('E143', 1, 'Needs Replacement', 1183.3),
('C144', 1, 'Complete', 1076.64),
('A145', 3, 'Complete', 1545.05),
('C146', 2, 'Partial', 737.66),
('D147', 3, 'Needs Replacement', 1409.69),
('D148', 3, 'Needs Replacement', 1600.66),
('A149', 1, 'Partial', 832.15),
('E150', 4, 'Needs Replacement', 612.57),
('C151', 3, 'Needs Replacement', 1141.54),
('A152', 1, 'Complete', 1213.84),
('B153', 4, 'Complete', 658.92),
('B154', 2, 'Partial', 820.19);
