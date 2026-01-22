function refreshStatus(id){
  fetch("../control/status_api.php?id=" + id)
    .then(r => r.json())
    .then(d => {
      if(d.ok){
        document.getElementById("st"+id).innerText = d.status;
      }
    });
}
