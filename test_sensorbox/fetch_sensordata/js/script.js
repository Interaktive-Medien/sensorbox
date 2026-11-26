const btn = document.querySelector("#button");
const url = "https://sensorbox.fiessling.ch/api/get.php?boxid=9&sensor=co2";

btn.addEventListener("click", showInfo);

async function showInfo() {
    const response = await fetch(url);
    const data = await response.json();
    let wert = data.wert;
    let einheit = data.einheit;
    const info = document.querySelector("#info");
    info.innerHTML = `CO2-Wert: ${wert} ${einheit}`;
    if (wert < 600) {
        document.body.style.backgroundColor = "green";
    } else {
        document.body.style.backgroundColor = "red";
    }
}