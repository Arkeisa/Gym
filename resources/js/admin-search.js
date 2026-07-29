/**
 * Admin product search — filters table rows by text content.
 * Used in the dashboard product management section.
 */
window.searchFood = function () {
    var input = document.getElementById('searchBar');
    if (!input) return;
    var filter = input.value.toLowerCase();
    var foodCards = document.getElementsByClassName('food-card');
    for (var i = 0; i < foodCards.length; i++) {
        var text = foodCards[i].textContent.toLowerCase();
        foodCards[i].style.display = text.indexOf(filter) > -1 ? '' : 'none';
    }
};
