$(document).ready(function() {
    const cursor = $('.custom-cursor');
    $(".img-container").mousemove(function(event) { 
        cursor.css('display', 'block');
        cursor.css('left', event.clientX + 'px');
        cursor.css('top', event.clientY + 'px');
    });
   $(".img-container").mouseleave(function () { 
        cursor.css('display', 'none');
        cursor.css('left', -10 + 'px');
        cursor.css('top', -10 + 'px');
   });
});