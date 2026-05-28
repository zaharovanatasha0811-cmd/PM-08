<!-- Создание таблиц -->
CREATE TABLE users (
   id SERIAL PRIMARY KEY,  -- В MySQL это делает id типа BIGINT UNSIGNED
   username VARCHAR(50) NOT NULL UNIQUE,   
   email VARCHAR(100) NOT NULL UNIQUE,     
   password_hash VARCHAR(255) NOT NULL,    
   role VARCHAR(20) DEFAULT 'student',    
   is_active BOOLEAN DEFAULT TRUE,         
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE instructors (
    id SERIAL PRIMARY KEY, -- id типа BIGINT UNSIGNED
    full_name VARCHAR(100) NOT NULL,       
    car VARCHAR(100) NOT NULL,             
    kategory VARCHAR(50) NOT NULL          
);

CREATE TABLE applications (
    id SERIAL PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,       -- ТИП ИЗМЕНЕН на BIGINT UNSIGNED
    kategory VARCHAR(10) NOT NULL,         
    status VARCHAR(20) DEFAULT 'new',      
    instructor_id BIGINT UNSIGNED DEFAULT NULL, -- ТИП ИЗМЕНЕН на BIGINT UNSIGNED
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Теперь внешние ключи создадутся без ошибок
    CONSTRAINT fk_app_user FOREIGN KEY (user_id) 
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_app_instructor FOREIGN KEY (instructor_id) 
        REFERENCES instructors(id) ON DELETE SET NULL
);
<!-- Действия -->
UPDATE users 
SET role = 'admin' 
WHERE id = 3;
<!-- Диаграммы -->
