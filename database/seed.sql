INSERT INTO users (id,name,email,password_hash) VALUES
    (1,'Generador de ejemplos','semilla@example.invalid','cuenta-sin-acceso');
INSERT INTO `lines` (id,code,name,direction) VALUES
    (1,'L1','Circular del Centro','Estación'),(2,'L1','Circular del Centro','Campus'),
    (3,'L2','Línea del Parque','Mirador');
INSERT INTO stops (id,code,name) VALUES
    (1,'P01','Campus'),(2,'P02','Plaza Mayor'),(3,'P03','Estación'),(4,'P04','Mirador');
INSERT INTO line_stops (line_id,stop_id,stop_order) VALUES
    (1,1,1),(1,2,2),(1,3,3),(2,3,1),(2,2,2),(2,1,3),(3,2,1),(3,4,2);
INSERT INTO reports (user_id,line_id,stop_id,type,delay_minutes,description,created_at) VALUES
    (1,1,2,'delay',12,'Espera aproximada junto a la plaza.',UTC_TIMESTAMP() - INTERVAL 8 MINUTE),
    (1,1,2,'cancellation',NULL,'Una salida comunicada como cancelada.',UTC_TIMESTAMP() - INTERVAL 35 MINUTE),
    (1,1,2,'delay',20,'Ejemplo antiguo para comprobar la caducidad.',UTC_TIMESTAMP() - INTERVAL 130 MINUTE);
