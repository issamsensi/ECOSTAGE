function toggleMenu() {
    document.getElementById("side-menu").style.width = "250px";
}

function closeMenu() {
    document.getElementById("side-menu").style.width = "0";
}

function toggleAccountMenu() {
    document.getElementById("account-menu").style.width = "250px";
}

function closeAccountMenu() {
    document.getElementById("account-menu").style.width = "0";
}
function searchProducts() {
    let searchQuery = document.getElementById("searchInput").value;

    if (searchQuery.length > 2) {
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "search.php?search=" + searchQuery, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                document.getElementById("searchResults").innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    } else {
        document.getElementById("searchResults").innerHTML = "";
    }
}