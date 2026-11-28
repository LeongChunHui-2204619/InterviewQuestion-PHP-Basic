
const Form = document.getElementById("login_form");
const Message = document.getElementById("message");
const input = document.getElementById("username");

Form.addEventListener("submit", function (event) {
  event.preventDefault();
  const value = input.value.trim();

  if (value === "") {

    Message.textContent = "Key in username and submit";
    Message.style.color = "green";
    return;

  }


  const body = new URLSearchParams();
  body.append("username", value);

  fetch("info.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",

    },
    body: body.toString(),
  })
    .then(function (response) {
      return response.text();
    })
    .then(function (result) {
      const text = result;
      Message.textContent = text;
      Message.style.color = text === "Verified" ? "green" : "red";
    })


})



