$(document).ready(function (){

    $('#searchText, #searchBusinessText').on("keypress", function(event) {
        if (event.which == 13 && !event.shiftKey) {
            event.preventDefault();
            searchBusiness();
        }
    });

    appendSearchText();
    if (typeof checkURL === 'function') checkURL();
    if (typeof urlCategory === 'function') urlCategory();

});

function appendSearchText(){
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('search')) {
        let search = urlParams.get('search');
        $("#searchText, #searchBusinessText").val(search);
    }
}

function getUrlParameter(sParam) {
    let sPageURL = window.location.search.substring(1),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
        }
    }
    return false;
};

function searchBusiness(){
    let searchVal = $('#searchText').val() || $('#searchBusinessText').val() || '';
    searchVal = searchVal.trim();
    let url = new URL(window.location.origin + "/yayasan");
    const currentParams = new URLSearchParams(window.location.search);

    if (searchVal) {
        url.searchParams.set('search', searchVal);
    }

    if (currentParams.has('category')) {
        url.searchParams.set('category', currentParams.get('category'));
    }

    window.location.href = url.toString();
}
