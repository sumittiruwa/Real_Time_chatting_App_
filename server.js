const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const app = express();
const server = http.createServer(app);
const io = new Server(server);

const mysql = require('mysql2');

// MySQL connection
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'chat_db' // your DB
});

db.connect(err => {
    if(err) console.log(err);
    else console.log("MySQL connected");
});

const users = {};

io.on('connection', socket => {
    console.log('New client connected:', socket.id);

    socket.on('user_connected', data => {
        users[data.userId] = socket.id;
        console.log('User connected:', data.userId);
    });

    socket.on('send_message', data => {
        // Save message in DB
        const query = "INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)";
        db.query(query, [data.senderId, data.receiverId, data.message], (err, res) => {
            if(err) console.log(err);
        });

        // Send to receiver if online
        const receiverSocket = users[data.receiverId];
        if(receiverSocket){
            io.to(receiverSocket).emit('receive_message', data);
        }
    });

    socket.on('disconnect', () => {
        for(let userId in users){
            if(users[userId] === socket.id){
                delete users[userId];
                console.log('User disconnected:', userId);
            }
        }
    });
});

server.listen(3000, () => {
    console.log('Server running on port 3000');
});