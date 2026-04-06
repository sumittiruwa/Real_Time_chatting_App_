const io = require("socket.io")(3000);

let onlineUsers = {}; // userId -> socket.id

io.on("connection", socket => {
    console.log("User connected");

    // Track user
    socket.on("user_connected", (data) => {
        onlineUsers[data.userId] = socket.id;
    });

    // Receive message
    socket.on("send_message", (data) => {
        // Send only to receiver
        const receiverSocket = onlineUsers[data.receiverId];
        if(receiverSocket){
            io.to(receiverSocket).emit("receive_message", data);
        }
    });

    socket.on("disconnect", () => {
        // Remove user from online list
        for(let id in onlineUsers){
            if(onlineUsers[id] === socket.id){
                delete onlineUsers[id];
                break;
            }
        }
        console.log("User disconnected");
    });
});