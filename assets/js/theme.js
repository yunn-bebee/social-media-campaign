$(document).ready(function() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        $('body').addClass(savedTheme);
    } else {
        const browserTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark-mode' : 'light-mode';
        $('body').addClass(browserTheme);
        localStorage.setItem('theme', browserTheme);
    }

    $('#light').click(function() {
        $('body').removeClass('dark-mode').addClass('light-mode');
        $('#light').toggleClass('show');
        $('#dark').toggleClass('show');
        localStorage.setItem('theme', 'light-mode');
    });

    $('#dark').click(function() {
        $('body').removeClass('light-mode').addClass('dark-mode');
        $('#dark').toggleClass('show');
        $('#light').toggleClass('show');
        localStorage.setItem('theme', 'dark-mode');
    });

    const darkModeMediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
     darkModeMediaQuery.addListener((e) => {
        const newTheme = e.matches ? 'dark-mode' : 'light-mode';
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme !== newTheme) {
            $('body').removeClass(currentTheme).addClass(newTheme);
            localStorage.setItem('theme', newTheme);
        }
    });
});
