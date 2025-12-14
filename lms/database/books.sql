-- books.sql - Books table with genres
-- category: type of book (Manga, Comics, Novel, Poetry)
-- genres: comma-separated list (Action, Adventure, Romance, etc)

DROP TABLE IF EXISTS books;

CREATE TABLE books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    author TEXT NOT NULL,
    category TEXT,
    genres TEXT,
    year INTEGER,
    status TEXT DEFAULT 'available',
    member_id INTEGER,
    return_date TEXT,
    FOREIGN KEY (member_id) REFERENCES users(id)
);

-- MANGA (Action, Adventure, Fantasy, Shounen, Horror, Supernatural, etc)
INSERT INTO books (title, author, category, genres, year) VALUES ('Attack on Titan', 'Hajime Isayama', 'Manga', 'Action,Dark Fantasy,Post-Apocalyptic', 2009);
INSERT INTO books (title, author, category, genres, year) VALUES ('Attack on Titan', 'Hajime Isayama', 'Manga', 'Action,Dark Fantasy,Post-Apocalyptic', 2009);
INSERT INTO books (title, author, category, genres, year) VALUES ('Attack on Titan', 'Hajime Isayama', 'Manga', 'Action,Dark Fantasy,Post-Apocalyptic', 2009);
INSERT INTO books (title, author, category, genres, year) VALUES ('Berserk', 'Kentaro Miura', 'Manga', 'Dark Fantasy,Action,Horror', 1989);
INSERT INTO books (title, author, category, genres, year) VALUES ('Berserk', 'Kentaro Miura', 'Manga', 'Dark Fantasy,Action,Horror', 1989);
INSERT INTO books (title, author, category, genres, year) VALUES ('Chainsaw Man', 'Tatsuki Fujimoto', 'Manga', 'Action,Horror,Supernatural', 2018);
INSERT INTO books (title, author, category, genres, year) VALUES ('Chainsaw Man', 'Tatsuki Fujimoto', 'Manga', 'Action,Horror,Supernatural', 2018);
INSERT INTO books (title, author, category, genres, year) VALUES ('Death Note', 'Tsugumi Ohba', 'Manga', 'Thriller,Psychological,Supernatural', 2003);
INSERT INTO books (title, author, category, genres, year) VALUES ('Death Note', 'Tsugumi Ohba', 'Manga', 'Thriller,Psychological,Supernatural', 2003);
INSERT INTO books (title, author, category, genres, year) VALUES ('Death Note', 'Tsugumi Ohba', 'Manga', 'Thriller,Psychological,Supernatural', 2003);
INSERT INTO books (title, author, category, genres, year) VALUES ('Demon Slayer', 'Koyoharu Gotouge', 'Manga', 'Action,Supernatural,Adventure', 2016);
INSERT INTO books (title, author, category, genres, year) VALUES ('Demon Slayer', 'Koyoharu Gotouge', 'Manga', 'Action,Supernatural,Adventure', 2016);
INSERT INTO books (title, author, category, genres, year) VALUES ('Frieren Beyond Journeys End', 'Kanehito Yamada', 'Manga', 'Fantasy,Adventure,Drama', 2020);
INSERT INTO books (title, author, category, genres, year) VALUES ('Fullmetal Alchemist', 'Hiromu Arakawa', 'Manga', 'Action,Adventure,Fantasy', 2001);
INSERT INTO books (title, author, category, genres, year) VALUES ('Fullmetal Alchemist', 'Hiromu Arakawa', 'Manga', 'Action,Adventure,Fantasy', 2001);
INSERT INTO books (title, author, category, genres, year) VALUES ('Jujutsu Kaisen', 'Gege Akutami', 'Manga', 'Action,Supernatural,Horror', 2018);
INSERT INTO books (title, author, category, genres, year) VALUES ('Jujutsu Kaisen', 'Gege Akutami', 'Manga', 'Action,Supernatural,Horror', 2018);
INSERT INTO books (title, author, category, genres, year) VALUES ('Monster', 'Naoki Urasawa', 'Manga', 'Thriller,Psychological,Mystery', 1994);
INSERT INTO books (title, author, category, genres, year) VALUES ('Monster', 'Naoki Urasawa', 'Manga', 'Thriller,Psychological,Mystery', 1994);
INSERT INTO books (title, author, category, genres, year) VALUES ('My Hero Academia', 'Kohei Horikoshi', 'Manga', 'Action,Superhero,Shounen', 2014);
INSERT INTO books (title, author, category, genres, year) VALUES ('My Hero Academia', 'Kohei Horikoshi', 'Manga', 'Action,Superhero,Shounen', 2014);
INSERT INTO books (title, author, category, genres, year) VALUES ('Naruto', 'Masashi Kishimoto', 'Manga', 'Action,Adventure,Shounen', 1999);
INSERT INTO books (title, author, category, genres, year) VALUES ('Naruto', 'Masashi Kishimoto', 'Manga', 'Action,Adventure,Shounen', 1999);
INSERT INTO books (title, author, category, genres, year) VALUES ('Naruto', 'Masashi Kishimoto', 'Manga', 'Action,Adventure,Shounen', 1999);
INSERT INTO books (title, author, category, genres, year) VALUES ('One Piece', 'Eiichiro Oda', 'Manga', 'Action,Adventure,Fantasy', 1997);
INSERT INTO books (title, author, category, genres, year) VALUES ('One Piece', 'Eiichiro Oda', 'Manga', 'Action,Adventure,Fantasy', 1997);
INSERT INTO books (title, author, category, genres, year) VALUES ('One Piece', 'Eiichiro Oda', 'Manga', 'Action,Adventure,Fantasy', 1997);
INSERT INTO books (title, author, category, genres, year) VALUES ('One Punch Man', 'ONE', 'Manga', 'Action,Comedy,Superhero', 2009);
INSERT INTO books (title, author, category, genres, year) VALUES ('One Punch Man', 'ONE', 'Manga', 'Action,Comedy,Superhero', 2009);
INSERT INTO books (title, author, category, genres, year) VALUES ('Spy x Family', 'Tatsuya Endo', 'Manga', 'Action,Comedy,Slice of Life', 2019);
INSERT INTO books (title, author, category, genres, year) VALUES ('Spy x Family', 'Tatsuya Endo', 'Manga', 'Action,Comedy,Slice of Life', 2019);
INSERT INTO books (title, author, category, genres, year) VALUES ('Solo Leveling', 'Chugong', 'Manga', 'Action,Fantasy,Adventure', 2016);
INSERT INTO books (title, author, category, genres, year) VALUES ('Solo Leveling', 'Chugong', 'Manga', 'Action,Fantasy,Adventure', 2016);
INSERT INTO books (title, author, category, genres, year) VALUES ('Solo Leveling', 'Chugong', 'Manga', 'Action,Fantasy,Adventure', 2016);
INSERT INTO books (title, author, category, genres, year) VALUES ('Tokyo Ghoul', 'Sui Ishida', 'Manga', 'Horror,Supernatural,Action', 2011);
INSERT INTO books (title, author, category, genres, year) VALUES ('Tokyo Ghoul', 'Sui Ishida', 'Manga', 'Horror,Supernatural,Action', 2011);
INSERT INTO books (title, author, category, genres, year) VALUES ('Vagabond', 'Takehiko Inoue', 'Manga', 'Action,Historical,Drama', 1998);
INSERT INTO books (title, author, category, genres, year) VALUES ('Vinland Saga', 'Makoto Yukimura', 'Manga', 'Action,Historical,Adventure', 2005);
INSERT INTO books (title, author, category, genres, year) VALUES ('Vinland Saga', 'Makoto Yukimura', 'Manga', 'Action,Historical,Adventure', 2005);
INSERT INTO books (title, author, category, genres, year) VALUES ('Dragon Ball', 'Akira Toriyama', 'Manga', 'Action,Adventure,Martial Arts', 1984);
INSERT INTO books (title, author, category, genres, year) VALUES ('Dragon Ball', 'Akira Toriyama', 'Manga', 'Action,Adventure,Martial Arts', 1984);
INSERT INTO books (title, author, category, genres, year) VALUES ('Hunter x Hunter', 'Yoshihiro Togashi', 'Manga', 'Action,Adventure,Fantasy', 1998);
INSERT INTO books (title, author, category, genres, year) VALUES ('Hunter x Hunter', 'Yoshihiro Togashi', 'Manga', 'Action,Adventure,Fantasy', 1998);
INSERT INTO books (title, author, category, genres, year) VALUES ('Bleach', 'Tite Kubo', 'Manga', 'Action,Supernatural,Adventure', 2001);
INSERT INTO books (title, author, category, genres, year) VALUES ('Bleach', 'Tite Kubo', 'Manga', 'Action,Supernatural,Adventure', 2001);
INSERT INTO books (title, author, category, genres, year) VALUES ('Blue Lock', 'Muneyuki Kaneshiro', 'Manga', 'Sports,Drama,Psychological', 2018);
INSERT INTO books (title, author, category, genres, year) VALUES ('Blue Lock', 'Muneyuki Kaneshiro', 'Manga', 'Sports,Drama,Psychological', 2018);
INSERT INTO books (title, author, category, genres, year) VALUES ('Kaiju No 8', 'Naoya Matsumoto', 'Manga', 'Action,Sci-Fi,Superhero', 2020);
INSERT INTO books (title, author, category, genres, year) VALUES ('Kaiju No 8', 'Naoya Matsumoto', 'Manga', 'Action,Sci-Fi,Superhero', 2020);
INSERT INTO books (title, author, category, genres, year) VALUES ('Haikyuu', 'Haruichi Furudate', 'Manga', 'Sports,Comedy,Drama', 2012);
INSERT INTO books (title, author, category, genres, year) VALUES ('Haikyuu', 'Haruichi Furudate', 'Manga', 'Sports,Comedy,Drama', 2012);
INSERT INTO books (title, author, category, genres, year) VALUES ('Black Clover', 'Yuki Tabata', 'Manga', 'Action,Fantasy,Adventure', 2015);
INSERT INTO books (title, author, category, genres, year) VALUES ('Black Clover', 'Yuki Tabata', 'Manga', 'Action,Fantasy,Adventure', 2015);

