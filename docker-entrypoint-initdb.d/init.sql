CREATE TABLE IF NOT EXISTS utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL
);

INSERT INTO utenti (nome, email) VALUES 
('Mario Rossi', 'mario.rossi@example.com'),
('Luigi Bianchi', 'luigi.bianchi@example.com');
