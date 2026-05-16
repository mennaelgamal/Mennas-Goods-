


function myFunction() {
    const body = document.body;
    const header = document.querySelector('header');
    const footer = document.querySelector('footer');
    const button = document.getElementById('darkModeToggle');

    const isDarkMode = body.classList.toggle("dark-mode");
    header.classList.toggle("dark-mode", isDarkMode);
    footer.classList.toggle("dark-mode", isDarkMode);
    button.classList.toggle("dark-mode", isDarkMode);

    
    localStorage.setItem("theme", isDarkMode ? "dark" : "light");
    
}


function loadTheme() {
    const savedTheme = localStorage.getItem("theme");
    
    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
        document.querySelector('header').classList.add("dark-mode");
        document.querySelector('footer').classList.add("dark-mode");
        document.getElementById('darkModeToggle').classList.add("dark-mode");
    } else if (savedTheme === "light") {
        document.body.classList.remove("dark-mode");
        document.querySelector('header').classList.remove("dark-mode");
        document.querySelector('footer').classList.remove("dark-mode");
        document.getElementById('darkModeToggle').classList.remove("dark-mode");
    }
}


window.addEventListener("load", loadTheme);

