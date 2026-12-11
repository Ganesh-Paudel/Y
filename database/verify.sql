USE user_auth;
SHOW COLUMNS FROM users;
SELECT id, username, CHAR_LENGTH(password_hash) AS hash_length
FROM users WHERE username = 'student';
