let title  = document.querySelector("title");
window.addEventListener("blur",function () {
    title.innerHTML = "ABHIII Wapis aaaaa";
})
window.addEventListener("focus",function () {
    title.innerHTML = "Elimentify";
})