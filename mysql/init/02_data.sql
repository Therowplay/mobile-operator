-- 1. Додаємо агентів підтримки (працівників)
INSERT INTO support_agents (full_name, username, password_hash) VALUES 
('Олена Коваль', 'okoval', 'hash123'),
('Андрій Мельник', 'amelnyk', 'hash456');

-- 2. Додаємо тарифи
INSERT INTO tariffs (name, monthly_fee, description) VALUES 
('Smart Start', 150.00, 'Базовий тариф: 5ГБ, 100 хв'),
('Super Unlimited', 350.00, 'Безлімітний інтернет та дзвінки');

-- 3. Додаємо ваучери поповнення
INSERT INTO vouchers (voucher_code, amount, is_used) VALUES 
('VOUCHER-100', 100.00, FALSE),
('VOUCHER-200', 200.00, FALSE);

-- 4. Додаємо абонентів (посилаємось на агентів, що їх зареєстрували)
INSERT INTO subscribers (registered_by_agent_id, first_name, last_name, passport_data, contact_phone) VALUES 
(1, 'Іван', 'Петренко', 'AB123456', '+380991112233'),
(2, 'Марія', 'Сидоренко', 'CD789012', '+380994445566');

-- 5. Додаємо мобільні номери (зв'язуємо абонентів і тарифи)
INSERT INTO mobile_numbers (phone_number, subscriber_id, tariff_id, balance, status) VALUES 
('+380670000001', 1, 1, 50.00, 'active'), -- Іван, тариф Start
('+380670000002', 2, 2, 10.00, 'blocked'); -- Марія, тариф Unlimited, заблоковано

-- 6. Додаємо історію транзакцій
INSERT INTO transactions (phone_number, transaction_type, amount, transaction_date) VALUES 
('+380670000001', 'top_up', 150.00, '2023-10-01 10:00:00'),
('+380670000001', 'monthly_fee', -150.00, '2023-10-01 10:05:00'),
('+380670000001', 'call', -5.50, '2023-10-02 14:30:00');

-- 7. Додаємо запис у журнал (про блокування Марії)
INSERT INTO number_action_logs (phone_number, performed_by_agent_id, action_type, reason) VALUES 
('+380670000002', 2, 'block', 'Заборгованість по оплаті');