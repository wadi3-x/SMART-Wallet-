-- Active: 1797343493341@@127.0.0.1@3307@money_tracker

DROP DATABASE IF EXISTS money_tracker;

CREATE DATABASE money_tracker;

USE money_tracker;

CREATE TABLE users (
    id int AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE ,
    password VARCHAR(255) NOT NULL
);

create table categories (
    id int PRIMARY KEY AUTO_INCREMENT,
    user_id int not null ,
    name varchar(255) not null,
    type enum('income', 'expense') not null,
    foreign key (user_id) references users(id)
);

create table transactions (
    id int PRIMARY KEY AUTO_INCREMENT,
    user_id int not null,
    category_id int not null,
    amount decimal(10, 2) not null,
    date date not null,
    description varchar(255),
    foreign key (user_id) references users(id),
    foreign key (category_id) references categories(id)
);

INSERT INTO users (full_name, email, password_hash)
VALUES
('Wadie El Yatime', 'wadie@gmail.com', 'hash_test_123'),
('Ahmed Ali', 'ahmed@gmail.com', 'hash_test_456');

INSERT INTO categories (user_id, name, type)
VALUES
(1, 'Salaire', 'income'),
(1, 'Freelance', 'income'),
(1, 'Transport', 'expense'),
(1, 'Alimentation', 'expense'),
(1, 'Logement', 'expense'),

(2, 'Business', 'income'),
(2, 'Cadeaux', 'income'),
(2, 'Shopping', 'expense'),
(2, 'Sport', 'expense');
INSERT INTO transactions
(user_id, category_id, amount, description, date)
VALUES
(1, 1, 6000, 'Salaire mensuel', '2026-12-01'),
(1, 2, 1500, 'Projet freelance', '2026-12-05'),
(1, 3, 100, 'Taxi', '2026-12-06'),
(1, 4, 250, 'Courses alimentaires', '2026-12-08'),
(1, 5, 2000, 'Loyer', '2026-12-10'),
(1, 3, 50, 'Bus', '2026-12-12'),

(2, 6, 3000, 'Vente de produits', '2026-12-02'),
(2, 7, 500, 'Cadeau reçu', '2026-12-07'),
(2, 8, 400, 'Vêtements', '2026-12-09'),
(2, 9, 200, 'Abonnement sport', '2026-12-11');



select * from users ;

select * from categories;

select * from transactions ;


alter table categories 
add column 