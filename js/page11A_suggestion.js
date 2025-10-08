function showHint(str) {
  const txtHint = document.getElementById("txtHint");

  if (str.length === 0) {
    txtHint.innerHTML = "";
    txtHint.style.display = "none";
    return;
  }

  const xhttp = new XMLHttpRequest();

  xhttp.onreadystatechange = function () {
    if (xhttp.readyState === 4 && xhttp.status === 200) {
      const data = JSON.parse(xhttp.responseText);
      const hasil = data.map((item) => item.judul).join("<br>");
      txtHint.innerHTML = hasil;
      txtHint.style.display = "block";
      txtHint.style.padding = "10px";
    }
  };

  xhttp.open(
    "GET",
    "page11A_gethint.php?keyword=" +
      encodeURIComponent(str) +
      "&t=" +
      Date.now(),
    true
  );
  xhttp.send();
}
