CREATE DATABASE concert_db;

USE concert_db;

CREATE TABLE rock_concert_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attendee_name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    ticket_type VARCHAR(50) NOT NULL,
    concert_date DATE NOT NULL,
    seat_section VARCHAR(50) NOT NULL
);

INSERT INTO rock_concert_attendance (attendee_name, age, ticket_type, concert_date, seat_section) VALUES
('John Bonzo', 21, 'Balcony', '2026-04-15', 'C'),
('Lebron James', 25, 'VIP', '2026-04-15', 'A'),
('Francis Leo Marcos', 22, 'Balcony', '2026-04-15', 'C'),
('Skusta Clee', 20, 'General Admission', '2026-04-15', 'B'),
('Lara Mendoza', 23, 'VIP', '2026-04-15', 'A');