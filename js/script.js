function traduzir() {
  const texto = document.getElementById("texto").value.toLowerCase();
  const direcao = document.getElementById("direcao").value;

  const formData = new FormData();
  formData.append("texto", texto);
  formData.append("direcao", direcao);

  fetch("../date/traducao.php", { method: "POST", body: formData })
    .then((res) => res.json())
    .then((data) => {
      if (direcao === "pt") {
        // pt → en: mostrar tradução + pronúncia
        document.getElementById("resultado").innerText =
          "Tradução: " + data.traducao + "\nPronúncia: " + data.pronuncia;
      } else {
        // en → pt: mostrar apenas tradução
        document.getElementById("resultado").innerText =
          "Tradução: " + data.traducao;
      }
    })
    .catch((err) => console.error("Erro na tradução:", err));
}
