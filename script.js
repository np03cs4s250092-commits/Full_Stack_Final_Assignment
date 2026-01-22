function searchBooks() {
    const title = document.getElementById("title").value;
    const category = document.getElementById("category").value;
    const year = document.getElementById("year").value;

    fetch(`search.php?title=${title}&category=${category}&year=${year}`)
        .then(res => res.text())
        .then(data => document.getElementById("result").innerHTML = data);
}

document.querySelectorAll("#title, #category, #year")
    .forEach(el => el.addEventListener("input", searchBooks));
