$(document).ready(function () {
    $("#search").submit(function (e) { 
        e.preventDefault();
        var searchQuery = $('#search_query').val().toLowerCase();
        $.ajax({
            type: 'GET',
            url: './actions/articles.php',
            data: { 
                search_query: searchQuery ,
                search:'fetch',
                getSocials:'fetch'
            },
            dataType: 'json',
            success: function (response) {
                  
                  if (response.length > 0) {
                    $('.blogs').empty();
                    $('.blogs').append("<h1 class='title'>Searched : \""+ searchQuery+"\"</h1> "
                    );
                    $.ajax({
                        type: 'GET',
                        url: './actions/savesearch.php',
                        data: { 
                            updateSearchQuery: searchQuery,
                            type: 'popular social media' 
                        },
                        success: function (updateResponse) {
                           console.log(updateResponse); 
                        },
                        error: function (updateError) {
                            console.log('Error updating session:', updateError);
                        }
                    });
                    response.forEach(function(blog) {
                      
                        $('.blogs').append(`
                            <div class="blog-card" >
                                <img src="../assets/images/blogs/${blog.img_path}" alt="">
                                <h3>${blog.title}</h3>
                                <p>${blog.content_text}</p>
                                <small>Author name: ${blog.author_name} </small>
                                <div>
                                <button class="viewbtn view" data-blog-id="${blog.content_id}" >View</button>
                                <button class="save"><i class="fas fa-plus"></i></button
                                </div>
                            </div>
                        `);
                        $(".view").click(function (e) {
                            e.preventDefault();
                        
                            var blogCard = $(this).closest('.blog-card');
                        
                            var blogId = $(this).data('blog-id'); 
                        
                            if (blogId !== undefined && blogId !== null) {
                                 var viewBlogURL = 'view-post.php?id=' + blogId;
                        
                                document.location.href = viewBlogURL;
                            } else {
                                console.error('Blog ID is missing or invalid.');
                            }
                        });
                        
                           
                    });$(".save").click(function () {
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
                    $('.blogs').empty();
                    $('.blogs').append('<p class="notfound">No blogs found</p>');
                   
                }
            },
            error: function (error) {
                console.log('Error:', error);
            }
        });
    });
});