CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL
);
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    benutzername TEXT NOT NULL,
    passwort_hash TEXT NOT NULL,
    rolle TEXT NOT NULL,
    verein TEXT
);
CREATE TABLE topics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titel TEXT NOT NULL,
    category_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    erstellt_am TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    inhalt TEXT NOT NULL,
    topic_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    erstellt_am TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (topic_id) REFERENCES topics(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO categories (name) VALUES ('Spielbetrieb');
INSERT INTO categories (name) VALUES ('Schiedsrichter');
INSERT INTO categories (name) VALUES ('Sportstätten');
INSERT INTO categories (name) VALUES ('Mitteilungen');

INSERT INTO users (benutzername, passwort_hash, rolle, verein) VALUES ('admin_kreis', '$2y$12$4DQgIxdIx/I0eCdyQmhzC.uS8LXOIJwOnwA53JvyfCmBb1bn6PVCi', 'admin', 'Kreisverwaltung');
INSERT INTO users (benutzername, passwort_hash, rolle, verein) VALUES ('mod_staffel', '$2y$12$ILtgurNZ7xjmjpJi4kVRR.1w9QsnoBBsp464aWCZMUGfwP8KlbYyC', 'moderator', 'Staffelleitung');
INSERT INTO users (benutzername, passwort_hash, rolle, verein) VALUES ('sv_nord', '$2y$12$MR.qreS/pXprt0VPP4cNp.6bWAK7mmO/crgdDKT0F22E42sG1yFFm', 'vereinsvertreter', 'SV Nord');