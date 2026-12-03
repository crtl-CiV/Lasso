
CREATE DATABASE IF NOT EXISTS gadget_reviews;
USE gadget_reviews;

CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    rating INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO testimonials (name, email, message, rating) VALUES
('John Smith', 'john@example.com', 'Amazing reviews! Very detailed and helped me choose the right laptop for gaming.', 5),
('Sarah Johnson', 'sarah@example.com', 'The iPhone 17 Pro review was spot on. Bought it based on your recommendation and love it!', 5),
('Mike Chen', 'mike@example.com', 'Great website with honest reviews. Keep up the good work!', 4),
('Emily Davis', 'emily@example.com', 'The comparison between different smartwatches was really helpful. Thanks!', 5);