-- COMICS (Superhero, Action, Sci-Fi, etc)
INSERT INTO books (title, author, category, genres, year) VALUES ('Batman The Dark Knight Returns', 'Frank Miller', 'Comics', 'Superhero,Action,Crime', 1986);
INSERT INTO books (title, author, category, genres, year) VALUES ('Batman The Dark Knight Returns', 'Frank Miller', 'Comics', 'Superhero,Action,Crime', 1986);
INSERT INTO books (title, author, category, genres, year) VALUES ('Batman Year One', 'Frank Miller', 'Comics', 'Superhero,Crime,Noir', 1987);
INSERT INTO books (title, author, category, genres, year) VALUES ('Batman Year One', 'Frank Miller', 'Comics', 'Superhero,Crime,Noir', 1987);
INSERT INTO books (title, author, category, genres, year) VALUES ('Watchmen', 'Alan Moore', 'Comics', 'Superhero,Psychological,Political', 1986);
INSERT INTO books (title, author, category, genres, year) VALUES ('Watchmen', 'Alan Moore', 'Comics', 'Superhero,Psychological,Political', 1986);
INSERT INTO books (title, author, category, genres, year) VALUES ('Spider-Man Blue', 'Jeph Loeb', 'Comics', 'Superhero,Romance,Drama', 2002);
INSERT INTO books (title, author, category, genres, year) VALUES ('Spider-Man Blue', 'Jeph Loeb', 'Comics', 'Superhero,Romance,Drama', 2002);
INSERT INTO books (title, author, category, genres, year) VALUES ('V for Vendetta', 'Alan Moore', 'Comics', 'Dystopian,Political,Action', 1988);
INSERT INTO books (title, author, category, genres, year) VALUES ('V for Vendetta', 'Alan Moore', 'Comics', 'Dystopian,Political,Action', 1988);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Walking Dead', 'Robert Kirkman', 'Comics', 'Horror,Post-Apocalyptic,Drama', 2003);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Walking Dead', 'Robert Kirkman', 'Comics', 'Horror,Post-Apocalyptic,Drama', 2003);
INSERT INTO books (title, author, category, genres, year) VALUES ('Invincible', 'Robert Kirkman', 'Comics', 'Superhero,Action,Sci-Fi', 2003);
INSERT INTO books (title, author, category, genres, year) VALUES ('Invincible', 'Robert Kirkman', 'Comics', 'Superhero,Action,Sci-Fi', 2003);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Boys', 'Garth Ennis', 'Comics', 'Superhero,Satire,Action', 2006);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Boys', 'Garth Ennis', 'Comics', 'Superhero,Satire,Action', 2006);
INSERT INTO books (title, author, category, genres, year) VALUES ('X-Men Dark Phoenix Saga', 'Chris Claremont', 'Comics', 'Superhero,Sci-Fi,Drama', 1980);
INSERT INTO books (title, author, category, genres, year) VALUES ('Infinity Gauntlet', 'Jim Starlin', 'Comics', 'Superhero,Cosmic,Action', 1991);
INSERT INTO books (title, author, category, genres, year) VALUES ('Infinity Gauntlet', 'Jim Starlin', 'Comics', 'Superhero,Cosmic,Action', 1991);

