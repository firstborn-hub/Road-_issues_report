const clearBtn = document.getElementById("clearBtn");

clearBtn.addEventListener("click", () => {

const notifications =
document.querySelectorAll(".notification");

notifications.forEach(item => {
item.style.display = "none";
});

alert("All notifications cleared.");

});
