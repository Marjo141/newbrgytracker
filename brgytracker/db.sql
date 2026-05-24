DROP DATABASE IF EXISTS barangay_borrow_checker;
CREATE DATABASE barangay_borrow_checker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barangay_borrow_checker;

CREATE TABLE borrowers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    address VARCHAR(255) DEFAULT '',
    phone VARCHAR(50) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    total_quantity INT NOT NULL DEFAULT 0,
    available_quantity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    borrower_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    borrow_date DATETIME NOT NULL,
    due_date DATE DEFAULT NULL,
    return_date DATETIME DEFAULT NULL,
    status ENUM('borrowed', 'returned') NOT NULL DEFAULT 'borrowed',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (borrower_id) REFERENCES borrowers(id) ON DELETE RESTRICT,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

 
INSERT INTO borrowers (name, address, phone) VALUES
('Juan Dela Cruz', 'Brgy. 1, Main Street', '09171234567'),
('Maria Santos', 'Brgy. 2, Rizal Avenue', '09179876543');

INSERT INTO items (name, description, total_quantity, available_quantity) VALUES
('Projector', 'Portable barangay hall projector', 2, 2),
('Speaker Set', 'Sound system for public events', 4, 4),
('First Aid Kit', 'Emergency medical kit', 3, 3);
