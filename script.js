document.getElementById("signinForm").addEventListener("submit", function(e){

    e.preventDefault();

    let username =
        document.getElementById("username").value;

    let password =
        document.getElementById("password").value;


    // Admin Account
    if(username === "admin" &&
       password === "admin123"){

        window.location.href =
        "admin-dashboard.html";

        return;
    }

    // Officer Account
    if(username === "officer" &&
       password === "officer123"){

        window.location.href =
        "officer-dashboard.html";

        return;
       
    }

    // Citizen Account
    let savedUsername =
        localStorage.getItem("username");

    let savedPassword =
        localStorage.getItem("password");

    if(username === savedUsername &&
       password === savedPassword){

        window.location.href =
        "dashboard.html";

    }else{

        alert("Invalid Username or Password");

    }

    function citizenAccess(){
window.location.href="dashboard.html";
}

function officerAccess(){
window.location.href="officer-dashboard.html";
}

function adminAccess(){
window.location.href="admin-dashboard.html";
}
 this.reset()

});







