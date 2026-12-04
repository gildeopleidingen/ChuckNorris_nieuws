let jokes = [];
let headlines = [];
let pictures = [];
let descriptions = [];

setInterval(() => {
    fetch('api_jokes.php')
}, 5 * 60 * 1000);

setInterval(() => {
    fetch('api_news.php')
    fetch('select.php')
        .then(res => res.json())
        .then(data => {
            jokes = data.jokes;
            headlines = data.headlines;
            pictures = data.pictures;
            descriptions = data.descriptions;
        });
}, 30 * 60 * 1000);


let index = 0;
const jokeText = document.getElementById('jokeText');

function showNextJoke() {
    if (jokes.length != 0) {
        jokeText.textContent = jokes[index];
        index = (index + 1) % jokes.length;
    }
}


let current = 0;
const newsImage = document.getElementById('newsImage');
const newsHeadline = document.getElementById('newsHeadline');
const newsDescription = document.getElementById('newsDescription');

function nextNewsArticle() {
    if (headlines.length != 0 && pictures.length != 0) {
        newsImage.src = pictures[current];
        newsHeadline.textContent = headlines[current]
        newsDescription.textContent = descriptions[current];
        
        current = (current + 1) % headlines.length;
    }
}

fetch('select.php')
        .then(res => res.json())
        .then(data => {
            jokes = data.jokes;
            headlines = data.headlines;
            pictures = data.pictures;
            descriptions = data.descriptions;

            showNextJoke();
            nextNewsArticle();
        });
fetch('api_news.php');
fetch('api_jokes.php');

setInterval(showNextJoke, 15000);
setInterval(nextNewsArticle, 30000);
