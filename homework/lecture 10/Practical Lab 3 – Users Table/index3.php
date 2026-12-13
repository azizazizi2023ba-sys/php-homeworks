CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- درج کاربر تست (در PHP باید با password_hash انجام شود، اما اینجا نمونه هش است)
INSERT INTO users (email, password, role) 
VALUES ('admin@test.com', '$2y$10$e.g.YourHashHere...', 'admin');