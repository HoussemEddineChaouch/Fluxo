CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assigned_to INT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    status ENUM('pending' , 'in_progress' , 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id)
)