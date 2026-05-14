
$(document).ready(function () {
    function getParameterByName(name) {
       url = window.location.href;
        name = name.replace(/[\[\]]/g, '\\$&');
        var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
            results = regex.exec(url);
        if (!results) return null;
        if (!results[2]) return '';
        return decodeURIComponent(results[2].replace(/\+/g, ' '));
    }
    
    function displayBlogData(data) {
        console.log(data);
        var blogCard = $('.blog-card');
        blogCard.find('h3').text(data[0].title);
        blogCard.find('p').text(data[0].content_text);
        blogCard.find('.img img').attr('src', '../assets/images/blogs/'+ data[0].img_path);
        blogCard.find('.author-name span').text(data[0].author_name);
        console.log('Displaying blog data')
    }   
  
    function fetchBlogData() {
       var id = getParameterByName('id');
  
        $.ajax({
            type: 'GET',
            url: 'actions/articles.php',
            data:{
                blogid : id,
                getbyid: "fetch",
            },
            dataType: 'json', 
            success: function (data) {
                console.log(data);

                if (data && data.length > 0) {
               
                    displayBlogData(data);
                } else {
                   alert("Error , Please try again.");
                   document.location.replace("../index.php");
                }
            },
            error: function (xhr, status, error) {
                console.error('Error fetching blog data:', status, error);
            }
        });
    }
   
   

    fetchBlogData();
});
