// Tema tercihini localStorage'da saklama

const temaButonu = document.getElementById('temaButonu');

// Sayfa açıldığında kaydedilmiş temayı oku ve uygula
if (localStorage.getItem('tema') == 'koyu') {
    document.body.classList.add('koyu');
    temaButonu.textContent = '☀️ Açık tema';
}

// Butona basınca temayı değiştir ve tercihi kaydet
temaButonu.addEventListener('click', function () {
    document.body.classList.toggle('koyu');

    if (document.body.classList.contains('koyu')) {
        localStorage.setItem('tema', 'koyu');
        temaButonu.textContent = '☀️ Açık tema';
    } else {
        localStorage.setItem('tema', 'acik');
        temaButonu.textContent = '🌙 Koyu tema';
    }
});