Author: Kadyn Lehman
CMSC 319 Software Engineering Concepts
Apple Music mood-based playlist generator using a RESTAPI


START HERE

Follow these steps to run the project:

1. Start XAMPP
   -Open XAMPP Control Panel
   -Start Apache and MySQL

2. Set up Database
   -Go to: http://localhost/phpmyadmin
   -Create a database named: music_app

3. Create Table
Run this SWL inside the music_app database:
CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
favorite_genre VARCHAR(50),
mood VARCHAR(50)
);

4. Add Project Files
   -Make sure the folder name is: music-project
   -Place the folder inside: C:\xampp\htdocs\

5. Open browser and go to: http://localhost/music-project/

PROJECT OVERVIEW

This project is a REST API based that generated a playlist based on a user's mood and music preferences. 
The user inputs their mood and preferred genre and the system will then return a playlist of songs based on those preferences.
The system uses a local JSON file to simulate music data instead of the real Apple Music API.

TECHNOLOGIES USED

   -PHP (Backend/REST API)
   -MySQL (Database)
   -XAMPP (Server)
   -HTML (Basic UI)
   -JSON (Data Format)
   -Postman (API testing)

API ENDPOINTS

1. Create User POST/create_user.php

Example Request:

{
"name": "Amilia",
"favoriteGenre": "Pop",
"mood": "Happy"
}

Example Response:

{
"message": "User created",
"userId": 5
}

2. Get User GET/get_user/php?id=5

Example Response:
{
"id": "5",
"name": "Amilia",
"favorite_genre": "Pop",
"mood": "Happy"
}

3. Generate Playlist GET/playlist.php?userId=5&mood=Happy

Example Response:
{
"userId": "5",
"mood": "Happy",
"playlist": [
{
"song": "Niagara Falls",
"artist": "The Weeknd",
"genre": "Pop"
},
{
"song": "Cruel Summer",
"artist": "Taylor Swift",
"genre": "Pop"
}
]
}

HOW TO TEST

1. Create a user
   -Open Postman
   -Send POST request to http://localhost/music-project/create_user.php
   -Copy the userId from the response

2. Get a user
   -Open in browser: http://localhost/music-project/get_user.php?id=YOUR_ID

3. Generate Playlist
   -Open in browser: http://localhost/music-project/playlist.php?userId=YOUR_ID&mood=Happy
