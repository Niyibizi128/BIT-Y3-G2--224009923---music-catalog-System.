 # ONLINE MUSIC STREAMING (CATALOG) SYSTEM

## Complete Project Development Documentation

**Project Type:** Dynamic Web-Based Application\
**Technologies:** HTML5, CSS3, JavaScript, PHP and MySQL\
**Local Development Environment:** Windows, Visual Studio Code and
PHP/MySQL\
**Hosting Platform:** InfinityFree\
**Website:** https://musiccatalog.rf.gd

------------------------------------------------------------------------

# 1. INTRODUCTION

The Online Music Streaming (Catalog) System is a web-based application
developed to connect music artists, listeners and administrators on one
platform. Listeners can discover and play music, create playlists, save
favourite songs and review music. Artists can register, upload songs and
manage their music. Administrators can manage users, songs and reviews.

# 2. PROJECT OBJECTIVES

-   Develop an online music catalog platform.
-   Allow artists to register and upload music.
-   Enable listeners to browse and play songs.
-   Provide playlist and favourite-song management.
-   Allow users to rate and review songs.
-   Provide an administrator dashboard.
-   Deploy the application online.

# 3. DEVELOPMENT ENVIRONMENT AND TOOLS

  Tool                 Purpose
  -------------------- --------------------------------------
  Visual Studio Code   Writing and editing source code
  PHP                  Server-side programming
  MySQL/MariaDB        Database management
  HTML5                Webpage structure
  CSS3                 Website design and styling
  JavaScript           Interactive functionality
  PDO                  Database communication
  Web browser          Running and testing the application
  InfinityFree         Online website hosting
  GitHub               Project repository and documentation

The application was initially developed and tested locally before being
deployed online.

# 4. PROJECT SETUP AND STRUCTURE

The project was created in a local development folder named
`music_catalog`. It was organized into configuration files, models,
artist pages, listener pages, administrator pages, CSS and JavaScript
assets, and upload folders for songs, cover images and artist profile
images. This organization helped separate application responsibilities.

# 5. DATABASE DESIGN AND IMPLEMENTATION

A MySQL database named `music_catalog` was created. Its main tables
included: 1. `users` -- user account information and roles. 2. `artists`
-- artist profile information. 3. `songs` -- song information and file
locations. 4. `playlists` -- listener playlists. 5. `playlist_songs` --
connections between songs and playlists. 6. `favorites` -- listeners'
favourite songs. 7. `recently_played` -- recently played music. 8.
`song_reviews` -- song ratings and reviews. 9. `remember_tokens` --
Remember Me authentication tokens.

Primary keys and foreign keys established relationships between tables.

# 6. DATABASE CONNECTION

PHP was connected to MySQL using PDO through a database configuration
file. Prepared statements were used for database queries to help prevent
SQL injection. The connection was tested to confirm successful
communication between the application and database.

# 7. HOMEPAGE DEVELOPMENT

The homepage introduced the platform and provided navigation to
available songs, artist information, song search, artist registration
and login, and listener registration and login. CSS created a modern
dark interface with green accents, while JavaScript improved
interaction.

# 8. ARTIST MODULE DEVELOPMENT

The artist module allows musicians to: - Register and log in. - Access
an artist dashboard. - Upload music files and cover images. - Manage
profile information and profile images. - View, edit and delete uploaded
songs.

# 9. LISTENER MODULE DEVELOPMENT

The listener module allows users to: - Register and log in. - Browse
available songs and play music. - Add songs to favourites. - Create and
manage playlists. - View recently played songs. - Submit song ratings
and reviews. - Manage profile information and change passwords.

# 10. ADMINISTRATOR MODULE DEVELOPMENT

An administrator login page and dashboard were developed. The
administrator can view dashboard statistics and manage registered users,
songs and reviews.

# 11. SECURITY IMPLEMENTATION

Security measures included password hashing, PHP sessions, role-based
access for listeners, artists and administrators, PDO prepared
statements, and Remember Me functionality using stored authentication
tokens. Separate login and dashboard access was provided for different
user roles.

# 12. TESTING AND DEBUGGING

The application was tested locally. Testing included artist, listener
and administrator registration/login; song uploads; audio playback;
favourites; playlists; ratings and reviews; profile management; Remember
Me; database connections; navigation; and website appearance. Database
connection, session/login and deployment path issues were corrected
during development, followed by further testing.

# 13. WEBSITE DEPLOYMENT

InfinityFree was selected for online hosting. The deployment process
involved: 1. Creating an InfinityFree hosting account. 2. Setting up the
domain `musiccatalog.rf.gd`. 3. Creating the online MySQL database. 4.
Exporting the local database. 5. Importing the database into the online
hosting environment. 6. Uploading application files into the `htdocs`
directory. 7. Updating database configuration for the online database.
8. Correcting file paths and checking navigation. 9. Testing the live
website in a browser.

The hosted website can be accessed without keeping the developer's
personal computer switched on, subject to hosting availability.

# 14. GITHUB REPOSITORY

A GitHub repository was created under the account `Niyibizi128` with the
name `music-catalog-system`. It provides an online place to organize and
document the project.

**GitHub repository:**
https://github.com/Niyibizi128/music-catalog-system

# 15. CHALLENGES ENCOUNTERED

Challenges included configuring the local PHP and MySQL environment,
connecting PHP to the database, managing authentication and sessions,
handling song and image uploads, implementing Remember Me, correcting
application errors, deploying to InfinityFree, and ensuring local and
live configurations used the correct paths and database settings. These
issues were addressed through testing and debugging.

# 16. SKILLS AND KNOWLEDGE GAINED

The project provided practical experience in HTML, CSS, JavaScript, PHP,
MySQL database design, PDO, authentication and session management, file
uploads, testing, debugging, website deployment and project
documentation.

# 17. CONCLUSION

The Online Music Streaming (Catalog) System provides an organized
platform connecting artists, listeners and administrators. It includes
music browsing and playback, artist song uploads, listener playlists,
favourite songs, reviews and administrative management. The project
provided practical experience in developing a dynamic web application,
connecting it to a relational database, testing its functionality and
deploying it online.
# 18. PRACTICAL PROJECT DEMONSTRATION

The following video demonstrates the practical operation of the Online Music Streaming (Catalog) System, including artist registration and song uploads, listener music browsing and playback, and administrator functionality.

**Watch the practical demonstration:**

[Click here to watch the Music Catalog System demonstration](https://drive.google.com/file/d/1I_-9ILXLGhORA9IADq-g0xnz-ke_Fwk1/view?usp=sharing)

**Thank you.**
