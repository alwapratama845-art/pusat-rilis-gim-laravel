
document.addEventListener("DOMContentLoaded", function () {
    const mainCover = document.getElementById("mainGameCover");
    const thumbnails = document.querySelectorAll(".thumbnail");

    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener("click", function () {
            thumbnails.forEach(item => {
                item.classList.remove("active");
            });

            this.classList.add("active");

            const selectedCover = this.dataset.cover;

            if (selectedCover === "cover-one") {
                mainCover.style.background =
                    "linear-gradient(180deg, #83bff0, #367b4d)";
            } else if (selectedCover === "cover-two") {
                mainCover.style.background =
                    "linear-gradient(180deg, #65bce9, #218b51)";
            } else if (selectedCover === "cover-three") {
                mainCover.style.background =
                    "linear-gradient(180deg, #267b4d, #112d21)";
            }
        });
    });
});
