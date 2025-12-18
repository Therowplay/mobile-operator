-- 1. Таблиця співробітників (Support Agents)
CREATE TABLE support_agents (
    agent_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Таблиця тарифів (Tariffs)
CREATE TABLE tariffs (
    tariff_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    monthly_fee DECIMAL(10, 2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Таблиця ваучерів (Vouchers)
CREATE TABLE vouchers (
    voucher_code VARCHAR(20) PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL,
    is_used BOOLEAN DEFAULT FALSE,
    used_at TIMESTAMP NULL
);

-- 4. Таблиця абонентів (Subscribers)
CREATE TABLE subscribers (
    subscriber_id INT AUTO_INCREMENT PRIMARY KEY,
    registered_by_agent_id INT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    passport_data VARCHAR(20) NOT NULL,
    contact_phone VARCHAR(15),
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registered_by_agent_id) REFERENCES support_agents(agent_id)
);

-- 5. Таблиця мобільних номерів (Mobile Numbers)
CREATE TABLE mobile_numbers (
    phone_number VARCHAR(15) PRIMARY KEY,
    subscriber_id INT NOT NULL,
    tariff_id INT NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    status ENUM('active', 'blocked') DEFAULT 'active',
    activation_date DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (subscriber_id) REFERENCES subscribers(subscriber_id),
    FOREIGN KEY (tariff_id) REFERENCES tariffs(tariff_id)
);

-- 6. Таблиця транзакцій (Transactions)
CREATE TABLE transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    phone_number VARCHAR(15) NOT NULL,
    voucher_code VARCHAR(20),
    transaction_type ENUM('top_up', 'call', 'sms', 'internet', 'monthly_fee') NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (phone_number) REFERENCES mobile_numbers(phone_number),
    FOREIGN KEY (voucher_code) REFERENCES vouchers(voucher_code)
);

-- 7. Журнал дій з номерами (Number Action Logs)
CREATE TABLE number_action_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    phone_number VARCHAR(15) NOT NULL,
    performed_by_agent_id INT,
    action_type ENUM('block', 'unblock', 'tariff_change') NOT NULL,
    reason VARCHAR(255),
    action_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (phone_number) REFERENCES mobile_numbers(phone_number),
    FOREIGN KEY (performed_by_agent_id) REFERENCES support_agents(agent_id)
);