-- NOVEL (Fiction, Sci-Fi, Fantasy, etc)
INSERT INTO books (title, author, category, genres, year) VALUES ('1984', 'George Orwell', 'Novel', 'Dystopian,Political,Sci-Fi', 1949);
INSERT INTO books (title, author, category, genres, year) VALUES ('1984', 'George Orwell', 'Novel', 'Dystopian,Political,Sci-Fi', 1949);
INSERT INTO books (title, author, category, genres, year) VALUES ('Animal Farm', 'George Orwell', 'Novel', 'Dystopian,Political,Satire', 1945);
INSERT INTO books (title, author, category, genres, year) VALUES ('Animal Farm', 'George Orwell', 'Novel', 'Dystopian,Political,Satire', 1945);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Alchemist', 'Paulo Coelho', 'Novel', 'Adventure,Philosophical,Fantasy', 1988);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Alchemist', 'Paulo Coelho', 'Novel', 'Adventure,Philosophical,Fantasy', 1988);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Alchemist', 'Paulo Coelho', 'Novel', 'Adventure,Philosophical,Fantasy', 1988);
INSERT INTO books (title, author, category, genres, year) VALUES ('Harry Potter and the Philosophers Stone', 'J.K. Rowling', 'Novel', 'Fantasy,Adventure,Young Adult', 1997);
INSERT INTO books (title, author, category, genres, year) VALUES ('Harry Potter and the Philosophers Stone', 'J.K. Rowling', 'Novel', 'Fantasy,Adventure,Young Adult', 1997);
INSERT INTO books (title, author, category, genres, year) VALUES ('Harry Potter and the Philosophers Stone', 'J.K. Rowling', 'Novel', 'Fantasy,Adventure,Young Adult', 1997);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Hobbit', 'J.R.R. Tolkien', 'Novel', 'Fantasy,Adventure,Classic', 1937);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Hobbit', 'J.R.R. Tolkien', 'Novel', 'Fantasy,Adventure,Classic', 1937);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Lord of the Rings', 'J.R.R. Tolkien', 'Novel', 'Fantasy,Adventure,Epic', 1954);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Lord of the Rings', 'J.R.R. Tolkien', 'Novel', 'Fantasy,Adventure,Epic', 1954);
INSERT INTO books (title, author, category, genres, year) VALUES ('Dune', 'Frank Herbert', 'Novel', 'Sci-Fi,Adventure,Political', 1965);
INSERT INTO books (title, author, category, genres, year) VALUES ('Dune', 'Frank Herbert', 'Novel', 'Sci-Fi,Adventure,Political', 1965);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Fault in Our Stars', 'John Green', 'Novel', 'Romance,Drama,Young Adult', 2012);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Fault in Our Stars', 'John Green', 'Novel', 'Romance,Drama,Young Adult', 2012);
INSERT INTO books (title, author, category, genres, year) VALUES ('A Study in Scarlet', 'Arthur Conan Doyle', 'Novel', 'Mystery,Crime,Classic', 1887);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Hound of the Baskervilles', 'Arthur Conan Doyle', 'Novel', 'Mystery,Crime,Thriller', 1902);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Hound of the Baskervilles', 'Arthur Conan Doyle', 'Novel', 'Mystery,Crime,Thriller', 1902);
INSERT INTO books (title, author, category, genres, year) VALUES ('Mistborn', 'Brandon Sanderson', 'Novel', 'Fantasy,Adventure,Action', 2006);
INSERT INTO books (title, author, category, genres, year) VALUES ('Mistborn', 'Brandon Sanderson', 'Novel', 'Fantasy,Adventure,Action', 2006);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Way of Kings', 'Brandon Sanderson', 'Novel', 'Fantasy,Epic,Adventure', 2010);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Way of Kings', 'Brandon Sanderson', 'Novel', 'Fantasy,Epic,Adventure', 2010);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Name of the Wind', 'Patrick Rothfuss', 'Novel', 'Fantasy,Adventure,Drama', 2007);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Name of the Wind', 'Patrick Rothfuss', 'Novel', 'Fantasy,Adventure,Drama', 2007);
INSERT INTO books (title, author, category, genres, year) VALUES ('Ready Player One', 'Ernest Cline', 'Novel', 'Sci-Fi,Adventure,Dystopian', 2011);
INSERT INTO books (title, author, category, genres, year) VALUES ('Ready Player One', 'Ernest Cline', 'Novel', 'Sci-Fi,Adventure,Dystopian', 2011);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Hunger Games', 'Suzanne Collins', 'Novel', 'Dystopian,Action,Young Adult', 2008);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Hunger Games', 'Suzanne Collins', 'Novel', 'Dystopian,Action,Young Adult', 2008);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Hunger Games', 'Suzanne Collins', 'Novel', 'Dystopian,Action,Young Adult', 2008);
INSERT INTO books (title, author, category, genres, year) VALUES ('Percy Jackson The Lightning Thief', 'Rick Riordan', 'Novel', 'Fantasy,Adventure,Mythology', 2005);
INSERT INTO books (title, author, category, genres, year) VALUES ('Percy Jackson The Lightning Thief', 'Rick Riordan', 'Novel', 'Fantasy,Adventure,Mythology', 2005);
INSERT INTO books (title, author, category, genres, year) VALUES ('Enders Game', 'Orson Scott Card', 'Novel', 'Sci-Fi,Military,Young Adult', 1985);
INSERT INTO books (title, author, category, genres, year) VALUES ('Enders Game', 'Orson Scott Card', 'Novel', 'Sci-Fi,Military,Young Adult', 1985);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Maze Runner', 'James Dashner', 'Novel', 'Dystopian,Sci-Fi,Thriller', 2009);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Maze Runner', 'James Dashner', 'Novel', 'Dystopian,Sci-Fi,Thriller', 2009);
INSERT INTO books (title, author, category, genres, year) VALUES ('Divergent', 'Veronica Roth', 'Novel', 'Dystopian,Action,Young Adult', 2011);
INSERT INTO books (title, author, category, genres, year) VALUES ('Divergent', 'Veronica Roth', 'Novel', 'Dystopian,Action,Young Adult', 2011);

-- POETRY
INSERT INTO books (title, author, category, genres, year) VALUES ('Gitanjali', 'Rabindranath Tagore', 'Poetry', 'Spiritual,Philosophical,Classic', 1910);
INSERT INTO books (title, author, category, genres, year) VALUES ('Bidrohi', 'Kazi Nazrul Islam', 'Poetry', 'Revolutionary,Patriotic,Classic', 1922);
INSERT INTO books (title, author, category, genres, year) VALUES ('Leaves of Grass', 'Walt Whitman', 'Poetry', 'Philosophical,Nature,Classic', 1855);
INSERT INTO books (title, author, category, genres, year) VALUES ('The Waste Land', 'T.S. Eliot', 'Poetry', 'Modernist,Philosophical,Classic', 1922);
INSERT INTO books (title, author, category, genres, year) VALUES ('Milk and Honey', 'Rupi Kaur', 'Poetry', 'Contemporary,Romance,Healing', 2014);
INSERT INTO books (title, author, category, genres, year) VALUES ('Milk and Honey', 'Rupi Kaur', 'Poetry', 'Contemporary,Romance,Healing', 2014);
