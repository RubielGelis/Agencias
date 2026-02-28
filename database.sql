-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'customer', -- 'admin', 'customer'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Destinos Turísticos
CREATE TABLE IF NOT EXISTS destinations (
    id SERIAL PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Reservas
CREATE TABLE IF NOT EXISTS bookings (
    id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(id) ON DELETE CASCADE,
    destination_id INT REFERENCES destinations(id) ON DELETE SET NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    travel_date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'pending' -- 'pending', 'confirmed', 'cancelled'
);

-- Datos de prueba (Seed Data)
INSERT INTO destinations (title, description, price, image_url) VALUES
('Playa Paradisíaca en Cancún', 'Disfruta de 5 días y 4 noches en un resort todo incluido frente al mar Caribe.', 1200.00, 'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c78?auto=format&fit=crop&w=800&q=80'),
('Aventura en los Alpes Suizos', 'Experiencia de esquí y montaña para los amantes de la naturaleza y el frío.', 2500.00, 'https://images.unsplash.com/photo-1548263594-a71ea196f979?auto=format&fit=crop&w=800&q=80'),
('Tour Cultural en Kyoto', 'Descubre los templos antiguos y la cultura tradicional japonesa.', 1800.50, 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=800&q=80')
ON CONFLICT DO NOTHING;
