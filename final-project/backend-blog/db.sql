CREATE DATABASE blog_db;
USE blog_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100)
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT,
    post_id INT,
    user_id INT,
    FOREIGN KEY (post_id) REFERENCES posts(id) ,
    FOREIGN KEY (user_id) REFERENCES users(id) 
);


-- Create sample data
USE blog_db;

-- Add sample users
INSERT INTO users (name, email) VALUES
('Ali lolo', 'ali@example.com'),
('Sara lolo', 'sara@example.com');

-- Add sample posts
INSERT INTO posts (title, content, user_id) VALUES
('First Post', 'This is the first post.', 1),
('Second Post', 'This is the second post.', 2);

-- Add comments
INSERT INTO comments (content, post_id, user_id) VALUES
('Great post!', 1, 2),
('Thanks for sharing!', 1, 1),
('Nice article!', 2, 1);
