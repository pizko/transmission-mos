(() => {
  const container = document.getElementById("blog-container");
  if (!container) return;

  const posts = Array.from({ length: 12 }, (_, index) => {
    const number = index + 1;
    return {
      title: `Статья ${number}`,
      href: `blog/statya-${number}.html`,
      category: number % 3 === 0 ? "DSG" : number % 3 === 1 ? "АКПП" : "CVT",
      text: "Тестовая заготовка для будущего материала: симптомы, диагностика, логика ремонта и понятный путь к заявке."
    };
  });

  const fragment = document.createDocumentFragment();

  posts.forEach((post) => {
    const col = document.createElement("div");
    col.className = "col-12 col-md-6 col-xl-4";

    col.innerHTML = `
      <article class="blog-card card h-100">
        <div class="card-body">
          <span class="blog-badge">${post.category}</span>
          <h3 class="h4 mb-3">${post.title}</h3>
          <p>${post.text}</p>
          <a class="btn btn-accent mt-auto align-self-start" href="${post.href}">Открыть статью</a>
        </div>
      </article>
    `;

    fragment.appendChild(col);
  });

  container.innerHTML = "";
  container.appendChild(fragment);
})();
