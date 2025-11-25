-- Schema for volunteer activities project (N:N relationships)
CREATE TABLE addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    street VARCHAR(120) NOT NULL,
    neighborhood VARCHAR(120) NOT NULL,
    number INT NOT NULL
);

CREATE TABLE persons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    date_of_birth DATE DEFAULT NULL,
    cpf VARCHAR(11) NOT NULL UNIQUE,
    address_id INT DEFAULT NULL,
    FOREIGN KEY (address_id) REFERENCES addresses(id)
);

CREATE TABLE activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    address_id INT DEFAULT NULL,
    FOREIGN KEY (address_id) REFERENCES addresses(id)
);

CREATE TABLE institutions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    address_id INT DEFAULT NULL,
    FOREIGN KEY (address_id) REFERENCES addresses(id)
);

CREATE TABLE person_activity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    person_id INT NOT NULL,
    activity_id INT NOT NULL,
    UNIQUE KEY person_activity_unique (person_id, activity_id),
    FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE CASCADE,
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
);

CREATE TABLE activity_institution (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_id INT NOT NULL,
    institution_id INT NOT NULL,
    UNIQUE KEY activity_institution_unique (activity_id, institution_id),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
    FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE CASCADE
);

CREATE TABLE person_in_activity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    person_id INT NOT NULL,
    activity_id INT NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME DEFAULT NULL,
    date DATE NOT NULL,
    address_id INT DEFAULT NULL,
    FOREIGN KEY (person_id) REFERENCES persons(id),
    FOREIGN KEY (activity_id) REFERENCES activities(id),
    FOREIGN KEY (address_id) REFERENCES addresses(id)
);
