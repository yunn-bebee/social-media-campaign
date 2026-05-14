$(document).ready(function () {

    function fetchSearchHistory() {
        $.ajax({
            type: 'GET',
            url: './actions/getsearchhistory.php',
            dataType: 'html', 
            success: function (response) {
                $('.sidebar').html( '  <h2 class="text-center"> Search History</h2>'+response);

                $('.delete').click(function (e) {
                    e.preventDefault();
                    var entryId = $(this).closest('.searchhistory').data('entry-id');

                    deleteSearchEntry(entryId);
                });
            },
            error: function (error) {
                console.log('Error fetching search history:', error);
            }
        });
    }

    fetchSearchHistory();

    $('#refreshSearchHistory').click(function () {
        fetchSearchHistory();
    });

    function deleteSearchEntry(entryId) {
        $.ajax({
            type: 'POST',
            url: './actions/deletehistory.php',
            data: { entryId: entryId },
            success: function (response) {
          
                fetchSearchHistory();
            },
            error: function (error) {
                console.log('Error deleting search entry:', error);
            }
        });
    }
});