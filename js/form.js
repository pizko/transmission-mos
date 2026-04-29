(function () {
  var form = document.getElementById("contactForm");
  if (!form) return;

  var status = document.getElementById("formStatus");
  var submit = form.querySelector("button[type='submit']");

  function setStatus(text, isError) {
    if (!status) return;
    status.textContent = text;
    status.className = "form-status mt-3 " + (isError ? "is-error" : "is-success");
    status.hidden = false;
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    var payload = {
      page: window.location.href,
      title: document.title,
      fields: {
        name: (form.elements.name && form.elements.name.value || "").trim(),
        phone: (form.elements.phone && form.elements.phone.value || "").trim(),
        message: (form.elements.message && form.elements.message.value || "").trim()
      }
    };

    if (!payload.fields.phone) {
      setStatus("Укажите телефон, чтобы мы могли связаться с вами.", true);
      return;
    }

    if (submit) submit.disabled = true;
    setStatus("Отправляем заявку...", false);

    fetch("/send.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    })
      .then(function (response) {
        return response.json().catch(function () {
          return { ok: false };
        });
      })
      .then(function (result) {
        if (!result.ok) {
          throw new Error(result.error || "send_failed");
        }
        setStatus("Спасибо! Заявка отправлена. Мы свяжемся с вами.", false);
        form.reset();
        if (window.ym) {
          window.ym(104694737, "reachGoal", "lead_form_submit");
        }
      })
      .catch(function () {
        setStatus("Не получилось отправить заявку. Позвоните нам: +7 (995) 901-49-07.", true);
      })
      .finally(function () {
        if (submit) submit.disabled = false;
      });
  });
})();
