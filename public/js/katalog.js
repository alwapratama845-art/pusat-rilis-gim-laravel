
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchGame");
    const filterButtons = document.querySelectorAll(".filter-btn");
    const sortSelect = document.getElementById("sortGame");
    const grid = document.getElementById("catalogGrid");
    const emptyMessage = document.getElementById("catalogEmpty");

    let activeCategory = "Semua";

    function updateGames() {
        const keyword = searchInput.value.toLowerCase();
        const cards = Array.from(grid.querySelectorAll(".catalog-card"));

        cards.sort((a, b) => {
            if (sortSelect.value === "nama") {
                return a.dataset.name.localeCompare(b.dataset.name);
            }
            return 0;
        });

        cards.forEach(card => grid.appendChild(card));

        let visibleCount = 0;

        cards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const category = card.dataset.category;

            const matchName = name.includes(keyword);
            const matchCategory =
                activeCategory === "Semua" ||
                category === activeCategory;

            if (matchName && matchCategory) {
                card.style.display = "";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        emptyMessage.hidden = visibleCount !== 0;
    }

    searchInput.addEventListener("input", updateGames);
    sortSelect.addEventListener("change", updateGames);

    filterButtons.forEach(button => {
        button.addEventListener("click", function () {
            filterButtons.forEach(btn => btn.classList.remove("active"));

            this.classList.add("active");
            activeCategory = this.dataset.category;

            updateGames();
        });
    });
});
