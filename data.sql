CREATE DATABASE ProjetoFinal
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ProjetoFinal;

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL COLLATE utf8mb4_unicode_ci,
    phone_number CHAR(13) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    address VARCHAR(255) DEFAULT NULL COLLATE utf8mb4_unicode_ci,
    is_admin BOOLEAN DEFAULT FALSE NOT NULL
);

CREATE TABLE products(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM("Sorvete", "Milkshake", "Açaí", "Paleta Mexicana") NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

-- Linha para inserir dois açaís como produtos base
INSERT INTO products (name, category, price) VALUES ("Açaí 330ml", "Açaí", 12.99);
INSERT INTO products (name, category, price) VALUES ("Açaí 500ml", "Açaí", 17.99);

CREATE TABLE purchases (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    date_time DATETIME NOT NULL,
    payment_status ENUM("Pago", "Não Pago") NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)

);

CREATE TABLE purchaseItems (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    purchase_id INT NOT NULL,
    product_id INT NOT NULL,
    complements TEXT COLLATE utf8mb4_unicode_ci,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (purchase_id) REFERENCES purchases(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE tempCarts (
    user_id INT NOT NULL PRIMARY KEY,
    cart TEXT COLLATE utf8mb4_unicode_ci,
    FOREIGN KEY (user_id) REFERENCES users(id)
);