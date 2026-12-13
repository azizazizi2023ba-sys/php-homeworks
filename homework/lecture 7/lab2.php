INSERT INTO students (name, email) VALUES 
('Ali', 'ali@test.com'), ('Sara', 'sara@test.com'), 
('Reza', 'reza@test.com'), ('Maryam', 'maryam@test.com'), 
('Hassan', 'hassan@test.com');

-- تست خطای تکراری:
INSERT INTO students (name, email) VALUES ('Test', 'ali@test.com'); 
-- خروجی: Error 1062: Duplicate entry