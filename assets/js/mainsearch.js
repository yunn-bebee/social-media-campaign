$(document).ready(function () {
    var search = localStorage.getItem('search');
    function getParameterByName(name) {
        url = window.location.href;
        name = name.replace(/[\[\]]/g, '\\$&');
        var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
        results = regex.exec(url);
        if (!results) return null;
        if (!results[2]) return '';
        return decodeURIComponent(results[2].replace(/\+/g, ' '));
    }
   

    function FetchanddisplayBlogData() {
        var searchQuery =getParameterByName('s');
        localStorage.setItem('search', searchQuery);
       
        if  (!searchQuery){
            window.history.back();
        }
        $.ajax({
            type: 'GET',
            url: './actions/articles.php',
            data: { 
                search_query: searchQuery ,
                main: 'fetch'
            },
            dataType: 'json',
            success: function (response) {
                  
                  if (response.length > 0) {
                    $('.blogss').empty();
                    $('.blogss').append("<h1 class='title'>Searched : \""+ searchQuery+"\"</h1> "
                    );
                    if(search !== searchQuery){
                    $.ajax({
                        type: 'GET',
                        url: './actions/savesearch.php',
                        data: { 
                            updateSearchQuery: searchQuery,
                            type: ' ' 
                        },
                        success: function (updateResponse) {
                           console.log(updateResponse);
                           
                        },
                        error: function (updateError) {
                            console.log('Error updating session:', updateError);
                        }
                    });
                }
                    response.forEach(function(blog) {
                      
                        $('.blogss').append(`
                            <div class="blog-card" >
                                <img src="../assets/images/blogs/${blog.img_path}" alt="">
                                <h3>${blog.title}</h3>
                                <p>${blog.content_text}</p>
                                <small>Author name: ${blog.author_name}</small>
                                <div>
                                <button class="viewbtn view" data-blog-id="${blog.content_id}" >View</button>
                                <button class="save"><i class="fas fa-plus"></i></button
                                </div>
                            </div>
                        `);
                        $(".view").click(function (e) {
                            e.preventDefault();
                        
                            var blogId = $(this).data('blog-id'); 
                        
                          
                            if (blogId !== undefined && blogId !== null) {
                          
                                var viewBlogURL = 'view-post.php?id=' + blogId;
                       
                                document.location.href = viewBlogURL;
                            } else {
                                console.error('Blog ID is missing or invalid.');
                            }
                        });
                        
                           
                    });
                    $(".save").click(function () {
                            var blogCard = $(this).closest('.blog-card');
                            var blogId = $(this).siblings('.view').data('blog-id');
                        
                            if (blogId !== undefined && blogId !== null) {
                                $.ajax({
                                    url: './actions/bookmark.php',
                                    type: 'POST',
                                    data: {
                                        blogId: blogId,
                                    },
                                    success: function (response) {
                                        console.log(response);       
                                        if (response.trim() === 'success') {
                                            console.log(response);
                                            alert('Bookmark added successfully')
                                        } 
                                        else if (response.trim() === 'nouser') {
                                                console.log('User not logged in');
                                                alert('Please log in to bookmark this post.');
                                            } 
                                        else if(response.trim() === 'notadded') {
                                                alert('Error Please try again');
                                                console.error('Error message:', response.message, typeof response.message);
                                            }
                                        else{
                                                alert('Error Please try again');    
                                        }
                                       
                                    },
                                    error: function (xhr, status, error) {
                                        alert('Error Please try again');
                                        console.error('Error during bookmark:', error);
                                    }
                                });
                            } else {
                                console.error('Blog ID is missing or invalid.');
                            }
                        });
                     
                } else {
                    $('.blogss').empty();
                    $('.blogss').append('<p class="notfound">No blogs found</p>');
                  
                }
            },
            error: function (error) {
                console.log('Error:', error);
            }
        });
    }
    FetchanddisplayBlogData();

});