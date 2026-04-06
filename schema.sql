CREATE DATABASE IF NOT EXISTS BAQUIRAN;
USE BAQUIRAN;

DROP TABLE IF EXISTS concert_attendance;

CREATE TABLE concert_attendance (
    id INT(11) NOT NULL AUTO_INCREMENT,
    fan_name VARCHAR(100) NOT NULL,
    band_name VARCHAR(100) NOT NULL,
    venue_name VARCHAR(100) NOT NULL,
    ticket_price DECIMAL(10, 2) NOT NULL,
    concert_date DATE DEFAULT NULL,
    is_vip TINYINT(1) DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO concert_attendance (fan_name, band_name, venue_name, ticket_price, concert_date, is_vip)
VALUES 
('Dave Grohl', 'Foo Fighters', 'Wembley Stadium', 125.00, '2024-06-15', 1),
('Courtney Love', 'Hole', 'The Roxy', 75.50, '2024-07-20', 0),
('Slash', 'Guns N Roses', 'Madison Square Garden', 250.00, '2024-08-05', 1),
('Hayley Williams', 'Paramore', 'Red Rocks Amphitheatre', 95.00, '2024-09-12', 0),
('Trent Reznor', 'Nine Inch Nails', 'Industrial Hall', 110.00, '2024-10-31', 1),
('Anthony Kiedis', 'Red Hot Chili Peppers', 'SoFi Stadium', 180.00, '2024-11-20', 0),
('Gwen Stefani', 'No Doubt', 'Honda Center', 140.00, '2024-12-01', 1),
('Julian Casablancas', 'The Strokes', 'Barclays Center', 85.00, '2025-01-15', 0),
('Alex Turner', 'Arctic Monkeys', 'Sheffield Arena', 90.00, '2025-02-10', 0),
('Stevie Wonder', 'The E-Street Band', 'Fenway Park', 300.00, '2025-03-25', 1),
('Lars Ulrich', 'Metallica', 'Download Festival', 210.00, '2025-04-18', 1),
('Thom Yorke', 'Radiohead', 'Glastonbury Stage', 195.00, '2025-05-22', 0),
('Jack White', 'The White Stripes', 'Third Man Records', 65.00, '2025-06-05', 0),
('Debbie Harry', 'Blondie', 'CBGB Revival', 115.00, '2025-07-14', 1),
('Chris Cornell', 'Soundgarden', 'The Showbox', 130.00, '2025-08-19', 0);