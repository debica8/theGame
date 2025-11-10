document.querySelector('#nisuGlasali').style.display = 'none';

async function checkVotes() {

    const res = await fetch('glasovi.php?rbr=' + rbr);
    const text = await res.text();

    let data = JSON.parse(text);

    if (data.done) {
        if(lokacija === 1){
            window.location.href = "rezultat.php?rbr=" + rbr + "&id=" + id;
        } else {
            window.location.href = "rezultat.php?rbr=" + rbr;
        }
    } else {
        document.querySelector('#notVoted').innerHTML = data.not_voted;

        setTimeout(checkVotes, 1000);
    }
}

setTimeout(function() { document.querySelector('#nisuGlasali').style.display = 'block'; }, 2700);

localStorage.setItem('checks', 0);
checkVotes();