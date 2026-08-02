// requests router to php....user for DOM Manipulation that requires instant server requests
document.addEventListener("DOMContentLoaded", ()=>{
    const dashboardContainer = document.querySelector("#dashboard-container");
    if(!dashboardContainer) return; //dont even bother to make the requests
    const uid = dashboardContainer.getAttribute("data-uid");
    if(!uid || uid == 0){
        document.getElementById("room-loading").innerText = "User ID not found.";
        return;
    }

    const formData = new FormData();
    formData.append("action", "getroomdetails") //route info for StudentController.php
    formData.append("uid", uid);

    fetch("../../controllers/StudentController.php",{
        method : "POST",
        body : formData
    })
    //then literally means do this in the void and then ...yk
    .then(response => response.json())
    .then( data => {
        // hide the loading text
        document.getElementById("room-loading").style.display = "none";

        if (data.status === "ok") {
            const roomDetails = data.msg; // follows format from StudentController.php

            // populate the fee amount regardless of assignment
            document.getElementById("val-rate").innerText = "GHS " + parseFloat(roomDetails.rate).toFixed(2);
            document.getElementById("val-status-badge").innerText = roomDetails.payment_status;

            // check if they actually have an assigned room
            if (roomDetails.has_assignments) {
                // show the room data div and populate spans
                document.getElementById("room-data").style.display = "block";
                document.getElementById("val-block").innerText = roomDetails.block_number;
                document.getElementById("val-room").innerText = roomDetails.room_number;
                document.getElementById("val-capacity").innerText = roomDetails.room_capacity + " Beds Total";
            } else {
                // show the "No room assigned" notice
                document.getElementById("no-room-notice").style.display = "block";
            }
        } else {
            // handle logical errors returned by PHP (e.g. database catch blocks)
            document.getElementById("room-loading").style.display = "block";
            document.getElementById("room-loading").innerText = "Error: " + data.msg;
            document.getElementById("room-loading").style.color = "red";
        }
    })  
    .catch(error => {
        // handle network/parsing errors
        console.error("AJAX Error: ", error);
        document.getElementById("room-loading").style.display = "block";
        document.getElementById("room-loading").innerText = "A network error occurred while fetching details.";
        document.getElementById("room-loading").style.color = "red";
    })
})