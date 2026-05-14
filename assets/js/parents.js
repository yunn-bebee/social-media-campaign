
$(document).ready(function() {
    
    function fetchBlogs() {
        $.ajax({
            url: './actions/articles.php', 
            type: 'GET',
            data:{
                parents:"fetch"
            },
            dataType: 'json',
            success: function(response) {
             
                if (response.length > 0) {
                    response.forEach(function(blog) {
                        $('.parents-blogs').append(`
                            <div class="blog-card" >

                            <img src="../assets/images/blogs/${blog.img_path}" alt="">
                            <div class="content">
                                <h3>${blog.title}</h3>
                                <p>${blog.content_text}</p>
                                <small>Author name: ${blog.author_name} </small>
                                <div>
                                <button class="viewbtn view" data-blog-id="${blog.content_id}" >View</button>
                                <button class="save"><i class="fas fa-plus"></i></button
                                </div></div>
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
                       ;
                           
                    }); $(".save").click(function () {
                           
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
                        })
                    
                } else {
                    $('.blogs').empty();
                    $('parents-blogs').append('<p class="notfound">No blogs found</p>');
                 
                }
                console.log(response);
            },
            error: function(xhr, status, error) {
                console.error(error);
                $('parents-blogs').append('<p class="notfound">No blogs found</p>');
               
               
            }
        });
    }

     fetchBlogs();

  

});

