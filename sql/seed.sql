INSERT INTO halls (name, num_rows, seats_per_row) VALUES
    ('Sala 1', 8, 12),
    ('Sala 2', 6, 10);

INSERT INTO movies (title, description, duration_min) VALUES
    ('Incepcja', 'Złodziej wkrada się do snów, by wykraść tajemnice.', 148),
    ('Interstellar', 'Podróż przez tunel czasoprzestrzenny w poszukiwaniu nowego domu dla ludzkości.', 169),
    ('Matrix', 'Haker odkrywa, że rzeczywistość jest symulacją.', 136);

INSERT INTO screenings (movie_id, hall_id, start_time, price) VALUES
    ((SELECT id FROM movies WHERE title = 'Incepcja'),     (SELECT id FROM halls WHERE name = 'Sala 1'), NOW() + INTERVAL '1 day',  25.00),
    ((SELECT id FROM movies WHERE title = 'Incepcja'),     (SELECT id FROM halls WHERE name = 'Sala 2'), NOW() + INTERVAL '2 days', 25.00),
    ((SELECT id FROM movies WHERE title = 'Interstellar'), (SELECT id FROM halls WHERE name = 'Sala 1'), NOW() + INTERVAL '2 days', 28.00),
    ((SELECT id FROM movies WHERE title = 'Matrix'),       (SELECT id FROM halls WHERE name = 'Sala 2'), NOW() + INTERVAL '3 days', 22.00);