CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE `lines` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) NOT NULL,
    name VARCHAR(100) NOT NULL,
    direction VARCHAR(100) NOT NULL,
    active BOOLEAN NOT NULL DEFAULT TRUE,
    UNIQUE (code, direction)
);
CREATE TABLE stops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL
);
CREATE TABLE line_stops (
    line_id INT NOT NULL,
    stop_id INT NOT NULL,
    stop_order INT NOT NULL CHECK (stop_order > 0),
    PRIMARY KEY (line_id, stop_id),
    UNIQUE (line_id, stop_order),
    FOREIGN KEY (line_id) REFERENCES `lines`(id),
    FOREIGN KEY (stop_id) REFERENCES stops(id)
);
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    line_id INT NOT NULL,
    stop_id INT NOT NULL,
    type ENUM('delay','cancellation') NOT NULL,
    delay_minutes INT NULL,
    description VARCHAR(250) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('visible','removed') NOT NULL DEFAULT 'visible',
    CHECK ((type='delay' AND delay_minutes IS NOT NULL AND delay_minutes BETWEEN 1 AND 180)
        OR (type='cancellation' AND delay_minutes IS NULL)),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (line_id, stop_id) REFERENCES line_stops(line_id, stop_id)
);
CREATE INDEX recent_reports ON reports(line_id, stop_id, status, created_at);
