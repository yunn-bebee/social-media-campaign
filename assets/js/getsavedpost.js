$(document).ready(function () {
   
    function fetchSavedPosts() {
        $.ajax({
            type: 'GET',
            url: './actions/getsavedpost.php', 
            dataType: 'json',
            success: function (response) {
              
                if (response.success && response.savedPosts.length > 0) {
                    $('.saved').empty();
                    console.log('Saved posts');
                    $('.saved').append('<h2 class="w-100">Saved Posts</h2 >');
                    response.savedPosts.forEach(function (post) {
                        $('.saved').append(`
                            <div class="blog-card">
                                <div class="content">
                                    <h1>${post.title}</h1>
                                    <p>${post.content_text}</p>
                                </div>
                                <div>
                                    <button class="view" data-blog-id="${post.content_id}">View</button>
                                    <button class="delete" data-content-id="${post.content_id}"><i class="fas fa-trash"></i></button>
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
                      
                        
                        
                    });
                    $(".delete").click(function () {
                           
                        var contentId = $(this).data('content-id');
                
                     $.ajax({
                            type: 'POST',
                            url: './actions/deletepost.php', 
                            data: {
                                content_id: contentId
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    
                                    $(`.delete[data-content-id="${contentId}"]`).closest('.blog-card').remove();
                                    alert("Post deleted successfully!");
                                } else {
                                    alert("Error deleting post.");
                                }
                            },
                            error: function (error) {
                                console.log('Error:', error);
                            }
                        });
                    });
                  
                } else {
                    $('.saved').html(' <h2 class="w-100">Saved Posts</h2 ><p class="blog-card">No saved posts found.</p>');
                   
                }
            },
            error: function (error) {
                console.log('Error:', error);
            }
        });
    }

    fetchSavedPosts();
});
