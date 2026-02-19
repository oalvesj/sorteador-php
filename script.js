document.getElementById('formSorteio').addEventListener('submit', function(e) {
    e.preventDefault(); // Impede o recarregamento da página

    const formData = new FormData(this);
    const resultDiv = document.getElementById('resultado');

    resultDiv.innerHTML = "..."; // Efeito de carregamento

    fetch('sortear.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        resultDiv.innerHTML = data;
    })
    .catch(error => {
        resultDiv.innerHTML = "Erro!";
        console.error('Erro:', error);
    });
});