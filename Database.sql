CREATE DATABASE IF NOT EXISTS hosting_panel DEFAULT CHARACTER SET utf8mb4;
USE hosting_panel;

CREATE TABLE IF NOT EXISTS servers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    server_name VARCHAR(100) NOT NULL,
    ip_address VARCHAR(50) NOT NULL,
    ssh_port INT NOT NULL DEFAULT 22,
    ssh_user VARCHAR(50) NOT NULL,
    ssh_pass VARCHAR(255) NOT NULL,
    os_type VARCHAR(50),
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ឧទាហរណ៍ទិន្នន័យ
INSERT INTO servers 
(server_name, ip_address, ssh_port, ssh_user, ssh_pass, os_type) VALUES
('Server Production KH', '103.12.45.78', 22, 'root', 'StrongPass@2026', 'Ubuntu 24.04'),
('Server Backup SG', '45.32.112.9', 2222, 'admin', 'Backup#9988', 'Debian 12');
