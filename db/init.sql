USE videojocs;

CREATE TABLE IF NOT EXISTS games (

    id INT AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(150) NOT NULL,

    genre VARCHAR(30) NOT NULL,

    status VARCHAR(20) NOT NULL,

    description TEXT NOT NULL,

    created_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP

);