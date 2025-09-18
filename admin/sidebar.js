function openSidebar() {
    document.getElementById("mySidebar").style.width = "250px";
};
function closeSidebar() {
    document.getElementById("mySidebar").style.width = "0";
};


document.querySelectorAll(".open-modal").forEach(btn => {
    btn.addEventListener("click", () => {
        const modalId = btn.getAttribute("data-modal");
        document.getElementById(modalId).style.display = "flex";
    });
});

document.querySelectorAll(".close").forEach(close => {
    close.addEventListener("click", () => {
        close.closest(".modal").style.display = "none";
    });
});






