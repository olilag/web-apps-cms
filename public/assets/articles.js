const PAGE_SIZE = 10;
const ARTICLES_SELECTOR = "#articles tbody tr"
let current_page = 1;

function redrawCurrentPage() {
  let articles = document.querySelectorAll(ARTICLES_SELECTOR);
  console.log(articles);
  document.getElementById("previous").disabled = false;
  document.getElementById("next").disabled = false;
  if (current_page < 1) {
    current_page = 1;
  }
  if (current_page === 1) {
    document.getElementById("previous").disabled = true;
    if (articles.length <= PAGE_SIZE) {
      document.getElementById("next").disabled = true;
    }
  }
  const maxPage = Math.ceil(
    articles.length / PAGE_SIZE
  );
  if (current_page >= maxPage) {
    current_page = maxPage;
    document.getElementById("next").disabled = true;
  }
  for (let index = 0; index < articles.length; index++) {
    if (
      PAGE_SIZE * (current_page - 1) <= index &&
      index < PAGE_SIZE * current_page
    ) {
      articles[index].style.display = "table-row";
    } else {
      articles[index].style.display = "none";
    }
  }
  document.getElementById("page-count").textContent = "Page count: " + maxPage;
}

async function deleteArticle(event) {
  try {
    const articleId = event.target.dataset.id;
    const deleteUrl = window.location.origin + "/article/" + articleId;
    const response = await fetch(deleteUrl, { method: "DELETE" });
    if (!response.ok) {
      throw new Error(`${response.status} ${response.statusText}`);
    }
    event.target.parentElement.parentElement.remove();
    redrawCurrentPage();
  } catch (e) {
    //console.log(e);
  }
}

function assignDelete() {
  let buttons = document.querySelectorAll(`${ARTICLES_SELECTOR} button.delete`);
  for (const button of buttons) {
    button.addEventListener("click", deleteArticle);
  }
}

function reOrder(articles) {
  const parent = articles[0].parentNode;
  for (const article of articles) {
    parent.appendChild(article);
  }
  current_page = 1;
  redrawCurrentPage();
}

function orderArticlesByLikes(articles) {
  orderArticles(articles, "likes");
}

function orderArticlesByDislikes(articles) {
  orderArticles(articles, "dislikes");
}

function orderArticles(articles, property) {
  articles.sort((a, b) => {
    value_a = Number(a.dataset[property]);
    value_b = Number(b.dataset[property]);
    return value_b - value_a;
  });
  reOrder(articles);
}

function main() {
  window.addEventListener("load", () => {
    assignDelete();

    document.getElementById("previous").addEventListener("click", (event) => {
      current_page--;
      redrawCurrentPage();
    });
    document.getElementById("next").addEventListener("click", (event) => {
      current_page++;
      redrawCurrentPage();
    });

    const dialog = document.getElementById("create-dialog");
    document
      .getElementById("create-article")
      .addEventListener("click", (event) => {
        dialog.showModal();
      });
    document
      .getElementById("dialog-cancel")
      .addEventListener("click", (event) => {
        event.preventDefault();
        dialog.close();
      });
    document.getElementById("name").addEventListener("input", (event) => {
      const saveButton = document.getElementById("dialog-submit");
      if (event.target.value.length > 0) {
        saveButton.disabled = false;
        saveButton.classList.remove("dialog-disabled");
        saveButton.classList.add("green");
      } else {
        saveButton.disabled = true;
        saveButton.classList.add("dialog-disabled");
        saveButton.classList.remove("green");
      }
    });

    document
      .getElementById("sort-by-likes")
      .addEventListener("click", (event) => {
        const articles = Array.from(document.querySelectorAll(ARTICLES_SELECTOR));
        orderArticlesByLikes(articles);
        event.target.innerText = "↓";
        document.getElementById("sort-by-dislikes").innerText = "↕";
      });

    document
      .getElementById("sort-by-dislikes")
      .addEventListener("click", (event) => {
        const articles = Array.from(document.querySelectorAll(ARTICLES_SELECTOR));
        orderArticlesByDislikes(articles);
        event.target.innerText = "↓";
        document.getElementById("sort-by-likes").innerText = "↕";
      });
  });
}

main()
